---
title: LLM as a Judge: Using a Model to Grade Answers
slug: llm-as-a-judge
summary: How to write a judge prompt for one failure, test the judge against human labels, watch for its biases and re-check it whenever something changes.
seo_title: LLM as a Judge: How to Build One and Check It
seo_desc: LLM as a judge explained: write a pass or fail judge prompt, test it against 100 human labels, handle known biases and know when to re-check it.
keyword: llm as a judge
---
## One judge, one question

Rohan now changes Mitra two or three times a week. PayNest's HR specialists can't re-read every test answer after each change. An **LLM as a judge** is a model that reads an answer and grades it against instructions you write. It can get through hundreds of answers while a person gets coffee. It can also be wrong in a confident, well-argued way, so it has to earn its place.

Give each judge one narrow job. "Is this a good answer?" mixes accuracy, tone, length and handoff into one vague verdict. Start with the failure where code falls short: the answer must use only the asking client's policy. A code check can confirm which document was cited. It can't tell whether the 18 days in the answer came from that document or from somewhere else.

```text
You are checking one answer from an HR assistant.

POLICY (this client's current document):
{policy}

QUESTION: {question}
ANSWER: {answer}

Rule: every rule, number, date and condition in the answer must be
supported by the POLICY above. If the policy does not cover the
question, the answer passes only if it says so and states no rule.
Ignore tone, length and grammar.

First write one or two sentences of reasoning, naming any claim the
policy does not support. Then on the last line write only PASS or FAIL.
```

Asking for the reason before the verdict makes the judge look at the claims first, and it leaves you something to read when you disagree. The verdict is binary for the same reason your human rubric was.

One detail decides whether this works. The `{policy}` slot must be filled from the asking employee's client, looked up by client ID. If you paste in whatever Mitra's search retrieved, and the search fetched Client A's document for a Client B employee, the judge will compare the answer with the wrong policy and pass it.

## Test the judge before you trust it

A judge is another model output, so evaluate it. Take 100 answers that your HR specialists have already marked on this rule, using the rubric from lesson 6. Run the judge on the same 100 and lay the two sets of verdicts side by side. Say the humans failed 20 and passed 80.

| | Judge says FAIL | Judge says PASS |
|---|---|---|
| Humans said FAIL (20) | 15 | 5 |
| Humans said PASS (80) | 8 | 72 |

They agree on 15 + 72 = 87 answers. Don't stop at that figure. A judge that passed everything would agree on 80 and catch nothing. Ask two separate questions. How many real failures did it miss? Five of 20, or a quarter. How many good answers did it flag? Eight of 80, or 10%.

The misses are the dangerous part, because a missed failure reaches employees. False alarms cost reviewer time and, if there are many, Rohan stops believing the reports. Read all 13 disagreements. Maybe the judge passed answers that added "usually" before an invented rule, or failed answers that turned "18 days a year" into "1.5 days a month". Each pattern suggests a line to add to the prompt. Sometimes the human label is the one that's wrong, and you fix that instead.

Once you've edited the prompt to fit these 100, they're no longer a fair exam. Check the revised judge on another batch of human labels it wasn't tuned on. Decide with Kavya beforehand what's good enough, for instance no more than 1 in 10 real failures missed.

### Optional: compare verdicts in Python

`call_model` is for you to fill in, and `JUDGE_PROMPT` is the text above. Each case is a dictionary holding `policy`, `question`, `answer` and the `human` verdict in lower case.

```python
from collections import Counter

def call_model(prompt):
    raise NotImplementedError("Send the prompt to your model, return its text")

def judge(case):
    reply = call_model(JUDGE_PROMPT.format(**case))
    last = reply.strip().split("\n")[-1].strip(" .*").upper()
    return {"PASS": "pass", "FAIL": "fail"}.get(last, "unclear")

def compare(cases):
    counts = Counter((c["human"], judge(c)) for c in cases)
    agree = counts["pass", "pass"] + counts["fail", "fail"]
    print(f"agreement: {agree}/{len(cases)}")
    for human, verdict, label in [("fail", "pass", "failures missed"),
                                  ("pass", "fail", "good answers flagged")]:
        total = sum(n for (h, _), n in counts.items() if h == human)
        print(f"{label}: {counts[human, verdict]}/{total}")
    print("unclear:", sum(n for (_, v), n in counts.items() if v == "unclear"))
```

On the verdicts in the table it prints `agreement: 87/100`, `failures missed: 5/20`, `good answers flagged: 8/80` and `unclear: 0`. Unclear replies count as disagreement, so read them.

## Known biases

Judges lean in predictable directions. **Verbosity bias** favours longer answers, so a padded reply with one invented clause may get through. Telling the judge to ignore length helps, and you can test it: compare its miss rate on short and long answers.

**Position bias** appears when a judge compares two answers and favours whichever came first, or second. If you ask which of two Mitra versions answered better, run each pair twice with the order swapped, and count a win only when both runs pick the same answer. **Self-preference** is a tendency to favour text that sounds like the judge's own writing. If Mitra and the judge run on the same model, consider trying a different one, and let the human labels decide which judge is better.

## Keep judges separate and re-check them

Outdated information and poor Hindi or Hinglish answers need different evidence and different instructions from the judge above. Write a separate judge for each one you need, and test each against its own human labels. A judge that's reliable on policy support has shown nothing about Hindi. Where a code check will do, such as whether the handoff was used on a labelled case, skip the judge.

A check against human labels goes out of date. Re-run the comparison when you edit the judge prompt, when your provider updates the judge's model, when Mitra's model or prompt changes enough that answers look different, and when a new client brings policies laid out in a new way. Even with nothing changed, verdicts can vary between runs, so run a sample twice now and then. Keep HR reading a small set every week. That sample tells you whether the judge still agrees with people, and it turns up failures you haven't written a judge for.

## Try this

Ask a chat model 20 questions about a one-page policy, including several it doesn't cover. Mark each answer pass or fail yourself in a spreadsheet, then start a new chat, paste the judge prompt and grade them one at a time. Fill in the four boxes of the table. Read each disagreement, change one line of the prompt, and note which verdicts move.

=== quick check
Q: A judge agrees with humans on 90 of 100 answers. Humans failed 10, and the judge passed all 100. Is it usable?
- Yes, since agreement of 90% is high enough to rely on
* No, because it missed every one of the real failures
- Yes, if its written reasons read as clear and sensible
> With few failures, passing everything gives high agreement. You have to check how many real failures the judge catches.

Q: A judge picks the first of two answers far more often, whichever version is first. What should you do?
* Run each pair in both orders and compare the picks
- Always put the newer version in the second position
- Ask it for a longer reason before it names a winner
> This is position bias. Swapping the order shows whether a preference follows the answer or the slot it sits in.

Q: Your provider updates the model behind your judge. What should happen next?
- Nothing, provided the judge prompt is left unchanged
- Re-run Mitra's tests and accept the new verdicts
* Compare it with human labels again before use
> The same prompt can behave differently on a new model. Only a fresh comparison shows whether the judge still matches people.
