---
title: Planning and Reasoning Patterns for AI Agents
slug: ai-agent-planning
summary: How agents handle bigger tasks: step-by-step ReAct, plan-and-execute with re-planning, decomposition into sub-tasks, and reflection with specific checks. Plus how to choose between them.
seo_title: AI Agent Planning: ReAct, Plan-and-Execute and Reflection
seo_desc: AI agent planning patterns explained with one example: step-by-step ReAct, plan-and-execute, re-planning, decomposition and reflection with real checks.
keyword: ai agent planning
---
## Why one step at a time isn't always enough

The agent loop from lesson 2 decides one step at a time: think, act, read the result, repeat. For short tasks that's exactly right. For longer ones, it tends to wander.

Give it this goal: "Compare the pricing of three project-management tools for a 12-person team and recommend one." Here's how a step-by-step agent can go wrong. It searches for the first tool's pricing and finds it. It moves on to the second tool, whose page says "contact sales", so it searches again, then again with different words. Eight steps later it's still on tool two, it has lost track of the third, and it writes a recommendation based on one price. No single step was wrong. The agent just never had the whole job in view.

**Planning** means giving the agent that view. Below are four ways to do it, from the least structure to the most, and how to choose between them. Real agents often mix them.

## Step-by-step (ReAct)

This is the loop you already know. The agent reasons about the next step only, takes it, reads the observation and decides again. Lesson 2 traced it as Thought, Action, Observation.

Its strength is that it reacts to what it finds. When each step depends on the last result, as in working out why a UPI payment failed, you can't plan far ahead anyway, because you don't know what the next lookup will show. Its weakness is long tasks with several separate parts, where it loses track of the parts it hasn't started. Raising the step limit doesn't fix that. It only gives the agent more room to wander.

## Plan-and-execute

Here the agent writes a plan first, as a short numbered list, and then works through it.

```
Goal: Compare pricing of Tool A, Tool B and Tool C for a 12-person team.

Plan:
1. Find the pricing page for each tool.
2. For each, note the plan that fits 12 users, its price per user per month,
   and the source URL.
3. Convert every price to rupees per month for the whole team.
4. Put the three in one table.
5. Recommend one, with the main reason.
```

The plan stays in the history on every call, so the agent can always see what's done and what isn't. Tool C can't be forgotten, because it's sitting in step 1 in plain text. You can see progress too: if the run stops at step 3, you know exactly where it got to.

The risk is following a plan after it has stopped making sense. When Tool B's page says "contact sales", a rigid agent keeps trying to finish step 2 for Tool B. A better one **re-plans**: it records Tool B's price as "not public", notes it in the table, and moves on. Let the agent revise the plan whenever a step fails or turns up something new, and keep the revised plan in the history so you can see why it changed.

One cheap trick is worth using often: show the plan to a person before the agent starts. Reading a five-line plan takes ten seconds. Reading the output of a wrong one, after the agent has spent twenty tool calls on it, takes much longer and costs real money.

## Decomposition

Some tasks are too broad for one list. "Write a market report on electric scooters in India" isn't five steps. It's several separate pieces of research: market size and growth, the main brands and their prices, government subsidies, and charging infrastructure.

**Decomposition** splits a task like this into sub-tasks that can each be done on their own. The same agent can work through them in turn, separate model calls can run them in parallel, or specialised agents can each take one (lesson 9). A final step combines the results.

Running sub-tasks in parallel saves a lot of time on research work, and each one gets a clean, focused context instead of sharing one crowded history. The cost is in the joins. If the brands sub-task and the subsidies sub-task both end up working out the price after subsidy, you get overlap, or two different numbers for the same scooter. Give each sub-task a clear scope, including what it should leave to the others, and make the combining step look for contradictions.

## Reflection and self-checks

**Reflection** means checking the result against the goal before finishing, and fixing what's wrong. The same model can do it in another call, or a separate reviewer call with its own instructions can.

A request like "Review your work and improve it" catches very little, because the model that wrote the table tends to think the table is fine. Specific checks work much better:

```
Check the table against these rules:
- Does every tool have a price, or the words "not public"?
- Is every price in rupees per month for 12 users?
- Does every row have a source URL?
List each rule that fails, then fix it.
```

Each of those rules has a yes-or-no answer, and that's why they work. The model doesn't have to judge quality in general, only look for specific gaps.

Better still, check in code wherever you can. A program can confirm that every row has a non-empty price, that the JSON is valid, or that each source URL actually loads. For a coding agent, the best check of all is to run the tests and give it the results. A failing test tells the agent something its own review can't, which is a big part of why coding agents do as well as they do.

## Choosing a pattern

| Task | Start with |
|---|---|
| Short lookup or single action | Step-by-step |
| Several known parts | Plan-and-execute, with re-planning |
| Broad research or writing | Decomposition, in parallel where parts are independent |
| Output has to meet a quality bar | Add reflection with specific checks |
| Code or data work | Act, then check with real tests or validation |

Every pattern adds calls, time and cost. A plan is one extra call. Reflection can double the cost of the final step. Decomposition with five parallel workers uses roughly five times the tokens, even if it finishes sooner. So start with step-by-step, watch real runs, and add structure only where you see a specific failure: a plan when the agent forgets parts of the goal, reflection when it hands over mistakes a check would have caught.

## Reasoning models

Some models are trained to work through a problem at length before they reply. They tend to do better at planning and multi-step problems, and they're slower and more expensive per call. A common design uses one of them for the hard decisions, such as writing or revising the plan, and a faster, cheaper model for routine steps, such as pulling a price out of a page.

## Try this

Pick a task with several parts that you might hand to an agent, such as comparing three laptops for college under ₹60,000, or finding a two-bedroom flat to rent near your office. Write the plan the agent should make, in five or six steps. Then write three yes-or-no checks it should run before it says it's done, and mark which of them a program could check without asking the model. Finally, name one thing that could happen halfway through that should make it re-plan.

=== quick check
Q: Partway through its plan, an agent finds one of three suppliers has no public price list. What should it do next?
- Keep searching other sites until it finds a price
* Record it as not public, update the plan, go on
- Start the whole plan again from the first step
> Plans should change when the facts do. Re-planning keeps the agent moving instead of stuck on a step that can't be done.

Q: Which instruction gives a reflection step on a sales report the best chance of catching errors?
- "Read the whole report again and make it better."
- "Rate the report from 1 to 10 for overall quality."
* "Does every region have a total and a source?"
> Specific yes-or-no checks find real gaps. Vague requests to review or rate the work catch much less.

Q: Which of these tasks suits decomposition with parallel workers best?
* Summarising five unrelated government schemes
- Finding out why one UPI payment was declined
- Looking up the delivery status of one order
> The five summaries don't depend on each other, so they can run side by side. The other two are short chains where each step needs the last result.
