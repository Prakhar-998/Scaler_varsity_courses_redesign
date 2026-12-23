---
title: How AI Agents Work: The Agent Loop
slug: how-ai-agents-work
summary: The loop at the heart of every agent: observe, think, act, check. You'll trace the ReAct pattern step by step and learn how and when an agent should stop.
seo_title: How AI Agents Work: The Agent Loop and ReAct Explained
seo_desc: Learn how AI agents work step by step: the observe-think-act loop, the ReAct pattern, tool results, and the stopping rules every agent needs.
keyword: how ai agents work
---
## The loop in plain words

Every agent runs the same loop:

1. **Observe**: read the goal, the instructions and everything that has happened so far.
2. **Think**: decide what to do next.
3. **Act**: either call a tool or give a final answer.
4. **Check**: read the tool's result and add it to what the agent knows.

Then it goes back to step 1. The loop ends when the model gives a final answer, when it asks a person for help, or when a limit is reached.

That is the whole idea. Everything else in agent engineering (tools, memory, planning, guardrails) is about making this loop reliable.

## The ReAct pattern

In 2022, researchers described a simple and influential way to run the loop called **ReAct**, short for *Reasoning and Acting*. The model alternates between a short piece of reasoning and an action, then reads the observation the action returned.

Here is a ReAct trace for the goal "How many days until the next public holiday in India, and what is it?"

```
Thought: I need today's date and the list of upcoming holidays.
Action: get_today()
Observation: 2026-12-23

Thought: Now I need holidays after 23 December 2026.
Action: list_holidays(country="IN", after="2026-12-23")
Observation: [{"date": "2026-12-25", "name": "Christmas Day"}, ...]

Thought: The next one is 25 December, which is 2 days away.
Final answer: The next public holiday is Christmas Day on 25 December, in 2 days.
```

Three things to notice:

- **Each thought is short and about the next step only.** The model does not plan everything up front.
- **Observations come from the real world**, not from the model. That is what keeps an agent grounded; it reads the actual date instead of guessing it.
- **The final answer is just another possible action.** The model decides when it has enough information.

Modern LLM APIs have built-in **tool calling** (lesson 4), so you rarely parse "Action:" lines from text any more. The pattern is the same: reason, call a tool, read the result, repeat.

## What the model actually sees

The model has no memory between calls. On every turn of the loop, your code sends the whole conversation again: the system prompt, the user's goal, every earlier tool call and every result. The model reads all of it and returns one next step.

This has two important consequences:

- **The conversation grows with every step.** Long tasks fill the model's context window and cost more per call. Lesson 5 covers how to keep it under control.
- **Whatever is in the conversation shapes the next decision.** Clear tool results produce good next steps; noisy, huge results confuse the model. Keep tool outputs short and relevant.

## Stopping: the part beginners forget

An agent that never stops is the most common failure. Every loop needs explicit stopping rules:

- **Done**: the model returns a final answer instead of a tool call.
- **Step limit**: stop after, say, 10 or 20 steps and report what was found so far.
- **Time or cost limit**: stop if the task runs longer, or costs more, than you allow.
- **Repeated action**: if the agent calls the same tool with the same input twice in a row, it is probably stuck. Stop or change strategy.
- **Needs a human**: the model asks a question it cannot answer alone, or wants to take a risky action that needs approval.

When a limit is hit, the agent should not fail silently. It should return what it learned and why it stopped, so a person can pick up from there.

## Errors are observations too

Tools fail: an API times out, a file is missing, a search returns nothing. A beginner's agent crashes. A good agent treats the error as one more observation:

```
Action: get_order(order_id="A-1093")
Observation: ERROR: order not found
Thought: The ID may be wrong. I'll search by the customer's email instead.
Action: find_orders(email="riya@example.com")
```

To make this work, your tool code should **return** clear error messages to the model instead of raising exceptions that end the loop. "Order not found" is useful. A 40-line stack trace is not.

## Why loops beat one big prompt

You could try to solve the holiday question with one prompt, but the model would have to guess today's date and recall holidays from its training data, which may be out of date. The loop lets the model **fetch facts when it needs them** and **correct course** when something surprises it. That ability to adapt is what makes agents useful for open-ended tasks.

## Key takeaways

- Every agent runs a loop: observe, think, act, check, repeat.
- ReAct alternates short reasoning with actions and real observations.
- The model is stateless; your code resends the full history every turn.
- Always add stopping rules: done, step limit, cost limit, stuck detection, human handoff.
- Return tool errors to the model as observations so it can recover.

=== quick check
Q: In the ReAct pattern, where does an "observation" come from?
- The model's own reasoning
* The result of the action, returned by a tool
- The system prompt
> Observations come from tools acting in the real world. That is what keeps the agent grounded in facts.

Q: Your agent keeps calling the same search tool with the same query. What is the best fix?
- Increase the step limit
* Detect repeated identical actions and stop or change strategy
- Remove the search tool
> Repeating the same action is a classic sign of a stuck agent. Detect it and stop or try something else.

Q: A tool call fails because an order ID is wrong. What should the tool return?
- Nothing, so the agent continues
- A full stack trace
* A short error message the model can read and act on
> Clear error messages let the model recover, for example by searching another way.
