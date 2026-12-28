---
title: Workflow Automation: Triggers, Actions and Data
slug: workflow-automation
summary: The building blocks of any workflow (triggers, actions, data mapping, filters, branches and loops), used to build a first rule-based version of inbox triage.
seo_title: Workflow Automation: Triggers, Actions and Branches
seo_desc: Workflow automation explained for non-coders: triggers, actions, data mapping, JSON, filters, branches and loops, with a worked email triage example.
keyword: workflow automation
---
## A workflow on paper

**Workflow automation** means writing down the steps of a repeated job so that software runs them each time something happens. Nisha has already mapped the inbox as it works today: about 120 client emails a day, and two people spending 90 minutes each opening them, working out what they are and passing them on.

Before touching a tool, Nisha and Kunal draw the first version on a sheet of paper. It has no AI in it. An email arrives, a few fixed rules guess what kind it is, and one row is added to a Google Sheet. Building this plain version first teaches you the parts that every later automation reuses, in Zapier, Make, n8n or Power Automate alike.

## Triggers start the run

A **trigger** is the event that starts a workflow. Most tools offer four kinds:

| Trigger | Starts when | Example at the firm |
|---|---|---|
| App event | Something happens in a connected app | A new email reaches the shared inbox |
| Schedule | A set time arrives | Every morning at 9, list missing documents |
| Webhook | Another system sends data to a web address the tool gives you | A client portal reports a new upload |
| Form | Someone submits a form | A new client fills in their details |

For triage, the trigger is an app event: new email in the inbox. Some tools are told about it at once, and others check every few minutes. If yours checks every 5 minutes, an email can sit that long before anything happens. That's fine for sorting, and you should know it before promising anyone an instant reply.

## Actions and data mapping

Each step after the trigger is an **action**: add a row, apply a label, send a message. An action needs information, and it gets it from the steps before it. Connecting a value from one step to a box in the next is called **data mapping**.

Tools pass this information around as **JSON**, a way of writing data as named fields. Here is one email as the trigger might hand it over:

```
{
  "id": "msg-0412",
  "from": "accounts@shreeji-traders.example",
  "subject": "Invoice for November",
  "body": "Please find attached our invoice.",
  "attachments": ["INV-2291.pdf"],
  "received": "2026-12-14T10:42:00"
}
```

Each name on the left is a field, and the text on the right is its value. When you set up the sheet step, you point the column "Sender" at `from`, "Subject" at `subject` and "Received" at `received`. You map once, and every later email fills the same columns with its own values.

One email is one **item**. If the trigger picks up 8 new emails in one check, you have 8 items, each with the same field names. Get the mapping wrong and the error repeats on every item: map "Sender" to `subject` and you'll have a column full of subjects by lunch.

## Filters and branches

A **filter** lets an item continue only if it passes a test. The firm's newsletter subscriptions don't need a row, so a filter can drop anything from those addresses.

A **branch** sends items down different paths depending on a test. Kunal writes the triage rules in order, and the first one that matches wins:

1. Subject contains "notice": label `urgent_notice`.
2. Sender is a bank's statement address, or subject contains "statement": label `bank_statement`.
3. Subject contains "invoice" or "bill": label `invoice`.
4. Subject contains "query" or a question mark: label `question`.
5. Anything else: label `other`.

Order matters. "Notice about your invoice" matches rules 1 and 3, and rule 1 takes it. Whatever the label, the last action adds a row with the message ID, received time, sender, subject and label. Include the ID. If the workflow is run again on the same email, you can look the ID up and skip it, which prevents duplicate rows. Lesson 10 returns to this.

## Loops over many items

A **loop** repeats steps once for each item in a list. Many tools do this for you: give the sheet step 8 items and it adds 8 rows. You need to think about loops when one item contains a list. An email with three PDF attachments is one item, and saving each PDF separately means looping over the `attachments` list. Forget that, and only the first file may be saved, with nobody noticing until a return is being prepared.

## Test with sample data

Don't point a new workflow at the live inbox. Make up a handful of emails that look like real ones, with invented names and amounts, and send them to a test address. Run the workflow by hand and open each step to see what went in and what came out.

Include awkward cases: an empty subject, two attachments, a forwarded mail, a reply in a long thread. Then run the same email twice and check that you don't get two rows.

## Where the rules break

Kunal tries the rules on emails written the way clients write.

| Subject | What it really is | Rule result |
|---|---|---|
| Invoice for November | Invoice | `invoice` |
| pls find attached | Invoice | `other` |
| Fwd: FYI | Forwarded tax notice | `other` |
| Re: bill | Question about the firm's fee | `invoice` |

One of four is right. The words that tell you what an email is are often in the body or inside the attachment, and clients spell and phrase things in endless ways. You could keep adding keywords, but each new one catches some emails wrongly. "Bill" matches a purchase bill, a question about fees and an electricity complaint.

Rules still earn their place where the test is exact, such as a bank's fixed sender address. For reading what a person meant, you need a step that handles language, which is what lesson 5 adds to this same workflow.

## Try this

Take 10 recent emails from your own inbox and copy only their subjects into a Google Sheet, leaving out anything private. Write up to five keyword rules on paper, apply them by hand and mark each result right or wrong. Then build the simplest version in a free Zapier, Make or n8n account: new email with a chosen label or subject word, then add a row. Check current free limits before you switch it on.

=== quick check
Q: A gym's workflow adds a row for each sign-up form. The "Phone" column is filled with email addresses. What's the likely cause?
- The trigger checks for new forms too rarely to keep up
* The sheet step maps the email field into that column
- A filter is letting some incomplete sign-ups through
> Data mapping decides which field fills which column. A wrong mapping repeats the same mistake on every item.

Q: Rules run in order and the first match wins. "Fee" means `question`, and "notice" means `urgent_notice`. Where should the "notice" rule go?
- Below the fee rule, so fee questions are caught early
- In either place, since both rules get checked anyway
* Above the fee rule, so a fee notice is flagged urgent
> Only the first matching rule applies. Putting the costlier case first stops an urgent notice being filed as an ordinary question.

Q: One supplier email carries four PDFs, and only one gets saved to Drive. What is missing?
* A loop over the list of attachments in that email
- A schedule trigger that runs once more each evening
- A branch that sends PDF emails down their own path
> The email is one item holding a list of files. The save step has to repeat for each file in that list.
