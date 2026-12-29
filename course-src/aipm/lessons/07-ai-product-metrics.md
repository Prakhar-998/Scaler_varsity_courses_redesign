---
title: AI Product Metrics: What to Measure and Why
slug: ai-product-metrics
summary: Measure an AI feature in four layers, from model quality to business results, with guardrails, and learn what to do when bookings rise but the problem stays.
seo_title: AI Product Metrics: A Four-Layer Framework
seo_desc: AI product metrics explained with one case: model quality, product use, business results and guardrails, with targets and a launch that looked good.
keyword: ai product metrics
---
## Why one number isn't enough

**AI product metrics** are the measures that show whether an AI feature works, gets used, helps the business and stays within safe limits. Each of those can fail while the others look fine. Smart Describe could suggest the right service almost every time and save nothing because nobody opens it. It could be popular and fast while professionals still arrive without the right part.

Sneha writes the metrics down before launch, in four layers. Each layer has an owner who can act on it, and each target is agreed before anyone sees results.

## The four layers

**Model quality** asks whether the suggestion is right. Farah measures it with evals: the 200 past requests with their real outcomes, run before every change to the prompt or model. The service type should be correct in at least 90% of cases and the likely issue acceptable in at least 75%, with each language within 5 points of English on service type. The free [AI Evals course](/varsity/blog/free-courses/ai-evals/) on Varsity shows how to build and grade a test set like this.

**Product metrics** ask what customers do. How many bookings go through Smart Describe? How often do people change the suggestion before confirming (the edit rate)? How long does it take to book?

**Business metrics** ask whether GharSeva is better off. Second visits come first. Support chats per booking come second: about 1,500 chats a day over 30 days is 45,000 a month, against 60,000 bookings, so the starting point is 0.75 chats per booking.

**Guardrails** are limits that must not be broken while the other numbers improve. Emergencies must reach the emergency screen, suggestions must arrive in time and complaints must not rise.

## The metrics table

| Layer | Metric | How it's counted | Target |
|---|---|---|---|
| Model | Service type correct | Test set of 200 | At least 90% |
| Model | Likely issue acceptable | Test set of 200 | At least 75% |
| Model | Gap between languages | Service type, each against English | Within 5 points |
| Product | Adoption | Bookings using Smart Describe ÷ all bookings | 40% (24,000 a month) |
| Product | Edit rate | Suggestions changed ÷ suggestions shown | Watch by language and service |
| Product | Time to book | Opening the app to Confirm | No slower than browsing |
| Business | Second-visit rate | Smart Describe jobs needing a return ÷ those jobs | 14% (from 18%) |
| Business | Support chats per booking | Chats ÷ bookings | No rise from 0.75 |
| Guardrail | Safety routing | Emergency test messages routed | 40 of 40 |
| Guardrail | Latency | Suggestions shown within 8 seconds | 95 in 100 |
| Guardrail | Complaints | Per 100 bookings, against a group without the feature | No higher |

The third column does real work. "Second-visit rate" sounds obvious until Arvind asks whether a return for an out-of-stock part counts, and how many days later a return still counts. Sneha writes both answers down and measures the old 18% the same way, or the comparison means nothing.

The edit rate has no target because it can be read two ways. A high rate may mean poor suggestions, or customers carefully fixing small things. A rate near zero may mean the suggestions are excellent, or that people tap Confirm without reading. Sneha reads a sample of edits each week to tell which.

## When the launch looks good and nothing changes

At the 25% stage, Sneha compares customers who have Smart Describe with customers who don't. After the first few weeks, the group with the feature is completing more bookings. Vikram is pleased. The second-visit rate, though, is 17.8% against 18.0% in the other group. Smart Describe exists to cut that number, and it has hardly moved.

Because second visits show up days after the booking, the good news arrived first. A team that reports only early numbers would have announced success and moved on.

Sneha and Farah pull 100 second visits from Smart Describe bookings and read the suggestion, the customer's final choice and the professional's note for each.

| What happened | Visits |
|---|---|
| Suggestion was right, professional didn't bring the listed part | 45 |
| Suggestion was wrong and the customer accepted it | 30 |
| Customer changed a correct suggestion to a wrong one | 15 |
| Fault could only be found on site | 10 |

The largest group had nothing to do with the model. Sneha rides along with a few professionals and finds the parts list buried under the address on their job screen. Some didn't trust it, having seen one odd suggestion early on. Arvind moves the list to the top and adds a "Parts packed" tick, and the operations team explains it at the weekly meeting.

For the customers who changed a correct suggestion, Meera finds that "Change" offered technical names many people couldn't tell apart. She rewrites the options as symptoms ("fan hums but doesn't turn"). The wrong suggestions go to Farah, who adds them to the test set.

These fixes should move the rate, but Sneha doesn't claim they have until new bookings have had time to produce returns. A better test score would have told her nothing about the 45 unpacked parts.

## Keeping the numbers honest

Don't compare people who used Smart Describe with people who didn't and call the gap its effect. Those who take the trouble to add a photo may have different problems from those who tap "AC service". Compare a group that was offered the feature with one that wasn't, which lesson 9 sets up.

Slice every metric by language, area and service type, since an average can hide one group doing badly. Keep a short list too. Sneha looks at adoption, edit rate and the guardrails daily, second visits weekly and the test set on every change. If a number would never change a decision, she drops it.

## Try this

Choose an AI feature you know, such as suggested replies in an email app. In a spreadsheet, make the four layers as rows and write one or two metrics for each, with how it's counted and a target. Then invent a situation where the product numbers rise while the business number stays flat. List three causes and the evidence that would separate them, and ask a chat model to suggest any you missed.

=== quick check
Q: A study app's AI hints are used more each week, but exam scores are flat. What should the PM do next?
- Report the rising use as proof that the hints are working
* Read sessions where students used hints and still failed
- Move to a larger model and wait for the scores to improve
> Use shows people open the feature, not that it helps. Reading real cases shows where the chain from hint to result breaks.

Q: A support bot's edit rate on its draft replies drops to almost zero. What does this tell you?
- The drafts are now accurate enough to send without any review
- The agents have stopped using the drafts that the bot writes
* Little, until someone checks whether agents read the drafts
> A low edit rate can mean good drafts or careless approval. Only looking at samples separates the two.

Q: Which of these is a guardrail metric for a loan assistant?
* Share of answers that wrongly promise approval
- Share of visitors who open the assistant at least once
- Number of loans completed by people who used it
> A guardrail is a limit that mustn't be broken while other numbers improve. The other two measure use and business results.
