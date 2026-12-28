---
title: Context Engineering: Deciding What the Model Sees
slug: context-engineering
summary: What context engineering is, what to put in front of a model and what to leave out, how to order long inputs, and how retrieval and short histories keep answers accurate.
seo_title: Context Engineering Explained: What the Model Sees
seo_desc: Context engineering in plain words: what to put in front of an AI model, what to leave out, how to order long documents, and how retrieval works.
keyword: context engineering
---
## Good wording can't supply missing facts

A customer writes to Kesar Naturals: "I opened the kesar face oil yesterday and I don't like the smell. Can I return it?" You give the model a polite, carefully worded instruction and nothing else.

```text
You reply to customers for Kesar Naturals, a skincare brand.
Be warm and clear. Answer this message:

"I opened the kesar face oil yesterday and I don't like the smell.
Can I return it?"
```

```text
Hi! We're sorry the fragrance wasn't to your liking. You can return
opened products within 15 days of delivery for a full refund. Just
share your order number and we'll arrange a pickup.
```

It reads well and it's wrong. Kesar refunds within 7 days of delivery only if the product is unopened. Damaged items are replaced. The model was never told this, so it wrote the kind of return policy that's common on shopping sites. Now add the facts.

```text
You reply to customers for Kesar Naturals, a skincare brand.
Be warm and clear.

<refund_policy>
Refunds: within 7 days of delivery, only if the product is unopened.
Damaged items are replaced.
</refund_policy>

If the policy doesn't cover the question, say a team member will
check and reply.

Customer message: "I opened the kesar face oil yesterday and I don't
like the smell. Can I return it?"
```

```text
Hi, I'm sorry the smell isn't to your liking. We can refund products
only if they're unopened and within 7 days of delivery, so we aren't
able to refund this bottle. If anything arrived damaged, tell us and
we'll replace it.
```

**Context engineering** is deciding everything the model sees when it answers: your instructions, examples, documents, the conversation so far and the results of any tools it has used. Prompt wording is one part of it. A model can only work from that input and from what it learned in training, and training didn't include your refund rule.

## What goes in and what stays out

The tempting move is to paste in everything. Kesar's shared drive has the product catalogue, the refund policy, last year's policy, a marketing deck, supplier invoices and a spreadsheet of customer phone numbers.

Extra material isn't free. If the old policy says one thing and the new policy says another, the model has no reliable way to know which is current, and it may blend them. A marketing deck full of bold lines about glowing skin can pull a support reply towards claims the brand doesn't allow. Customer phone numbers add risk and help with nothing.

So choose by the job. For a reply about a face oil return, that means:

| Put in | Leave out |
|---|---|
| Current refund and replacement rule | Older versions of the policy |
| The face oil's catalogue entry | The rest of the catalogue, if the question is about one product |
| This customer's order date and status | Other customers' details |
| Brand rules: warm, simple, no medical claims, no "chemical-free" | Marketing decks and campaign copy |
| What to do when the answer isn't there | Supplier invoices |

A useful test for each item: if you handed this pile to a new support hire with one minute to reply, would this page help them or slow them down?

## Order, labels and long documents

A model reads the whole input, but it doesn't use every part equally well. A 2023 study titled "Lost in the Middle" found that models used facts at the start or end of a long input more reliably than the same facts buried in the middle. Many newer models handle this better, but check with your own documents.

Three habits help. Put long documents first and your question or task after them, so the request is the most recent thing the model reads. Wrap each document in a label such as `<refund_policy>` or `<catalogue>`, which lets you refer to it by name and keeps a customer's words from blending into your instructions. And for a long document, ask the model to quote the lines it relied on before answering.

```text
<catalogue>
...40 product entries...
</catalogue>

<refund_policy>
...
</refund_policy>

First quote the policy line that applies. Then write the reply.
Customer message: "My gift box arrived with a cracked jar."
```

The quote lets you see in a second whether the model found the right line. Remove it before the reply goes to the customer.

## Retrieval: fetching only what's needed

Arjun's team handles questions about every product Kesar sells. Pasting the full catalogue, all the FAQs and every policy into each message is slow, and it grows each time you add a product.

The common answer is **retrieval-augmented generation**, usually shortened to RAG. Your documents are split into small pieces and stored in a searchable index. When a question arrives, the system searches that index, picks the few pieces that look most relevant and puts only those into the prompt. The model then answers from them. A question about the onion hair oil pulls in the hair oil entry and leaves the sunscreen out.

RAG moves the hard part to the search. If the search returns last year's policy or misses the right page, the model writes a confident answer from the wrong material. When a RAG answer is wrong, look at what was retrieved before you touch the prompt. You can do the same thing by hand today: find the relevant page yourself and paste only that.

## Keep the history short

A model has no memory between calls. A chat app feels continuous because it sends the earlier messages again with each new one. After forty turns of drafting replies in one chat, the model is rereading every abandoned draft and every correction, and an instruction you gave for one customer can leak into the next.

Start a fresh chat for a new customer. When a long task has to continue, ask for a short handover note with the decisions made and the open questions, check it, and paste that into a new chat.

## What it costs

Everything in the context is processed on every call. More input means slower replies, and if you use a model through an API you usually pay for each token sent. At around 900 orders a day, Kesar gets enough messages that an unneeded catalogue on each one adds up. Cutting context that doesn't change the answer saves money and often improves the reply. Test it before and after, because cutting the wrong page does the opposite.

## Try this

Open any chat model and ask a question about a document you know well, such as your college's attendance rules or your company's leave policy, without pasting it. Save the answer. Then paste only the relevant section inside `<policy>` tags, ask again, and tell the model to quote the line it used. Finally, paste the whole document and compare the three answers. Note which was accurate and which quoted the right line.

=== quick check
Q: A model keeps quoting Kesar's old refund window. Both the old and new policy files are in its context. What should you do first?
- Add a line telling it to think harder about which file is newer
* Remove the old file so only the current rule is in the context
- Raise the temperature so it considers more possible answers
> Two conflicting documents invite the model to pick the wrong one or mix them. Taking the outdated one out removes the conflict.

Q: A RAG assistant gives a wrong answer about the sunscreen. What should you check first?
* Which pieces the search actually put into the prompt
- Whether the instructions ask for a warm enough tone
- How many messages the customer has sent this month
> In a RAG system the model answers from what was retrieved. If the search fetched the wrong page, rewording the prompt won't help.

Q: You've drafted replies for twelve customers in one long chat. Why start a new chat for the next one?
- The model gets tired and slows its thinking after many turns
- A new chat makes the model recall the brand rules on its own
* Earlier messages are resent and can bleed into the new reply
> The app sends the history again with each message, so old details and one-off instructions stay in view and can affect the next answer.
