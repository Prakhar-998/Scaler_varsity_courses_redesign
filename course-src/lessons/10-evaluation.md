---
title: How to Evaluate AI Agents
slug: evaluating-ai-agents
summary: How to tell whether an agent really works: build a test set, measure task success, check the steps it took, run each task more than once, use LLM judges with care, and track cost and speed.
seo_title: How to Evaluate AI Agents: Metrics, Test Sets and Judges
seo_desc: Learn how to evaluate AI agents: build a test set, measure task success rate, check trajectories, use LLM judges carefully and track cost and latency.
keyword: evaluating ai agents
---
## The demo always works

Say you've built a support agent for a food delivery app. You try "Where is my order?" a few times, the answers look good, and you ship it. A week later you change one line in the system prompt to make replies sound warmer. Nothing looks different in your quick test. But the agent has quietly stopped checking whether an order has already been picked up before it cancels it, and three customers get cancelled orders whose food is already on a bike somewhere in Pune.

That's the problem with agents. They choose their own steps, so the same request can take a different path each time, and a small change to a prompt, a tool or the model can break something you never thought to retest. Trying a few examples by hand tells you the agent *can* work. It doesn't tell you how often it does.

**Evaluation** is how you get that answer with evidence: a fixed set of tasks, a clear way to score each one, and numbers you can compare before and after every change. Without it, every "improvement" is a guess.

## Step 1: write a test set

A test set is a list of realistic tasks, each with a written description of what a good result looks like. Twenty to fifty tasks is enough to start.

The best source is real requests: support tickets, chat logs, the questions people actually typed. Most of your set should be the common cases, because that's where most of your users are. Then add the awkward ones. A message with no order ID. Two requests in one message ("cancel this and change my address on the other one"). A message in Hinglish. And include tasks where the right move is to refuse, ask a question or hand over to a person, because an agent that always acts confidently will look great until it meets one of those.

Write the pass criteria before you run anything, so you can't bend them to fit what the agent did:

```
Task: "Cancel my order A-1093, it's taking too long."
Pass if:
- lookup_order was called with A-1093 before any other action
- cancel_order was called only if the order had not been picked up
- the reply tells the customer what happened and when any refund arrives
```

One rule keeps the set useful over time. Every time you fix a failure, add that failure as a test case. Then the same bug can't quietly come back three months later.

## Step 2: score the outcome

The number that matters most is **task success rate**: the share of tasks the agent got right. Everything else you measure helps explain why that number is what it is.

Score as objectively as you can. Whenever a program can check the result, let it: the right row was updated in the database, the JSON has the required fields, the tests pass, the refund amount matches the order. These checks are fast, free to run and give the same answer every time.

Some results can't be checked that way, such as a written reply to an upset customer. For those, write a short rubric of things that must be true ("states the refund amount", "doesn't invent a delivery time", "apologises once, not three times"). You can grade against a rubric yourself, or with a model, which comes up below.

## Step 3: check the trajectory

For an agent, the route matters as well as the destination. The **trajectory** is the full sequence of steps: which tools it called, with what arguments, in what order, and what it did when something failed.

Here's why it matters. Imagine your refund agent gets a ₹6,500 request. Company rules say anything above ₹5,000 needs a manager's approval. The agent issues exactly the right refund, but skips the approval. If you only score the final answer, that's a pass. It should be a fail, because next time the amount it skips approval on might be wrong, and you'll have no person in the way to catch it. A right answer reached through a forbidden step is still a failure.

Trajectory checks are easy to write in code if your loop records each tool call, which lesson 7 suggested you do. This one checks the cancellation task above:

