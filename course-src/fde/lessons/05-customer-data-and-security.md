---
title: Working With Customer Data Without Getting It Wrong
slug: working-with-customer-data
summary: How a forward deployed engineer asks for access, handles personal data, separates test from production and logs safely, applied to Sahyadri Freight's three systems.
seo_title: Customer Data Security for Forward Deployed Engineers
seo_desc: Customer data security for field engineers: access requests, least privilege, test data, PII, the DPDP Act, safe logging and mistakes you must avoid.
keyword: customer data security
---
## You're a guest in their systems

As an FDE you'll often get closer to a company's data than most of its own employees. That trust is why the customer can move fast with you, and one careless afternoon can end it.

**Customer data security** means making sure data is seen only by the people and programs that need it, for the purpose it was shared, and that you can show this afterwards. Much of it is plain habit. The hard part is keeping the habit on a Friday when the demo is on Monday and access still hasn't arrived.

At Sahyadri Freight, the scope from lesson 4 needs three sources: the TMS, the GPS vendor's API and the delay-reason Excel sheet. Each one is a separate request with a separate risk.

## Ask for exactly what you need

**Least privilege** means every account, key and program gets the smallest access that lets it do its job. The reason is practical: when something goes wrong (a leaked key, a bug, a model that asks for the wrong thing), the damage can only be as large as the access.

Your first instinct may be to ask Nikhil Joshi, Sahyadri's IT administrator, for an admin login "so we're not blocked". Don't. An admin login can edit bookings and delete records, and your tool only needs to read a shipment's status. Send a request that a cautious person can approve quickly:

| Source | Access to request | What you don't need |
|---|---|---|
| TMS | Read-only API key for shipment status, route and vehicle | Billing, rate cards, any write access |
| GPS vendor | Separate API key for location by vehicle number | The portal's admin account, long location history |
| Delay sheet | Read access to a copy refreshed from the ops file | Edit rights on the file ops works in |

Say why you need each item, how long you need it and who on your side will hold it. Use named accounts or keys issued to your project, never a password borrowed from someone in the support team. With a borrowed login, the audit trail says a support executive pulled 5,000 records at 2 am, and nobody can tell that it was your script.

Keys go in a secrets manager or in environment variables on the approved machine. They don't go in code, a chat message or a slide. Agree on the day they'll be revoked.

## Test data and production data

**Production data** is the live data the business runs on. Test data is a stand-in you can break, share with a teammate and print without hurting anyone.

Build against test data first. If Sahyadri's TMS has a sandbox, use it. Many mid-size companies don't have one, so ask for a masked export instead: real structure and real mess, with names and phone numbers replaced. The mess matters. Invented data tends to be clean, and your tool will then fail on the first delay note that says "veh issue" with no date.

Later you'll need real records, to check that answers are right. Do that inside the customer's environment, or in one they've approved in writing, with read-only access and a named reason.

## Know which data is about people

**PII** (personally identifiable information) is anything that identifies a person, directly or when combined with other fields. A logistics dataset looks like it's about boxes and trucks, but look closer.

Sahyadri's TMS records include driver names and mobile numbers, and contact details for people at the manufacturers. The GPS feed shows where a particular driver was at a particular time. The delay sheet is free text, so it can hold anything, including a note that a driver was taken to hospital.

India's Digital Personal Data Protection Act, 2023 (the DPDP Act) governs digital personal data. In general terms, it expects a lawful basis for using the data, such as consent, **purpose limitation** (use it only for the reason it was collected) and **data minimisation** (don't take more than the purpose needs). You aren't the lawyer, and you shouldn't act as one. Ask who at Sahyadri handles privacy, tell them which fields you'll process and where they'll go, and let them decide what's allowed. Your contract and the customer's own policies may be stricter than the law.

Minimisation is also the easiest protection you have. To answer "where is my shipment", the model needs the shipment number, status, location, expected arrival and delay reason. It doesn't need the driver's phone number, so strip it in your code before the text reaches the model. A field you never send can't leak into a reply.

## Where the data travels

With an AI product, data takes an extra trip. Text from the customer's systems goes into a prompt, and the prompt goes to a model running somewhere.

Find out where that is, how long requests are stored and whether they're used for training. Get the answers from your company's actual terms, not from memory, and give them to Sahyadri in writing. Some customers need data to stay in a particular region, and it's far cheaper to learn that now than after the build.

## Log enough, and no more

You need logs. When a draft gives the wrong arrival time, you have to see what the model was given. But a log that stores every full prompt becomes a second copy of the customer's database, usually with weaker controls.

For each request, record who asked, when, which shipment, which sources were called, whether they succeeded, and the reply. Mask phone numbers and names. If you need full prompts while debugging, keep them in the customer's environment, restrict who can read them and delete them after a set period. Never log keys or tokens.

## What you never do

Don't copy production data to your laptop. It feels harmless because you're only debugging, but laptops get lost, sync to personal cloud drives and keep files long after the project ends. Work where the data already lives.

The same rule covers its close relatives: pasting customer records into a public AI tool, mailing an export to your personal address, sharing a screenshot with real phone numbers in a group chat, or reusing one customer's data to demo to another.

If you do slip, say so the same day, to your own lead and through the agreed contact at the customer. A reported mistake can usually be contained. A hidden one that surfaces months later costs the account, and reasonably so.

Expect all this to be slow. Access can take two weeks while you sit with a deadline. Raise it early, give Meera Kulkarni the list of what's pending and who's holding it, and keep building on the masked export meanwhile.

## Try this

Pick an app or a college or office system you know well. List five fields it stores, and mark which identify a person. Then imagine building an assistant that answers one question from it. Write the access request: which fields, read or write, for how long, and why. Cross out every field the answer can be produced without.

=== quick check
Q: A clinic wants a tool that tells callers their appointment time. What access should you request?
- An admin login, so later features don't need new approval
* Read-only access to the appointment fields the reply needs
- A full database export, so you can work on it offline
> Least privilege limits the damage a bug or leaked key can do. The tool only reads appointment details, so that's all it should reach.

Q: A bug shows up only on real records and the demo is tomorrow. What's the right move?
- Copy the affected rows to your laptop and delete them later
- Paste the failing record into a public AI tool to find the cause
* Debug inside the customer's approved environment
> A deadline doesn't change where the data may go. Debug where it already lives, under the access and controls the customer agreed to.

Q: Your tool drafts delivery updates. What should happen to the driver's phone number in the source record?
* Remove it in code before the record goes to the model
- Send it, and tell the model in the prompt not to repeat it
- Send it, and check the replies each week for leaked numbers
> The reply doesn't need the number. A prompt instruction can be ignored, but a field that is never sent can't appear in an answer.
