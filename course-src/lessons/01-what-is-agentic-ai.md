---
title: What Is Agentic AI?
slug: what-is-agentic-ai
summary: What agentic AI means, how an agent differs from a chatbot and from a fixed workflow, the parts every agent has, and when you should not build one.
seo_title: What Is Agentic AI? Meaning, Examples and How It Works
seo_desc: Agentic AI explained simply: how AI agents differ from chatbots and workflows, the parts of an agent, real examples, and when not to use one.
keyword: what is agentic ai
---
## Agentic AI in one sentence

**Agentic AI** is AI that works towards a goal by itself. It picks the next step, carries it out with a tool, looks at what happened, and keeps going until the job is done or it gets stuck and asks for help.

The word comes from *agency*, the ability to act. A program has agency when it chooses what to do next instead of following steps someone wrote down in advance. That one difference, who chooses the steps, is what the rest of this course is about.

## Chatbot, workflow or agent?

Most products sold as "AI agents" are one of three things, and from the outside they can look identical. The way to tell them apart is to ask who decides what happens next.

| | Chatbot | Workflow | Agent |
|---|---|---|---|
| Who decides the steps | The user, one message at a time | The developer, in code | The model, while it runs |
| Uses tools | Rarely | Yes, in a fixed order | Yes, picked as needed |
| Number of model calls | One per message | Known in advance | Depends on the task |
| Good for | Questions and drafting | Repeatable processes | Messy, multi-step tasks |

Take a food delivery app's support desk. A **chatbot** answers "What is your refund policy?" and that's the end of it. A **workflow** handles every complaint the same way: read the message, classify it as late, missing or wrong item, fetch the order, draft a reply. An LLM might do the classifying and the drafting, but the order of steps is fixed in code, and it never changes.

Now give an **agent** the goal "Sort out this customer's missing order." It might fetch the order and see the rider marked it delivered at 9:42 pm. It checks the rider's GPS trail, finds they were two kilometres away at the time, and decides the order was never delivered. Then it refunds the amount and flags the rider's account for review. With a different customer, it might find the order was left with the building's security guard and just tell them so. Nobody wrote "check the GPS trail" into the code. The agent decided to, based on what it found.

## A worked example

Say you ask an agent: "Book me the cheapest flight from Delhi to Bengaluru next Friday, arriving before noon."

1. It calls a `search_flights` tool with the date and cities.
2. The two cheapest results are ₹200 apart, but the cheaper one lands at 12:40 pm, so it drops that one.
3. It calls `get_fare_rules` on the remaining option and sees there's no free check-in baggage. It notes this for you.
4. Before calling `book_flight`, it stops and asks you to confirm, because booking spends your money.
5. You say yes. It books and sends you the PNR.

Step 3 is the interesting one. You never asked about baggage. The agent checked because a cheap fare with no baggage often isn't the cheapest once you add a bag, and it knew that was worth flagging. Choosing a step nobody scripted is what makes it agentic.

## What an agent is made of

Strip away the branding and almost every agent has the same five parts.

The **model**, usually an LLM, reads the situation and decides what to do next. It's the only part that "thinks", and it can't do anything by itself.

The **instructions**, written in a system prompt, tell it the goal, the rules ("never refund more than ₹2,000 without approval") and how to talk to people.

The **tools** are functions the model can ask your code to run: search the order database, send a WhatsApp message, run a SQL query. The model never runs them directly. It asks, your code runs them, and the result goes back to the model.

**Memory** is what the agent knows so far: what's happened in this task, and sometimes facts saved from earlier ones, like a customer's preferred language.

The **loop and its limits** is the plain code that keeps calling the model until the task is done. It also enforces the stopping rules: a maximum number of steps, a time limit, a spending cap. Beginners leave this part out, and their agents run in circles until something breaks.

You'll build each of these yourself over the next few lessons.

## How much should it do alone?

Agency isn't on or off. It works more like a dial with four settings:

1. **Suggest**: the AI proposes an action and a person carries it out.
2. **Act with approval**: the AI prepares the action and a person clicks approve.
3. **Act within limits**: the AI handles low-risk steps alone and asks before risky ones.
4. **Fully autonomous**: the AI does everything end to end.

Most agents that are actually in production sit at settings 2 or 3. The rule for picking a setting is simple: **the more a wrong action costs, and the harder it is to undo, the less the agent should do alone.** Reading a document wrong costs a few seconds. Sending ₹40,000 to the wrong account costs a lot more, and you might never get it back.

## Where you'll find agents today

The strongest use so far is in **software development**. Coding agents read a codebase, edit files, run the tests and fix what fails, all in a loop. Running the tests tells the agent right away whether it got the change right, which is a big part of why these agents work well.

**Customer support** is the other big one: looking up orders, issuing refunds below a set amount and passing the rest to a person. You'll also see agents doing **research** (search, read, summarise with citations), **operations** work such as matching invoices to payments or cleaning up CRM records, and **data analysis**, where the agent writes a SQL query, runs it, checks the result looks sensible and explains it.

## When you shouldn't build one

Agents are slower and more expensive than a single model call. They're also harder to test, because the same input can take a different path on Tuesday than it did on Monday. A lot of "agent" projects would have been better off as something simpler.

Before you build one, ask three questions. If the steps are the same every time, a workflow will be cheaper, faster and far easier to debug. If one well-written prompt with the right context can do the job, you don't need a loop at all. And if you can't tell whether the agent succeeded, you won't be able to improve it, so sort out how you'll measure success first.

Start with the simplest thing that works, and add agency only where the task genuinely varies.

## Try this before the next lesson

Pick a task you do every week at work or college, such as filing expenses, preparing for a weekly review or answering the same student questions. Write down the steps you take. Then mark each step as *always the same* or *depends on what I find*. If almost everything is "always the same", that task needs a workflow. If many steps depend on what you find, it's a candidate for an agent. Keep the list: you'll come back to it in lesson 7.

=== quick check
Q: A support bot always classifies the ticket, looks up the order, then drafts a reply, and an LLM does the classifying. What is it?
- An agent, because an LLM makes decisions inside it
* A workflow, because the steps are fixed in code
- A chatbot, because it ends by writing a reply
> Using an LLM doesn't make something an agent. The developer fixed the order of steps, so it's a workflow.

Q: An agent can refund customers. Which should mainly decide whether refunds need a person's approval?
- How accurate the model is on public tests
- How many refunds the team processes daily
* How costly and hard to undo a wrong refund is
> Autonomy should match the cost of a mistake. A wrong refund costs the same whatever the model's test score.

Q: Which part of an agent stops it running in circles or overspending?
* The loop, with its step, time and cost limits
- The system prompt, telling it to stop when done
- The memory, which records how far it has got
> Stopping rules are enforced in the loop's code. A prompt can ask the model to stop, but only code can make sure it does.
