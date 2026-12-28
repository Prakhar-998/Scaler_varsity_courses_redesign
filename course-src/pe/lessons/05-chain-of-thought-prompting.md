---
title: Chain-of-Thought Prompting: Ask for the Working
slug: chain-of-thought-prompting
summary: How asking a model to show its working can fix wrong answers, why reasoning models need it less, and how to keep the working away from customers.
seo_title: Chain of Thought Prompting: A Practical Guide
seo_desc: Chain of thought prompting explained with a refund example: when asking for step-by-step working helps, when it doesn't, and how to hide it from users.
keyword: chain of thought prompting
---
## What chain-of-thought prompting is

**Chain-of-thought prompting** means asking a model to write out the steps that lead to an answer before it gives the answer. Researchers at Google described the technique in 2022, and in its simplest form it's one extra line in your prompt, such as "Work through this step by step."

It helps because of how a model writes. It produces one token at a time, and each new token is predicted from everything before it, including what the model has already written. If the first thing it has to write is "Yes" or "No", it must settle the question right there. If it writes the dates and the count first, the verdict can be built on them. The working is the model's scratch paper.

## A refund question that goes wrong

At Kesar Naturals, a refund is allowed within 7 days of delivery if the product is unopened. Damaged items are replaced. You're drafting replies, and this message arrives:

```text
Hi, I ordered the kesar face oil on 24 December and it reached me on
28 December. I haven't opened it. My mother already uses one so I'd
like a refund. Please process.
```

Today is 5 January. You paste it into a chat model with the rule and ask for a fast verdict.

```text
Rule: refunds are allowed within 7 days of delivery if the product
is unopened.
Today is 5 January.
Can this customer get a refund? Answer with one word, Yes or No.

Message: """(the message above)"""
```

```text
Yes
```

That's wrong. Delivery was on 28 December, so day 7 was 4 January, and the request is one day late. A model pushed to answer in one word can slip like this, because the message feels like an easy yes: unopened, polite, recent. Many models will get it right, especially newer ones, but you can't tell from a bare "Yes" whether any counting happened.

Now change only the instruction about the answer.

```text
Before deciding, write:
1. The delivery date (not the order date).
2. The last day a refund can be requested.
3. Today's date, and whether it is after that last day.
4. Whether the product is unopened.
Then give the verdict on its own line.
```

```text
1. Delivered: 28 December.
2. Last day: 28 December + 7 days = 4 January.
3. Today is 5 January, which is after 4 January.
4. The customer says it is unopened.
Verdict: No refund. The request is one day outside the window.
```

Two things improved. The answer is right, and you can check it in five seconds. If the model had picked up the order date by mistake, line 1 would show it.

Notice that the prompt also supplied today's date. A model doesn't reliably know what day it is, and no amount of careful reasoning will recover a fact that isn't in front of it.

## Say which steps you want

"Think step by step" leaves the model to choose the steps. That's fine for a maths puzzle. For a business rule, you usually know which checks matter, so name them, as the numbered prompt above does. Named steps stop the model skipping the awkward one, here the difference between order date and delivery date, and they give every answer the same shape, which makes twenty of them quick to scan.

Keep the list short. Four checks that map onto the rule are useful. Fifteen instructions on how to reason will bury the rule itself.

The same move works outside refunds. Ask for the figures before the total, or the two options compared on the same points before the recommendation. The order matters: if you ask for the verdict first and the explanation second, the model commits to an answer and then writes a case for it.

## Reasoning models changed the advice

Many current models are **reasoning models**. They work through a problem internally before they reply, sometimes behind a "thinking" indicator, without being asked. For these, adding "think step by step" does much less than it used to, because they're already doing it.

What still helps is asking for something you can review. A short request is enough:

```text
Give the verdict, then list the dates and the rule you used,
in no more than three lines.
```

You get a compact record without a page of narration. This also works as an instruction to check: "Before answering, confirm that you counted from the delivery date." If you know the mistake that's likely, point at it.

Treat the written working with some care. It's text the model generated, and it isn't guaranteed to be a faithful account of how the answer was reached. A tidy explanation can sit under a wrong verdict, so check the facts in it against the source message.

## Keep the working away from the customer

Your colleague might want to see "request is one day outside the window". The customer shouldn't receive a numbered audit of their own message. Ask for the two parts separately, with labels:

```text
First write your checks inside <working> tags.
Then write the reply to the customer inside <reply> tags.
The reply must be warm, under 80 words, and must not mention
the tags or the checks.
```

```text
<working>
Delivered 28 December. Window closed 4 January. Today is 5 January.
Unopened. Not eligible for a refund.
</working>
<reply>
Hi, thank you for writing to us. I've checked your order, and the
face oil was delivered on 28 December. Refunds can be requested
within 7 days of delivery, so this one closed on 4 January and we
can't process it. I'm sorry for the disappointment. If anything
arrived damaged, tell us and we'll help with a replacement.
</reply>
```

If you're doing this by hand, copy only the reply. In an app, code has to cut out the reply and show nothing else, and it should send the case to a person when the tags are missing.

## When to skip it

Working takes time to generate, and on paid APIs you pay for the extra tokens, including a reasoning model's internal ones on many services. Tagging a review as positive or negative doesn't need four lines of analysis, and at a few hundred reviews a day the difference adds up. Use it for questions with several conditions, arithmetic, dates or a comparison, where a person would also reach for scratch paper.

It also has a ceiling. A date rule like this one is better handled in ordinary code once the task runs at volume: code subtracts dates the same way every time. A good split is to let the model read the messy message and pull out "delivered 28 December, unopened", and let code or a person apply the rule.

## Try this

Write a rule with two conditions and a date, such as a library fine or your college's late-submission penalty. Invent a case that falls one day over the limit, and make it sound sympathetic. Ask a chat model for a one-word verdict, then start a new chat and ask for named steps before the verdict. Compare the two answers, and in the second one check each line against your case. Then add a `<reply>` section and see whether any of the working leaks into it.

=== quick check
Q: A model must decide if a parcel claim is within a 10-day limit. Which prompt makes its answer easiest to check?
* Ask for the delivery date, the last day allowed, then the verdict
- Ask for the verdict first, then a paragraph defending that verdict
- Ask it to be very careful and to answer only when fully certain
> Named steps before the verdict show which dates were used. A defence written afterwards argues for an answer already chosen.

Q: You're using a reasoning model for a discount rule. What is the most useful thing to add?
- A line telling it to think step by step about the whole problem
- A request for the longest and most detailed explanation it can give
* A request for a short list of the facts and rule it relied on
> A reasoning model already works through steps internally. A short record of what it used gives you something to verify.

Q: An app shows customers whatever the model returns. The prompt asks for working before the reply. What should you do?
- Ask the model to make the working sound polite and friendly
* Put the reply in tags and have code show only that part
- Tell the model that customers will not read the first part
> The customer sees whatever the app displays. Code has to separate the reply from the working.
