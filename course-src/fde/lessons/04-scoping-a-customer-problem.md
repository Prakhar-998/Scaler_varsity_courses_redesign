---
title: Scoping a Customer Problem: From "We Want a Chatbot" to a Plan
slug: scoping-a-customer-problem
summary: How to turn a vague request into a scoped problem with a named user, a definition of done and a list of what you won't build, using the Sahyadri Freight case.
seo_title: Customer Discovery for Engineers: Scoping an AI Problem
seo_desc: Customer discovery for engineers, explained with one case: how to turn a vague AI chatbot request into a scoped problem with a clear definition of done.
keyword: customer discovery for engineers
---
## Meet Sahyadri Freight

From here to the last lesson, you'll work one case. **Sahyadri Freight** is a fictional but ordinary logistics company in Pune. It runs about 300 trucks and a warehouse in Chakan, and it moves parts for manufacturers across Maharashtra and Karnataka. It has bought your company's AI platform, and you're the forward deployed engineer sent to make it useful.

A support team of 12 spends most of the day on one kind of question: where is my shipment, and why is it late? To answer, they check three systems. The transport management system (TMS) holds bookings and shipment status and has an API. A GPS vendor's portal shows where trucks are, and its API limits how often you can call it. The third is an Excel sheet of delay reasons that the operations team updates by hand.

The request that reached you is one line long: "We want an AI chatbot."

## Don't scope from the request

**Customer discovery** is the work of finding out what problem the customer has before you decide what to build. It matters more for an FDE than for most engineers, because you're close enough to the buyer to build the wrong thing very fast.

"Chatbot" is a proposed solution. Someone saw a demo, or a competitor announced one, and the word stuck. If you accept it, you might spend six weeks on a polite chat window on Sahyadri's website that can't say where a single truck is.

So treat the request as a clue. Something is hurting enough that a company is willing to pay, and your job is to find out what, for whom, and how often.

## The first call

Your 9:30 am call is with Meera Kulkarni, the head of operations. Ask about events, because opinions about AI won't tell you much. "Tell me about the last shipment a customer chased you on" gets a far better answer than "What should the chatbot do?"

Meera describes a manufacturer in Aurangabad waiting for a consignment their assembly line needed that afternoon. They called, then emailed, then called Meera directly. The support executive had the truck's status from the TMS but not its location, and the reason for the delay (a breakdown) was in the Excel sheet under a slightly different shipment number.

One story like that tells you where the time goes. Follow it with questions about volume, consequences and history: how many such queries arrive, what happens when an answer is late or wrong, and what they've already tried.

## Sit with the people who do the work

The head of operations knows why the problem matters. The support team knows what it looks like. Ask to sit next to them for half a day, with Farhan Shaikh, the support team lead, pointing things out.

Watch one query from start to finish. The executive reads an email, hunts for the shipment number, searches the TMS, opens the GPS portal, types the vehicle number, switches to Excel, filters, and then writes a reply in their own words. Notice what nobody mentioned on the call. Some customers send a purchase order number instead of a shipment number. Some write in a mix of English and Hindi. Some delay reasons say only "veh issue".

Then ask for data. Farhan exports 200 recent tickets, and you read them yourself over an evening. It's dull work, and it's the most useful thing you'll do all week. In this sample, 140 are status or delay questions. The rest are billing disputes, damage claims, new booking requests and complaints about drivers.

Meera's team puts the volume at about 450 queries a day. If 70% are status questions and each takes around 10 minutes, that's a little over 50 hours of work a day, more than half of what 12 people have. These are estimates from one sample and one team's memory, so write them down as estimates and check them again later.

## Who, which questions, what good looks like

You can now answer the questions that turn a request into a scope.

The **user** is the support executive. This is the biggest decision in the document. A bot that talks to manufacturers directly sounds more impressive, but a wrong arrival time would reach the customer with nobody checking it. Starting with the support team means a person reads every answer, and you learn where the system fails while mistakes are still cheap.

The **questions** are two: where is this shipment, and why is it late. Anything else goes to the executive as it does today.

**Good** means the executive pastes in the query and gets a draft reply with the current status, last known location, expected arrival and the recorded delay reason, with the source of each. If a fact is missing or two systems disagree, the draft says so and doesn't guess.

## Write a definition of done

A **definition of done** is the test you and the customer agree on now, so that "is it finished?" has an answer later. Without one, the project ends when somebody gets tired or unhappy.

Make it something you can observe. For Sahyadri: the time to answer a status query falls from about 10 minutes to under 3, and on a set of past tickets the drafts meet an accuracy bar that Meera signs off before go-live. A draft that states a wrong location or an invented reason counts as a failure even if it reads well. Lesson 9 covers how to build that test set and set the bar.

## The one-page scope

Put it all on one page, because a ten-page document won't be read and an unread scope protects nobody.

| Part | Sahyadri, version one |
|---|---|
| Problem | Status and delay queries take about 10 minutes each across three systems |
| User | Support team of 12 |
| Questions covered | Where is my shipment? Why is it late? |
| Data | TMS, GPS vendor API, delay-reason Excel sheet |
| Done when | Under 3 minutes per query, accuracy bar signed off on past tickets |
| Out of scope | Customer-facing chat, billing, damage claims, new bookings, changing any record |
| Owners | Meera Kulkarni (sign-off), Farhan Shaikh (users) |
| Risks | Delay sheet is late or incomplete; GPS rate limits |

The out-of-scope row does the most work. Three weeks in, someone will ask, "Can it also raise the damage claim?" With the row in writing, you can say that's a good candidate for version two. Without it, you're arguing from memory, and you'll probably give in.

Send the page to Meera and ask her to correct it. Expect some disappointment, since she asked for a chatbot and you're offering a drafting tool for her own team. Explain the reason plainly: it removes the slow part first, with a person checking the output. Be just as plain about the sheet. If ops doesn't record a delay reason, no model can supply one.

## Try this

Take a vague request you've heard, such as "we need a dashboard" from your college fest committee or "automate the reports" at work. Ask the person for the last time the problem bit them. Then write the one-page scope with the same rows as the table. Spend the most effort on *done when* and *out of scope*, and show it to them. Note what they correct, because that's what you would have built wrong.

=== quick check
Q: A retailer says, "We need an AI dashboard." What should you do first?
- Sketch two or three dashboard layouts for them to pick from
* Ask about the last time they lacked a number they needed
- Request database access and see which charts it can support
> The dashboard is a proposed solution. A real recent event shows what the problem is, who has it and how often it happens.

Q: Why does version one for Sahyadri serve the support team and not the manufacturers?
- The manufacturers have no way of reaching a chat window today
- The support team's queries are simpler to understand
* A person checks each answer before a customer sees it
> A wrong arrival time sent straight to a customer is costly. With an executive in between, errors are caught while you're still learning.

Q: Which is the most useful definition of done for a tool that drafts leave-policy answers for an HR team?
* HR approves 90 of 100 past questions, with no invented rules
- The HR team agrees, after a week of use, that the tool is helpful
- The tool is deployed and every HR member has a login to it
> Done should be observable and agreed in advance. A login or a good feeling doesn't show that the answers are right.
