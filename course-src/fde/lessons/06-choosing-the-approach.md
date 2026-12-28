---
title: Prompt, RAG, Agent or No AI? Choosing the Approach
slug: prompt-rag-or-agent
summary: Five ways to solve a customer problem, from a plain script to an agent, and a decision process for picking one, applied to Sahyadri Freight's shipment queries.
seo_title: RAG vs Agent: How to Choose the Right AI Approach
seo_desc: RAG vs agent vs prompt vs plain script: a simple decision process for choosing an AI approach, worked through on a real-world shipment support problem.
keyword: rag vs agent
---
## Five options on the table

You have a scope and you know what data you can touch. Now you decide how to build it, and the honest list of options is longer than the word "chatbot" suggests.

**No AI** means fixing the process or using something that already exists, such as a tracking page or a message sent automatically when a truck is delayed. A **rules-based script** is ordinary code: look up the shipment, fill a template. **Prompt only** is a single model call with instructions and whatever the user pasted in.

**RAG** (retrieval-augmented generation) has your code fetch relevant information first and put it into the prompt, so the model answers from it. With **tool calling**, the model can ask your code to run a function, such as a status lookup, and read the result. When the model keeps choosing tools in a loop until the goal is met, you have an **agent**.

| Approach | Fits when | Main cost |
|---|---|---|
| No AI | The problem is a broken or missing process | Persuading people to change |
| Script | Inputs are structured and rules are stable | Breaks on unexpected input |
| Prompt only | Everything needed is already in the request | Can't know anything else |
| RAG | Answers depend on documents or records you can fetch | Bad retrieval gives bad answers |
| Tools or agent | Needs live data or a varying sequence of steps | Slower, costlier, harder to test |

## RAG vs agent

People often argue about these two as if they were rivals. They answer different questions.

RAG is about what the model knows when it writes. Your code decides what to fetch, fetches it, and the model reads it. An agent is about who decides the next step. The model looks at what it has, picks an action, looks at the result and picks again.

Think of a warranty desk. If staff ask what the policy covers, the answer sits in a document: retrieve the right section and let the model explain it. If staff ask it to sort out a customer's claim, which may mean checking the purchase date, then the service history, then perhaps raising a replacement, the steps depend on what each check finds. That leans towards an agent.

One system can use both, and a search tool is a form of retrieval. So the useful question is how much choice the model needs. Give it no more than that, because every extra choice is another path you have to test.

## A decision process

Work through these in order and stop at the first that solves the problem.

First, would fixing the process remove the question? If it would, do that, since there's nothing to maintain afterwards. Second, are the inputs structured and the rules clear? Write a script: it's cheap, fast and gives the same answer every time. Third, does the task involve messy language but no outside facts, like rewriting a note in polite English? One prompt will do.

Fourth, does the answer depend on information the model doesn't have? Fetch it in code and put it in the prompt. Fifth, do the lookups needed change from one request to the next, based on what the request says or what an earlier lookup returned? Let the model call tools, and limit how many calls it can make.

The order runs from predictable to flexible. Flexibility feels good in a demo and costs you in production, where the same query can take a different path on Tuesday than it did on Monday.

## Applying it to Sahyadri

Start with no AI, and mean it. A tracking page showing status and location might stop some manufacturers from writing in at all. Say so to Meera Kulkarni, even though you were sent to sell usage of an AI platform. Sahyadri has no such page today, and it wouldn't explain why a truck is late, so the queries to the support team would continue. It's worth putting on their list anyway.

Could a script do it? Partly. Given a clean shipment number, code can fetch the status and fill a template. But the tickets you read in lesson 4 aren't clean. People send purchase order numbers, ask about "yesterday's Hubli load", mix Hindi and English, or ask two things in one email. The delay reasons are typed by hand and read like "veh issue, alt arr". A script stumbles on both ends: reading the question and turning the note into a sentence a customer can be sent.

Prompt only is out, since the model can't know where a truck is. It would still write a confident reply, which is the worst outcome available.

So the facts have to be fetched. The delay sheet is a retrieval job: find the rows for this shipment and give them to the model. The data is small and keyed by shipment, so an ordinary lookup in code is enough. There's no need for a vector database, however good it would look on an architecture diagram.

Status and location are live, so they come through two tools: one reads the shipment from the TMS, the other gets the truck's position from the GPS vendor. The model reads the query and asks for what it needs. A delivered shipment needs no GPS call, which also helps with the vendor's rate limit.

## The design you'll build

The result is a narrow assistant: retrieval over the delay sheet, two tool calls and a **human handoff**, which means passing the case to a person with what has been found so far. The support executive pastes a query and gets a draft, or a note saying why there isn't one.

It hands off when the shipment can't be identified, when the TMS and GPS disagree, when no delay reason is recorded, or when the question is about anything else, such as billing or damage. In the missing-reason case it can still show the status and location, but it must say that the reason isn't recorded.

Some parts stay in plain code on purpose: stripping phone numbers, deciding when to hand off where a rule will do, and capping tool calls. The model handles language and picks between two lookups. It can't write to any system, so its worst mistake is a bad draft that an executive has to catch.

This has trade-offs. It won't feel like the chatbot someone imagined, it depends on ops filling in the sheet, and a tired executive may approve drafts without reading them. Tell the customer all three now, along with how you'll watch for them.

Write the choice down in half a page: what you picked, what you rejected and what would change your mind. If manufacturers later get direct access, or the assistant has to reschedule deliveries, revisit it. In lesson 7 you'll build a rough version to find out whether the idea survives real tickets.

## Try this

Take the list of tasks from your own work or college, or think of three complaints you hear often. Run each through the five questions and write down where you stopped, with one sentence of reasoning. If all three end at "agent", go back and argue for the step above. You'll usually find a part that a script or a single prompt can handle.

=== quick check
Q: A team wants answers to questions about a 60-page HR policy, with nothing to update or act on. What fits best?
* Retrieve the relevant sections and have the model answer from them
- Give an agent tools to browse the HR system and decide its own steps
- Ask the model directly, relying on what it learned in training
> The answer depends on a document the model hasn't seen, and no action or varying sequence of steps is needed. That's a retrieval job.

Q: Every night, rows in a fixed format must be copied from one system to another using clear rules. What should you build?
- An agent that reads each row and chooses how to copy it over
* A plain script that applies the rules to each row, with no model
- A RAG pipeline that retrieves the rules before handling each row
> Structured input and stable rules need ordinary code. It's cheaper and gives the same result every night.

Q: Why does the Sahyadri design use tool calls for status and location?
- Tool calls make the assistant able to edit records when asked
- The delay sheet is too large to be searched by ordinary code
* They're live facts, and which lookups are needed depends on the query
> Status and location change constantly, and a delivered shipment needs no GPS lookup. The tools are read-only.
