---
title: AI in Excel: Formulas You Can Check
slug: ai-in-excel
summary: Use AI to write and explain COUNTIFS, SUMIFS, XLOOKUP and AVERAGEIFS formulas, catch a wrong average and test formulas on a small table.
seo_title: AI in Excel: Write and Check Formulas
seo_desc: AI in Excel on a real order file: COUNTIFS, SUMIFS, XLOOKUP and AVERAGEIFS explained, a wrong average caught, PivotTables and a simple test table.
keyword: ai in excel
---
## Describe the sheet, then ask

A model can write a formula in seconds, but it can't see your sheet unless you show it. Tell it the columns, the row range and the result you want. Divya's cleaned file sits in a sheet called `Orders`, with the same columns as the formula prompt in lesson 3, extended to rows 2 to 90001:

| Column | Contents |
|---|---|
| A | order_id |
| B | store_name |
| C | order_date |
| D | affected (Yes or No) |
| E | refund_amount in ₹ (blank if no refund) |

Store names to report on are listed from H2 down. A second sheet, `Stores`, has store names in A2:A39 and city in B2:B39, one row for each of the 38 stores.

## Counting with COUNTIFS and SUMIFS

Divya asks: "H2 on the Orders sheet holds a store name. Using the columns above, give me total orders, affected orders and total refunds for that store. Explain each part."

```
I2: =COUNTIFS($B$2:$B$90001, H2)
J2: =COUNTIFS($B$2:$B$90001, H2, $D$2:$D$90001, "Yes")
K2: =J2/I2
L2: =SUMIFS($E$2:$E$90001, $B$2:$B$90001, H2)
```

`COUNTIFS` counts rows that meet every condition you list, each given as a range and a value. I2 has one condition, the store. J2 adds a second, that column D says Yes. K2 is the rate, formatted as a percentage. `SUMIFS` names the column to add first, then the conditions.

The `$` signs hold the ranges still when the formula is copied down, while `H2` moves to `H3` and onwards. Without them, each row would search a slightly lower block and miss orders at the top, with no error message.

Across the three stores (RS Puram, Velachery, Anna Nagar), column I adds to 18,000 and column J to 2,520, a rate of 14%. The other 35 rows add to 72,000 and 3,780, or 5.25%.

## Bringing in the city with XLOOKUP

```
M2: =XLOOKUP(H2, Stores!$A$2:$A$39, Stores!$B$2:$B$39, "Not found")
```

This looks for the name in H2 in the first range and returns the value on the same row of the second. The last part is what to show when there's no match. A "Not found" often means a spelling difference or a stray space, the same problem lesson 7 cleaned up. `XLOOKUP` isn't available in older Excel versions, so check yours.

## The average that was wrong

Next Divya asks for the average refund per affected order, mentioning that unaffected orders have no refund. The reply is:

```
=SUM(E2:E90001)/ROWS(E2:E90001)
```

It returns ₹10.50. The formula runs without complaint and the model describes it as the average refund. Yet the refunds total ₹9,45,000 across 6,300 affected orders, which is ₹150 each.

The formula averaged over the whole column, blank rows included. `ROWS` counts every row in the range, empty or not, so ₹9,45,000 was divided by 90,000 when it should have been divided by 6,300. The fix states which rows to include:

```
=AVERAGEIFS(E2:E90001, D2:D90001, "Yes")
```

`AVERAGEIFS` takes the column to average, then a condition range and value. It returns ₹150. Plain `AVERAGE` skips cells that are completely empty, so it would also work on this file. If another export fills those cells with 0, `AVERAGE` counts the zeros and you're back at ₹10.50. A zero can be formatted to show as a dash, which looks blank.

Divya caught this because ₹150 was already known from the operations report. When you have no known figure, estimate roughly before you read the result.

## PivotTables for store by week

For a store-by-week view, add a helper column that turns each date into a week number:

```
F2: =INT((DAY(C2)-1)/7)+1
```

Days 1 to 7 give 1, days 8 to 14 give 2, and 29 and 30 give 5. This works only if column C holds real dates. Then insert a PivotTable with store in rows, week in columns, a filter keeping affected = Yes and a count of `order_id` as values. Grouping the three stores against the rest gives:

| Affected orders | Wk 1 | Wk 2 | Wk 3 | Wk 4 | Wk 5 | Total |
|---|---|---|---|---|---|---|
| Three stores | 596 | 568 | 604 | 584 | 168 | 2,520 |
| Other 35 | 894 | 852 | 906 | 876 | 252 | 3,780 |
| All | 1,490 | 1,420 | 1,510 | 1,460 | 420 | 6,300 |

The three stores stay high in every week, so one bad week doesn't explain them. Week 5 is only two days.

## Copilot, Gemini and a test table

Copilot in Microsoft Excel and Gemini in Google Sheets can suggest formulas, summaries or charts from inside the file. What each can do depends on features and plans, which change, so check your version. The habit is the same as with a separate chat model: read the formula, check the ranges and test it.

The cheapest test is a tiny table where you know the answers by hand.

| order | store | affected | refund |
|---|---|---|---|
| T1 | RS Puram | Yes | 120 |
| T2 | RS Puram | No | |
| T3 | RS Puram | Yes | 180 |
| T4 | Velachery | No | |
| T5 | Velachery | Yes | 150 |
| T6 | Adyar | No | |

By hand: RS Puram has 3 orders, 2 affected and ₹300 refunded. Across the whole table, 3 orders are affected and ₹450 is refunded, so the average refund per affected order is ₹450 ÷ 3 = ₹150. Dividing by `ROWS` gives ₹450 ÷ 6 = ₹75, so the test exposes the mistake at once. Add awkward rows too, such as a store name with a trailing space, and see what your formula does with it.

## When to move to SQL

Excel suits this file: 90,000 rows, one month, one analyst. Item-level data is larger, since each order has several items. An Excel sheet stops at 1,048,576 rows, and lookups can get slow well before that. If Ramesh wants the same numbers every Monday, redoing exports and copied formulas invites mistakes. Power Query can repeat import and cleaning steps. When the data lives in a database, a saved SQL query is often simpler, and lesson 9 covers that.

## Try this

Type the six-row test table into a spreadsheet. Ask a chat model for formulas that give orders and affected orders for RS Puram, its refunds, and the average refund per affected order. Predict each answer before you paste the formula. Then add a seventh row with a space after "RS Puram" and explain what changes.

=== quick check
Q: A fees column holds 0 for students who paid no late fee. You need the average late fee among those who paid one. Which works?
- AVERAGE on the whole column, since zeros are skipped
* AVERAGEIFS with a condition that the fee is above 0
- SUM of the column divided by the number of rows
> AVERAGE counts zeros, and dividing by all rows does the same. The condition keeps only students who paid a fee.

Q: A COUNTIFS formula is copied down 38 rows and lower rows show counts that are too small. What is the likely cause?
* The data ranges lack $ signs and shifted with each row
- COUNTIFS stops working after a few dozen copies
- The store names were typed in capital letters
> Relative ranges move down when copied, so rows at the top of the data drop out. Fixed ranges with $ stay put.

Q: AI gives you a formula for a 60,000-row file. What is a good first check?
- See that it runs without showing any error message
- Ask the model to confirm that the formula is correct
* Run it on a few rows where you know the answer
> A wrong formula often runs without errors. A small known case shows whether it calculates what you meant.
