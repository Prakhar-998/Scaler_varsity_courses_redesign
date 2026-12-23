---
title: LLMs as the Agent's Brain
slug: llms-for-ai-agents
summary: What an LLM brings to an agent and what it doesn't: tokens and the context window, temperature, structured output, choosing a model, and writing a system prompt an agent can actually follow.
seo_title: LLMs for AI Agents: Context, Prompts and Model Choice
seo_desc: How an LLM powers an AI agent: tokens, context windows and cost, temperature, structured output, picking a model, and writing a system prompt it follows.
keyword: llm for ai agents
---
## What the model does, and what it doesn't

In an agent, the **large language model** (LLM) makes the decisions. Each time the loop goes round, it reads everything it's been sent and replies with one of two things: a tool call with its arguments, or a final answer. That's its whole job.

It doesn't run code, open websites or save anything. Your code does all of that and reports back. It also doesn't remember. As you saw in lesson 2, the model starts every call from nothing, and only knows what your code puts in front of it that time.

So the useful question is which jobs to give the model. LLMs are very good at reading messy text and working out what someone wants, at choosing between a few options, and at writing. A customer email that says "the thing I ordered on Sunday came broken, the box was fine though" is easy for a model and painful for regular code.

They're weak at exact arithmetic, at facts that changed after they were trained, and at keeping track of many small details over a long run. Ask a model to add up 40 line items on a GST invoice and it will often be close, sometimes off by a few rupees, and it will sound just as sure either way. A ten-line Python function gets it right every time. So give that job to a tool, and let the model decide when to call it.

## Tokens, context and cost

Models don't read words. They read **tokens**, small chunks of text that are often a whole short word or part of a longer one. Text in Hindi or other Indian languages often takes more tokens than the same message in English, depending on the model, which matters when you estimate costs.

Every model has a **context window**: the most tokens it can handle in one call. That includes the system prompt, the tool definitions, the conversation so far, every tool result, and the reply the model writes.

This bites agents much harder than chatbots. A chatbot sends one question and gets one answer. An agent resends the whole history on every step, and that history keeps growing. A 15-step task where each tool returns a long JSON blob can fill the window, and well before that point the model starts missing details buried in the middle.

Cost follows the same curve. Providers charge per token, for input and output separately, so a 15-step run doesn't cost 15 times a single call. It costs more, because each later call carries all the earlier ones. Three habits keep this under control. Make tools return only the fields the model needs. Summarise old steps once their details stop mattering (lesson 5). And log the token count of every run, so you notice when a task quietly gets expensive.

## Temperature

**Temperature** is a setting that controls how much randomness the model uses when picking each token. At a low value it sticks closely to its most likely choice. At a higher value it takes more chances, which gives more varied writing.

For an agent's decisions, keep it low. You want the same situation to lead to the same action, because that's what makes the agent possible to test and debug. If one run looks up the order and the next one, with identical input, skips straight to a refund, you can't trust either.

If a single step needs variety, such as writing the promotional email at the end of a campaign task, use a higher temperature for that step only. Decisions stay low; creative writing can go higher.

One caution: even at temperature 0, many models don't give word-for-word identical output every time. Don't build anything that depends on exact wording. Check behaviour instead, which lesson 10 covers.

## Structured output

Your code has to act on what the model decides. If the model writes "I think we should probably look up the order first", your code has to guess what that means, and you end up writing a regular expression for every new phrasing. That keeps breaking.

The fix is **structured output**: make the model reply in JSON that follows a schema you define.

```json
{
  "action": "lookup_order",
  "order_id": "A-1093",
  "reason": "Customer is asking where their order is"
}
```

Most model APIs support this in two ways. Tool calling (next lesson) is itself structured output: the model returns a tool name and arguments in a fixed shape. Many APIs also offer a JSON or schema mode that makes the reply match a schema you supply. Either one removes a whole class of parsing bugs. Adding "please answer clearly" to the prompt doesn't.

## Choosing a model

There's no single best model for agents, and the rankings change every few months, so don't pick by reputation. Pick by running your own tasks. These are the trade-offs to weigh:

| What your agent needs | What to look for |
|---|---|
| Many steps with tools | Reliable tool calling and instruction-following |
| Long documents or long histories | A large context window that it actually uses well |
| High volume at low cost | A smaller, cheaper model for routine steps |
| Fast replies | Low latency per call, since an agent makes many |
| Data that must stay in-house | An open-weight model you can host yourself |

Many teams **mix models**. A strong model handles the hard calls, such as planning or deciding whether a complaint needs a person. A small, cheap model handles simple repeated jobs, such as tagging a ticket's language or pulling a pincode out of an address. Lesson 12 comes back to comparing models on cost per successful task rather than cost per call.

## Writing a system prompt an agent can follow

The **system prompt** is the agent's job description. It goes at the start of every call, so the model reads it every turn. Here's one for an order-support agent:

```
You help customers of an online electronics store with order problems.

Tools:
- Use lookup_order before answering any question about an order.
- Use search_orders_by_phone if the customer doesn't have an order ID.

Rules:
- Never promise a delivery date the lookup didn't return.
- Refunds above ₹5,000 need approval. Use request_approval instead.
- If you can't find the order after two searches, ask the customer for the order ID.

Finish with a two-line summary of what you did.
```

Every line is something you could check in a log. Did it call `lookup_order` before talking about the order? Did it ask for the ID after two failed searches? That's the test for a good rule: if you can't check whether it was followed, the model can't reliably follow it either. "Be helpful and smart" and "think carefully and never make mistakes" fail that test. They read nicely and change almost nothing.

Keep the prompt short and put the rules that matter most near the top. Long prompts full of edge cases get followed early in a run and drift later, when the context is crowded with tool results.

One more thing to keep in mind. A rule in a prompt is a request, not a guarantee. The ₹5,000 rule above helps, but the refund tool should also refuse amounts over the limit in its own code. You'll see why in the next lesson.

## How models go wrong inside agents

Four failures come up again and again. The model invents arguments, passing an order ID that looks right but doesn't exist; validate arguments in code before a tool runs. It skips tools and answers from memory; say in the prompt which questions must use a tool, then check in your logs that it does. It claims success after a tool returned an error, so check results in code where you can instead of trusting the final message. And it drifts from its rules on long runs, which short prompts and trimmed histories help with.

The model decides; your code checks.

## Try this

Write a system prompt for an agent that helps students at your college find and book a slot with the placement cell. Give it two or three tools (for example `list_open_slots`, `book_slot`, `cancel_booking`). Then go through each line and ask, "Could I check this in a log?" Rewrite every line where the answer is no. Finally, pick one job in your agent that a tool should do instead of the model, and say why.

=== quick check
Q: An expense agent has to total 60 bills and flag anything over policy. Which job should go to a tool?
* Adding up the 60 amounts exactly
- Reading each bill to see what it was for
- Deciding which bills look like they break policy
> Exact arithmetic is a weak spot for LLMs. Reading messy text and judging cases is what they're good at.

Q: An agent picks tools and then writes a cheerful welcome message for new users. How should you set temperature?
- High for the whole run, so the agent tries more options
- Low for the whole run, so the message is always the same
* Low for the tool decisions, higher for the message step
> Decisions should be repeatable, so they run low. A single writing step can use a higher setting.

Q: Which line in a system prompt is written the way this lesson recommends?
- "Always be careful and do your best for each customer."
* "If two searches find nothing, ask for the order ID."
- "Use your own judgement about when to look things up."
> It's specific and you can check it in a log. Vague rules can't be tested, so they can't be relied on.
