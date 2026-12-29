---
title: AI MVP: Prototype Before You Build
slug: ai-mvp
summary: Test an AI idea cheaply with a prompt and past data, a Wizard-of-Oz test and a small pilot, and see what each one can and can't tell you.
seo_title: AI MVP: How to Prototype Before You Build
seo_desc: Build an AI MVP the cheap way: test a prompt on 30 real cases, run a Wizard-of-Oz test with 50 customers, then a small pilot before writing real code.
keyword: ai mvp
---
## Why prototype first

An **AI MVP** (minimum viable product) is the smallest thing that tells you whether an AI feature is worth building. With ordinary features, you can often predict what the software will do and only need to learn whether people want it. With AI you have two unknowns: whether the model can do the job on your data, and whether people will use what it produces.

Building Smart Describe properly means app screens, voice upload, photo storage, the model connection and monitoring. Arvind puts that at several weeks of work. If the model can't tell an AC fault from a plumbing leak, or customers won't describe anything, Sneha wants to know before those weeks are spent. Sneha sets up three tests, each answering a different question.

## Test 1: a prompt and 30 real descriptions

The question here is narrow: can a model work out the service and the likely issue from how GharSeva customers write?

Farah pulls 30 past requests where the job record shows what was actually fixed. Farah removes names, phone numbers and addresses first. Sneha writes a prompt in a chat tool and runs each description through it, one at a time.

```
You help a home-services company in India. Services: electrician,
plumber, AC technician, carpenter.
Read the customer's problem and reply with:
1. Service
2. Likely issue (one line)
3. Parts to carry
If there is a gas smell, sparks or smoke, reply only EMERGENCY.
If you can't tell, reply NOT SURE and ask one question.

Customer: <paste description>
```

Sneha records each reply in a spreadsheet next to what the professional found. The service was right in 26 of 30, and the likely issue matched in 19 of 30.

The misses teach more than the score. Two "water leaking from AC" requests went to a plumber, though an AC technician had fixed both (a blocked drain pipe). Sneha adds a line about AC leaks to the prompt and reruns all 30, because a fix for one case can break another. The free [Prompt Engineering course](/varsity/blog/free-courses/prompt-engineering/) covers how to do this with care.

This test took a day. It says the idea isn't hopeless. It says little about voice, since all 30 were typed, and nothing about whether customers will like it.

## Test 2: Wizard of Oz with 50 customers

In a **Wizard-of-Oz test**, the customer uses what looks like a working feature while a person behind the screen produces the responses. It lets you study behaviour before the software exists.

Meera builds a simple form with a text box, a photo button and a "Suggest a service" button. When a customer submits it, a support agent reads the request, writes the suggestion and sends it back within about a minute. Customers are told that GharSeva is testing a new way to book and that the team may review their request. They aren't told a machine wrote it, because none did. Gas and spark reports go straight to the phone team.

Sneha runs it with 50 customers and watches what they do. One thing differs between customers: 25 are asked one follow-up question and 25 are asked three.

| What happened | One question | Three questions |
|---|---|---|
| Customers asked | 25 | 25 |
| Answered everything | 21 | 9 |

People with a leaking pipe don't want an interview. Sneha changes the design to ask at most one question, and only when the answer would change the service or a part.

Photos were the second lesson. 24 of the 50 added one. Of those, 14 were AC or plumbing problems, and the photo changed the agent's suggestion in 9 of them. The other 10 were electrical or carpentry, where it changed 2. So the app should ask for a photo mainly for AC and plumbing. That matters for money too, because requests with photos cost more (lesson 8 does the sums).

The agent's suggestions are better than a model's would be, so this test can't measure accuracy. It shows how people behave when a good suggestion appears.

## Test 3: a small pilot nobody sees

Arvind now connects the model to a basic script. For 100 new requests, customers book the normal way while the model produces a suggestion in the background that nobody outside the team sees. After each visit, Farah compares it with the job record.

This is sometimes called a **shadow test**. It uses fresh requests, including messy ones that nobody selected, and a wrong answer harms no one. The service type was right for 89 of the 100 and the likely issue was acceptable for 68.

Both are short of the PRD's launch bar (90% and 75%), and Sneha says so in the update to Vikram. The gap is small enough to work on, mostly through better instructions and examples of past jobs. Voice notes are still barely tested, so Sneha adds that to the risk list with Farah's name on it.

The shadow test can't show whether customers will accept or correct suggestions, since they never saw any. That's why the three tests don't replace each other, and why the staged launch still comes afterwards.

## Mistakes that fool teams

A common one is the hand-picked demo. Someone types "AC not cooling" into a chat tool, gets a tidy answer and shows Vikram. Real customers write "same problem again pls send same guy". Pick test inputs at random from real records, or at least include the ugly ones on purpose.

The next is judging on five tries. If a model is right 75% of the time, the chance of five correct answers in a row is about 24% (0.75 multiplied by itself five times). Roughly one demo in four would look perfect. Thirty cases is still small, but it's enough to show repeated kinds of failure.

A third is changing the prompt after seeing a miss and testing only that case. Keep the whole list and rerun it every time. Some teams also let the prototype become the product. The chat-tool prompt had no monitoring, no time limit and no handling for a failed photo upload, so it was never fit for customers.

Stop or change direction if a test says so. Had the first 30 cases come out at 12 right, Sneha would have looked at a simple menu with pictures of common faults, which needs no model at all.

## Try this

Choose a small AI idea, such as sorting messages from a housing society group into complaints, payments and notices. Collect 20 real or realistic messages with personal details removed, and label each yourself before you test. Run a prompt on all 20 in a chat model and record right or wrong in a spreadsheet. Then ask a friend to send you three requests and answer them by hand, Wizard-of-Oz style, noting where they hesitate or give up.

=== quick check
Q: A team wants to learn if users will act on AI-written meal plans, before building anything. What fits best?
- Run 500 old food logs through a model and score the plans
* Let a dietitian write plans behind a simple form
- Show five hand-picked sample plans to the investors
> The question is about user behaviour. A person behind the screen lets you watch it before the software exists.

Q: A founder tried an invoice reader on 4 clean PDFs and all worked. What is the main problem?
- Four files is fine, as long as each field was checked
- The test should have used a much larger model first
* The sample is tiny and doesn't look like real input
> Real invoices include phone photos, stamps and odd layouts. A few clean files can easily all pass by luck.

Q: What can a shadow test, with suggestions hidden from customers, not tell you?
* Whether customers would accept the suggestions
- Whether the suggestions match the job records
- Whether messy new requests confuse the model
> Customers never saw a suggestion, so their reaction to it is still unknown.
