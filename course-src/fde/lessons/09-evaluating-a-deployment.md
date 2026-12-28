---
title: Evaluating an AI Deployment
slug: evaluating-an-ai-deployment
summary: How to test an AI assistant before go-live, using past tickets as a test set, named failure types, a small eval script and pass criteria agreed with the customer.
seo_title: LLM Evaluation: How to Test an AI Deployment
seo_desc: LLM evaluation for real deployments: build a test set from past tickets, score answers, track failure types and agree pass criteria before go-live.
keyword: llm evaluation
---
## Why "it looks good" isn't enough

**LLM evaluation** is measuring how often a model-based system does its job, on a fixed set of examples, using rules you wrote down beforehand. Without it, every conversation about quality is one person's memory against another's. Meera, the head of operations, recalls the one bad reply from Thursday, you recall the twenty good ones, and neither of you can say whether last night's prompt change made things better or worse.

A fixed test set answers that. Change the prompt, the model or the retrieval code, run the set again and compare. It takes a few days to build at Sahyadri, and it's usually the part of the project people most want to skip.

## Build the test set from real tickets

Ask for past support tickets about late or missing shipments, through the same approved access as your other data, with names and phone numbers removed. Real tickets contain what you'd never invent: two shipment numbers in one message, a Hindi and English mix, "bhai where is my material", a complaint about a damaged box hidden inside a status question.

Start with around 100. Don't pick only the common, easy ones. Include a fair share of the awkward cases: no shipment ID, an ID that doesn't exist, a shipment with no delay row, a dead GPS unit, an angry customer asking for compensation. For each case, write down the right behaviour, and have a support agent check it. They know that a damage complaint must go to a person even when the assistant could say something about it.

Save the data as it stood for each case too: the delay row, the TMS response, the GPS response. If your tests call live systems, the truck will have moved by tomorrow and yesterday's correct answer will be marked wrong.

Set aside about a third of the cases and don't look at them while you tune. If you fix the prompt until it passes every case you can see, the score tells you how well you fitted those cases and little about next month's tickets.

## Score answers and name the failures

A single percentage hides the thing you need to know. Ninety per cent is fine if the other ten are unnecessary handoffs, and alarming if they're replies about someone else's shipment. So give each failure a type.

| Failure type | What happened | How bad |
|---|---|---|
| Wrong shipment | Reply mentions a shipment nobody asked about | Severe, may leak another customer's data |
| Missed handoff | It answered when a person should have | Severe |
| Missing fact | The delay reason or time is absent | Moderate, the agent has to fix the draft |
| Needless handoff | It gave up on a question it could answer | Mild, costs time |

The script below checks these automatically. Each line of `cases.jsonl` is one case in JSON, for example `{"id": "T017", "question": "Why is SF-10482 late?", "handoff": false, "facts": ["breakdown", "Satara"]}`. You pass in `answer`, your assistant as a function from a question to a reply, wired to the saved data.

```python
import json
import re
from collections import Counter

def shipment_ids(text):
    return set(re.findall(r"SF-\d+", text.upper()))

def grade(case, reply):
    handed_off = reply.startswith("HANDOFF")
    if shipment_ids(reply) - shipment_ids(case["question"]):
        return "wrong_shipment"
    if case["handoff"]:
        return "pass" if handed_off else "missed_handoff"
    if handed_off:
        return "needless_handoff"
    missing = [f for f in case["facts"] if f.lower() not in reply.lower()]
    return "missing_fact" if missing else "pass"

def load_cases(path):
    with open(path, encoding="utf-8") as f:
        return [json.loads(line) for line in f if line.strip()]

def run(cases, answer):
    results = Counter()
    for case in cases:
        try:
            result = grade(case, answer(case["question"]))
        except Exception:
            result = "crash"
        results[result] += 1
        if result != "pass":
            print(case["id"], result)
    print(f"{results['pass']}/{len(cases)} passed", dict(results))
    return results
```

With the prototype from lesson 7, the call is `run(load_cases("cases.jsonl"), lambda q: answer(q, rows))`.

## What string matching misses

This grader is blunt. It passes a reply that names the breakdown and then adds "it will reach you by evening", a promise nobody made. It fails a correct reply that says "broke down" where you wrote "breakdown". So read the replies as well, especially after a big change.

You can also ask a second model to judge things that are hard to match, such as whether the reply promises anything the records don't support. Treat the judge as another system that needs testing: score thirty replies yourself, see how often it agrees with you, and keep using it only if the agreement is good. For anything code can check exactly, such as a shipment ID or a date, let code check it.

Run the set more than once. Model output varies between runs, so a case that passes once and fails twice is a failing case.

## Agree the bar before go-live

Have the pass criteria conversation before you know the score. Afterwards, the bar tends to move to wherever the number landed, or to "perfect" if someone is nervous about the launch.

Sit down with Meera and Farhan and agree something specific. For example: no wrong-shipment replies in the whole set, no missed handoffs on damage or compensation cases, and at least 85 out of 100 passing overall. The figures are theirs to choose. Your job is to show what each failure costs them, so the choice is informed. It helps to measure the team too: if their current replies often leave out the delay reason, say so, because the fair comparison is with how things work today.

Write the criteria into the definition of done from lesson 4, with the date and who agreed. A pass means you're ready for a careful rollout with a person checking every draft, which lesson 10 covers. It doesn't mean the assistant will never be wrong, and you should say that in the same meeting. After go-live, every bad reply an agent reports becomes a new case, so the set grows where the system is weakest.

## Try this

Write fifteen test cases for the prototype from lesson 7, using your own CSV. Make at least five of them cases where the right answer is a handoff. Run the script, then read all fifteen replies yourself and count how many of your verdicts differ from the grader's. Fix one failure type and run the whole set again to check you haven't broken something else.

=== quick check
Q: Two versions both pass 90 of 100 cases. A fails on needless handoffs, B on wrong-shipment replies. Which should ship?
- Either one, since their pass rates are identical
* A, because its failures cost much less
- B, because it attempts more of the questions
> The type of failure matters as much as the count. A needless handoff costs time, while a wrong-shipment reply can expose another customer's data.

Q: You tune the prompt until every case you've looked at passes. How do you check it works on new tickets?
- Run those same cases again with a stricter grader
- Ask the model to rate its own confidence in each
* Test it on cases you set aside and never tuned on
> Cases you tuned against can't tell you about unseen ones. A held-out set can.

Q: When should you agree the pass criteria with Sahyadri?
* Before running the evaluation that decides go-live
- After the first results, so the bar is realistic
- A month after launch, once there's live usage data
> A bar set after seeing the score tends to move to fit it. Agreeing first keeps the decision honest.
