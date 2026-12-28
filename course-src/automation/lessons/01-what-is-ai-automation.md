---
title: What Is AI Automation? Rules, AI Steps and People
slug: what-is-ai-automation
summary: What AI automation is, how it differs from rule-based automation and RPA, and the four workflows you'll build for an accountancy firm in this course.
seo_title: What Is AI Automation? A Plain Guide With Examples
seo_desc: What is AI automation? See how AI steps differ from simple rules and RPA, what every workflow is made of, and where people still need to check the work.
keyword: what is ai automation
---
## Meet Desai Patel & Associates

Every lesson in this course works on one case. **Desai Patel & Associates** is a fictional chartered accountancy firm in Ahmedabad with 14 staff and about 320 clients: shop owners, small manufacturers and salaried professionals. Clients email or WhatsApp their invoices, bank statements and questions all month.

About 120 client emails arrive each day. Two staff each spend about 90 minutes sorting them, which is 3 hours of work before anyone has done any accounting. Around 900 purchase invoices a month are typed into Google Sheets at about 3 minutes each, or 45 hours. In the week before a GST due date, chasing clients for missing documents takes about 6 hours.

Nisha Patel, the operations manager, wants this fixed. Nisha doesn't write code. Kunal Shah, a CA articleship trainee who likes trying tools, is going to help. CA Hemant Desai, the senior partner, has two worries: mistakes reaching clients, and client data going where it shouldn't. You'll build alongside Nisha.

## What AI automation means

**Automation** means a computer carries out a task, or part of one, without a person doing each step. **AI automation** is automation where some steps use an AI model to read, classify, extract or draft text.

Take one email the firm might get:

> Subject: docs for this month
>
> Hi, sending the purchase bills from Mahavir Traders. Bank statement will follow Monday. Also, can I claim credit on the new fridge for the shop? Ramesh

A person reads this and knows three things: there are invoices attached, a statement is still to come, and there's a question that needs an answer. An AI step can be asked for the same, in named fields:

| Field | Value |
|---|---|
| type | invoice |
| has_question | yes |
| still_missing | bank statement |

Later steps can act on those fields. They add a row to a sheet with the client's name, apply an `invoice` label in Gmail and note that a statement is expected.

## Rules, AI and RPA

**Rule-based automation** follows instructions of the form "if this, then that". If the sender is `notices@example-bank.in`, apply the label "Bank". If the subject contains "statement", move the email to a folder. Rules are cheap, fast and predictable. You can read one and know exactly what it will do.

They fail when people don't write the way you expected. Ramesh's subject says "docs for this month". A rule looking for "invoice" or "bill" in the subject misses it, and you can't write a rule for every phrasing 320 clients might use.

An AI step handles varied wording much better, because it works from the meaning of the text. You pay for that with less certainty. It will sometimes be wrong while looking sure of itself, so its output needs checking. A good workflow uses rules wherever rules are enough and keeps AI for the parts that need reading. Checking that a total adds up is a rule. Finding the total on an invoice with an unfamiliar layout is a job for AI.

**RPA**, short for robotic process automation, is a third approach. A software robot clicks and types through screens the way a person would, for example copying figures from one window into an old accounting program that offers no other way to send data in. UiPath is one example of an RPA product. It's useful for systems you can't connect to directly, but a moved button or a redesigned screen can stop the robot. When two apps can pass data to each other directly, use that connection.

## The parts of any automation

Most automations you'll meet are built from four parts.

The **trigger** is the event that starts a run: a new email, a form submission or a time such as 10 am every weekday. The **steps** are the ordinary actions that follow, like saving an attachment or adding a row. **AI steps** are the ones where a model reads or writes something. **People** are the fourth part, and they're easy to leave off the diagram. Someone checks the uncertain cases, approves what goes out and gets told when a run fails.

For Ramesh's email, the trigger is its arrival. An AI step classifies it. Ordinary steps label it and log it. A staff member reads the question about the fridge and answers it.

## Four everyday examples from the firm

Sorting the inbox is the first. Each new email gets a type, a label and a line in a log, so staff open a sorted list.

Typing invoices is the second. The workflow reads a PDF, pulls out the supplier, GSTIN, date and amounts, and writes a row. Rows that don't add up go to a person.

The third is client questions such as "Which documents do you need from me this month?" An AI step can draft a reply from the firm's own answers and the client's filing status. A staff member reads it before it's sent.

The fourth is reminders. A few days before a due date, the workflow checks who hasn't sent their documents and messages them.

## What it can't do well

An AI step doesn't know what the firm knows unless you give it that information. It can't tell that a client always sends last month's statement by mistake, or that one supplier's handwritten bills need a second look.

It also makes errors of a particular kind. It might read a total of ₹11,800 as ₹1,18,000, or file a tax notice under "other". Professional judgement stays with people, too. Whether Ramesh can claim credit on that fridge depends on facts about the business, and a confident wrong answer could cost the client money.

Automations need upkeep as well. Apps change, passwords expire and a client starts sending photos instead of PDFs. Tools charge for usage, so a workflow that runs thousands of times a month has a running cost. And if a task happens twice a year, doing it by hand is usually cheaper.

## What you'll build

The course builds four automations for the firm, in this order:

1. **Inbox triage.** Classify each email as `invoice`, `bank_statement`, `question`, `urgent_notice` or `other`, label it and log it (lessons 4, 5 and 7).
2. **Invoice extraction.** Turn PDF invoices into checked rows in a sheet (lesson 6).
3. **Client-question assistant.** Draft answers from the firm's FAQ and the client's filing status, sent only after staff approve (lessons 8 and 10).
4. **Document reminders.** Send WhatsApp messages to opted-in clients before due dates (lesson 9).

Lesson 2 decides which to start with and how much time it could save. Lesson 3 picks the tool.

## Try this

Open your inbox or your WhatsApp and pick 10 recent messages that led to some work. For each, write the trigger, the steps you took and where you had to read and judge something. Mark each step as "rule", "AI" or "person". Then paste one message (with names and numbers removed) into a chat model and ask for its type and any missing item as named fields. Compare its answer with yours.

=== quick check
Q: A gym wants to send a receipt whenever a payment form is submitted with an amount. What does this need?
* A rule, since the trigger and the data are fixed
- An AI step, since each member pays a different amount
- RPA, since a receipt has to be produced as a document
> The form gives the amount in a known field, so nothing has to be read or interpreted. A simple rule is cheaper and more predictable.

Q: Parents email a school about fees, leave and transport in their own words. Where does an AI step help most?
- Recording the date and time at which each email arrived
- Saving each attachment into that month's shared folder
* Working out which of the three topics an email is about
> Sorting by meaning needs reading, which fixed rules do badly. Dates and file saving are ordinary steps.

Q: A workflow drafts answers to clients' tax questions. Which part should a person still do?
- Start each run by copying the new email into the tool
* Check the draft and decide whether it should be sent
- Retype the client's name into the log for every email
> Advice to a client needs professional judgement, and a confident wrong draft could cost money. Copying and retyping are what automation removes.
