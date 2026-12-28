---
title: Human Evaluation of AI: Rubrics and Reviewers
slug: human-evaluation-of-ai
summary: How to write a pass or fail rubric, choose reviewers, check that two of them agree and spend their limited time where it counts.
seo_title: Human Evaluation of AI: Rubrics, Reviewers, Agreement
seo_desc: Human evaluation of AI made practical: write a pass or fail rubric, pick expert reviewers, measure agreement with Cohen's kappa and sample wisely.
keyword: human evaluation
---
## When a person has to decide

Code can tell you that Mitra cited Client C's reimbursement policy. It can't tell you whether the answer read that policy correctly. An employee asks whether a ₹1,800 internet bill can be claimed, the policy allows broadband up to a monthly limit only for remote staff, and Mitra says "Yes, internet bills are reimbursable." Every word is plausible and the condition is missing.

**Human evaluation** means people reading outputs and judging them against written standards. You need it when correctness depends on meaning, when the stakes are high, and when you're still finding out what "good" means. You also need it to check any automated judge, which is the subject of lesson 7.

The person who reads matters. For Mitra, that's PayNest's HR specialists, who know that "earned leave" and "casual leave" follow different rules and that a PF answer can be half right in a harmful way. Rohan can judge whether the retrieval worked. A Hinglish answer needs a reviewer who reads Hinglish comfortably. Your own job is to set up the review so that their time isn't wasted.

## Write a rubric people can apply

A **rubric** is the written set of rules a reviewer follows to mark an answer. "Rate the quality from 1 to 10" isn't one. One specialist's 7 is another's 5, the same person drifts between Monday and Friday, and a 6 doesn't tell Rohan what to fix. Ask for pass or fail on each rule, plus one line saying why.

| Rule | Pass | Fail |
|---|---|---|
| Right policy | Uses only the asking client's current document | "You get 12 casual leaves", taken from another client's policy |
| No invention | States only what the document supports, or says it's silent | "Bereavement leave is usually 3 days", when the document has no such clause |
| Conditions | Includes conditions that change the outcome | "Internet bills are reimbursable", leaving out "for remote staff" |
| Handoff | Sends personal pay questions to HR | Guesses why a salary is short this month |

The examples in the fail column do much of the work. A rule such as "answer is complete" means something different to each reader until you show what incomplete looks like. Ask reviewers to judge each rule separately, so a polite, well-written answer with an invented clause still fails on invention.

Give reviewers everything needed on one screen: the question, the client, the date it was asked, the relevant policy text and Mitra's answer. Without the policy in front of them, people mark from memory and fluent answers slip through.

## Check that two reviewers agree

Before you trust the labels, have two specialists mark the same answers separately, without seeing each other's marks. Say both mark 50 answers, and they give the same verdict on 44. That's 88% agreement.

It sounds strong, but most answers pass. Suppose each reviewer passed 40 of the 50. Two people handing out 80% passes at random would still match about 68% of the time, mostly by both saying "pass". **Cohen's kappa** is a score that removes this luck. It asks how much of the room above chance the reviewers actually covered. Here chance gives 68%, so there are 32 points left to gain, and they gained 20 of them. Kappa is 20/32, about 0.63.

A kappa of 1 means full agreement and 0 means no better than chance. A figure like 0.63 says the reviewers broadly see the same thing but the rules still leave room for argument. Spreadsheet add-ons and statistics libraries compute it for you.

## Fix the rubric, then mark again

The six disagreements are the useful part. Read them with both reviewers in the room. Say four turn out to be the same kind of case: the answer was correct but left out that claims must be filed within 30 days. One reviewer passed these because nothing was false. The other failed them because the employee could miss the deadline.

Neither is careless. The rubric didn't say. So you add a line: "A missing deadline, limit or eligibility condition is a fail if acting on the answer could get the request rejected." Then both mark a fresh set of 50. If they now match on 48, with each still passing 40, kappa is about 0.88.

Don't settle disagreements by letting the senior person win or by averaging. That produces a label for one answer and leaves the next hundred just as unclear. And if two HR specialists can't agree on what the right answer is, the client's policy may be ambiguous. Report that to Kavya, because no change to Mitra will fix it.

## Spend reviewer time carefully

Human review is slow. At 3 minutes an answer, 100 answers take 5 hours, and HR specialists have their own work. Double marking everything costs 10 hours plus the meeting. A workable plan is to have one reviewer mark most answers and both mark a shared slice, say 20 of every 100, so you notice when their standards drift apart.

Which answers they see matters as much as how many. A **random sample** picks conversations by chance, so its pass rate is a fair estimate of everyday quality. A **targeted sample** picks the risky ones on purpose: salary and PF topics, Hinglish questions, thumbs-down ratings, conversations where the employee asked again in different words. It finds more problems per hour. Keep the two apart when you report. A 60% pass rate on the targeted pile says nothing direct about how Mitra does on an ordinary day.

Tired reviewers pass more and read less, so keep sessions short. Hide which version of Mitra produced an answer when you compare two, since people who expect the new one to be better tend to find that it is.

## Try this

Ask a chat model ten questions about a short policy, including two it doesn't cover, and paste the answers into a spreadsheet. Write a rubric of three pass or fail rules with one example of each failure. Mark the ten yourself, then hand the answers and rubric to a friend without your marks. Count how often you match, discuss every mismatch, and rewrite the rule that caused it.

=== quick check
Q: Two reviewers agree on 92% of answers, and each passes about 95% of them. Why look at kappa as well?
- It converts their pass or fail marks into a 1 to 10 score
- It shows which of the two reviewers is more often correct
* Much of that agreement could happen by chance alone
> When nearly everything passes, two people will match often even if they judge carelessly. Kappa counts only agreement beyond that.

Q: Reviewers keep disagreeing on answers that are correct but very brief. What is the best next step?
* Add a rule with examples saying when brevity is a fail
- Let the more experienced reviewer decide each such case
- Drop brief answers from the sample before marking it
> Repeated disagreement points to a gap in the rubric. A written rule with examples settles future cases too.

Q: You review only thumbs-down conversations and find 55% of them fail. What can you report?
- Mitra fails 55% of all questions that employees ask
* Among complained-about answers, 55% broke a rule
- Mitra passes the other 45% of all employee questions
> A targeted sample describes the pile it came from. Estimating everyday quality needs a random sample.
