---
title: From Demo to Production
slug: from-demo-to-production
summary: What it takes to turn a working demo into something a support team relies on: monitoring, cost per query, fallbacks, a small first rollout, runbooks and a clean handover.
seo_title: AI Deployment: How to Get From Demo to Production
seo_desc: AI deployment in practice: monitoring, cost per query, fallbacks, human handoff, a phased rollout, runbooks and handover, using one worked case.
keyword: ai deployment
---
## A demo and a deployment are different jobs

A demo has to work once, while you're watching. You pick the shipment number, you know the GPS vendor is up, and if something looks odd you say "let me try that again".

A deployment has to work at 7:45 pm on the last day of the month, when a manufacturer's dispatch manager is shouting about a late consignment, the newest person on the support team is typing the query, and you're on a train with no signal. **Production** is the point where people depend on the system and you aren't there to explain it.

At Sahyadri Freight, the assistant now does its narrow job: it pulls the shipment's status from the TMS, gets the truck's position from the GPS vendor, looks up the delay reason from the ops team's sheet, and puts together an answer. When it can't, a person takes over. It has passed the checks you agreed with them in evaluation. That tells you it can give good answers. It says little about what happens when the things around it break.

## Decide what happens when a part fails

The assistant depends on four things it doesn't control: the model, the TMS, the GPS portal and a spreadsheet that people edit by hand. Each will fail at some point. For each one, decide in advance what the agent sees.

| What fails | What the assistant does |
|---|---|
| GPS API times out or hits its rate limit | Shows the last known position with its time, clearly marked as old |
| TMS is down | Says it can't check the shipment and hands off |
| No delay reason in the sheet | Says no reason is recorded yet, and never guesses one |
| Model call fails or takes too long | Shows the raw status and position without a written answer |

A **fallback** is this planned, smaller behaviour. The third row matters most. A model asked why a truck is late, with nothing to go on, can produce a believable reason such as traffic on the ghat section. The support agent repeats it to the customer, the real cause turns out to be a breakdown, and Sahyadri has now told a client something false. An honest "no reason recorded" costs one phone call to ops.

The **human handoff** needs the same care. When the assistant gives up, the person shouldn't have to start from zero. Pass along the question, the shipment number, what was already checked, what came back and why it stopped. If a handoff means retyping everything, agents will stop using the assistant and go back to their three open tabs, and you can't blame them.

## Monitor what the customer would complain about

Server uptime is easy to measure and tells you very little here. The service can be up all day while every GPS position it shows is three hours old. Log each query with the data each tool returned, the answer, the time taken, the tokens used and whether it was handed off. Follow the data rules you settled earlier: keep what you need for debugging, limit who can read it and delete it on schedule.

Then watch a short list of signals:

- **Handoff rate.** A sudden rise usually means a data source has changed or broken.
- **Failed and slow tool calls,** counted separately for the TMS and the GPS API.
- **Answers that agents mark as wrong.** Give them a one-click way to do it, with an optional line of text.
- **Time to answer.** Someone with a customer on the phone won't wait long.
- **Age of the delay sheet.** If nobody has updated it since yesterday morning, the answers are going stale even though nothing has errored.

Set an alert only where someone will act on it, and name that someone. An alert that lands in a shared channel and gets ignored is worse than none, because everyone believes the system is being watched.

Also read a handful of real answers every week. Numbers won't show you that the assistant is technically correct and useless, for example by giving a truck's coordinates when the customer wants to know which town it's near and when it'll arrive.

## Know your cost per query

Someone at Sahyadri will ask what this costs to run, and "it depends" won't do. **Cost per query** is the model charges plus any paid API calls for one question, and you can work it out from your logs.

Here's the method with made-up prices, so use your provider's current ones. Suppose a query uses 3,000 input tokens and 300 output tokens, at ₹200 per million input tokens and ₹800 per million output tokens. Input costs 60 paise and output 24 paise, so 84 paise a query. At about 450 queries a day, that's roughly ₹380 a day.

If the number is too high, look at the input first. Sending the whole delay sheet with every question, which was fine in your prototype, is the usual waste. Send only the rows for that shipment. Cache GPS positions for a short while so five questions about one truck don't become five API calls. Try a smaller model, then rerun your test set before you switch. Put a daily spending cap and a per-query limit on tool calls in the code, so a bug can't run up a bill overnight.

## Roll out to a few people first

Don't switch on all 12 agents on Monday. Start with two or three: ideally one experienced agent who'll spot a wrong answer instantly, and one newer one who'll show you where the screen is confusing. They keep the old systems open and check answers against them.

Before the pilot starts, agree with Farhan, the support lead, what would let you widen it and what would make you pause. For instance: widen after a week with no invented delay reasons and no wrong delivery status, pause the same day if either happens. Writing this down now stops the decision from being made on mood later.

Sit next to the pilot agents for at least a day. You'll see things no log records, such as someone copying the answer into WhatsApp and deleting half of it because it's too formal.

## Runbooks, handover and documentation

A **runbook** is a short set of instructions for a specific problem, written for someone who didn't build the system and is under pressure. Each one says how you'd notice, what to check, what to do and who to call. Sahyadri needs at least these: the GPS API is failing, the assistant is giving wrong answers, costs have jumped, and how to turn the assistant off. That last one should be a single switch that sends everyone back to the old process.

Handover is done when the customer's people can run the system without messaging you. Name an owner on their side for the service, and another for the delay sheet, since the answers are only as good as what ops types into it. Document what the system does, what it deliberately doesn't do, where the data comes from, how credentials are renewed and how to run the test set. Then have their engineer follow the runbook for the GPS failure while you watch and stay quiet. Every place they get stuck is a gap in your document.

This stage is slow and unglamorous, and it often falls to you alone while your company is already asking about the next customer. Protect the time anyway. A deployment that only you understand means your phone keeps ringing for months.

## Try this before the next lesson

Take any project of yours that calls an external API or a model. Write a runbook for one failure: the API returns errors for an hour. Say how you'd notice, what the user sees, what you'd do and how you'd know it had recovered. Then give it to a friend and ask them to follow it without your help.

=== quick check
Q: The delay sheet has no entry for a late shipment. What should the assistant do?
* Say no reason is recorded and hand off if needed
- Suggest the most common reason from older entries
- Leave the delay out and report only the location
> A guessed reason becomes a false statement to Sahyadri's customer. Saying it isn't recorded is honest and tells the agent to ask ops.

Q: Your service shows full uptime, yet agents say locations are often hours old. What was missing from monitoring?
- A faster server to host the assistant on
* A check on how old the returned data is
- A larger model to read the GPS response
> Uptime only shows the service is running. Stale data raises no error, so you have to measure its age.

Q: Which is the best sign that handover is complete?
- You've shared a detailed architecture document
- Their team attended a full training session
* Their engineer fixes a failure using the runbook
> Documents and training are inputs. Handover works when their people can deal with a problem without you.
