---
title: Multi-Agent Systems: When One Agent Isn't Enough
slug: multi-agent-systems
summary: How several agents work together: orchestrator and workers, handoffs, and parallel sub-agents. When multi-agent designs help, what they cost, and how to keep them under control.
seo_title: Multi-Agent Systems Explained: Patterns, Pros and Cons
seo_desc: Learn multi-agent AI system patterns: orchestrator-worker, handoffs and parallel sub-agents, when to use them, their costs, and how to keep them reliable.
keyword: multi-agent systems
---
## What a multi-agent system is

A **multi-agent system** splits work across several agents, each with its own instructions, tools and sometimes its own model. Instead of one agent that does everything, you might have a research agent, a writing agent and a reviewing agent, coordinated by code or by another agent.

Multi-agent designs are popular, but they are not automatically better. They cost more, are harder to debug and introduce new ways to fail. Use them when the task genuinely benefits.

## Three common patterns

### Orchestrator and workers

One **orchestrator** agent breaks the task into parts, sends each part to a **worker** agent, then combines the results.

```
Orchestrator: "Write a briefing on EV policy in three Indian states."
  -> Worker 1: Karnataka policy
  -> Worker 2: Maharashtra policy
  -> Worker 3: Tamil Nadu policy
Orchestrator: merges the three into one briefing
```

Workers often run **in parallel**, which makes broad research much faster. Each worker also starts with a clean, focused context, which helps quality.

### Handoffs

Agents pass the conversation to whoever is best placed to continue. A support **triage** agent reads the customer's message and hands off to a billing agent, a technical agent or a human. Each specialist has a short prompt and only the tools for its area.

Handoffs keep each agent simple, and they are easy to explain: "billing questions go to the billing agent".

### Generator and critic

One agent produces a result and another reviews it against criteria, sending it back for fixes until it passes or a round limit is reached. This is the reflection pattern from lesson 6, split across two agents with different instructions.

## When multi-agent helps

- **The work splits into independent parts** that can run in parallel, such as researching many topics at once.
- **The specialists need very different tools or rules**, and putting everything in one prompt confuses the model.
- **Context would overflow** in a single agent; workers can read lots of material and return short summaries.
- **Separation of permissions** matters: a reading agent can browse the web, while only a separate, locked-down agent can touch the payment system.

## When it hurts

- **Cost multiplies.** Every agent makes its own model calls. A multi-agent run can use many times the tokens of a single agent.
- **Information gets lost between agents.** Each handoff is a summary, and details drop out.
- **Debugging is harder.** A wrong answer could come from any agent or any handoff.
- **Agents can disagree or loop**, passing work back and forth.

A useful rule: **build the best single agent you can first.** Split into multiple agents only when you can point to the specific problem the split solves.

## Designing reliable handoffs

- **Define the contract.** Write down exactly what each agent receives and returns, ideally as structured data: the task, the constraints, the expected format.
- **Pass the important context explicitly.** Don't assume a worker knows the user's goal; include it in the brief.
- **Limit the rounds.** Cap how many times work can bounce between agents.
- **Keep one owner.** One agent or piece of code should be responsible for the final answer.
- **Trace everything.** Log every handoff with its input and output, so you can see where things went wrong.

## Agent-to-agent standards

As teams build agents on different platforms, standards are emerging for agents to discover and talk to each other, much as MCP standardises connecting agents to tools. They are still young; for most projects today, clear contracts inside your own code matter more than any protocol.

## Key takeaways

- Multi-agent systems split work across agents with focused instructions and tools.
- Common patterns: orchestrator and workers, handoffs, and generator and critic.
- They help with parallel work, very different specialisms, context limits and permission separation.
- They cost more and are harder to debug; build a strong single agent first.
- Use explicit contracts, round limits, one owner and full tracing.

=== quick check
Q: Which task benefits most from an orchestrator with parallel workers?
- Answering one simple FAQ question
* Researching the same topic across ten separate markets
- Formatting a date
> Independent parts can run in parallel, each with a focused context.

Q: What is a major cost of multi-agent designs?
* Token use and debugging effort multiply, and details can be lost in handoffs
- They cannot use tools
- They require open-weight models
> More agents mean more model calls, more handoffs and more places for errors.

Q: What is the recommended first step before going multi-agent?
- Pick a framework with the most agents
* Build the best single agent you can and identify the specific problem a split would solve
- Give every agent every tool
> Multi-agent designs should solve a concrete problem, not be the default.
