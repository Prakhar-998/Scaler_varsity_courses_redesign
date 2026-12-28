---
title: LLM Evaluation Metrics: What to Count for Mitra
slug: llm-evaluation-metrics
summary: How to choose metrics that match real failures, using pass rates, code checks, precision and recall, latency and cost, and why word-overlap scores mislead.
seo_title: LLM Evaluation Metrics: How to Choose What to Measure
seo_desc: LLM evaluation metrics explained with examples: pass rate, code checks, exact match, precision and recall, BLEU and ROUGE limits, latency and cost.
keyword: llm evaluation metrics
---
## Start from the failure

A **metric** is a number you calculate the same way every time, so that two versions of Mitra can be compared. It's tempting to start with a list of metrics from the internet and compute whatever is easy. You'd end up with several decimals and no idea whether employees are being told the wrong number of leave days.

Work the other way. You already have failure categories from reading pilot conversations and a test set with a pass rule for each case. For each category, ask what you'd need to count to know it's getting better.

The plainest metric is **pass rate**: the share of cases that met their pass rule. If Mitra passes 62 of 80 cases, that's 77.5%. Always show it broken down by group too. A version that moves from 62 to 66 overall may have gained six ordinary cases and lost two of the silent-document ones, and Kavya would care a great deal about those two.

## Let code check what code can

Some rules need no judgement. A few lines of code, or a spreadsheet formula, can answer them for every case in seconds:

- Does the answer name a policy document as its source?
- Does that document belong to the asking employee's client?
- Is the answer under 120 words?
- When the case is marked "must go to HR", did Mitra use the handoff?
- Does a reply to a salary question contain a rupee figure, when the rule says it shouldn't quote one?

These checks are cheap and give the same result on every run. They're also narrow. An answer can cite the correct client's leave policy and still misread it, so a passing citation check only rules out one kind of mistake.

When the output is a label from a fixed list, use **exact match**. If Mitra first sorts each question into leave, reimbursement, PF, payslip or holiday, you compare its label with yours and count the matches. Exact match is useless for a written answer, where two correct replies may share only a few words.

## Precision and recall for the HR handoff

Mitra has to decide, for every question, whether to answer or hand it to HR. A single accuracy figure hides what you need to know here, because most questions don't need HR at all.

Say HR specialists label 60 pilot questions, and 15 of them should go to HR. A version of Mitra that never hands off would still be right on the other 45, which is 75% accuracy, while failing every case that matters. Now look at what Mitra did:

| | Should go to HR | Mitra can answer |
|---|---|---|
| Mitra handed to HR | 9 | 3 |
| Mitra answered itself | 6 | 42 |

**Precision** asks: of the questions Mitra handed over, how many needed it? It handed over 12, and 9 were right, so precision is 9/12 = 75%. **Recall** asks: of the questions that needed HR, how many did Mitra hand over? There were 15 and it caught 9, so recall is 60%.

The two pull against each other. Tell Mitra to hand off anything involving money and recall will rise, but HR will be flooded with simple payslip questions and precision will fall. Which error is worse is a product decision. A needless handoff costs an HR executive a few minutes. A confident wrong answer about a salary deduction can cost an employee money and PayNest a client. Kavya might reasonably accept precision of 70% to get recall above 90%, and you should ask her before you tune anything.

### Optional: compute it in Python

If you read code, this does the counting from two labels per question, the correct one and Mitra's.

```python
def precision_recall(pairs, positive="hr"):
    tp = sum(1 for want, got in pairs if want == positive and got == positive)
    fp = sum(1 for want, got in pairs if want != positive and got == positive)
    fn = sum(1 for want, got in pairs if want == positive and got != positive)
    precision = tp / (tp + fp) if tp + fp else 0.0
    recall = tp / (tp + fn) if tp + fn else 0.0
    return precision, recall

# (correct label, Mitra's label)
pairs = ([("hr", "hr")] * 9 + [("answer", "hr")] * 3 +
         [("hr", "answer")] * 6 + [("answer", "answer")] * 42)

p, r = precision_recall(pairs)
print(f"precision {p:.0%}, recall {r:.0%}")   # precision 75%, recall 60%
```

## Why word-overlap scores mislead

You'll meet two older metrics, BLEU and ROUGE. Both measure how many words and short phrases an answer shares with a reference answer. Take this reference: "You can carry forward up to 15 days of earned leave."

| Mitra's answer | Shared wording | Correct? |
|---|---|---|
| "You can carry forward up to 5 days of earned leave." | Almost all | No |
| "Unused earned leave rolls over, capped at 15 days." | Much less | Yes |

The wrong answer would score far higher than the right one. One changed digit barely affects the overlap and completely changes what the employee is told. For open-ended answers these scores correlate poorly with quality, so don't use them to decide whether Mitra is good enough.

## Speed and cost count too

A correct answer that arrives after 40 seconds may never be read. Record **latency**, the time from question to answer, for every test run. Report the typical value (the median) and also the slow end, such as the time within which 95 of 100 answers arrive. An average can look fine while some employees wait very long.

Record cost per answer the same way, using your provider's usage figures. A change that raises pass rate by one case and triples the cost is worth a conversation before it ships.

## One measure per failure

Put the choices on one page, with a target Kavya has agreed to for each.

| Failure category | Measure | Who or what checks |
|---|---|---|
| Wrong client's policy | Share of answers citing only the asker's client | Code, then a judge for content |
| Outdated information | Pass rate on recently changed cases | HR reviewer or judge |
| Invented rule when the document is silent | Pass rate on silent cases | HR reviewer or judge |
| Should have handed to HR | Recall and precision | Code on labelled cases |
| Poor Hindi/Hinglish answer | Pass rate on Hindi and Hinglish cases | Reviewer who reads Hindi |

The "other" group gets no metric of its own. Keep reading it, and split off a new category when the same problem appears several times. Resist merging everything into one quality score: a weighted total can stay flat while one serious failure doubles. Lessons 6 and 7 cover the reviewers and judges in the last column.

## Try this

Ask a chat model to act as an HR assistant with these instructions: answer general policy questions, and reply only "HANDOFF" for anything about a specific person's pay. Write 20 questions, eight of which should be handed off, and record your label and the model's in two spreadsheet columns. Count the four boxes of the table above, then work out precision and recall. Change one instruction and run all 20 again.

=== quick check
Q: A fraud checker flags 20 claims, and 15 are truly bad. There were 30 bad claims in all. What are precision and recall?
* Precision is 75% and recall is 50%
- Precision is 50% and recall is 75%
- Precision is 75% and recall is 67%
> Precision is 15 of the 20 flagged. Recall is 15 of the 30 that should have been flagged.

Q: Mitra's answers score high on ROUGE against reference answers. What can you safely conclude?
- The leave rules and numbers in them are correct
* Their wording overlaps a lot with the references
- Employees will find them helpful and easy to read
> Overlap scores compare words. An answer with one wrong number can share almost every word with the right one.

Q: Which check is best done by code?
- Whether the reply sounds polite to an upset employee
- Whether the policy summary is easy to understand
* Whether the cited document belongs to the client
> Ownership of a document is a fact a program can look up. The other two need judgement about language.
