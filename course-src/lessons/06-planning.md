---
title: Planning and Reasoning Patterns for AI Agents
slug: ai-agent-planning
summary: How agents handle bigger tasks: step-by-step reasoning, plan-and-execute, task decomposition, reflection and self-checks, and how to choose between them.
seo_title: AI Agent Planning: ReAct, Plan-and-Execute and Reflection
seo_desc: Learn the main AI agent planning patterns: step-by-step ReAct, plan-and-execute, task decomposition, reflection and self-correction, with examples.
keyword: ai agent planning
---
## Why planning matters

The basic loop (lesson 2) decides one step at a time. That works for short tasks. For longer tasks, such as "research three competitors and write a comparison", one-step-at-a-time agents tend to wander: they repeat searches, forget part of the goal or stop early.

Planning patterns give the agent more structure. You will meet four in this lesson. Real systems often combine them.

## Pattern 1: step-by-step (ReAct)

The agent thinks about the next step only, acts, reads the result and repeats.

- **Good for**: short tasks, tasks where each step depends on the last result, exploring unknown situations.
- **Weak at**: long tasks with many parts, where it loses track of the bigger goal.

## Pattern 2: plan-and-execute

The agent first writes a plan, a numbered list of steps, then carries them out one by one, updating the plan when something changes.

```
Goal: Compare the pricing of our three main competitors.

Plan:
1. Find each competitor's pricing page.
2. Extract plan names, prices and limits.
3. Put them in one table with our pricing.
4. Write a 5-bullet summary of where we are cheaper or dearer.
```

- **Good for**: longer tasks with clear parts; it keeps the agent on track and makes progress visible.
- **Watch out for**: following a plan that has become wrong. Let the agent **re-plan** when a step fails or reveals new information.

A useful trick is to show the plan to a person before execution starts. Reviewing a five-line plan is much faster than reviewing the result of a wrong one.

## Pattern 3: decomposition

Break a big task into smaller sub-tasks that can each be solved on their own, sometimes in parallel.

"Write a market report on electric scooters in India" becomes:

- Market size and growth
- Main brands and their prices
- Government incentives
- Charging infrastructure

Each sub-task can be handled by the same agent in turn, by separate calls running in parallel, or by specialised agents (lesson 9). The results are then combined.

- **Good for**: broad research and writing tasks; parallel work saves time.
- **Watch out for**: sub-tasks that overlap or contradict each other. Give each one a clear scope and combine them carefully.

## Pattern 4: reflection and self-checking

After producing a result, the agent (or a second model call) reviews it against the goal and fixes problems before finishing.

```
Draft: [the agent's comparison table]

Check:
- Does every competitor have a price? Competitor B is missing the annual plan.
- Are prices in the same currency? Yes, INR.
Fix: search again for Competitor B's annual plan.
```

Reflection catches many simple errors. It works best with **specific checks** ("every row has a price", "every claim has a source") rather than "review your work".

Even better than asking the model to judge itself is **checking in code** where possible: run the tests, validate the JSON, confirm the email address exists. Real feedback beats self-assessment.

## Choosing a pattern

| Task | Pattern to start with |
|---|---|
| Short lookup or action | Step-by-step |
| Several known parts | Plan-and-execute |
| Broad research or writing | Decomposition, maybe in parallel |
| Output must meet a quality bar | Add reflection with specific checks |
| Code or data work | Act, then check with real tests or validation |

Start simple. Add a planning step only when you see the simple agent wandering, and add reflection only when you see errors it could have caught.

## Reasoning models

Some newer models are trained to "think" at length before answering, working through a problem internally before replying. They are often better at planning and multi-step reasoning, but slower and more expensive per call. A common design uses a reasoning model to plan or handle hard decisions, and a faster model for routine steps.

## Key takeaways

- One-step-at-a-time agents wander on long tasks; planning adds structure.
- Plan-and-execute writes a plan first and re-plans when things change.
- Decomposition splits big tasks into scoped sub-tasks, often in parallel.
- Reflection reviews results against specific checks; real checks in code are better still.
- Start with the simplest pattern and add structure where you see failures.

=== quick check
Q: Your agent keeps forgetting parts of a long research task. Which pattern helps most?
- Higher temperature
* Plan-and-execute, with re-planning when a step changes things
- Removing tools
> A written plan keeps all parts of the goal visible and makes progress trackable.

Q: What makes reflection more reliable?
- Asking the model to "review your work"
* Specific checks, and checks in code such as running tests
- Running reflection 10 times
> Concrete checks and real feedback catch more errors than vague self-review.

Q: When is decomposition especially useful?
* Broad tasks that split into independent sub-tasks, which can run in parallel
- One-step lookups
- Tasks with a single tool
> Splitting a broad task into scoped parts keeps each part manageable and can save time.
