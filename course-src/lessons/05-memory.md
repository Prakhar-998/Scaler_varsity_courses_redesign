---
title: Memory and Context for AI Agents
slug: ai-agent-memory
summary: How agents remember: short-term memory in the conversation, long-term memory in a store, and retrieval (RAG) over documents. Plus how to keep the context window under control.
seo_title: AI Agent Memory: Short-Term, Long-Term and RAG Explained
seo_desc: How AI agents remember things: conversation memory, summarisation, long-term memory stores, vector search and RAG, and context management.
keyword: ai agent memory
---
## Why agents need memory design

The model itself remembers nothing between calls (lesson 3). Every "memory" an agent has is text your code chooses to put into the prompt. Designing memory means deciding **what to keep, where to store it and when to bring it back**.

There are three kinds:

| Kind | What it holds | Where it lives | Lasts |
|---|---|---|---|
| Short-term | This task's messages, tool calls and results | The conversation history | One run |
| Long-term | Facts about a user or past work | A database or memory store | Across runs |
| Knowledge | Documents the agent can look things up in | A search index or vector database | Until updated |

## Short-term memory: the working history

During a task, the conversation history *is* the agent's short-term memory. It grows with every step. For short tasks you can keep all of it. For long tasks you need to trim it, or the agent slows down, costs more and starts missing details.

Common techniques:

- **Trim large tool results** before adding them. Keep the fields that matter.
- **Summarise older steps.** Replace ten old tool calls with a short note: "Checked orders A-1093 and A-1101; both shipped on 20 Dec."
- **Keep a scratchpad.** Let the agent maintain a short list of key facts and open questions, updated every few steps, and drop the raw history behind it.
- **Pin what must never be lost**: the goal, the rules and the user's constraints stay at the top of every call.

## Long-term memory: remembering across sessions

Long-term memory lets an agent remember things like "this user prefers WhatsApp" or "last week we fixed the invoice export bug". It lives outside the model, usually in a database, and your code loads the relevant parts at the start of a run.

Good long-term memory is **selective**. Store durable facts and decisions, not every message. A simple design:

1. At the end of a run, ask the model to list facts worth remembering.
2. Store them with the user or project ID, and the date.
3. At the start of the next run, load the most relevant ones into the prompt.

Be careful with personal data: store only what you need, let users see and delete it, and follow your company's privacy rules.

## Knowledge: retrieval-augmented generation (RAG)

An agent often needs to look things up in documents it was never trained on: policy PDFs, product docs, past tickets. **Retrieval-augmented generation (RAG)** solves this:

1. **Split** documents into chunks of a few hundred words.
2. **Embed** each chunk: turn it into a list of numbers (a vector) that captures its meaning.
3. **Store** the vectors in a vector database or search index.
4. **Retrieve**: when the agent has a question, embed the question and find the closest chunks.
5. **Answer** using those chunks as context, ideally citing them.

Because similar meanings give similar vectors, RAG can find "cancellation charges" when the document says "fees for ending your plan early".

## Retrieval as a tool

In a simple chatbot, retrieval runs before every answer. In an agent, retrieval is usually **a tool the agent decides to call**, for example `search_policies(query)`. That gives the agent control: it can search again with a better query if the first results were poor, or skip searching when it already has the answer.

Tips for retrieval tools:

- Return a handful of short, relevant chunks with their source titles, not whole documents.
- Combine keyword search and vector search ("hybrid search") for names, codes and IDs that pure vector search can miss.
- Ask the agent to cite sources, so people can check answers.

## Common memory mistakes

- **Stuffing everything in.** More context isn't always better; irrelevant text distracts the model.
- **Never forgetting.** Old, wrong facts in long-term memory keep causing the same mistakes. Add dates and a way to update or delete.
- **Trusting retrieved text blindly.** Documents can be outdated or, on the open web, contain instructions meant to hijack the agent (lesson 11).

## Key takeaways

- An agent's memory is whatever your code puts into the prompt.
- Short-term memory is the run's history; trim and summarise it on long tasks.
- Long-term memory stores selected, dated facts across sessions.
- RAG retrieves relevant document chunks using embeddings; in agents it works best as a tool.
- Keep context relevant: more text is not more intelligence.

=== quick check
Q: Where does an agent's short-term memory live during a task?
- Inside the model's weights
* In the conversation history your code sends on each call
- In the vector database
> The model is stateless. The running history of messages and tool results is its short-term memory.

Q: What does the "embed" step in RAG do?
- Compresses the document into a ZIP file
* Turns text into a vector of numbers that captures its meaning, so similar text can be found
- Translates the document into English
> Embeddings make meaning searchable: the question's vector is compared with the chunks' vectors.

Q: Your agent's runs get slow and expensive after 20 steps. What helps most?
- Using a higher temperature
* Summarising older steps and trimming large tool results
- Adding more tools
> Keeping the history short and relevant reduces tokens, cost and confusion.
