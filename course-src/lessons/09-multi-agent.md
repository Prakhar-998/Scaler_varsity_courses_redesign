---
title: Multi-Agent Systems: When One Agent Isn't Enough
slug: multi-agent-systems
summary: How several agents can share one job: orchestrator and workers, handoffs, and generator and critic. When splitting the work helps, what it costs, and how to keep handoffs reliable.
seo_title: Multi-Agent Systems Explained: Patterns, Pros and Cons
seo_desc: How multi-agent systems work: orchestrator and workers, handoffs, and generator and critic, when splitting work helps, what it costs, and how to debug it.
keyword: multi-agent systems
---
## One job, several agents

Say a policy team asks for a two-page briefing on electric vehicle subsidies in Karnataka, Maharashtra and Tamil Nadu. Each state has its own policy documents, notifications and news coverage, maybe ten long sources per state.

A single agent can do this, but it has to read all thirty sources into one context. By the time it reaches Tamil Nadu, the Karnataka details are far back in a very long conversation, and it starts mixing up which subsidy belongs to which state. It's also slow, because it reads one source after another.

Now split the job. One agent writes a short brief for each state and hands the three briefs to three other agents. Each of those reads only its own state's sources and returns a one-page summary. The first agent then merges the three summaries into the briefing. Each reader works with a clean, focused context, and all three can run at the same time.

That is a **multi-agent system**: work split across several agents, each with its own instructions, its own tools and sometimes its own model, coordinated by code or by another agent.

## Three common patterns

### Orchestrator and workers

In the briefing example, the first agent is the **orchestrator**. It breaks the task into parts, sends each part to a **worker**, waits for the results and combines them. The workers never talk to the user or to each other. They get a brief, do the job and report back.

This is the pattern to reach for when the parts are independent. Workers can run in parallel, which makes wide research much faster, and each worker's context holds only what it needs. The orchestrator sees short summaries instead of thirty raw documents.

### Handoffs

In a handoff, one agent passes the conversation itself to another, which takes over. Think of a payments app's support desk. A **triage** agent reads "₹1,200 was debited but the UPI payment shows failed" and hands the conversation to a payments agent, which can look up the transaction and start a reversal. A message about the app crashing goes to a technical agent instead, and anything about account closure goes to a person.

Each specialist has a short prompt and only the tools for its area, so it makes fewer mistakes than one agent juggling every tool. Handoffs are also easy to explain to the rest of the business: payment problems go to the payments agent. The difference from orchestrator and workers is who stays in charge. A worker reports back to the orchestrator, while a specialist that receives a handoff carries on with the user.

### Generator and critic

One agent produces a draft and a second reviews it against a list of checks, sending it back with notes until it passes or a round limit is reached. This is the reflection pattern from lesson 6, split across two agents so the reviewer has its own instructions and isn't marking its own work. The same advice applies: specific checks ("every subsidy amount has a source") work far better than "review this", and a check in code beats either.

## When splitting the work helps

There are four good reasons to use more than one agent, and each one is a specific problem a single agent has.

The first is **independent parts**. If the job splits into pieces that don't depend on each other, such as ten markets, twenty competitors or thirty documents, workers can handle them in parallel.

The second is **context that would overflow**. A worker can read a lot of material and return a short summary, so the agent writing the final answer never has to hold everything at once.

The third is **very different specialisms**. When one prompt has to cover refunds, technical faults and fraud, with a dozen tools, the model gets confused about which rules apply. Separate agents with separate prompts and tools keep each one simple.

The fourth is **separating permissions**. An agent that browses the web reads untrusted text, so it shouldn't be the one that can move money. Putting the payment tool in a separate, locked-down agent means a poisoned web page can't reach it directly.

## What it costs

Every agent makes its own model calls and reads its own instructions and documents. A run with an orchestrator and three workers can easily cost several times what one agent would, and it isn't always faster once you count the orchestrator's own steps.

Information gets lost between agents, because every handoff is a summary. Suppose a customer told the triage agent, "I need it under ₹15,000 and delivered before Diwali." If the brief to the next agent only says "find a phone", both constraints are gone, and the final answer will be confidently wrong.

Debugging gets harder too. When a multi-agent system gives a wrong answer, the mistake could have come from any agent or from any handoff between them. With one agent there's one trace to read. With five, you have to find which step first went wrong.

