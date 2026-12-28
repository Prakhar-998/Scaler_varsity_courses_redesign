---
title: Testing Prompts: How to Know a Change Made Things Better
slug: testing-prompts
summary: How to build a small test set from real messages, decide what counts as a pass, compare prompt versions and keep a failure log, with a short Python script for review tags.
seo_title: Prompt Evaluation: How to Test and Improve Prompts
seo_desc: Prompt evaluation for beginners: build a test set, define a pass, compare prompt versions, keep a failure log and score review tags with Python.
keyword: prompt evaluation
---
## One good answer proves little

You've written a prompt that tags Kesar Naturals reviews. You paste in "Loved the face oil, skin feels soft" and get `positive`. You try one more, it works, and you tell Arjun it's ready.

Then a real review arrives: "Oil is nice but the bottle leaked all over the box, second time now 😤". The prompt tags it `positive`, because the sentence starts with praise. You add a line about leaks, and you can't tell whether that change broke the reviews that used to work.

**Prompt evaluation** means running a prompt on a fixed set of inputs and judging the outputs against a standard you wrote down in advance. It replaces "this looks better" with a count.

## Build a test set from real messages

Collect 20 to 30 real reviews or customer messages. Remove names, phone numbers and order IDs before you paste them anywhere. Don't write them yourself, because your invented reviews will be tidier than the ones customers send.

Choose for variety. Include the ordinary cases that make up most of the day, then the hard ones:

- Hinglish, such as "Sunscreen accha hai but delivery bahut late"
- mixed opinions in one review
- sarcasm ("Great, the gift box arrived after the birthday")
- a possible allergic reaction, which must go to a human
- very short messages ("ok")
- two products in one review

For each one, write the correct answer beside it before you run anything. If you and Arjun disagree on the right tag, your categories are unclear, and no prompt will fix that. Settle the rule, then write it into the prompt.

## Decide what a pass looks like

A pass has to be something two people would judge the same way. For tagging, it's easy: product, issue type and sentiment all match your answer. For a drafted reply, write a short checklist: states the refund rule correctly, makes no medical claim, avoids "chemical-free", and hands reactions to a person.

Some failures matter more than others. A review tagged `mixed` when you wanted `negative` slightly skews the weekly report. A rash tagged as a smell or texture complaint means nobody calls the customer. Mark those cases as must-pass. A prompt that scores 27 out of 30 but misses one of them isn't ready.

## Run it and count

For review tags, code can do the comparing. This script runs a prompt over your test set and counts exact matches. You fill in `call_model` for whichever service you use.

```python
import json

def call_model(prompt):
    raise NotImplementedError("Send the prompt to your model, return its text")

def evaluate(prompt_template, tests):
    passed, failures = 0, []
    for test in tests:
        prompt = prompt_template.replace("{review}", test["review"])
        output = call_model(prompt)
        try:
            got = json.loads(output)
        except json.JSONDecodeError:
            got = output
        if got == test["expected"]:
            passed += 1
        else:
            failures.append((test["review"], got))
    print(f"{passed}/{len(tests)} passed")
    for review, got in failures:
        print("FAIL:", review, "->", got)

PROMPT_V1 = """Tag this review. Reply with JSON only: product, issue, sentiment.
product: kesar_face_oil, onion_hair_oil, sunscreen, gift_box, unknown
issue: damaged, delivery_delay, skin_reaction, smell_or_texture,
price, other, none
sentiment: positive, negative, mixed
Review: {review}"""

tests = [
    {"review": "Oil is nice but the bottle leaked, second time now",
     "expected": {"product": "unknown", "issue": "damaged",
                  "sentiment": "mixed"}},
]
evaluate(PROMPT_V1, tests)
```

A reply wrapped in code fences or extra chat counts as a failure here, which is fair if your real code expects bare JSON. The fields and values are the ones from lesson 7. The expected product is `unknown` because this review never says which oil it was. Writing answers down forces that decision. Exact matching suits tags with fixed values. It's useless for a drafted reply, where two good answers can share few words.

## Change one thing at a time

Suppose version 1 passes 22 of 30. Read all eight failures before editing. They usually cluster: four are mixed reviews tagged by their first half, say, and two are Hinglish.

Make one change aimed at one cluster, such as adding "If a review has praise and a complaint, use mixed and put the complaint in issue." Run all 30 again, including the ones that passed. A fix for one group often breaks another: that new line might turn a happy review with a tiny gripe into `mixed` when you'd call it positive. If you change three things at once, you can't tell which one helped and which one hurt.

Model output can vary between runs, so set the temperature low for tagging and rerun a close result a few times before trusting a one-point gain.

## Keep a failure log and version your prompts

Save each prompt as a numbered version with its score and the change you made. A text file or a sheet is enough. Beside it, log the failures.

| Input | Expected | Got | Likely cause | Change tried |
|---|---|---|---|---|
| "Bottle leaked but oil is nice" | damaged, mixed | none, positive | Followed the praise | v2: record the complaint |
| "Thoda itching hua face pe" | skin_reaction | other | Hinglish symptom | v3: added Hinglish example |

When a new kind of message fails in real use, add it to the test set. Rerun the set when your model provider changes the model too, since the same prompt can behave differently on a new one.

## Using a model to grade

Reply drafts can't be checked by exact match, and reading 30 of them after every edit gets tiring. You can ask a model to grade them against your checklist.

```text
Check this draft reply against each rule. For each, answer PASS or
FAIL and quote the words that decided it.
1. Refunds only within 7 days of delivery and only if unopened.
2. No medical claims.
3. Does not say "chemical-free".
4. A skin reaction is handed to a team member.

Customer message: ...
Draft reply: ...
```

Narrow yes-or-no rules work better than "rate this out of 10". The grader is still a model, so it can miss a claim, pass a fluent wrong answer or grade differently on a second run. Grade a dozen drafts yourself, compare, and rewrite the rules wherever you disagree. Keep reading a sample by hand, and read every must-pass case.

## Try this

Pick a sorting task, such as labelling messages from your class group as *deadline*, *question* or *chatter*. Collect ten real messages with names removed, including two awkward ones, and write your label beside each. Run your prompt in a chat model, count the matches, make one change and run all ten again. Write down whether any message that passed before now fails.

=== quick check
Q: A new line in your tagging prompt fixes three failed Hinglish reviews. What should you do before using it?
- Rerun those three reviews twice more to confirm the fix
* Rerun the whole test set to see if anything else broke
- Add three more Hinglish reviews and run only those
> A change aimed at one group of inputs can alter others. Only a full run shows whether reviews that passed before still pass.

Q: A prompt passes 29 of 30, but the one miss is a rash tagged as a texture complaint. Is it ready?
- Yes, since 29 of 30 is a high score for a tagging task
- Yes, if the weekly report still shows the right totals
* No, because a missed reaction means nobody contacts them
> Failures aren't equal. A reaction must reach a person, so it should be a must-pass case whatever the overall score.

Q: You want a model to grade reply drafts. Which instruction will give the most checkable result?
* Mark each rule PASS or FAIL and quote the deciding words
- Rate each draft from 1 to 10 for its overall helpfulness
- Say whether each draft sounds like a good support agent
> Narrow rules with quoted evidence can be checked against your own reading. A single overall score hides what went wrong.
