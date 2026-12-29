---
title: AI for Data Analysis: Plan, Clean, Check
slug: ai-for-data-analysis
summary: Write an analysis plan, clean order data with AI help, explore it safely and catch an invented trend before it reaches the sponsor.
seo_title: AI for Data Analysis: A Worked Example
seo_desc: AI for data analysis on a real case: an analysis plan, data cleaning, safe exploring, an invented weekly trend and the checks that catch such mistakes.
keyword: ai for data analysis
---
## Start with questions

Interviews and the process map have given Divya explanations: old stock figures, packers who can't report an empty shelf, fresh items running out. These are still claims until the order data supports them.

An **analysis plan** is a short list of the questions you'll answer, and the data and calculation for each. Write it before opening the file. With a chat model and 90,000 rows it's easy to produce twenty charts, find something that looks interesting and forget what you were asked.

| Question | Data needed | Calculation |
|---|---|---|
| How many orders are affected? | Orders with a missing item | Count of orders, share of all, refunds |
| Where? | Store for each order | Affected rate by store |
| What? | Product category of missing items | Share of missing items by category |
| When? | Order date | Affected rate by week |

Ask a model what you've missed. It may suggest time of day or order size, which are fair additions if they could change what Ramesh decides.

## Clean the file first

Salma sends an export for November 2026 with one row per order: order ID, store ID, store name, order date, an affected column (Yes or No) and the refund amount (blank if there was none). It has no customer names, phones or addresses, because none of the four questions needs them.

Divya asks an approved tool to report problems before fixing any: "List duplicate order IDs, blank values by column, different spellings of store names and columns stored as the wrong type. Give counts. Don't change the data."

The report, after Divya confirms each count with filters:

| Problem | Found | Fix |
|---|---|---|
| Duplicate order rows | 240 extra rows | Keep one row per order ID |
| Blank store name | 35 rows | Fill from the store ID |
| One store spelt two ways | "RS Puram" and "R S Puram" | Use one spelling |
| Dates stored as text | The whole date column | Convert to real dates, check day and month |

The file had 90,240 rows. Removing 240 duplicates leaves 90,000, which matches the order count from the app. Before removing them, the affected rows numbered 6,318. Eighteen of those were repeats, so the true figure is 6,300.

Skip this and the errors pass straight through. A store spelt two ways shows up as two smaller stores, each looking less of a problem than it is. A date read with day and month swapped lands in the wrong month. Keep the raw file untouched and write down every change, so you can explain why your total differs from someone else's.

## Explore with a masked extract

Divya works on the cleaned copy. An order ID and store name are low-risk here, but the file is still company data, so it goes only into a tool the company has approved. With an unapproved tool, share the column names and a few made-up rows and ask for the method, then run it yourself.

Good requests name the calculation: "For each week of November, give total orders, affected orders and the rate. Week 1 is days 1 to 7, and so on. Show the formula or code you used and the number of rows you read."

The row count matters. Some tools read only part of a large file and still answer in a confident tone. If the answer is based on fewer than 90,000 rows, every total after it is wrong.

## The trend that wasn't there

Divya also asks for a chart with a written summary. The summary says: "Missing items rose every week of November, suggesting the problem is getting worse."

It would be a strong line in a memo. Divya counts by week before believing it.

| Week (November) | Orders | Affected | Rate |
|---|---|---|---|
| 1 to 7 | 21,000 | 1,490 | 7.1% |
| 8 to 14 | 21,000 | 1,420 | 6.8% |
| 15 to 21 | 21,000 | 1,510 | 7.2% |
| 22 to 28 | 21,000 | 1,460 | 7.0% |
| 29 to 30 | 6,000 | 420 | 7.0% |
| Total | 90,000 | 6,300 | 7.0% |

The count went down, up and down. The rate stayed close to 7% all month. The last row covers only two days, so its 420 can't be compared with a full week's count.

A model writing a summary produces text that sounds like a summary, and "rising" is a common thing for summaries to say. Had Ramesh heard it, the team might have hunted for something that changed during November, when the problem was steady.

## Where the problem sits

The store question gives a much clearer result. Three stores (Coimbatore RS Puram, Chennai Velachery and Chennai Anna Nagar) stand out.

| Group | Orders | Affected | Rate |
|---|---|---|---|
| Three stores | 18,000 | 2,520 | 14.0% |
| Other 35 stores | 72,000 | 3,780 | 5.25% |
| All 38 stores | 90,000 | 6,300 | 7.0% |

Three stores packed 20% of the orders and had 40% of the affected ones. Their rate is well over twice that of the rest. The other 35 still had 3,780 affected orders, so fixing three stores alone won't solve it.

For the "what" question, Salma's item-level data shows fresh vegetables and dairy make up about 60% of missing items. The data shows where and what. It doesn't prove why. The 4-hour stock update is a likely cause for fast-selling fresh items, and Divya words it that way until a trial tests it.

## Three rules for numbers

**Ask for the method.** A total with no formula or code behind it can't be checked.

**Recompute the key numbers yourself.** Anything that will appear in the memo gets a second route: a PivotTable, a formula or a figure from the operations report. Also check that parts add to the whole, as 2,520 and 3,780 add to 6,300.

**Keep a log.** A few columns are enough.

| Number | Source | Checked against | Result |
|---|---|---|---|
| 6,300 affected | Cleaned export | Operations report | Match |
| Weekly trend | AI summary | Own weekly count | Wrong, removed |
| 14% at three stores | AI table | PivotTable | Match |

When someone asks a month later where a figure came from, the log answers. Checking takes time, so spend it on the numbers that will drive a decision.

## Try this

Make a spreadsheet of 30 rows of pretend orders with a date, a store and a 1 or 0 for "problem". Add two duplicates and spell one store two ways. Ask a chat model to find the issues, then check its counts by hand. After cleaning, ask for a weekly summary and a sentence about the trend. Count each week yourself and see whether the sentence holds.

=== quick check
Q: An AI summary says complaints "fell steadily" over six months. What should you do before repeating it?
- Ask the same model whether it is confident in that
- Change "fell steadily" to "mostly fell" to be safe
* Count complaints for each month and compare them
> Only the month-by-month counts can show whether every step went down. Softer wording or a model's self-rating checks nothing.

Q: One branch appears in a sales file as "MG Road" and "M.G. Road". What happens if you total sales by branch without fixing it?
* The branch shows as two smaller ones
- The overall total of sales is doubled
- The tool merges the two names for you
> Grouping treats different text as different branches. The overall total stays the same, but the branch looks smaller than it is.

Q: A tool says your file has 4,800 orders, but the system report says 12,000. What is the right next step?
- Use the tool's figure, since it has read the file itself
* Find out how many rows were read and why they differ
- Average the two figures and note it as an estimate
> A gap that size may mean part of the file was skipped or filtered. Every later number depends on finding the cause.
