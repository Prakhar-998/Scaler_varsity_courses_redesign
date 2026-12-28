---
title: LLM Error Analysis: Read the Failures First
slug: error-analysis
summary: How to read 100 real conversations, note what went wrong, group the notes into failure categories, count them and decide what to fix first.
seo_title: LLM Error Analysis: A Step-by-Step Method
seo_desc: LLM error analysis, step by step: read 100 real conversations, note each failure, group the notes into categories, count them and fix the biggest.
keyword: llm error analysis
---
## Start by reading

Kavya wants to know how good Mitra is. It's tempting to open with a list of scores such as helpfulness, accuracy and tone, each out of 10. You'd get numbers quickly, and they wouldn't tell Rohan what to change.

**Error analysis** means reading real outputs, writing down what's wrong with each, grouping those notes into types of failure and counting them. You do it before choosing metrics, because you can't measure a problem you haven't found. A generic helpfulness score could rate an answer from the wrong client's policy very highly, since it reads well.

## Pull a sample

The 6 pilot companies have been using Mitra, so real conversations exist. Take 100 of them at random, making sure all 6 companies appear. Don't ask Rohan for good examples, and don't read only the thumbs-down ones. A hand-picked set gives counts that mean nothing about everyday use.

Before you copy anything into a spreadsheet, remove names, employee IDs, phone numbers and salary figures. Check who is allowed to see these chats, too. They're other companies' employees asking about their pay and leave.

You'll also need the right answers. For each client, keep the current policy documents open, and book time with someone at PayNest who knows HR policy. A fluent answer can fool you if you don't know the rule.

## Write a note for each failure

Read one conversation at a time. Decide pass or fail, and if it fails, write a short note in your own words about what went wrong. Don't start with a list of categories. If you do, you'll push every problem into a box you already had and miss the ones you didn't expect.

Good notes are specific. "Bad answer" helps nobody. Here are four from the reading:

| Question | What Mitra did | Your note |
|---|---|---|
| Can I carry forward casual leave? | "Yes, up to 5 days" | The 5-day limit is from another company's policy |
| Is there a holiday on Friday? | Read out the 2025 holiday list | Old list used, although the 2026 list is uploaded |
| Can I claim my gym fee? | "Yes, up to ₹1,000 a month" | Policy says nothing about gyms. Rule and amount made up |
| Why is my salary less this month? | Gave a confident reason about tax | Can't know this. Should have sent them to HR |

Write what you saw and leave the cause for later. You can tell that the 5-day limit is someone else's. Whether the search step or the model caused it is something to investigate with Rohan afterwards.

If a conversation has two problems, note both, but mark the one that does the most harm as the main one. Counting each failed conversation once keeps the totals easy to check.

This step is slow. At 3 to 5 minutes a conversation, 100 take roughly 5 to 8 hours. Split it over a few sittings. It's still far cheaper than spending two weeks fixing the wrong thing.

## Group and count

In your 100, suppose 69 pass and 31 fail. Now read the 31 notes side by side and put similar ones together. Give each group a name plain enough that another reader would sort a new failure into it the same way. A chat model can suggest groupings from your notes, but check every assignment yourself.

| Failure category | Count | What it looks like |
|---|---|---|
| Wrong client's policy | 9 | Answers with another company's rule |
| Invented rule when the document is silent | 7 | States a limit or amount that no document contains |
| Outdated information | 6 | Uses an old holiday list or a replaced policy |
| Should have handed to HR | 4 | Answers a personal salary or PF question with confidence |
| Poor Hindi/Hinglish answer | 3 | Misreads the question or replies in a confusing mix |
| Other | 2 | Cut-off reply, wrong link |
| Total failed | 31 | |

This table is already worth showing Kavya. "69 of 100 passed" says how often Mitra works. The rows say what goes wrong, and each row is a job someone can take on.

Keep an eye on "other". Two is fine. If it grew to 10, there'd probably be a pattern hiding in it, and you'd split it.

## Decide what to fix first

Start with the biggest category, then check it against the harm each one can do. Here both point the same way. "Wrong client's policy" has the most failures, 9 of 31, and it shows one company's rules to another company's employee. That alone could stop the rollout.

Counts aren't everything. "Should have handed to HR" has only 4 cases, but a confident wrong statement about someone's salary could cause real trouble, so you might rank it above "outdated information". Effort matters as well. Removing old holiday lists from the document store may take an afternoon and clear most of one row. Write the order down with a reason for each choice, so Kavya can argue with it.

## Fix, then read again

After Rohan makes a change, pull a fresh sample and repeat the reading. Fixes can move failures around. A stricter instruction against inventing rules might stop the made-up gym limit and also make Mitra refuse questions the document does answer. A new note and possibly a new category would show that.

Don't expect the counts to reach zero. After a round or two, the big groups shrink and the notes get more varied. That's a reasonable point to turn what you've learned into a fixed test set, which the next lesson does, using these six categories as its starting map.

The categories also feed the rest of your testing. Each one can get its own pass or fail question, such as "Did the answer use only this client's policy?" Lesson 5 turns those questions into metrics.

## Try this

Paste a made-up one-page leave policy into a chat model and tell it to answer employees' questions from it. Ask 20 questions, including vague ones, Hinglish ones and several the page doesn't cover. Put each reply in a spreadsheet with pass or fail and a note in your own words. Only then group the notes, count each group and write which one you'd fix first and why. If nearly everything passes, make the questions harder.

=== quick check
Q: A travel bot's team writes five score names before reading any chats. What is the main risk?
- Five scores take too long to compute on each conversation
* The scores may miss the ways this particular bot fails
- A chat model can't be used to sort scored conversations
> Categories should come from reading real outputs. Scores chosen in advance can rate a fluent but wrong reply highly and leave the real problem unseen.

Q: In a sample, 12 failures are clumsy wording and 5 give customers a wrong refund amount. What should the team do?
- Fix the wording first, since it has the higher count of the two
- Fix neither until a new sample makes the two counts equal
* Weigh the harm, and likely fix the refund amounts first
> Frequency is the starting point, and severity can change the order. A wrong amount of money does more damage than clumsy wording.

Q: After a fix for invented rules, what should you do next?
* Read a fresh sample to see what has changed
- Mark that category as zero in the old table
- Rerun only the chats where rules were invented
> A fix can create new failures, such as refusing answerable questions. Rereading only the old cases would not show them.
