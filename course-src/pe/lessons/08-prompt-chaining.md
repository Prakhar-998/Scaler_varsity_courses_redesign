---
title: Prompt Chaining: One Job, Several Steps
slug: prompt-chaining
summary: How to split a big task into a chain of small prompts, shown on a weekly returns summary, with templates, checks between steps and when one prompt is enough.
seo_title: Prompt Chaining: How It Works, With an Example
seo_desc: Prompt chaining explained with a weekly returns report: split one big task into steps, use prompt templates, check each output and find errors faster.
keyword: prompt chaining
---
## The one-prompt attempt

Every Monday, Ritu Sharma, the ops head, wants to know why products came back last week. The return notes are typed by different people, in English and Hinglish, and there are 38 of them. The tempting move is to paste everything into one prompt.

```text
Here are last week's return notes. Summarise the reasons for
returns, with counts, and suggest what ops should do.

(38 notes)
```

You get a confident, neat summary. Then you count by hand and find it says 11 damaged items when there are 14, has merged "wrong item sent" with "ordered by mistake", and recommends changing the courier although no note mentions one. You can't tell where it went wrong, because reading the notes, grouping them, counting them and advising all happened inside one reply.

**Prompt chaining** means splitting a job into steps, giving each its own prompt, and feeding the output of one step into the next.

## Step 1: read one note at a time

The first prompt does a single small thing.

```text
Below is one return note from a skincare brand. Extract the reason
for the return.

Return only JSON: {"order_id": "...", "category": "...",
"evidence": "..."}

category is one of: damaged, wrong_item, changed_mind,
skin_reaction, smell_or_texture, other
evidence is the words from the note that support the category,
copied exactly.

<note>
{note}
</note>
```

```text
Note:   KN-4471 cust says bottle toota hua mila, oil bahar aa gaya
Output: {"order_id": "KN-4471", "category": "damaged",
         "evidence": "bottle toota hua mila, oil bahar aa gaya"}
```

The `{note}` in braces is a **variable** in a **prompt template**: the instructions stay fixed and each run drops a different note into the gap. A developer fills it in a loop. Without code, you can paste the notes in batches of five or so and ask for one JSON line per note, which is less clean but works.

The `evidence` field earns its place at checking time. You can scan 38 short quotes and spot a wrong category in seconds. Skin reaction returns should already have reached a person through support, and tagging them here doesn't replace that.

## Step 2: group and count without the model

Now you have 38 rows with a category each. Put them in a spreadsheet and count with a pivot table, or in code.

| Category | Returns |
|---|---|
| damaged | 14 |
| changed_mind | 7 |
| wrong_item | 6 |
| smell_or_texture | 5 |
| skin_reaction | 4 |
| other | 2 |

No prompt is needed for this step. Counting is exact work, and software does it correctly every time, while a model estimating a count over a long list often misses. A chain can mix model steps, ordinary code and a person, and each should get the part it's good at. Before moving on, check that the rows add up to the number of notes you started with.

## Step 3: find the pattern inside a group

A count of 14 damaged returns tells Ritu there's a problem and not what it is. A second model prompt gets only those 14 rows.

```text
These are the evidence quotes from 14 returns tagged "damaged".
Group them by what was damaged and how. For each group give the
order IDs. Use only what the quotes say. If a quote is too vague
to group, list it under "unclear".

{damaged_rows}
```

```text
Leaking or broken bottle: 9 orders (KN-4471, KN-4480, ...)
Crushed outer box: 3 orders (...)
Unclear: 2 orders (...)
```

The model is working with a small, clean input and one question, which leaves much less room to wander. It can still miscount or drop an ID, so add up the groups: 9, 3 and 2 make 14.

## Step 4: write the summary for Ritu

The last prompt receives the table and the grouping, and never sees the raw notes.

```text
Write a weekly returns summary for Ritu Sharma, head of operations.
She reads it on her phone on Monday morning. Skin reaction cases
are handled by Arjun, the support lead.

Counts (already checked, use them exactly):
{count_table}

Detail on damaged items:
{damaged_groups}

Under 120 words. Lead with the biggest problem. Do not state causes
or recommend actions that the data above doesn't support. If
something needs checking, say what to check.
```

```text
Ritu, 38 returns last week.

Damage is the largest group at 14. Of these, 9 were leaking or
broken bottles, 3 had crushed boxes and 2 notes are unclear. Worth
checking: how bottle caps are sealed and packed for the 9 leak
orders (IDs below).

Then: changed mind 7, wrong item 6, smell or texture 5, skin
reaction 4, other 2. Please confirm the 4 skin reaction cases were
followed up by Arjun's team.
```

## Why the chain is easier to fix

When a number looks wrong, you look at the step that produced it. A mislabelled note is a problem in step 1, found through its evidence quote. A summary that invents a cause is a problem in step 4, and you can rerun that one prompt on the same inputs until it behaves. In the single-prompt version, any change to fix one fault could disturb the rest.

Each step can also be tested alone, which lesson 10 covers, and simple steps can sometimes go to a cheaper model.

The price is more calls, more waiting and more pieces to maintain. Errors also travel: if step 1 tags a wrong item as damaged, every later step treats it as fact. That's why a check between steps is worth the minute it takes.

## When one prompt is enough

If the whole job fits in your head and you can check the reply by reading it, don't chain. Summarising a single long email, rewriting a product description or drafting one reply are one-prompt jobs. Split when you see signs like these: the model skips one of your instructions, different parts need different checks, or you can't say which part failed. A weekly report that managers act on usually qualifies. Start with one prompt, and split at the step that keeps going wrong.

## Try this

Take ten short messages of any kind, such as complaints in a group chat or your own expense notes. Ask a chat model for categories and counts in one prompt, and check the counts by hand. Then run a chain: one prompt to tag each message with a category and a quoted piece of evidence, your own tally, and a second prompt to write a short summary from the tally. Compare which version you could verify faster.

=== quick check
Q: A chain tags 200 survey replies and then reports totals per tag. How should the totals be produced?
- Ask the model to recount the replies twice before answering
- Ask the model to estimate totals and round to the nearest ten
* Count the tagged rows with a spreadsheet or a few lines of code
> Counting is exact work that ordinary software does reliably. A model reading a long list can miss rows.

Q: A monthly report states a cause that appears in no source record. In a chain, where do you look first?
* The step that writes the report, and what it was given
- The first step, since every error begins with extraction
- All the steps together, rewriting each prompt at once
> Each step has its own input and output, so you can see whether the writing step received that cause or made it up.

Q: Which task is the weakest case for splitting into a chain?
- Screening 90 applications and then ranking the shortlist
* Rewording one short email to sound a bit more polite
- Turning a week of call notes into a report with counts
> One small task that you can check by reading it needs one prompt. Extra steps would only add time.
