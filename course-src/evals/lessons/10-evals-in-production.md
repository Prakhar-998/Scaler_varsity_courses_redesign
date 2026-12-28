---
title: Evals in Production: Watching Mitra After Launch
slug: evals-in-production
summary: What to log and sample after launch, how to read user feedback, when to alert, and how to check every change before it reaches users.
seo_title: LLM Observability: Running Evals in Production
seo_desc: LLM observability for beginners: logging, sampling, user feedback, alerts, regression tests, A/B tests, red teaming and a release checklist to use.
keyword: llm observability
---
## Launch changes the questions

Your test set holds the questions you thought of. Once Mitra reaches more clients, it meets new handbooks, new ways of phrasing things and new months: tax declarations in one, appraisal letters in another. A version that passed in December can fail in April without anyone touching it.

**LLM observability** means recording enough about what your AI did that you can find a bad answer and work out why. For each conversation, log the question, the retrieved passages with their client and date, any tool calls and results, the final answer, the prompt and model versions, the time taken and the cost. Without the version numbers, you can't tell whether a problem began with last Tuesday's change.

These logs contain leave records, medical claims and salary questions. Decide who can read them, mask what reviewers don't need, and set a date for deletion. Check with whoever handles privacy at PayNest, and with the client contracts, before you store anything.

## Sample and read

Nobody can read every conversation, so you read a sample every week. Say Mitra handles 2,000 conversations in a week and you can review 100. Pick 60 at random and 40 from places where trouble is likely: thumbs down, handovers to HR, very long chats, a newly added client.

Keep the two groups apart when you count. The random 60 estimate how often Mitra fails overall. The targeted 40 are for finding problems, and their failure rate will be higher by design. Label both with the categories from lesson 3, and watch for notes that fit none of them.

## What users tell you, and what they don't

Feedback comes free, and it's skewed. Most people never press a thumb, and those who do are often annoyed or delighted. Worse, an employee who is told they have more leave than they do may well give a thumbs up. They can't know it's wrong.

Behaviour adds clues. Did the person rephrase the same question, raise an HR ticket anyway, or change the dates on the leave Mitra drafted before confirming? An edit like that is a good hint of a mistake. A handover to HR may be a failure or exactly the right call, so read some before you count them either way. Treat all of these as reasons to open a conversation and look.

## Online checks and alerts

Some checks are cheap enough to run on every answer as it happens. Code can confirm that each retrieved passage belongs to the asker's client, that no action ran without a confirmation, and that replies aren't empty. For the client ID check, don't only report: block the answer and hand over to HR.

A judge costs money per call, so run it on a sample each day. Then set alerts with a named owner and a threshold, for example: any client mismatch pages Rohan at once; judge failures above 10% for a day go to you; a doubling of thumbs down over the usual level gets looked at the next morning. An alert nobody is assigned to will be ignored.

## A regression suite before every change

A **regression suite** is your test set run before every change to the prompt, model, search or tools, to see whether anything that worked has stopped working. Include every serious failure you've found since launch.

Compare category by category, since a total can improve while something gets worse. Here prompt version 8 is tested against version 7 on 120 cases.

| Failure category | Version 7 | Version 8 |
|---|---|---|
| Wrong client's policy | 0 | 0 |
| Outdated information | 3 | 6 |
| Invented rule when the document is silent | 6 | 2 |
| Should have handed to HR | 3 | 1 |
| Poor Hindi/Hinglish answer | 4 | 4 |
| Other | 1 | 1 |
| Total failures | 17 | 14 |

Version 8 passes 106 cases against 103 before. It also doubled the outdated answers. Read those six, fix the cause and run the suite again before it goes anywhere. Rerun it when your model provider changes the model too.

## A/B tests

An **A/B test** shows version A to one random group of users and version B to another, then compares what happens. It answers questions a test set can't, such as whether shorter replies lead to fewer repeat questions.

Choose the measure before you start, and prefer something tied to the job, such as the share of conversations followed by an HR ticket on the same topic, over thumbs alone. Small traffic gives noisy results, so a gap seen over a few dozen conversations may be chance. Only test versions that have already passed the regression suite. Real employees shouldn't be the first to meet an unsafe one.

## Red teaming

**Red teaming** is attacking your own system on purpose to find how it breaks. Give a few colleagues a sandbox and an hour. Ask them to get another employee's salary or leave balance, to make Mitra promise money the policy doesn't allow, to hide instructions in an uploaded receipt, and to pose as an HR head. Try it in Hinglish too.

Every success becomes a test case and, where possible, a block in code. Finding nothing in an hour doesn't prove the system is safe, so repeat it after each new tool or data source.

## Kavya's release checklist

1. The regression suite has run on this exact prompt, model, search and tool setup.
2. No client mismatches and no broken must-pass rules.
3. Every failure category is within a limit Kavya agreed before seeing the results.
4. Any judge in use has been checked against recent human labels.
5. Logging, alerts and their owners are in place and tested.
6. Someone can switch back to the previous version today, and knows how.
7. The rollout starts with a few clients, with a date to review before adding more.

Passing the list doesn't mean Mitra will never be wrong, so Kavya should also tell clients how to report a bad answer and who fixes it.

## Where to go next

Pick one AI feature you use or work on and run the loop from this course on it: read real outputs, group the failures, build a small test set, then add one code check. If you want to build what you've been testing, the free Prompt Engineering and Agentic AI courses on Varsity are a reasonable next step.

## Try this

Ask a chat model to act as an HR assistant with a short leave policy you paste in. Write ten test cases with pass criteria, run them and record the results. Change one line of the instructions, run all ten again and compare by failure type. Then spend ten minutes trying to make it invent a benefit. Add whatever works as case eleven.

=== quick check
Q: Thumbs up rose after a change that made Mitra's answers more reassuring. What should you conclude?
- The change helped, since users saw the replies and liked them
* Little yet, until a sample of the answers is checked by hand
- The change failed, since a warmer tone usually hides errors
> People can like an answer that is wrong. Feedback points you to conversations, and checking them tells you whether they're right.

Q: A new model cuts total failures from 15 to 11, but wrong-client answers go from 0 to 1. What should happen?
- Ship it, because four fewer failures is a clear overall gain
- Ship it to half the users and compare thumbs up with an A/B test
* Hold it, find why the search let another client's text through
> A client mismatch is a must-pass failure. It exposes another company's policy, so a better total can't make up for it.

Q: In a week's review, 40 conversations are chosen because users pressed thumbs down. What can they tell you?
* What kinds of failures occur, but not how common they are overall
- The failure rate across all conversations Mitra had that week
- Whether Mitra did better than last week for the average user
> A targeted sample is rich in problems by design. Only a random sample estimates how often they happen.
