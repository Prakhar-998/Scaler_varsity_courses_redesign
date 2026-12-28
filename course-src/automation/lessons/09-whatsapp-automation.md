---
title: WhatsApp Automation for Document Reminders
slug: whatsapp-automation
summary: How to send WhatsApp reminders for missing documents the permitted way: the Business Platform, opt-in, approved templates and a workflow that doesn't send twice.
seo_title: WhatsApp Automation: A Guide to Reminder Workflows
seo_desc: WhatsApp automation explained for small firms: Business app vs Platform, opt-in, the 24-hour window, templates and a reminder workflow with checks.
keyword: whatsapp automation
---
## The app and the Platform

In the week before each GST due date, staff at Desai Patel & Associates spend about 6 hours chasing documents, much of it on WhatsApp. Many clients read a WhatsApp message long before they open an email.

There are two different products here. The **WhatsApp Business app** runs on a phone and suits a small business that types its own messages, with a few built-in conveniences. The **WhatsApp Business Platform**, also called the Cloud API, lets software send and receive messages. You use it through Meta directly or through a provider that adds its own dashboard and support. A workflow needs the Platform. Charges change and depend on how you connect, so check current pricing before you plan volumes.

You'll find unofficial tools that automate the ordinary app by imitating a person's clicks. Don't use them. They risk getting the firm's number banned, and that's the number clients already know.

## Permission and the 24-hour window

**Opt-in** means the client has agreed to receive your messages on WhatsApp. Having their number isn't agreement. Nisha adds a line to the client onboarding form ("I agree to receive document reminders on WhatsApp") and records the date and source in the client sheet. A client who says stop is marked as opted out the same day, and the workflow skips them.

When a client messages the firm, a **customer service window** opens for 24 hours from their last message. Inside it, the firm can reply freely. Outside it, the firm may only send a **message template**, a message submitted and approved in advance. A reminder usually goes to someone who hasn't written recently, so it has to be a template.

A template has fixed wording with numbered slots for the parts that change:

```
Hello {{1}}, this is Desai Patel & Associates.
We are yet to receive: {{2}}.
Your GST filing is due on {{3}}. Please send these soon so
we can file on time. Reply STOP to stop these reminders.
```

The workflow fills `{{1}}` with the client's name, `{{2}}` with the missing documents and `{{3}}` with the due date. Keep it short and factual, and leave amounts and PANs out. Phones get shared, and a lock screen can show the message to anyone nearby.

## The reminder workflow

Automation (d) reads a documents sheet with one row per client, document and filing cycle: `client_id`, `name`, `phone`, `opted_in`, `document`, `cycle`, `due_date` and `received_on`. A second tab, the send log, records what has gone out. The team enters due dates from the current GST calendar each month, since dates can change.

1. **Schedule Trigger**, once a day at 11 am. The next step continues only for cycles whose due date is 5 days away.
2. **Google Sheets** reads the rows for that cycle, at the moment of sending.
3. **If** nodes drop rows where `received_on` is filled, and set aside clients who haven't opted in for a phone call.
4. A check against the send log drops any client and document already reminded this cycle.
5. Group the remaining documents so each client gets one message. n8n's **Summarize** node can join the document names for a client.
6. **Loop Over Items** sends one template at a time through an **HTTP Request** node to the Cloud API or your provider, following their documentation. n8n also has a WhatsApp Business Cloud node for Meta's API.
7. Around each send, keep a log row for each document in that message: written as `sending` just before, changed to `sent` once the message is accepted.

Say the January cycle has 90 rows. Documents have arrived for 62, leaving 28. Of those, 3 belong to clients who haven't opted in and go on a call list. The other 25 go into messages, fewer than 25 of them if some clients are missing two things.

## The reminder sent twice

In Kunal's first test run, the log was written once, after all the messages had gone. The sheet connection failed at the end. He ran the workflow again, the log showed nothing, and every test number got the same reminder a second time.

Two changes fix it. Write the log inside the loop, one message at a time, and never leave it for the end. And before each send, look up the key made from client, document and cycle, such as `C-114 | bank_statement | January`. If it's already there, skip. A workflow that's safe to run twice is called **idempotent**.

The row goes in before the message for a reason. If you log only afterwards and that write fails, the message has gone with no record of it. A row left on `sending` tells a person to check the chat before anything is sent again (lesson 10 covers this). Also make sure that two copies of the workflow aren't both switched on, which is another easy way to double up.

A reminder to a client who has already sent the file is the other common complaint. It usually happens when the statement arrived by email yesterday and nobody filled `received_on`. Have the triage workflow flag incoming `bank_statement` and `invoice` emails for staff to tick off, and do that before 11 am.

## Replies, and respect for the client

A reply opens the 24-hour window. A **Webhook** trigger can receive incoming messages from the Platform or provider and pass questions to the assistant from lesson 8, which drafts an answer. A staff member approves it before it goes. If approval comes after the window has closed, a free reply is no longer allowed, so check the time of the client's last message before sending. The assistant's lookup must be filtered by the sender's phone number, matched to one client.

One reminder per document per cycle is the rule here. If nothing arrives, a person calls. Repeated automatic messages annoy people and can lead them to block the number. Send in working hours, never at night, and skip holidays your clients observe.

## Try this

In a Google Sheet, make ten made-up document rows: some received, some from clients who haven't opted in, one client with two missing files. Build the filters in Zapier, Make or n8n on a free plan or trial, and send the message to your own email in place of WhatsApp. Run it twice. The second run should send nothing. If it sends anything, find out which check let it through.

=== quick check
Q: A salon wants to message a customer who last wrote three weeks ago and has opted in. What can it send?
- Any message it likes, because the customer has opted in
- Nothing, until the customer writes to the salon again
* A pre-approved template, as the 24-hour window is closed
> Opt-in permits messaging, but outside the 24-hour window the message must be an approved template.

Q: A reminder workflow crashes halfway through and is run again. What prevents repeat messages?
* A log row for each send, checked before the next attempt
- A log written once, after every message has been sent out
- A longer gap between each message inside the send loop
> With a row per send, the second run can see who was already reminded. A log written at the end is lost in a crash.

Q: A gym's workflow builds its list of unpaid members on Monday and sends on Friday. What is the risk?
- The template approval runs out before Friday arrives
* Members who paid midweek still get asked to pay
- The messages fall outside the customer service window
> Read the status at the moment of sending. A list that is days old reminds people who have already done what you asked.
