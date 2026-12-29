---
title: Prompts for Business Analysts: Five to Reuse
slug: prompts-for-business-analysts
summary: How to prompt an AI model for analysis work, with five reusable prompts for interview prep, summaries, user stories, formulas and SQL.
seo_title: Prompts for Business Analysts: 5 to Reuse
seo_desc: Five prompts for business analysts to reuse for interview prep, note summaries, user stories, Excel formulas and SQL, with what to check in each.
keyword: prompts for business analysts
---
## What a weak prompt gets you

Divya's first try is "Why do grocery orders have missing items?" The reply lists poor stock records, packing errors and supplier delays. It could be about any grocer anywhere, so there's nothing to act on.

A useful prompt for analysis work carries five things. The **role** says who the model is helping and as what. The **context** gives the facts of this case. The **input** is the material to work on, pasted in. The **output format** is the shape you want back. The last part says what to do when unsure: ask, mark it or leave it blank. Without that line, a model tends to fill gaps with guesses that read like facts.

Compare two versions of one request. The weak one is "Summarise these notes." The stronger one says the notes come from a store manager interview about missing items, asks for problems, causes and open questions in three lists, requires a quote under each point and says to list anything unclear as a question. The second takes a minute longer to write and far less time to check.

Three habits add to this. Ask it to list its assumptions and its questions before answering, so you can correct them early. When you paste a source, ask it to quote the exact words behind each point. And expect to reply two or three times. Change one thing, run it again and compare.

The free [Prompt Engineering course](/varsity/blog/free-courses/prompt-engineering/) on Varsity goes much deeper. Here are five prompts from Divya's work. Replace the case details with yours, and follow lesson 2 before pasting real data.

## 1. Interview prep

```text
You're helping a business analyst at Kaveri Fresh, a grocery chain
in Chennai and Coimbatore. App orders are packed in the stores, and
some arrive with items missing.

I'm interviewing a store manager for 30 minutes. Draft 10 open
questions about how app orders are picked, how stock is updated and
what happens when an item isn't on the shelf.

Ask about real past events ("tell me about the last time..."). Don't
suggest causes inside a question. First list any assumptions you're
making about how the store works.
```

The last two lines matter. "Don't you think the stock data is late?" invites a polite yes. The list of assumptions might show that the model believes packers have a scanner, which Divya doesn't yet know.

## 2. Summary of notes, with quotes

```text
Below are my notes from an interview about missing items in app
orders. Summarise them as: problems raised, causes suggested by the
speaker, and open questions.

Under each point, quote the exact words from the notes that support
it. Include every complaint, even one mentioned once. If something is
unclear, list it as a question and don't interpret it.

Notes:
"""
[paste the masked notes]
"""
```

The quotes let Divya check the summary quickly. A point with no quote under it is suspect. The check also has to run the other way, from the notes to the summary, to see what got left out.

## 3. User stories

```text
Draft user stories from the findings below, in the form "As a ...,
I want ..., so that ...". Give each story 2 to 4 acceptance criteria
in Given/When/Then form that a tester could pass or fail.

Use only these findings. Where a number is needed (a time limit, a
stock level) and the findings don't give one, write [TO DECIDE] and
add the question to a list at the end.

Findings:
"""
[paste your checked findings]
"""
```

Without the `[TO DECIDE]` line you may get criteria such as "the app should be fast", which nobody can test, or an invented limit that looks like a decision someone made.

## 4. Formula help

```text
I'm using Excel. Sheet "Orders", rows 2 to 501: column A order_id,
B store_name, C order_date, D affected ("Yes" or "No"), E
refund_amount (blank if no refund). One row per order.

I want the number of affected orders for the store named in cell H2.
Give the formula, explain each part and say how blank cells are
treated. Then give me 5 test rows and the expected result.
```

The test rows are the useful part. Divya types them into a spare sheet, works out the answer by eye and compares. If the formula and the eye disagree, one of them is wrong and it's worth finding out which.

## 5. SQL help

```text
Write a query in standard SQL that works in PostgreSQL and MySQL.

Tables:
orders(order_id, store_id, order_date, customer_id, order_value)
order_items(order_id, sku, qty, status)
  status is 'packed', 'missing' or 'substituted'
stores(store_id, store_name, city)
products(sku, product_name, category)

An order is "affected" if it has at least one item with status
'missing'. Count affected orders per store for November 2026.

Say what one row looks like after each join. Ask me if any column's
meaning is unclear. Only write SELECT statements.
```

The definition of "affected" is in the prompt because the model can't know it. Asking what one row looks like after a join exposes a common error: counting missing items and calling them orders. Lesson 9 shows that mistake with numbers.

## When the answer isn't right

Say what's wrong in concrete terms. "Make it better" gives the model nothing to work with. "Question 4 assumes packers have a scanner. I don't know that, so rewrite it without the assumption" does. If a reply keeps drifting after three or four corrections, start a new chat with a better first prompt, since earlier mistakes in the conversation can keep steering later replies.

For longer work, split the job. Divya gets the summary first, checks it, and only then asks for user stories from the checked points. Asking for everything at once hides errors, because a wrong point in the summary turns into a confident story two steps later.

## A prompt doesn't replace the check

A good prompt makes a good answer more likely and a bad one easier to spot. It can't guarantee either, and the same prompt may give a different reply tomorrow. Keep your working prompts in a shared doc, with a line on what each is for and what you check in its output.

## Try this

Take a problem from your own life, such as a long queue at a fee counter. Write a one-line prompt asking why it happens and save the reply. Then rewrite it with role, context, input, output format and an instruction for gaps. In a spreadsheet, list each claim from both replies and mark it as supported by what you pasted, or guessed.

=== quick check
Q: A model's summary of an interview includes a point the analyst doesn't remember. Which prompt change helps most?
- Ask it to make the summary shorter and more formal
- Tell it that it is an expert with many years in retail
* Ask for the exact words that support each point
> A quote can be searched for in the notes. A point with nothing behind it then stands out.

Q: An analyst asks for acceptance criteria, but no time limit for refunds has been agreed. What should the prompt say?
* Mark the missing limit and list it as a question
- Choose a sensible limit based on common practice
- Leave out any criterion that would involve time
> A marked gap gets decided by a person. A made-up limit can slip into the build unnoticed.

Q: Why ask a model to say what one row looks like after joining orders to items?
- It makes the query run faster on a large table
* It shows if you're counting items or orders
- It stops the query from changing any stored data
> After the join there is one row per item, so a plain count gives items. Stating it exposes the mistake.
