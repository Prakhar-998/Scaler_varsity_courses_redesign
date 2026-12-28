---
title: What Are AI Evals?
slug: what-are-ai-evals
summary: What an eval is, why AI products need different testing from ordinary software, and the three ways to judge an answer, using an HR assistant called Mitra.
seo_title: AI Evals: What They Are and Why AI Needs Them
seo_desc: AI evals explained for everyone: why AI needs different testing, how vibe checks mislead, and how code checks, human review and LLM judges work.
keyword: ai evals
---
## Meet PayNest and Mitra

All ten lessons in this course follow one product. **PayNest** is a fictional HR and payroll software company in Pune with about 400 client companies. It has built **Mitra**, an AI assistant inside its app. Employees ask it HR questions: how much leave they can carry forward, what they can claim as reimbursement, when the holidays are, what a line on their payslip means.

Mitra answers from each client's own policy documents. When a question arrives, it first searches those documents for relevant passages, then writes an answer using what it found. This method is called retrieval-augmented generation, or RAG.

PayNest has piloted Mitra with 6 client companies. Kavya Iyer, the product manager, has to decide whether to roll it out to everyone. Rohan Mehta, the engineer who built it, says it works well. Kavya asks you to find out how good Mitra really is.

## An answer that looks fine

You open Mitra as a test employee at one of the pilot clients and type: "How many casual leaves can I carry forward to next year?"

Mitra replies: "You can carry forward up to 5 unused casual leaves to the next calendar year. Any balance above 5 will lapse on 31 December."

It's clear, polite and specific. It's also wrong. This client's policy says casual leave can't be carried forward at all. The limit of 5 belongs to a different client's document. An employee who believes the answer might skip leave in December and lose it.

Nothing on the screen warns you. You only know it's wrong because you opened the policy and checked.

## What an eval is

An **eval** (short for evaluation) is a repeatable test of an AI system's output. It has three parts: a set of inputs, a rule for what counts as good, and a record of how the outputs did.

A small one for Mitra could be 20 leave questions from the pilot, the correct policy line written beside each, and a pass or fail mark for every answer. If 14 pass and 6 fail, you have something to show Kavya. You can read the 6 to see what went wrong, and after Rohan makes a change you can run the same 20 again and compare.

## Why AI needs different testing

Ordinary software is mostly predictable. PayNest's payroll code takes a salary and a set of rules and returns a PF deduction. A tester knows the exact expected number. If it matches today, it will match tomorrow unless someone changes the code or the data.

Mitra behaves differently in three ways. First, its answers are open-ended. "No, casual leave lapses in December" and "Unused casual leave can't be carried forward" are both right, so comparing text character by character is no use.

Second, the same question can produce different answers on different runs, because the model picks words with some randomness. A question that passed once may fail on the next try.

Third, its failures look like its successes. When payroll code breaks, you often see an error or an absurd number. When Mitra breaks, you get a fluent sentence with a believable figure in it, like the 5 casual leaves above.

## Vibe checks and evals

A **vibe check** is trying a few questions and judging by feel. It's how most people first test a chatbot, and it's fine for a first look. It shows you whether the thing runs and roughly how it talks.

It can't support a rollout decision. People tend to type easy, clear questions in good English, while an employee on a phone types "bhai meri CL carry hogi kya?" (will my casual leave carry over?). Each tester remembers different answers. After Rohan edits the prompt, nobody can say whether Mitra got better, because nobody wrote down what it said before.

An eval fixes the inputs and the standard, so two people looking at the same run should reach roughly the same count.

## Three ways to judge an answer

Each way of deciding pass or fail suits a different kind of question.

| Method | Who judges | Good for | Weakness |
|---|---|---|---|
| Code check | A short program | Things with a fixed rule: the answer names a source document, stays under 120 words | Can't tell whether a sentence is true |
| Human review | A person, ideally one who knows the subject | Deciding what's correct, spotting new kinds of failure | Slow and costly |
| LLM judge | A second AI model given written criteria | Grading many open-ended answers | Can be wrong, so it must be checked against people |

You'll use all three. PayNest's HR specialists know the policies best, but they can't read every conversation from 400 companies. Code and judges cover volume, while people settle what "correct" means and keep checking the automated graders.

## Before release and after

An **offline eval** runs before users see a change. You feed a fixed set of questions to Mitra, score the answers and decide whether to ship. It's safe, but it only covers the cases you thought to include.

An **online eval** looks at real conversations once the product is in use: a sample of chats reviewed each week, thumbs-down clicks, questions that end up with HR anyway. It shows what people do with Mitra, including things nobody predicted. The cost is that a failure has already reached someone by the time you see it.

A team needs both. Failures found online become new questions in the offline set, so the same mistake gets caught next time.

## What this course covers

The first module explains why AI needs evals. After this lesson you'll see what public model benchmarks can and can't tell you, then read 100 pilot conversations to find out how Mitra actually fails.

In the second module you'll build a test set, choose metrics, run human reviews and set up an LLM judge. The third covers RAG, AI agents (a later version of Mitra that applies for leave) and monitoring after launch. You don't need to code. Two lessons include a short optional Python snippet.

## Try this

Pick a short document you know well, such as your college attendance rules or a shop's return policy. Paste it into a chat model and ask it to answer only from that text. Write 10 questions, including 2 that the document doesn't answer. In a spreadsheet, record each question, the reply, pass or fail and a one-line reason. Then ask the same 10 again in a new chat and note any answer that changed its meaning.

=== quick check
Q: A food app's team tries five questions on its new help bot, likes the replies and wants to launch. What is missing?
- A larger model, since five good replies may have been luck
* A fixed set of questions with a written standard for passing
- A code check on the length and tone of every single reply
> Five replies judged by feel can't be repeated or compared. A fixed set and a written standard give a count that can be checked after each change.

Q: A bot passed a refund question on Monday and failed it on Tuesday, with no changes made. What is the likely reason?
- The test question was badly written and should be removed
- The bot learned a wrong rule from the Monday conversation
* The model's output varies from one run to another
> The same input can give different output because the model picks words with some randomness. Running important cases several times shows how often they fail.

Q: Which check is best left to a short program?
* Whether each answer names the document it used
- Whether each answer reads the policy correctly
- Whether each answer sounds kind to the employee
> Code handles fixed rules such as the presence of a source name. Correctness and tone need judgement from a person or a checked LLM judge.
