---
title: Text to SQL: How to Ask AI for Queries and Check Them
slug: text-to-sql
summary: Get SQL from a chat model by giving it your tables and definitions, then catch a query that counts items as orders, using four worked queries on Kaveri Fresh data.
seo_title: Text to SQL: Ask AI for Queries and Check Them
seo_desc: Learn text to SQL with four worked queries: give AI your schema, define your terms, catch double counting and check results against a number you trust.
keyword: text to sql
---
## What text to SQL means

**Text to SQL** means describing a question in plain English and getting a SQL query back from an AI model. SQL is the language used to pull data from a database. A chat model can draft a query in seconds, and the draft will usually run. A query that runs can still answer a different question from the one you asked.

Divya needs SQL because a month at Kaveri Fresh is 90,000 orders and several items in most of them, which is too much to handle comfortably in a spreadsheet. Divya knows the basics and no more. Salma Basheer, the data engineer, sets up read-only access to the order database, so Divya can look at data but can't change it.

## Give the model your tables and your definitions

A model that hasn't seen your database will guess the table and column names. Divya pastes the structure, with no customer rows, and states what the business terms mean.

```
Write a SQL query that runs in PostgreSQL and MySQL.

Tables:
orders(order_id, store_id, order_date, customer_id, order_value)
order_items(order_id, sku, qty, status)   -- status: 'packed', 'missing' or 'substituted'
stores(store_id, store_name, city)
products(sku, product_name, category)

orders has one row per order. order_items has one row per product in an order.
An "affected order" has at least one order_items row with status 'missing'.

Question: how many affected orders were there in November 2026?
Tell me your assumptions, and ask me if anything is unclear.
```

The two lines about rows matter most. They say what one row stands for in each table, which is where counting mistakes start. Divya checks them with Salma first. Salma confirms them and adds that `substituted` means the customer got a replacement, so it doesn't count as missing.

## The query that looks right

Divya's first attempt was a shorter prompt, without the definition or the row descriptions. It returned this.

```sql
SELECT COUNT(*) AS affected_orders
FROM orders o
JOIN order_items oi ON oi.order_id = o.order_id
WHERE oi.status = 'missing'
  AND o.order_date >= '2026-11-01'
  AND o.order_date < '2026-12-01';
```

Line by line: `SELECT COUNT(*)` counts rows and names the result `affected_orders`. `FROM orders o` starts with the orders table, using `o` as a short name. `JOIN order_items oi` attaches each order's items, matched on `order_id`. `WHERE oi.status = 'missing'` keeps only missing items. The last two lines keep orders from 1 November up to, but not including, 1 December, so orders late on 30 November are still counted.

It returns **8,950**. The operations report says 6,300 orders were affected in November.

The join produces one row for each missing item. An order with milk and spinach both missing appears twice, and `COUNT(*)` counts it twice. So 8,950 is the number of missing item rows, wearing the label "affected orders". The column name made it easy to believe.

## The query that counts orders

One change fixes it.

```sql
SELECT COUNT(DISTINCT o.order_id) AS affected_orders
FROM orders o
JOIN order_items oi ON oi.order_id = o.order_id
WHERE oi.status = 'missing'
  AND o.order_date >= '2026-11-01'
  AND o.order_date < '2026-12-01';
```

`COUNT(DISTINCT o.order_id)` counts each order number once, however many rows it appears on. Everything else is the same. The result is **6,300**, which matches the operations report.

You can see the difference on three made-up orders. Order 1 has two missing items, order 2 has one, and order 3 has none. `COUNT(*)` with the filter gives 3. `COUNT(DISTINCT o.order_id)` gives 2, which you can confirm by eye. Test a new query on a sample this small before you trust it on 90,000 orders.

## Affected rate for each store

A count per store favours busy stores, so Divya asks for the share of each store's orders that were affected.

```sql
SELECT s.store_name,
       COUNT(DISTINCT o.order_id) AS total_orders,
       COUNT(DISTINCT CASE WHEN oi.status = 'missing'
                           THEN o.order_id END) AS affected_orders,
       ROUND(100.0 * COUNT(DISTINCT CASE WHEN oi.status = 'missing'
                                         THEN o.order_id END)
             / COUNT(DISTINCT o.order_id), 2) AS affected_pct
FROM orders o
JOIN stores s ON s.store_id = o.store_id
JOIN order_items oi ON oi.order_id = o.order_id
WHERE o.order_date >= '2026-11-01'
  AND o.order_date < '2026-12-01'
GROUP BY s.store_id, s.store_name
ORDER BY affected_pct DESC;
```

