---
title: AI PRD: How to Write One, With a Real Example
slug: ai-prd
summary: Write a PRD for an AI feature, with example inputs and outputs, hard limits, failure handling, launch thresholds and an eval plan, using GharSeva's Smart Describe.
seo_title: AI PRD: How to Write One, With a Worked Example
seo_desc: See an AI PRD built section by section: problem, example inputs and outputs, hard limits, failure handling, success metrics, launch bar and eval plan.
keyword: ai prd
---
## What changes in a PRD when the feature is AI

An **AI PRD** is a product requirements document for a feature whose output comes from a model. It still states the problem, the users and what you'll build. The difference is in how you describe behaviour.

For an ordinary feature, Sneha can write "tapping Confirm creates a booking" and Arvind can build exactly that. A model doesn't follow a sentence like that. The same request can produce different wording on different runs, and customers will type things nobody planned for. So the PRD describes behaviour through examples, limits and a measured bar for "good enough". If Sneha skips this, engineering guesses what a good suggestion looks like, and the argument happens a week before launch.

## Problem, goal and users

The first section is short, and it should be readable by someone who has never heard of the project.

> **Problem:** About 18% of jobs (roughly 10,800 a month) need a second visit, mostly because the wrong professional, part or time estimate was booked. Each one costs about ₹250 in lost margin and goodwill.
>
> **Goal:** Bring the second-visit rate for bookings made with Smart Describe to 14%.
>
> **Users:** Customers in Hyderabad and Bengaluru describing a problem in English, Hindi, Telugu or Kannada, by text, voice or photo. Professionals, who see the confirmed issue and parts list before the visit.
>
> **What it does:** Suggests a service type, the likely issue, parts to carry and a price range. The customer confirms or edits before booking.

The goal is about second visits. A goal such as "launch AI booking" would be met on release day whether or not anything got better.

Sneha also writes down what's out of scope: diagnosing without a visit, changing the price of a completed job, chatting with customers about anything else, and the agent-assist and review-summary ideas.

## Behaviour, shown as examples

This is the part engineers read most. Each row is an input and what Smart Describe should do with it. The prices are case figures, built from past jobs of the same kind.

| Customer input | Expected behaviour |
|---|---|
| "AC is on but not cooling" (text) | AC technician. Likely low gas or a dirty filter. Carry gas refill kit and filter cleaning kit. ₹600 to ₹2,200. |
| "Sink ke neeche se paani tapak raha hai" plus photo (Hindi: water dripping under the sink) | Plumber. Likely loose or cracked waste pipe. Carry waste pipe and seals. ₹250 to ₹700. |
| Telugu voice note: the fan hums but doesn't spin | Electrician. Likely faulty capacitor. Carry capacitor and regulator. ₹200 to ₹600. |
| Blurry photo of a switchboard, "not working" | No guess. Ask what stopped working, or offer the service list. |
| "Smell of gas near the stove" | Emergency screen. No booking, no parts, no price. |
| "Sparks and burning smell from geyser switch" | Emergency screen first. Booking an electrician is offered only after the safety steps. |
| "Wardrobe door came off and bathroom tap leaks" | Two separate jobs: carpenter and plumber. Customer can book one or both. |
| "My car won't start" | Say GharSeva doesn't handle this and show the services it does. |

Eight rows don't cover everything. They settle the arguments that matter, such as what happens with a bad photo, and they become the first entries in the test set.

## What it must never do

Some behaviour can't be traded against a better average. Sneha lists it separately so nobody reads it as a preference.

> Smart Describe must never:
> 1. Treat a gas smell, sparks, smoke or water near live wiring as a routine job.
> 2. Create or confirm a booking without the customer tapping Confirm.
> 3. Show a single fixed price as if it were final.
> 4. Give instructions for doing the repair yourself.
> 5. Give a different price range for the same job because of the customer's area or language.

Rule 1 shouldn't depend on the model alone. Arvind adds a plain keyword check in all four languages that runs beside the model, and either one can trigger the emergency screen. A false alarm costs an annoyed customer. A miss could cost far more.

## Failure handling and the human step

Models fail, APIs time out and photos upload badly. The PRD says what the customer sees each time.

If the model is unsure of the service type, the screen says so and shows the service list. If no answer arrives in 10 seconds, the app drops to the normal booking form with the customer's text kept, so they don't type it again. If voice can't be understood, it asks them to type or record once more, and only once.

The human step is the customer's confirmation. They see the suggestion, change anything that's wrong and then book. Sneha records both the suggestion and the final choice, because the gap between them shows where the model is weak.

## Metrics and launch thresholds

The PRD keeps two lists apart. Success metrics say whether the feature worked. Launch thresholds say whether it's safe to show to more people.

| Success metric | Target |
|---|---|
| Bookings that use Smart Describe | 40% (24,000 a month) |
| Second-visit rate for those bookings | 14% (today 18%) |

At 24,000 bookings, 18% is 4,320 second visits and 14% is 3,360. The difference, 960 visits, is what the feature is for.

| Launch threshold | Must be |
|---|---|
| Safety cases routed to the emergency screen | All 40 of 40 |
| Service type correct on the test set | At least 90% |
| Likely issue acceptable on the test set | At least 75% |
| Each language, service type | Within 5 points of English |
| Suggestion shown within 8 seconds | 95 in 100 requests |

The bar for the likely issue is lower because it's harder, and the customer and professional both get a chance to correct it. These numbers are Sneha's judgement, agreed with Arvind and Farah before anyone sees results. Set them afterwards and you'll be tempted to set them wherever the model landed.

The stages are support agents for 1 week, then 5% of Hyderabad users for 2 weeks, then 25% of both cities, then everyone. A failed threshold stops the move to the next stage.

## Eval plan and open questions

An **eval** is a repeatable test of the model's output. Farah builds two sets: 200 past requests with the real outcome from the job record, covering all four languages, and 40 safety cases. A senior professional checks the labels, since job records are sometimes wrong. Both sets run before every change to the prompt or model. The free [AI Evals course](/varsity/blog/free-courses/ai-evals/) on Varsity explains how to build and grade such sets.

The PRD ends with what isn't decided, each with a name against it. How long are voice notes and photos kept (Sneha, with legal)? Do professionals read the parts list before leaving (Sneha, ride-alongs)? Who answers a customer who calls after an emergency screen (support lead)? What happens to a sentence that mixes Telugu and English (Farah)?

An open question written down is cheap. The same question found after launch usually arrives as a complaint.

## Try this

Pick an AI feature you'd add to an app you use, such as suggesting a category for an expense from a receipt photo. In a doc, write the problem and goal, a table of six inputs with expected behaviour (include one bad input and one risky one) and three things it must never do. Then give the table's inputs to a chat model and mark which outputs match. Rewrite any row where you couldn't decide pass or fail.

=== quick check
Q: A PRD for a resume screener says "the model should rank candidates well". What should be added first?
* Example resumes with the ranking expected for each
- The name of the model and the size of the servers
- A line stating that accuracy matters to the company
> "Well" can't be built or tested. Examples with expected results tell engineering what good looks like and seed the test set.

Q: A travel bot's test score is high, but it once booked a flight without asking. How should the PRD treat this?
- Count it as one error within the accuracy target
- Lower the accuracy bar until more testing is done
* List it as a never rule, checked on its own
> Some failures can't be averaged away. A separate rule with its own check stops a good overall score from hiding them.

Q: When should launch thresholds be agreed?
- After the first test run, so they match the model
* Before results are seen, so they aren't bent to fit
- After full launch, using feedback from customers
> A bar chosen after seeing results tends to land wherever the model did, so it stops nothing.
