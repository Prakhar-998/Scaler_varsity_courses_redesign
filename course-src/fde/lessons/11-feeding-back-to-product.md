---
title: Feeding Lessons Back to Your Product Team
slug: feeding-back-to-product
summary: What a forward deployed engineer should report back, how to write it so it gets acted on, and how to choose between custom code and a product feature.
seo_title: Product Feedback: How FDEs Get Issues Acted On
seo_desc: How forward deployed engineers write product feedback that gets acted on: what to report, custom code vs product feature, and avoiding forks.
keyword: product feedback
---
## The second half of the job

The assistant at Sahyadri Freight is running. You could call the work finished and move to the next customer. If you do, the next FDE at your company will hit the same problems, solve them again from scratch and maybe solve them worse.

You're the person at your company who has watched the platform meet a real business. Your product team has roadmaps, dashboards and support tickets, but they haven't sat beside a support agent in Pune and seen an answer get rewritten before it reached the customer. **Product feedback** from an FDE is that first-hand evidence, turned into something a product manager can act on.

## What's worth reporting

Report the places where you had to work around the platform, and the places where a customer's expectation and the product's behaviour didn't match. At Sahyadri, a list might look like this:

- You wrote your own retry, timeout and caching layer around the GPS vendor's rate-limited API.
- You built the handoff to a human yourself, including passing along what had already been checked.
- The delay sheet changes by hand through the day, and you had to write code to keep retrieval up to date with it.
- You wrote an eval script, because checking answers against real past tickets took more than the platform offered.
- Something took you two days that the documentation should have answered in ten minutes.

Include what worked, too. If tool calling handled the TMS lookup with no fuss, say so. It tells the team what to protect when they change things, and it makes your complaints easier to believe.

Leave out the things that were really yours to fix, such as a bug in your own code or a prompt you hadn't tested. And keep customer data out of the report. A product team doesn't need real shipment numbers, client names or phone numbers to understand a problem, and your agreement with the customer may not let you share them. Use made-up values that show the same shape.

## Write it so someone can act on it

"Retrieval is bad with spreadsheets" gets a sympathetic reaction and nothing else. Nobody can tell what's broken, how much it matters or how they'd know it was fixed.

A report that gets acted on answers five things: what you were trying to do, what happened, what you did instead, what it cost, and who else is likely to hit it. Here's a version for the delay sheet:

> **Goal:** answer "why is this shipment late?" using a spreadsheet the customer's ops team edits by hand many times a day.
> **Problem:** our ingestion handles uploaded files. It has no way to pick up changed rows from a live sheet, so answers used old delay reasons.
> **Workaround:** a script that re-reads the sheet on a schedule and replaces the changed rows. About two days to build and test, and the customer now has one more thing to run.
> **Impact:** without it, agents could give a customer a reason that was already out of date.
> **Who else:** any customer whose operational notes live in a spreadsheet.
> **What would help:** a connector that refreshes changed rows. I can demo the workaround.

The "who else" line does much of the work. A product team has to choose between many requests, and a problem that looks like one customer's quirk will lose to one that looks like a pattern. Be honest about it. If you've seen it once, write "seen once". If two other FDEs have hit it, name the accounts internally and ask them to add their notes.

Describe the problem before you propose a solution. You might be sure the answer is a spreadsheet connector, while an engineer on the platform knows that a general way to push row updates would solve yours and three others. Give your suggestion, and leave room for a better one.

Send it where the team actually looks, whether that's an issue tracker, a regular review or a named product manager. A long message in a chat channel is gone by Friday. Then follow up. If the answer is no, ask why and record it, so the next FDE doesn't spend an afternoon arguing the same point.

## Custom code or product feature?

Every workaround raises the same question: should this stay as code written for this customer, or go into the product?

Code that knows Sahyadri's business should stay with Sahyadri. The meaning of the columns in their delay sheet, the wording their support team likes, and the rule for when a delay is serious enough to escalate belong in their configuration and their integration code. Another logistics company will do all of these differently.

Code that any customer would need in much the same form is a candidate for the product. Retries with backoff, refreshing data that changes, passing context during a handoff and running a test set aren't about freight at all.

In between, wait. Building a general feature from one example usually produces something shaped exactly like that example, which the second customer can't use. Write your version cleanly, note that it might be general, and compare when another deployment needs it.

The tension here is real. Your customer wants it this week. Your product team might ship it next quarter, or never. You'll often build the stopgap, and you should, as long as it's written down as a stopgap with a plan for removing it.

## Don't fork the product

The tempting shortcut is to copy the platform's code, change the part that's in your way and deploy the copy for this one customer. This is a **fork**, and it feels great for about a month.

Then the platform ships a security fix, and someone has to port it by hand. A new model needs a change in the core code, and Sahyadri's copy doesn't have it. You move to another account, and the person who inherits it can't tell which differences were deliberate. Multiply that by ten customers and your company is maintaining ten products.

Keep customer-specific work outside the core: in configuration, in separate services that call the platform, or through the extension points it offers. If the only way to meet a requirement is to change the core, that is feedback in its most urgent form. Take it to the product team before you write the code.

Some of this will be frustrating. You'll report a gap, hear that it isn't a priority, and then get blamed by the customer for that gap. Tell the customer plainly what the product does today and what your workaround covers. Don't promise a roadmap date that isn't yours to give.

## Try this before the next lesson

Think of a tool you use often that forced you into a workaround: a college portal, an expense app, a library. Write it up using the five headings: goal, problem, workaround, impact, who else. Keep it under 150 words. Then ask whether a stranger on that product team could reproduce the problem from your note alone.

=== quick check
Q: You've met a gap once, at one customer, and aren't sure others need it. What's the sensible move?
- Ask product to build a general feature straight away
- Change the platform's core for that customer alone
* Build it cleanly as custom code and note the pattern
> One example is too little to design a general feature from. Keeping a clean custom version lets you compare when a second case appears.

Q: Which report is most likely to get acted on?
* The task, the failure, your workaround and its cost
- A strong request for the exact feature you have in mind
- A note that the customer was unhappy with the product
> A product team needs to know what broke, how much it cost and how to judge a fix. A feature name or a mood gives them none of that.

Q: Which of these belongs in Sahyadri's own code rather than the core product?
- Retrying an API call that was rate limited
* What each column in their delay sheet means
- Passing checked details on during a handoff
> Column meanings are specific to one company. Retries and handoffs are needs that many customers share.
