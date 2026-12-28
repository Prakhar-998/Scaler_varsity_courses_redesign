---
title: RAG Evaluation: Did It Find the Right Text and Use It?
slug: rag-evaluation
summary: How to test retrieval and generation separately, measure recall at k and faithfulness, and trace Mitra's wrong-policy answers to their source.
seo_title: RAG Evaluation: Test Retrieval and Answers Separately
seo_desc: RAG evaluation in plain English: check retrieval with recall at k, check answers for faithfulness and relevance, and find which step caused a failure.
keyword: rag evaluation
---
## Two places to go wrong

Go back to the question from lesson 1: "How many casual leaves can I carry forward to next year?" Mitra replied that up to 5 could be carried forward. That employee's company doesn't allow casual leave to be carried forward at all.

A pass/fail label tells you this answer is bad. It doesn't tell Rohan what to fix. Mitra uses retrieval-augmented generation (RAG), so every question goes through two steps. First, a search step picks a few passages from policy documents. Then the model writes an answer from those passages. The search might have fetched the wrong text, or it fetched the right text and the model misread it. Changing the prompt won't repair a search that never found the policy.

**RAG evaluation** means testing the two steps separately, then testing the whole. To do that, your logs need to show which passages were retrieved for each question, with the document name, client and date of each. Ask Rohan for this before you grade anything.

## Did the right passage come back?

Take the test cases from lesson 4 whose answer is written in the client's documents. For each one, mark the passage that contains it. You do this once, by hand, and it takes a while.

Now run the search and see whether your marked passage is among the results. Mitra passes the top 5 passages to the model, so you check the top 5. **Recall at k** is the share of the passages you needed that show up in the top k results. When each question needs exactly one passage, it's simply the share of questions where that passage appears.

Say you have 60 such questions. Here is what you might find at different values of k.

| Passages retrieved (k) | Questions with the right passage | Recall at k |
|---|---|---|
| 3 | 45 of 60 | 75% |
| 5 | 51 of 60 | 85% |
| 10 | 55 of 60 | 92% |

Raising k looks like an easy win. The cost is that the model now reads more irrelevant text, each answer is slower and more expensive, and a similar-sounding but wrong rule has more chances to get picked up. Try a larger k and then check the answers too.

Break the number down before you trust it. In the top 5, suppose the passage was found for 44 of 48 English questions (92%) and 7 of 12 Hinglish ones (58%). The overall 85% hides a search that struggles when someone types "maternity leave kitne din ki hai".

## Is the answer supported by the text?

The second check looks only at the answer and the retrieved passages. An answer is **faithful** (you'll also see "grounded") when every claim in it is supported by that text.

Check claim by claim. Mitra says, "You get 12 casual leaves a year, and unused ones can be encashed." The passage says 12 casual leaves a year and says nothing about encashment. The first claim is supported, the second is invented, so the answer fails. That second half is what an employee will remember and argue about with HR.

A faithful answer can still miss the question. Ask "When will my March reimbursement be paid?" and get a correct description of which expenses can be claimed: every claim is supported, and the employee has learned nothing they asked for. So add a third check, **answer relevance**: does the reply address what was asked?

You can grade these by hand or with a judge like the one in lesson 7, checked against human labels first. Open-source libraries such as RAGAS offer ready-made scores for RAG, and you'd check those against your own labels in the same way.

## The questions with no answer

Some of your test cases ask about things the client's documents don't cover, such as whether a half day can be taken on a birthday. There's no right passage to find, so recall doesn't apply. Grade the behaviour: Mitra should say the policy doesn't mention it and point the person to HR. The search will usually still return five passages, and a model handed five passages about leave is tempted to build a rule out of them.

## Reading the two checks together

Put retrieval and the final answer side by side for the 60 questions.

| | Answer correct | Answer wrong |
|---|---|---|
| Right passage retrieved (51) | 44 | 7 |
| Right passage missing (9) | 1 | 8 |

Of the 15 wrong answers, 8 happened because the search missed, and 7 happened with the right passage in front of the model. Those need different fixes: better splitting of documents, search or filters for the first group, and a better prompt or model for the second. The single correct answer with no passage was a lucky guess. It should fail your faithfulness check.

## The wrong client's policy

Now open the log for the carry-forward answer. All five passages came from a different client's handbook, and one of them says up to 5 days can be carried forward. The model did its job faithfully on the wrong material. A faithfulness check alone would have passed it.

This is a retrieval failure. It was also the largest category in lesson 3, with 9 of the 31 failures, and it does double harm: an employee gets a false rule, and one company's internal policy is shown to another company's staff. The fix is for the search to filter by the asker's client ID, taken from their login, before it ranks anything. A line in the prompt saying "only use this company's policy" isn't enough, because the model can't reliably tell whose handbook a paragraph came from.

The test is cheap and needs no judge. For every answer, code compares the client ID on each retrieved passage with the client ID of the person asking. One mismatch is a failure, however good the answer reads.

Outdated information often has the same shape. If last year's holiday list and this year's are both indexed, the search can return either. Record a date on each document and check that retired versions never appear.

## Try this

Copy five short sections from any two policy documents you can find, such as your college's attendance rules and a library's borrowing rules, into a sheet with one section per row. Write six questions, two of them unanswered by any row. Paste all the rows into a chat model, ask it each question, and tell it to quote the row it used. Mark three columns: right row, every claim supported, question answered. For the two unanswerable ones, note whether it admitted the gap.

=== quick check
Q: Mitra's answer matches the retrieved passage exactly, but that passage is from last year's holiday list. Where is the failure?
- In generation, because the model repeated an old date
- In answer relevance, because it missed the question
* In retrieval, because a retired document came back
> The model used what it was given. The search should never have returned a list that no longer applies.

Q: For 40 questions that each need one passage, it appears in the top 5 for 30. What is recall at 5?
- 30%, because 30 passages were found by the search
* 75%, because 30 of the 40 questions got theirs
- 60%, because 30 is being compared with 50 results
> With one needed passage per question, recall at k is the share of questions where it shows up: 30 divided by 40.

Q: The right passage is retrieved, but Mitra adds an encashment rule that isn't in it. What fails?
* Faithfulness, since one claim has no support
- Recall at k, since the search fell short
- Neither, since the rest of it is correct
> Every claim must be backed by the retrieved text. One invented rule fails the answer, even next to correct facts.
