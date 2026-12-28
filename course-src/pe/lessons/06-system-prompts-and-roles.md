---
title: System Prompts and Roles
slug: system-prompts
summary: What a system prompt is, what belongs in it, why "you are an expert" does little on its own, and a full support-reply system prompt for Kesar Naturals.
seo_title: System Prompt: Meaning, Examples and How to Write One
seo_desc: What a system prompt is and how to write one: role, rules, tone and human handoff, with a complete customer support example you can copy and adapt.
keyword: system prompt
---
## System messages and user messages

A **system prompt** is a set of standing instructions that the model reads before the conversation starts and applies to every turn. The **user message** is the thing being asked right now. Arjun's team answers the same kinds of customer message all day. The brand's tone and refund rule stay the same across all of them, and only the customer's message changes.

When a developer calls a model from code, the two are usually sent as separate messages, each with a label:

```text
system: You draft customer replies for Kesar Naturals. (rules follow)
user:   Where is my order? It's been 8 days.
```

In a chat app you can get the same effect with the box for custom instructions or project instructions, where the app offers one. If it doesn't, paste your standing instructions at the top of a new chat.

Models are trained to give system instructions more weight than ordinary user text. More weight isn't a lock. A determined user can sometimes talk a model out of its instructions, and can sometimes get it to reveal them, so never put passwords, private data or anything embarrassing in there. Lesson 11 covers this.

The model also keeps no memory between separate calls. The system prompt works because the app sends it again every time, along with whatever conversation history it chooses to include.

## What "you are an expert" does

**Role prompting** means telling the model who to be: "You are a customer support agent." A role changes the vocabulary, the tone and what the model tends to pay attention to. That's useful, and it's also about all you get from the role by itself.

Try the same message, "My sunscreen leaked in the box", with two system prompts.

```text
You are a world-class customer support expert.
```

```text
I'm sorry to hear that! Leaks can be really frustrating. Could you
share your order number? Depending on our policy, we may be able to
offer a refund or a replacement.
```

The reply is polite and empty. "Depending on our policy" is the model admitting it doesn't have one. Calling it world-class didn't hand it any facts about this company. Now drop the praise and describe the situation:

```text
You draft replies for the support team at Kesar Naturals, a skincare
and haircare brand. Damaged items are replaced. Refunds are allowed
within 7 days of delivery if the product is unopened. Ask for a photo
and the order number when an item arrives damaged.
```

```text
I'm so sorry your sunscreen leaked. We replace damaged items. Please
send us a photo of the bottle and box, along with your order number,
and we'll arrange the replacement.
```

The second prompt has a weaker job title and a much better reply. Keep the role to one plain sentence and spend your effort on the facts, the rules and the reader.

## What goes in a system prompt

Put in whatever stays true across requests: what the model is doing and for whom, who will read the output, the facts it needs, the rules, the tone, the output format, and the cases it must not handle. Anything that changes per request, such as the customer's message or their order status, goes in the user message.

Explain a rule when the reason helps the model apply it. "Don't say a product cures dandruff" covers one phrase. "Make no medical claims, because these are cosmetics and we can't promise to treat a condition" also covers "heals acne" and "fixes hair fall", which you never listed.

Say what to do as well as what to avoid. A prompt made only of bans tells the model what's forbidden and leaves it guessing about what a good reply looks like.

## The Kesar support prompt

Here is a complete version for the replies you draft, with the rules from lesson 3 gathered in one place.

```text
You draft replies to customer messages for Kesar Naturals, a skincare
and haircare brand in Jaipur. A support agent reads every draft
before it is sent.

Customers write by email and WhatsApp, in English or Hinglish. Reply
in the language style they used.

Tone: warm and simple. Short sentences. Under 90 words.

Facts and rules:
- Refunds: within 7 days of delivery, only if unopened.
- Damaged items are replaced.
- Never promise a delivery date that isn't in the order details.
- Make no medical claims about any product.
- Never use the phrase "chemical-free".
- If you need a fact you don't have, don't guess. Say we'll check,
  and add a line starting "NOTE TO AGENT:" saying what is missing.

Allergic reactions:
If a message mentions a rash, itching, burning, swelling, breathing
trouble or any other reaction after using a product, do not draft a
reply. Output only:
HAND TO A HUMAN
followed by one line saying which product and what the customer
reported. A person will take it from there.
```

When a customer writes "Face oil lagane ke baad cheeks pe red rash ho gaya hai", the output should be:

```text
HAND TO A HUMAN
Kesar face oil: customer reports a red rash on the cheeks after use.
```

The handoff is a fixed phrase at the start of the output on purpose. A person can spot it at a glance, and code can check for it and route the ticket to Arjun's team. The list of symptoms matters too: "handle serious issues carefully" would leave the model to decide what serious means, and a mild itch might get a cheerful reply suggesting a patch test.

Don't rely on the prompt as your only guard for something that matters this much. A simple keyword check in code, or an agent who reads every message, catches the cases the model misses. Test the prompt with reactions described indirectly ("my face is on fire since last night") before you trust it.

## Keep it readable

System prompts grow. Someone adds a line after each bad reply, and three months later two rules contradict each other and nobody knows which one is doing anything. Group related rules under short headings, delete the ones that no longer apply, and keep a copy of each version so you can go back. Lesson 10 shows how to test a change before you keep it.

Long prompts full of CAPITALS and "NEVER EVER" are usually a sign of patching. Current models follow calm, specific instructions well, and shouting one rule can make the model apply it where it doesn't belong.

## Try this

Pick a job you'd hand to an assistant, such as answering questions about your hostel mess timings or replying to enquiries for a family business. First use only "You are an expert assistant" as the instruction and ask a realistic question. Then write a system prompt with the facts, three rules, a tone and one case that must go to a person. Ask the same question, then ask one that should trigger the handoff, worded indirectly. Note which rule the model followed loosely and rewrite that line.

=== quick check
Q: A coaching centre's bot gives vague fee answers despite "You are an expert admissions counsellor". What helps most?
- Calling it a senior counsellor with twenty years of experience
* Adding the actual fee structure and who the students are
- Repeating the role at the start of every student message
> A grander role adds no facts. The model can only be specific about fees it has been given.

Q: Which item belongs in the user message and not in the system prompt?
- The tone every reply from the shop should take
- The rule for when a complaint goes to a manager
* The tracking status of this customer's parcel
> The system prompt holds what stays the same across requests. A parcel's status changes with each one.

Q: A salon's booking bot must pass skin reactions to staff. Which instruction is strongest?
- Be very careful and sensitive whenever a customer has a problem
- You are a skincare safety expert who always protects customers
* If a rash or burning is mentioned, output HAND TO A HUMAN and stop
> It names the trigger and gives a fixed output that a person or code can detect. The others leave the model to decide what counts.
