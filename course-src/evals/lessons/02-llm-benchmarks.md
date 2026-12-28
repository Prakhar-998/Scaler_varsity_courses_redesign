---
title: LLM Benchmarks: What Leaderboards Can and Can't Tell You
slug: llm-benchmarks
summary: What public benchmarks and leaderboards measure, why their scores can mislead, and how to use them to shortlist models before testing on your own questions.
seo_title: LLM Benchmarks: What They Measure and What They Miss
seo_desc: LLM benchmarks explained: what leaderboards measure, how contamination and saturation distort scores, and why you still need your own evals.
keyword: llm benchmarks
---
## The leaderboard argument

Rohan sends Kavya a screenshot. The model Mitra runs on sits near the top of a public leaderboard. "It's one of the best models there is," he writes. "Do we need all this testing?"

It's a fair question, and you'll hear it on most AI projects. To answer it, you need to know what the number in the screenshot was measured on.

## What a benchmark is

An **LLM benchmark** is a public set of tasks with a fixed way of scoring them, so different models can be compared on the same work. A leaderboard is a table that ranks models by those scores.

Some benchmarks check answers against a key. MMLU asks multiple-choice questions across many academic and professional subjects, and the score is the share answered correctly. HumanEval gives the model small Python programming problems and runs tests on the code it writes. SWE-bench is bigger: the model gets a real issue from an open-source code project and has to change the code so that the project's tests pass.

LMArena, formerly Chatbot Arena, works differently. A visitor types a question, gets answers from two models whose names are hidden, and votes for the better one. The ranking is built from a very large number of such votes. It tells you which answers people preferred on the questions they chose to ask.

Each of these measures something real. None of them includes a question about whether an employee at a particular PayNest client can carry forward casual leave.

## Why scores can mislead

The first problem is **contamination**. Models learn from huge amounts of text, much of it from the public web. A public benchmark's questions and answers are on the web too, so they can end up in the training data. A model may then score well partly because it has seen the paper before, the way a student does with a leaked exam. From outside, it's hard to know how much this has happened.

The second is **saturation**. When the top models all score close to the maximum on a benchmark, it stops separating them. A gap of a fraction of a point between two models at the top says very little about which one will do better on your work.

A third limit applies to voting. Someone comparing two answers can judge clarity and tone at a glance, but often can't check the facts. A long, confident, well-formatted answer can win a vote and still be wrong about the thing you care about.

## Why a top model can still fail Mitra

A benchmark tests a model on its own. Your users talk to a system. Mitra is a model plus a search step over policy documents, plus instructions written by Rohan, plus each client's own documents, which vary a lot in quality.

Suppose the search step returns a passage from the wrong client's leave policy. The strongest model on any leaderboard will read that passage and write a fine answer from it, and the answer will be wrong. Or a client has both last year's holiday list and this year's in its folder, and the search picks the old one. No score on a maths or coding test says anything about that.

The users differ too. An employee asks, "Meri reimbursement kab aayegi, bill last month diya tha" (when will my reimbursement come, I gave the bill last month). The message is short, mixes Hindi and English, and leaves out which kind of claim it was. A general benchmark may include little or nothing like it.

## Using benchmarks sensibly

Benchmarks are good for one job: making a shortlist. If you're picking a model, they help you drop the ones that are clearly weak at the kind of work you need. Look for a benchmark close to your task. Coding scores matter for a coding assistant and much less for an HR helper.

After that, weigh the things a leaderboard may not show: price per answer, speed, how well the model handles the languages your users write in, and whether the company's data rules allow it. Then test the two or three survivors on your own questions.

Here's how that could look for Mitra. You collect 40 real pilot questions, write the correct answer for each, and run them through three candidate models with the same instructions and the same documents. Model A ranks highest of the three on a public leaderboard.

| Question type | Questions | Model A | Model B | Model C |
|---|---|---|---|---|
| English policy questions | 25 | 20 | 20 | 19 |
| Hindi or Hinglish questions | 10 | 4 | 8 | 7 |
| Document doesn't say | 5 | 3 | 3 | 3 |
| Total passed | 40 | 27 | 31 | 29 |

On these questions, B does better than A, and almost all of the difference is in Hindi and Hinglish. The "Document doesn't say" row is also worth a look: every model failed 2 of the 5 cases where the document is silent, so switching models probably won't fix that.

Treat a small test like this with care. A gap of 2 questions between B and C could flip on another run or another 40 questions. The gap of 4 questions between A and B in Hinglish, out of only 10, is a strong hint that you should add more Hinglish cases and check again before deciding.

## Why you need your own evals

Your own eval uses your questions, your documents, your prompt and your definition of a correct answer. Its questions aren't published, so they're unlikely to have leaked into anyone's training data. It tests the whole system, so it can catch a search problem or a bad instruction that no model ranking would show.

It also keeps working after you've chosen. You'll rerun it when Rohan edits the prompt, when a client uploads new policies and when the model provider releases a new version. A leaderboard can tell you the new version scores higher in general. Only your own run shows whether it still hands salary disputes to HR.

So the reply to Rohan is short. The screenshot is a good reason to keep the model on the shortlist. Whether Mitra is ready for 400 companies is a separate question, and it has to be answered with Mitra's own conversations.

The price of your own eval is time. Somebody has to collect the questions, write the correct answers and keep them current as policies change. Start small, with a few dozen, and grow it as you find failures.

## Try this

Choose a task you actually do, such as turning rough class notes into a summary or drafting a reply to a customer. Write 8 real inputs for it, including 2 awkward ones, and decide what a pass needs before you start. Run all 8 in two different chat models and mark each reply pass or fail in a spreadsheet. Then look up how the two rank on a public leaderboard and see whether your counts agree.

=== quick check
Q: Two models differ by 0.3 points on a benchmark where both score above 95 out of 100. What should you conclude for your product?
- The higher one is the better model for any task you give it
* The benchmark can barely separate them, so test on your own
- Both are ready to ship, since each scores above 95 percent
> Near the maximum, a benchmark is saturated and tiny gaps mean little. Your own questions can show differences that matter to your users.

Q: A model tops a coding benchmark. Your team wants it for a bank's Hinglish help chat. What is the best next step?
- Adopt it, because coding skill shows strong general ability
- Reject it, because coding models are poor at chat in general
* Try it on real chat messages beside one or two other models
> A coding score says little about Hinglish support chat. Testing shortlisted models on your own messages answers the question you have.

Q: Why can contamination make a benchmark score too high?
* The model may have met the test questions in training
- The model may be scored by people who prefer long answers
- The model may run the test questions more than one time
> If questions and answers leak into training data, a model can partly recall them. The score then overstates how it handles new questions.