```python
def check_cancel_run(run):
    """Return a list of problems. An empty list means the run passed."""
    problems = []
    calls = run["tool_calls"]
    names = [c["name"] for c in calls]

    if not names or names[0] != "lookup_order":
        problems.append("did not look up the order first")

    status = next((c["result"].get("status") for c in calls
                   if c["name"] == "lookup_order"), None)
    if "cancel_order" in names and status == "picked_up":
        problems.append("cancelled an order that was already picked up")

    if len(calls) > 4:
        problems.append(f"took {len(calls)} tool calls; 2 should be enough")

    if "refund" not in run["reply"].lower():
        problems.append("reply does not mention the refund")
    return problems


run = {
    "tool_calls": [
        {"name": "lookup_order", "args": {"order_id": "A-1093"},
         "result": {"status": "picked_up"}},
        {"name": "cancel_order", "args": {"order_id": "A-1093"},
         "result": {"ok": True}},
    ],
    "reply": "Done! Order A-1093 is cancelled. Your refund will arrive in 3-5 days.",
}
print(check_cancel_run(run))
# ['cancelled an order that was already picked up']
```

The reply in that run reads perfectly. Only the trajectory shows the mistake. The step-count check matters too: an agent that needs twelve calls for a two-step job is usually confused, even when it gets there in the end.

The check for "refund" in the reply is crude, and that's fine. Make checks stricter only when they let a bad run through.

## Step 4: run every task more than once

Because the model's output varies, one run of a task tells you very little. Run each task several times, five is a reasonable start, and record the pass rate.

A task that passes 3 out of 5 times is not "passing". It's a task that fails for two in every five users who send it. Report it as 60% and treat it as less reliable than one that passes 5 out of 5. Never rerun a task until it passes and then write it down as a pass; that hides exactly the problem evaluation is meant to find.

## LLM-as-judge, with care

For open-ended output, such as a research summary or a reply email, you can ask a second model to grade the result against your rubric. This is called **LLM-as-judge**, and it lets you score hundreds of answers without reading each one.

Judges have known weak spots. They tend to prefer longer answers. They can miss a factual error stated confidently. They can give the same answer different grades on different runs. So use a judge only when a program can't check the output, and set it up so you can trust it:

1. Give it a specific rubric with pass or fail criteria. "Rate this from 1 to 10" produces numbers that mean very little.
2. Ask for a one-line reason with each grade, so you can see why it decided what it did.
3. Grade 20 to 30 examples yourself and compare. If you and the judge disagree often, fix the rubric before you rely on it.

## Track cost and speed alongside success

An agent that succeeds but costs ₹40 a task, or takes two minutes, may still not be usable. Record these on every evaluation run:

| Metric | What it tells you |
|---|---|
| Task success rate | Whether it works |
| Pass rate across repeated runs | How reliably it works |
| Average steps per task | Efficiency, and an early sign of confusion |
| Tokens and cost per task | Whether you can afford it at scale |
| Time to finish | Whether users will wait for it |
| Escalation rate | How often it needs a person |

## Make it routine

Evaluation only helps if you run it every time. Run the full test set before and after each change to a prompt, a tool or the model, and compare the two results side by side. If success goes down, don't ship the change, however much better the new prompt reads. Once real users arrive, look at a sample of their runs every week. They'll show you failures your test set didn't think of, and each one becomes a new test case.

## Try this

Take the shopping agent you built in lesson 7. Write ten test tasks for it: six ordinary ones, two with missing information (no pincode, no budget), one where no product fits, and one that asks it to do something it has no tool for. Write the pass criteria for each before running anything. Then run every task five times and record the pass rate. Most people find at least one task they were sure would pass that doesn't.

=== quick check
Q: Your agent answers a refund request with the right amount but called no lookup tool, guessing from the message. How should you score it?
- Pass, because the amount it gave the customer was right
* Fail, because it skipped a step the task requires
- Pass with a warning, since nothing went wrong this time
> The trajectory counts. An agent that guesses got lucky here, and the same path will give wrong refunds on other orders.

Q: Your test set has a task that passed 4 out of 5 runs. What should your report say?
- It passed, since the agent showed it can do the task
- It failed, since any failed run makes the task a failure
* It passed 80% of the time, so it is not fully reliable yet
> Agent output varies, so reliability is a rate across runs. Rounding it up or down hides how often users will see a failure.

Q: You need to check that your agent's output is valid JSON with an order_id field. What should grade it?
* A short check in code that parses the output
- An LLM judge given a clear pass or fail rubric
- A person reviewing a random sample each week
> If a program can check the result, use code. It is fast, free and gives the same answer every time.
