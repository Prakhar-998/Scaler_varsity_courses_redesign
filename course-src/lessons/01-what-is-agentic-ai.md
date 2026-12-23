---
title: What Is Agentic AI?
slug: what-is-agentic-ai
summary: What agentic AI means, how an agent differs from a chatbot and from a fixed workflow, the parts every agent has, and when you should not build one.
seo_title: What Is Agentic AI? Meaning, Examples and How It Works
seo_desc: Agentic AI explained simply: how AI agents differ from chatbots and workflows, the parts of an agent, real examples, and when not to use one.
keyword: what is agentic ai
---
## Agentic AI in one sentence

**Agentic AI** is AI that works towards a goal on its own: it decides the next step, takes an action with a tool, looks at the result and repeats until the job is done or it needs help.

The word "agentic" comes from *agency*, the ability to act. A system has agency when it chooses its own actions instead of following a script written in advance.

## Chatbot, workflow or agent?

Three kinds of LLM application look similar from the outside but behave very differently.

| | Chatbot | Workflow | Agent |
|---|---|---|---|
| Who decides the steps | The user, one message at a time | The developer, in code | The model, at run time |
| Uses tools | Rarely | Yes, in a fixed order | Yes, chosen as needed |
| Number of model calls | One per message | A known number | Varies with the task |
| Good for | Questions and drafting | Repeatable processes | Open-ended, multi-step tasks |

A **chatbot** answers. You ask "What is our refund policy?" and it replies.

A **workflow** runs steps the developer fixed in advance. For example: read the support ticket, classify it, look up the order, draft a reply. The LLM may do the classifying and drafting, but the order of steps never changes.

An **agent** gets a goal and chooses its own path. Given "Sort out this customer's delayed order", it might look up the order, see that the courier lost it, check stock, create a replacement shipment and draft an apology, or it might decide a refund is better. The steps depend on what it finds.

## A worked example

Imagine you ask an agent: "Book me the cheapest flight from Delhi to Bengaluru next Friday morning."

1. The agent decides it needs flight data and calls a **search_flights** tool with the date and cities.
2. It reads the results, notices two flights are cheapest but one lands after noon, and filters to morning arrivals.
3. It calls a **get_fare_rules** tool to check baggage on the cheaper option.
4. It asks you to confirm before calling **book_flight**, because booking costs money.
5. After you confirm, it books and returns the confirmation.

No developer wrote "check baggage after filtering". The agent chose that step because of what it saw. That choice is what makes it agentic.

## The parts of an agent

Almost every agent, however complex, has the same five parts:

- **A model** (usually an LLM) that reads the situation and decides what to do next.
- **Instructions**: a system prompt describing the goal, the rules and the tone.
- **Tools**: functions the agent can call, such as search, a database query, sending an email or running code.
- **Memory**: what the agent knows about the task so far, and anything it should remember across sessions.
- **A loop and limits**: the code that keeps calling the model until the task is done, plus stopping rules such as a maximum number of steps or a spending cap.

You will build each of these in this course.

## The autonomy spectrum

Agency is not on or off. It is a dial.

1. **Suggest**: the AI proposes an action and a person does it.
2. **Act with approval**: the AI prepares the action and a person approves it.
3. **Act within limits**: the AI acts on its own for low-risk steps and asks for approval on risky ones.
4. **Fully autonomous**: the AI acts on its own end to end.

Most useful business agents sit at levels 2 and 3. Full autonomy is rare, because mistakes are expensive and hard to undo. A good rule: **the cost of a wrong action decides how much autonomy you give.** Reading a document is cheap to get wrong; sending money is not.

## Where agents are used today

- **Customer support**: resolving tickets by looking up orders, issuing refunds within limits and escalating the rest.
- **Software development**: coding agents that read a codebase, edit files, run tests and fix failures.
- **Research and analysis**: agents that search, read sources and write a summary with citations.
- **Operations**: reconciling invoices, updating CRM records, triaging alerts.
- **Data work**: writing and running SQL queries, then explaining the result.

## When not to build an agent

Agents are slower and more expensive than a single model call, and they are harder to test because the path changes from run to run. Before you build one, ask:

- **Can a fixed workflow do it?** If the steps are always the same, a workflow is cheaper, faster and easier to debug.
- **Can one good prompt do it?** Many "agent" ideas are a single call with good context.
- **Can you check the result?** If you cannot tell whether the agent succeeded, you cannot improve it.

Start with the simplest thing that works and add agency only where the task really varies.

## Key takeaways

- Agentic AI chooses its own next step towards a goal, using tools and checking results.
- Chatbots answer, workflows follow fixed steps, agents decide the steps at run time.
- Every agent has a model, instructions, tools, memory and a loop with limits.
- Autonomy is a dial; match it to how costly a mistake would be.
- Use the simplest design that works. Many tasks do not need an agent.

=== quick check
Q: What makes a system "agentic" rather than a fixed workflow?
- It uses a larger language model
* The model chooses the next step at run time based on what it finds
- It runs on a schedule
> In a workflow the developer fixes the steps in advance. In an agent, the model decides them as it goes.

Q: Which task is the best fit for a fixed workflow instead of an agent?
- Investigating why a customer's order went missing
* Classifying every new ticket and routing it to one of five teams
- Researching a new market and writing a report
> When the steps are always the same, a workflow is cheaper, faster and easier to test.

Q: Which part of an agent stops it running forever or overspending?
- The system prompt
- The memory
* The loop and its limits, such as a maximum number of steps
> Stopping rules live in the loop code: step limits, time limits and cost caps.
