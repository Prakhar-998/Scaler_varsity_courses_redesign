---
title: How to Evaluate AI Agents
slug: evaluating-ai-agents
summary: How to tell whether an agent works: build a test set, measure task success, check the steps it took, use LLM judges carefully, and track cost, speed and failures over time.
seo_title: How to Evaluate AI Agents: Metrics, Test Sets and Judges
seo_desc: Learn how to evaluate AI agents: test sets, task success rate, trajectory checks, LLM-as-judge, cost and latency, and catching regressions.
keyword: evaluating ai agents
---
## Why agents need evaluation

An agent that works in a demo can fail on the tenth real request. Because agents choose their own steps, the same input can take different paths, and a change to a prompt, a tool or the model can quietly break something that used to work.

**Evaluation** is how you find out, with evidence, whether the agent does its job, and whether a change made it better or worse. Without it, every improvement is a guess.

## Step 1: build a test set

Start with 20 to 50 realistic tasks, each with a way to judge success. Draw them from real requests where possible and include:

- **Common cases**: the tasks the agent will see most.
- **Edge cases**: missing information, unusual inputs, two requests in one message.
- **Failure cases**: tasks the agent should refuse, escalate or ask about.
- **Past bugs**: every time you fix a failure, add it to the set so it can't come back.

For each task, write down what a good outcome looks like:

```
Task: "Cancel my order A-1093, it's taking too long."
Pass if:
- lookup_order was called with A-1093
- cancel_order was called only if the order is not yet shipped
- the reply tells the customer the outcome and any refund timeline
```

## Step 2: measure the outcome

The most important metric is **task success rate**: the share of tasks the agent completed correctly. Check success as objectively as you can:

- **Exact checks in code**: the right record was updated, the JSON is valid, the tests pass, the number matches.
- **Rubric checks**: for written answers, a short list of criteria ("mentions the refund timeline", "no invented order details").

Code checks are the most reliable. Use them wherever the result can be checked by a program.

## Step 3: check the trajectory

For agents, *how* the task was done matters too. The **trajectory** is the sequence of steps: which tools were called, with what arguments, in what order. Check things like:

- Did it call the required tools, such as looking up the order before answering?
- Did it avoid forbidden actions, such as cancelling a shipped order?
- How many steps did it take? Far more than needed often means confusion.
- Did it recover from tool errors sensibly?

A correct final answer reached through a risky path, such as an unapproved refund that happened to be right, is still a failure.

## LLM-as-judge, used carefully

For open-ended outputs, you can ask a second model to grade the result against a rubric. This scales well, but judges have biases: they can favour longer answers, miss factual errors and be inconsistent.

To make judges trustworthy:

- Give them a **specific rubric** with clear pass or fail criteria, not "rate this from 1 to 10".
- Ask for a **short reason** with each grade, so you can audit it.
- **Check the judge against people**: have a human grade 20 to 30 examples and compare. If they often disagree, fix the rubric.
- Never use a judge where a code check is possible.

## Cost, speed and reliability

Track these on every evaluation run:

| Metric | Why it matters |
|---|---|
| Task success rate | Does it work? |
| Average steps per task | Efficiency, and early warning of confusion |
| Tokens and cost per task | Agents can be surprisingly expensive |
| Time to finish | Users won't wait forever |
| Error and escalation rate | How often it needs a person |

Run each task **more than once**. Because outputs vary, a task that passes 3 out of 5 times is less reliable than one that passes 5 out of 5. Report the pass rate across runs.

## Make it a habit

1. Run the test set before and after every change to a prompt, tool or model.
2. Compare the results side by side; don't ship a change that lowers success.
3. Log real production runs and review a sample every week.
4. Turn new failures into new test cases.

Small, regular evaluation beats a big test you run once.

## Key takeaways

- Evaluation turns "it seems to work" into evidence.
- Build a test set of common, edge and failure cases, and grow it with every bug.
- Measure task success first, using code checks wherever possible.
- Check the trajectory: required tools, forbidden actions, step count.
- Use LLM judges with specific rubrics, check them against people, and track cost, speed and reliability.

=== quick check
Q: What is the single most important metric for an agent?
- Number of tools available
* Task success rate on a realistic test set
- Length of its answers
> Success on real tasks is what matters; the other metrics explain why it succeeds or fails.

Q: Why check an agent's trajectory, not just its final answer?
* A right answer reached through a risky or forbidden step is still a failure
- Trajectories are needed for billing
- Final answers can't be checked
> How the agent acted matters: required tools, forbidden actions and efficiency.

Q: How do you make an LLM judge more trustworthy?
- Use a higher temperature
* Give it a specific rubric and compare its grades with human grades
- Ask it to rate from 1 to 100
> Clear criteria and calibration against people make judge scores meaningful.
