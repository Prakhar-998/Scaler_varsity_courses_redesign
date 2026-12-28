---
title: Human in the Loop: Approvals, Errors and Testing
slug: human-in-the-loop
summary: Where a person should approve an automation, how to handle failed runs without sending anything twice, and what to test, log and check each week.
seo_title: Human in the Loop Automation: Approvals and Checks
seo_desc: Human in the loop automation explained: where people approve, how to add approval steps, handle errors and retries, test safely and monitor weekly.
keyword: human in the loop
---
## Where a person approves

Desai Patel & Associates now has four automations: inbox triage, invoice extraction, the question assistant and WhatsApp reminders. CA Hemant Desai's question is the same for each. What happens when it's wrong, and who finds out?

**Human in the loop** means a person checks or approves a step before its result takes effect. You don't want that everywhere. If Nisha has to approve every email label, she has swapped sorting for clicking. Put the approval where a mistake is costly or hard to undo: anything sent to a client, anything filed with the government and anything that moves money.

For the firm, that works out like this.

| Automation | What runs alone | What a person does |
|---|---|---|
| Inbox triage | Labels and logs each email | Reads `urgent_notice` and unknown ones the same day |
| Invoice extraction | Fills the sheet for rows that pass checks | Fixes rows in the review sheet and approves entries before any return is filed |
| Question assistant | Writes a draft | Approves, edits or rejects every draft |
| WhatsApp reminders | Sends a fixed template to clients with missing documents | Approves the wording, and checks the recipient list for the first few cycles |

An unsure email doesn't need a sign-off, only a reader. A tax notice labelled `other` is the risk here, so someone also skims the `other` pile once a day.

## Two ways to build an approval

The first is a message that waits. In n8n, the Gmail and Slack nodes have a "send and wait for response" operation. The assistant's draft goes to a staff member with the client's question and buttons to approve or decline. The workflow pauses there, and only an approval leads to the node that emails the client. Set a time limit on the wait, and make sure that running out of time sends nothing and tells someone.

The second is a review sheet. Each row holds the item, the reason it needs a look, a status column (`pending`, `approved`, `rejected`) and who decided. A second workflow picks up only approved rows. This suits invoices, where a staff member would sooner clear 20 rows in one sitting than answer 20 messages.

Show the reviewer what they need to judge. A draft reply should arrive with the question and the filing status it used. An invoice row should link to the PDF. Without the source, people approve whatever looks tidy.

## When a step fails

Runs fail for dull reasons: the model provider is busy, a login has expired, Google Sheets doesn't answer. n8n lets you set a node to retry a few times with a pause between tries, which clears most short outages.

For the failures that remain, build an **error workflow**. It starts with an Error Trigger node and sends Kunal a message with the workflow's name, the failed node, the error text and a link to the run. Then choose it as the error workflow in each automation's settings. n8n calls it for live runs, not for manual test runs, so check it once with a live run that you've broken on purpose on test data.

## Running twice must not send twice

Retries and re-runs bring a second problem. Suppose WhatsApp accepts a reminder, but the reply confirming it gets lost. The node reports an error, tries again, and the client has two messages.

A step is **idempotent** when running it again changes nothing that's already done. For sending, you get there with a key and a check. The key for a reminder is client, document and cycle, such as `C-014 | bank_statement | March`. Before sending, look for that key in the log. If it's there, skip. If not, write it with the status `sending`, send the message, then change the status to `sent`.

A row stuck on `sending` means nobody knows whether it went, so a person checks the chat before anything is sent again. Keep automatic retries off for the send step. This also means two copies of the workflow shouldn't run at the same moment, since both could check the log before either writes to it.

Triage needs the same care. Use each email's message ID as the key, so a re-run doesn't add a second row.

## Test before clients see it

Keep a set of sample inputs and run them after every change: an ordinary invoice, a scanned one, the tax notice that was once filed as `other`, the ₹11,800 bill that was read as ₹1,18,000, an email with no subject. Write down the right result for each.

Make a test client with Kunal's phone number and a spare email address. Point sends at the test client until Nisha is satisfied. For reminders, mark the test client's documents as uploaded, then run the workflow and confirm that nothing arrives.

## Log every run, then read the log

n8n's Executions list shows each run, though old runs may be deleted after a while depending on your settings. Keep your own log sheet too, with the time, automation, item ID, result and who approved it. Record IDs and statuses there, not document contents.

Every Monday, Nisha and Kunal spend half an hour on a few counts. In a five-day week of about 600 emails, 30 marked unknown is 5%. If that jumps to 75, something has changed, perhaps a new kind of email that needs its own rule. They also count invoices sent to review, drafts rejected or heavily edited, failed runs and rows stuck on `sending`. A count of zero deserves a look as well, because a trigger that stopped firing produces no errors.

## When an app changes

A renamed sheet column, an expired credential, a deleted Gmail label or a changed WhatsApp template can each break a workflow. Some fail loudly and reach the error workflow. Others carry on and write blanks, so add a check that stops the run when a required field is empty.

Write one page per automation: what it does, which accounts it uses, how to turn it off and how to do the job by hand meanwhile. Kunal is a trainee and will move on one day. Whoever takes over needs that page.

## Try this

Take any workflow you've built or sketched, or use a Google Form that emails a reply. List every step that sends or changes something. For each, decide whether a person approves it and what the key is that stops a repeat. Then add a `status` column to a test sheet and run the same input twice. The second run should do nothing.

=== quick check
Q: A gym automates payment refunds, class reminders and tagging of feedback forms. Which most needs approval before it happens?
- The tag added to each feedback form
- The reminder sent for a morning class
* The refund paid back to a member
> Money is costly to get back once it has gone. A wrong tag is easy to fix, and a reminder can use a fixed template.

Q: A workflow emails fee receipts and failed halfway through 200 students. What makes it safe to run again?
* It checks a log for each receipt ID before it sends
- It waits a full hour before starting on the list again
- It retries every failed email up to five more times
> The log shows which receipts already went, so the re-run skips them. Waiting or retrying does nothing to prevent repeats.

Q: A triage workflow usually logs 100 emails a day, and today it logged none, with no error. What should you do?
- Treat it as a quiet day, since no error alert came
* Check that the trigger and its login still work
- Raise the retry count on the step that adds the row
> A trigger that stops firing starts no runs, so nothing can fail or alert you. An unusual count is the signal.
