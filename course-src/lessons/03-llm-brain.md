---
title: LLMs as the Agent's Brain
slug: llms-for-ai-agents
summary: What an LLM contributes to an agent and what it doesn't: tokens, context windows, temperature, structured output, choosing a model, and writing a system prompt an agent can follow.
seo_title: LLMs for AI Agents: Context, Prompts and Model Choice
seo_desc: How large language models power AI agents: tokens, context windows, temperature, structured output, choosing a model and writing agent system prompts.
keyword: llm for ai agents
---
## What the LLM does in an agent

In an agent, the large language model (LLM) is the decision-maker. On every turn of the loop it reads the situation and produces one of two things: **a tool call** (with the arguments) or **a final answer**. It does not run code, browse or remember anything by itself. Your code does those things and tells the model what happened.

Thinking of the LLM this way helps you design better agents. The model is good at reading messy text, choosing between options and writing. It is weaker at exact arithmetic, recalling recent facts and keeping track of long details. Give those jobs to tools.

## Tokens and the context window

LLMs read and write **tokens**, chunks of text that are often a word or part of a word. Every model has a **context window**: the maximum number of tokens it can read in one call, counting the system prompt, the conversation history, the tool results and the answer it writes.

For agents this matters more than for chatbots, because the loop resends the whole history on every step. A 15-step task with large tool results can fill a context window quickly. When that happens, the model may lose track of earlier details, or the call fails.

Three habits keep agents inside their budget:

- **Return short tool results.** Send the five relevant rows, not the whole table.
- **Summarise old steps** once they are no longer needed in full (lesson 5).
- **Track tokens per run** so you notice when a task is getting expensive.

Cost follows tokens too. Most providers charge per input and output token, so a long agent run with many steps costs many times more than a single chat reply.

## Temperature and consistency

**Temperature** controls how much randomness the model uses when choosing words. Higher values give more varied writing; lower values give more predictable output.

Agents usually run at a **low temperature** for decisions and tool calls, because you want the same situation to lead to the same action. If your agent also writes marketing copy at the end, you can use a higher temperature for that one step.

Even at temperature 0, outputs can vary slightly between runs, so never rely on an agent producing exactly the same words twice. Test behaviour, not exact text (lesson 10).

## Structured output

An agent's code needs to read the model's decisions reliably. Free text like "I think we should probably look up the order" is hard for code to act on. Instead, ask for **structured output**: JSON that matches a schema.

```
{
  "action": "lookup_order",
  "order_id": "A-1093",
  "reason": "Customer asked about delivery status"
}
```

Most LLM APIs now support this directly, either through tool calling or a "JSON mode" that forces output to match a schema you provide. Use it. It removes a whole class of parsing bugs.

## Choosing a model for an agent

There is no single best model. Choose by testing on your own tasks, using these trade-offs:

| Need | What to look for |
|---|---|
| Many steps with tools | Strong tool-calling and instruction-following |
| Long documents or history | A large context window |
| Low cost at high volume | A smaller, cheaper model for routine steps |
| Fast responses | Lower latency per call |
| Data must stay in-house | An open-weight model you can host yourself |

A common pattern is **mixing models**: a strong model plans and handles hard decisions, and a small, cheap model does simple, repeated steps such as classifying or extracting fields.

## Writing a system prompt for an agent

The system prompt is the agent's job description. A good one is specific and short enough to follow. Include:

1. **Role and goal**: "You help customers of an online store resolve order problems."
2. **Tools and when to use them**: "Use lookup_order before answering any question about an order."
3. **Rules and limits**: "Never issue refunds above ₹5,000. Ask for approval instead."
4. **When to stop or ask**: "If you cannot find the order after two searches, ask the customer for the order ID."
5. **Output format**: "End with a short summary of what you did."

Avoid vague instructions like "be helpful and smart". Write rules you could check: if a rule cannot be tested, the model cannot reliably follow it either.

## What LLMs get wrong in agents

- **Hallucinated tool arguments**: inventing an order ID that does not exist. Validate arguments before running a tool.
- **Skipping tools**: answering from memory instead of looking things up. State in the prompt which questions must use a tool.
- **Overconfidence**: claiming a task succeeded when a tool returned an error. Check results in code where you can.
- **Instruction drift**: following the rules early in a long run and forgetting them later. Keep the system prompt short and important rules at the top.

## Key takeaways

- The LLM decides; your code acts, remembers and enforces limits.
- The context window is the agent's working budget, and every step uses some of it.
- Use low temperature and structured output for reliable decisions.
- Choose models by testing on your tasks; mixing a strong and a cheap model is common.
- Write system prompts as checkable rules: goal, tools, limits, when to stop, output format.

=== quick check
Q: Why do agents use more of the context window than a simple chatbot?
- Agents use larger fonts
* The loop resends the growing history, including tool results, on every step
- Agents cannot use system prompts
> Each step adds tool calls and results, and the whole history is sent again on the next call.

Q: Which setting is usually best for an agent's tool-calling decisions?
* Low temperature, so similar situations lead to the same action
- High temperature, for creativity
- No system prompt
> Predictable decisions make agents easier to test and trust.

Q: An agent invents an order ID that doesn't exist. What is the most robust fix?
- Tell it to try harder
* Validate tool arguments in code before running the tool, and return a clear error
- Increase the temperature
> Code-level validation catches hallucinated arguments every time; prompts alone cannot guarantee it.
