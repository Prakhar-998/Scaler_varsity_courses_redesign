---
title: AI Product Launch: A Staged Rollout Plan
slug: ai-product-launch
summary: Launch an AI feature in stages with a kill switch, daily checks, go or no-go thresholds, an A/B test and an incident plan.
seo_title: AI Product Launch: Staged Rollout Plan and Checks
seo_desc: Plan an AI product launch with stages, feature flags, a kill switch, go or no-go thresholds, an A/B test and an incident playbook, using a real case.
keyword: ai product launch
---
## Why launch in stages

An **AI product launch** is the controlled release of a feature whose behaviour you can't fully predict. Test sets cover the inputs you thought of. Real customers send a video of a ceiling fan's noise described in two languages, a photo taken in the dark and messages nobody imagined. If everyone gets the feature on day one, everyone meets the first serious mistake together, and the usual result is a hurried rollback.

A staged rollout lets the mistakes show up while few people are affected. Sneha's plan has four stages, and each one answers a different question.

| Stage | Who gets it | How long | What it should show |
|---|---|---|---|
| 1 | Support agents (internal) | 1 week | Obvious failures and awkward screens |
| 2 | 5% of Hyderabad users | 2 weeks | Behaviour on real inputs: safety, speed, languages |
| 3 | 25% of users in both cities | Until the sample is large enough | Whether second visits fall |
| 4 | Everyone | Ongoing | Whether it holds up at full volume |

## Flag and kill switch

A **feature flag** is a setting that controls who sees a feature without releasing a new version of the app. Arvind uses it to move from 5% to 25%. A **kill switch** turns the feature off for everyone at once. When it's off, customers get the ordinary booking form, which still exists beside Smart Describe.

Arvind also keeps the previous prompt and model settings, so a bad change can be undone without turning everything off. Both are tested before stage 1, on a real phone. Sneha writes down who may use the kill switch: Arvind, Sneha and whoever is on call, with no approval meeting needed first.

## Go or no-go

The PRD from lesson 4 already holds the thresholds. Stage 1 can't start until the model meets them on the test set: service type at least 90%, likely issue at least 75%, each language within 5 points of English and all 40 safety cases routed to the emergency screen. A suggestion must appear within 8 seconds for 95 requests in 100.

Each later stage adds live checks. To leave stage 2 there must be no missed emergency, speed within the limit, no language or service doing much worse than the rest and no rise in complaints. To leave stage 3, the second-visit rate must be clearly lower than in the comparison group. A failed check holds the stage, and Vikram agreed to that in writing before launch, when it was easy to agree.

## What to watch every day

Sneha keeps one page that takes ten minutes to read:

1. Every conversation that reached the emergency screen, and a search of booking notes for gas or spark words that didn't.
2. Timeouts, errors and the share of suggestions shown within 8 seconds.
3. Edit rate by language, input type and service.
4. New complaints and support chats that mention the suggestion.
5. The day's model cost. At full target use that is about ₹800 a day, so ₹2,000 would need explaining.

Ten suggestions picked at random get read as well. Numbers can look steady while the answers are odd.

## The Telugu voice problem

In the first week at 5%, overall figures look fine. The slice by language doesn't. Customers change the suggested service in 34 of 100 Telugu voice requests, against 12 of 100 typed ones. Farah listens to the recordings and compares them with the transcripts. Words for appliance parts, often English words inside a Telugu sentence, are being written down wrongly, and the model then reasons correctly from the wrong text.

The test set had missed it because most of its Telugu cases were typed. Sneha holds the rollout at 5%. Farah changes how speech is turned into text, adds the failed recordings to the test set and reruns everything. The screen already shows the words it heard. Meera makes them larger and easier to correct. Only when Telugu voice sits within 5 points of English on service type does stage 3 begin. The delay costs some days, and it is far cheaper than finding the fault with 25% of two cities using it.

## The A/B test

An **A/B test** splits users at random into two groups and compares them. At stage 3, group A is offered Smart Describe and group B, of the same size, books as before. Sneha splits by user, so one person doesn't get different screens on different days.

The main measure is the second-visit rate across all bookings in each group. Counting only those who used the feature would compare people who chose it with people who didn't. This changes the expected gap. If 40% of group A use it and their rate falls to 14% while the rest stay at 18%, group A's rate is 0.4 × 14 + 0.6 × 18 = 16.4%, against 18% in group B.

A gap of 1.6 points needs a fairly large sample. A standard sample size calculator, at the usual 95% confidence and 80% power, asks for roughly 9,000 bookings in each group. At 25% of 2,000 daily bookings (500 a day), that is about 18 days, plus the wait for return visits to show up. This is why stage 2 doesn't try to judge second visits: it's too small.

Stage 3 is where lesson 7's surprise appears: bookings rise and second visits barely move. The plan holds the stage until the causes are fixed and new bookings have been measured.

## When something goes wrong

Sneha writes the incident playbook before launch, on one page. A missed emergency or leaked personal data means the kill switch first and questions afterwards. A wrong price range in one area, or a language doing badly, means holding the stage and fixing it within days.

For any serious incident, the on-call person switches off or rolls back, tells Sneha, and the support lead contacts affected customers. Afterwards the team records what happened and adds the input to the test set. A named owner for each step matters more than the wording.

## Tell the people around the feature

Support agents get a short guide before stage 2: what Smart Describe does, how to override a suggestion and what to say when a customer asks why the price differed from the range. Professionals need to hear that the parts list is a suggestion, that their job note matters and how to mark it wrong. If they first meet it on a customer's doorstep, they'll distrust it.

## After launch

Stage 4 isn't the end. Each week Sneha reads a sample of corrected suggestions, Farah adds new failures to the test set and both run it before any change. The free [AI Evals course](/varsity/blog/free-courses/ai-evals/) on Varsity covers this monitoring loop in depth. Model providers update and retire models, so plan time to retest.

## Try this

Plan the launch of a small AI feature, such as suggested replies for a college helpdesk. In a doc, write three or four stages with who gets each, two go or no-go thresholds per stage, the kill switch owner and five daily checks. Then ask a chat model to act as an angry user on launch day and describe three failures. See whether your plan would catch each one, and add the checks it missed.

=== quick check
Q: At the 5% stage, a feature's overall numbers are good but one language does much worse. What should the team do?
* Hold at 5% and fix that language before widening
- Widen to 25%, since the average is above the target
- Remove that language and launch to everyone else
> An average can hide one group being served badly. Widening multiplies the harm, and dropping the language leaves those users out.

Q: A new AI search gives offensive results to some users. What should the on-call person do first?
- Call a meeting to decide whether it is serious enough
- Gather more examples for a few days to find a pattern
* Turn the feature off with the kill switch, then look
> For serious harm, stopping it comes first. The investigation is easier once no more users are exposed.

Q: In an A/B test, why compare all bookings in each group and not only those that used the feature?
- It makes the gap between the two groups look larger
* People who choose to use it may differ from the rest
- It lets the test finish with far fewer bookings in all
> Comparing randomly split groups keeps them alike. Picking only users mixes the feature's effect with the kind of person who chose it.