`s.store_name` shows the store. `total_orders` counts each order once. The `CASE` part passes on an order number only when the item row is `missing`, and gives nothing otherwise, so `affected_orders` counts only affected orders. `ROUND(100.0 * ... , 2)` turns affected divided by total into a percentage with two decimals. The `.0` stops PostgreSQL from dropping the decimals in whole-number division.

The two `JOIN` lines bring in store names and items. `WHERE` limits the month, and there's no status filter here, because removing the packed rows would remove most of the total. `GROUP BY` gives one result row per store, and `ORDER BY ... DESC` puts the worst first. The join to items assumes every order has at least one item row, which Divya confirms with Salma.

The top three rows are Coimbatore RS Puram, Chennai Velachery and Chennai Anna Nagar. Added together they have 2,520 affected orders out of 18,000, which is 14%. The other 35 rows add up to 3,780 out of 72,000, or 5.25%. Both pairs sum to 6,300 and 90,000.

## Which categories go missing

This question is about items, so counting item rows is now correct.

```sql
SELECT p.category, COUNT(*) AS missing_items
FROM order_items oi
JOIN orders o ON o.order_id = oi.order_id
JOIN products p ON p.sku = oi.sku
WHERE oi.status = 'missing'
  AND o.order_date >= '2026-11-01'
  AND o.order_date < '2026-12-01'
GROUP BY p.category
ORDER BY missing_items DESC
LIMIT 5;
```

`SELECT` shows each category and its number of rows. The first `JOIN` is there to get the order date, and the second looks up each product's category from its `sku` (product code). `WHERE` keeps November's missing rows. `GROUP BY` counts per category, `ORDER BY` sorts from most to fewest, and `LIMIT 5` keeps the top five.

Here "missing items" means item rows, so two missing packets of the same milk on one order count once. If you wanted packets, you'd use `SUM(oi.qty)`. Fresh vegetables and dairy come first, with about 60% of the 8,950 missing rows.

## Checks before you use a result

Read every line and say what it does. If you can't, ask the model to explain that line, then check the explanation on a small sample. Ask what one row of the joined result stands for before reading any `COUNT` or `SUM`. A sum of `order_value` after joining to items would add the same order's value once per item.

Compare one result with a number you already trust, as Divya did with 6,300. A match doesn't prove every query is right, but a mismatch tells you to stop. When a column's meaning is unclear (is `order_date` the day ordered or delivered?), ask the person who looks after the data.

Never run an `UPDATE`, `DELETE`, `INSERT` or `DROP` statement that an AI wrote as part of an analysis. These change or remove data, and analysis only needs `SELECT`. Read-only access protects you if one slips through.

## Try this

Ask a chat model to create a small practice database with `orders` and `order_items` tables, 10 orders in all, including two with more than one missing item. Run it in a free tool such as SQLite, or recreate the rows in a spreadsheet. Work out the affected orders by hand first. Then ask for the query twice, once without your definition and once with it, and compare both results with your count.

=== quick check
Q: A clinic wants the number of patients who missed any appointment. A query joins patients to appointments and returns COUNT(*). What is the risk?
* A patient who missed two visits is counted twice
- Patients with no missed visits are all counted once
- The count leaves out visits missed early in the day
> The join gives one row per missed appointment. COUNT(DISTINCT patient_id) counts each patient once.

Q: What helps a model most when you ask it for a query?
- A sample of every customer's name and phone number
* Table columns, what one row is, and your definitions
- A request to keep the query as short as it possibly can
> The model needs structure and meaning. Customer details add risk without telling it what your terms mean.

Q: An AI query for last month's sales runs without errors. What should you do next?
- Share it, since errors would have stopped it running
- Run it once more and check that the total is the same
* Compare the total with a figure you already trust
> A query can run cleanly and still count the wrong thing. Running it again repeats the same mistake.
