---
title: How to Write a Good Prompt, with Examples
slug: how-to-write-a-good-prompt
summary: The parts of a good prompt, shown by rebuilding a weak customer reply prompt one step at a time at Kesar Naturals.
seo_title: Prompt Engineering Examples: Build a Good Prompt
seo_desc: Prompt engineering examples that show how to write a good prompt: task, context, examples, output format, constraints and what to do when unsure.
keyword: prompt engineering examples
---
## Meet Kesar Naturals

For most of this course you'll work at one company. **Kesar Naturals** is a fictional skincare and haircare brand in Jaipur with about 40 people. It sells on its own website and two marketplaces, ships across India and handles around 900 orders a day. Its products include a kesar face oil at ₹849, an onion hair oil, a sunscreen and gift boxes. Customers write by email and WhatsApp, in English and Hinglish.

You're the new team member, and you've been asked to "use AI to save the team time". The support team of six, led by Arjun, answers the same kinds of message all day. You start with the most common one. A customer writes:

```text
Hi, I ordered the kesar face oil 9 days ago and it still has not
come. It was a gift for my mother's birthday on Sunday. Very
disappointed. Neha
```

## The first attempt

```text
Reply to this customer.

Hi, I ordered the kesar face oil 9 days ago and it still has...
```

(Assume the full message is pasted in.) You'd get something like this:

```text
Dear Neha,

Thank you for reaching out. We sincerely apologise for the delay.
Your order is on its way and will reach you within 2 to 3 business
days. As a token of our apology, here is a 15% discount code for
your next purchase: SORRY15.

Warm regards,
Customer Support Team
```

This reads politely and is dangerous to send. The delivery date is invented, and so is the discount code. Nobody told the model where the parcel is or what support may offer, so it wrote what apology emails usually say.

## Add the task and the context

The **task** is what you want done. The **context** is what the model needs to know to do it: who you are, who you're writing to and the facts of this case. You look up Neha's order and write:

```text
You're helping the support team at Kesar Naturals, a skincare
brand in Jaipur. Draft a reply to the customer message below. A
support executive will check it before sending.

Order facts: shipped 7 days ago. Courier tracking shows it
reached the hub in Neha's city yesterday and is not yet out for
delivery. No delivery date is available. We can raise an urgent
request with the courier. We can't promise it will arrive by
Sunday.

Customer message:
"""
Hi, I ordered the kesar face oil 9 days ago and it still has not
come. It was a gift for my mother's birthday on Sunday. Very
disappointed. Neha
"""
```

The answer now says the parcel is at the hub in her city and that the team will push the courier. It admits there's no confirmed date. It's also about 200 words long, apologises three times and ends with a paragraph on the brand's love of natural ingredients.

The triple quotes around the message are **delimiters**: markers that show where pasted text starts and stops. They keep the customer's words apart from your instructions, so the model is much more likely to treat "cancel everything" as something the customer wrote than as an order to itself. Tags such as `<message>` and `</message>` work just as well. This helps a lot but doesn't make pasted text harmless, which is lesson 11's subject.

## Set the format and the constraints

The **output format** is the shape you want back. **Constraints** are the limits and rules. Add these lines above the message:

```text
Write it as a WhatsApp message of at most 80 words. Start with
"Hi Neha". Apologise once. Don't offer refunds, discounts or
delivery dates. No marketing lines. Sign off as "Team Kesar
Naturals".
```

Say what you want as well as what you don't. "At most 80 words" and "apologise once" give the model a target. "Don't be too long" leaves it guessing what long means.

## Show an example, and plan for doubt

Tone is hard to describe and easy to show. An **example** of a reply that Arjun liked does more than adjectives such as "warm" and "friendly". Then tell the model what to do when the facts run out, because otherwise it will fill the gap, as the discount code did.

```text
Here is a reply in our style, for a different customer:
<example>
Hi Sameer, sorry your hair oil is running late. It left our
warehouse on Monday and is with the courier now. I've asked them
to speed it up and I'll message you as soon as I hear back.
Team Kesar Naturals
</example>

If the order facts don't answer something the customer asks, don't
guess. Say we'll check, and add a line starting "NOTE TO AGENT:"
saying what is missing. If the message mentions a rash, burning,
swelling or any other reaction to a product, don't draft a reply.
Write only "HAND TO A HUMAN".
```

With everything in place, the draft looks like this:

```text
Hi Neha, sorry your face oil hasn't reached you, especially with
your mother's birthday on Sunday. It's at the courier's hub in your
city but not out for delivery yet. I'm raising an urgent request
with them today. I can't promise Sunday, but I'll update you as
soon as I hear back.
Team Kesar Naturals
```

An executive can send that after checking the tracking. Each part you added removed a specific fault: invented facts, extra length, the wrong tone, a made-up offer. The last rule covers a case where a smooth reply would be the worst outcome.

## Order and length

A workable order is: who you are and the task, then background facts, then rules and format, then examples, then the pasted text. Keeping the fixed parts first and the changing message last also makes the prompt easy to reuse, since you only swap the facts and the message. With long documents, many people find it works better to put the document first and the question after it. Try both on your own material.

Not every prompt needs every part. Asking for a synonym needs none of this. The extra lines pay off when a wrong answer has a cost or when the prompt will be used again and again. A useful check is to read your prompt as if you'd joined the company this morning. If you couldn't write the reply from it, the model is guessing too.

## Try this

Pick a message you often have to answer, such as a query to your college club or a client asking for an update. Run the one-line version first and underline everything the model invented. Then add the parts one at a time (context, format, constraints, an example, what to do if unsure) and rerun after each. Note which addition fixed which fault. Change the names and private details before you paste anything real.

=== quick check
Q: A draft reply promises a free replacement that the company never offers. Which addition fixes this best?
* State what support may offer and what to do if unsure
- Ask the model to sound more professional, careful and polite
- Put the whole customer message inside triple quotes
> The model filled a gap about policy. Saying what is allowed, and what to do when the facts don't cover something, closes it.

Q: Why put a pasted customer email inside tags or triple quotes?
- It lets the model read the email with fewer tokens
* It marks which words are data and which are instructions
- It guarantees that harmful text inside has no effect at all
> Delimiters show where the pasted text begins and ends. They help, but they can't fully stop text inside from influencing the model.

Q: You need replies in a particular casual style that is hard to describe. What should you add?
- A longer list of adjectives describing the tone wanted
- A line saying the style matters a lot to your manager
* One or two real replies that are written in that style
> An example shows length, greeting and word choice at once. Adjectives leave the model to decide what they mean.