Finally, agents can disagree or loop. A generator and a critic with conflicting rules will pass the same draft back and forth until something stops them.

So the rule is: **build the best single agent you can first**, and split it only when you can name the specific problem the split solves. "It feels more organised" isn't one of the four reasons above.

## Making handoffs reliable

Most multi-agent failures happen at the handoffs, so that's where to put your effort. Start by writing down the contract: exactly what each agent receives and what it must return, as structured data instead of free text. Here is a small, runnable sketch of an orchestrator sending briefs to workers in parallel:

```
import json
from concurrent.futures import ThreadPoolExecutor
from dataclasses import dataclass, asdict

@dataclass
class Brief:
    goal: str               # the user's overall goal, not just this part
    scope: str              # what this worker covers
    constraints: list[str]
    return_format: str

def run_worker(brief: Brief) -> dict:
    # Replace this with your agent loop from lesson 7,
    # passing json.dumps(asdict(brief)) as the task.
    return {"scope": brief.scope, "summary": "(worker output)", "sources": []}

GOAL = "Two-page briefing comparing EV subsidies in three states"
briefs = [
    Brief(goal=GOAL, scope=state,
          constraints=["Use official state sources first", "Give amounts in rupees"],
          return_format="JSON with scope, summary (max 250 words), sources")
    for state in ["Karnataka", "Maharashtra", "Tamil Nadu"]
]

with ThreadPoolExecutor(max_workers=3) as pool:
    results = list(pool.map(run_worker, briefs))

for brief, result in zip(briefs, results):
    print("HANDOFF", json.dumps(asdict(brief)), "->", json.dumps(result))
```

A few details in that sketch matter. Every brief carries the user's overall goal, because a worker that only sees "Karnataka" can't tell what's relevant. The return format is fixed, so the orchestrator can check each result before using it and reject one that's missing its sources. And the last loop logs every handoff with its input and output. When the final briefing is wrong, that log is how you find out whether the orchestrator wrote a bad brief or a worker misread a good one.

Two more rules keep things under control. Cap the number of rounds, so a generator and critic can bounce a draft three times at most before a person looks at it. And keep one owner: a single agent or piece of code is responsible for the final answer, so there's never a question of whose output the user sees.

## Agents talking across companies

Everything above happens inside your own code, where you control both sides of every handoff. Things get harder when your agent needs to work with an agent someone else built, on a different platform. The **Agent2Agent protocol (A2A)**, started by Google and now a Linux Foundation project, is one standard for this. Each agent publishes an "agent card" describing what it can do and how to reach it, and other agents send it tasks over HTTP.

A2A and MCP fit together. MCP connects an agent to tools and data, and A2A connects an agent to other agents. For a system that lives in one codebase you don't need either for the agent-to-agent part: clear contracts and good logs matter far more.

## Try this

Take the task list you wrote at the end of lesson 1 and pick the most complicated task on it. Sketch it first as a single agent: its tools and its instructions. Then ask which of the four reasons above, if any, applies. If one does, write the brief for one worker using the fields in the sketch: goal, scope, constraints and return format. If none does, you've just saved yourself the cost of a multi-agent system.

=== quick check
Q: Which job gains most from an orchestrator with parallel workers?
- Answering one customer's question from a single FAQ page
* Comparing ten separate markets, each with heavy reading
- A refund agent that has to use four different tools
> The markets are independent, so workers can read them in parallel, each with a clean context. The other two are single-agent jobs.

Q: A worker's summary drops the customer's ₹15,000 budget, and the final answer ignores it. What would have prevented this?
* Putting the user's goal and constraints in every brief
- Giving the worker a larger model with a longer context
- Letting the worker and the orchestrator talk more freely
> Each handoff is a summary, so details are lost unless the contract carries them. A bigger model can't use a constraint it never received.

Q: A triage agent passes a UPI complaint to a payments agent, which then talks to the user. How is this different from orchestrator and workers?
- The payments agent must use a different model from triage
- Triage keeps the conversation and checks each reply first
* The payments agent takes over instead of reporting back
> In a handoff the specialist carries on with the user. A worker returns its result to the orchestrator, which stays in charge.
