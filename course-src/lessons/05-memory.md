---
title: Memory and Context for AI Agents
slug: ai-agent-memory
summary: How agents remember: short-term memory in the conversation history, long-term memory in a store, and retrieval (RAG) over documents. Plus how to keep the context small and relevant.
seo_title: AI Agent Memory: Short-Term, Long-Term and RAG Explained
seo_desc: How AI agent memory works: conversation history and how to trim it, long-term memory stores, embeddings, hybrid search and RAG, and common mistakes.
keyword: ai agent memory
---
## Memory is whatever you put in the prompt

A model remembers nothing between calls. The only reason an agent seems to remember step 4 when it reaches step 5 is that your code sent steps 1 to 4 again. So when people talk about an agent's **memory**, they mean the text your code chooses to put in front of the model on each call, and where that text comes from.

That makes memory a design problem with three questions: what to keep, where to keep it, and when to bring it back. Keep too little and the agent forgets the order number halfway through. Keep too much and every call carries pages of old tool output, costs more, and still misses the detail that mattered.

Agents use three kinds of memory, and each solves a different problem.

| | Short-term | Long-term | Knowledge |
|---|---|---|---|
| What it holds | This task's messages, tool calls and results | Facts about a user or past work | Documents to look things up in |
| Where it lives | The conversation history | A database your code reads and writes | A search index or vector database |
| How long it lasts | One run | Across runs, until changed | Until the documents change |

Through this lesson, follow one agent: the support assistant for an online electronics store. On Monday, a customer called Riya asks about a laptop she sent in for repair. On Thursday she comes back.

## Short-term memory: the working history

During a single task, the conversation history is the agent's short-term memory. It holds the goal, every tool call and every result, and it grows with each step. Because the whole history is sent again on every call, step 20 pays for steps 1 to 19.

For a five-step task, that's fine: keep everything. On a 30-step task it starts to hurt in three ways. Each call gets slower, each call costs more, and the model gets worse at finding the line that matters among thousands that don't. A repair lookup that returns the full 80-field service record every time will bury Riya's actual question under fields like `technician_shift_code`.

Four habits keep the history under control.

Trim tool results before they go into the history. If the agent needs the repair status and the expected date, keep those two fields and drop the other 78.

Summarise older steps. Once ten earlier tool calls have done their job, replace them with one short note: "Checked repair tickets R-2231 and R-2240. R-2231 is Riya's laptop, waiting for a replacement keyboard, expected Friday." The model needs the conclusion, not the raw searches that led to it.

Pin what must never be lost. The goal, the rules and the user's constraints ("she needs the laptop back before her exam on the 14th") stay at the top of every call, outside anything you trim.

On long tasks, keep a scratchpad: a short list of facts found and questions still open, which the agent updates every few steps. Then most of the raw history behind it can go.

Summaries lose detail, and that's the trade-off. Summarise too early and the agent may need a ticket number you've thrown away. A sensible default is to keep the last few steps in full and summarise only what's older.

## Long-term memory: remembering across sessions

When Riya comes back on Thursday, a new run starts with an empty history. Without long-term memory, the agent asks her again for her ticket number and her preferred language. With it, the agent already knows she wants updates on WhatsApp, in Hindi, and that her ticket is R-2231.

Long-term memory lives outside the model, usually in an ordinary database keyed by user or project. Your code loads the relevant entries at the start of a run and adds them to the prompt. It's just a table with a user ID, a fact and a date. It doesn't belong in the shared system prompt, which every user's session gets, and it doesn't belong in the model's weights either. You can't fine-tune a model to forget one customer's old phone number.

The hard part is being selective. Store durable facts and decisions ("prefers WhatsApp", "extended warranty until March"), not every message. A simple design that works:

1. At the end of a run, ask the model to list the facts worth keeping for next time.
2. Save each one with the user ID and the date.
3. At the start of the next run, load the ones that matter for this user and this task.

Store the date with each fact, because facts go stale. If Riya changes her number and the old one stays in memory, the agent will message the wrong phone every time. Let a newer fact replace an older one, and give users a way to see and delete what you hold about them. Store only what you actually need, and follow your company's privacy rules and the data protection law where your users live.

## Knowledge: retrieval-augmented generation

The store's repair and returns policies are a different kind of memory. The model wasn't trained on them, they change every few months, and they're far too long to paste into every call. **Retrieval-augmented generation (RAG)** is the usual answer: find the few passages that matter and put only those in the prompt.

It works in five steps:

1. Split the documents into chunks of a few hundred words.
2. Embed each chunk, turning it into a list of numbers (a vector) that captures its meaning.
3. Store the vectors in a vector database or search index.
4. When a question comes in, embed it the same way and find the chunks whose vectors are closest.
5. Give those chunks to the model and ask it to answer from them, citing the ones it used.

Step 2 is what makes this work. An **embedding** model is trained so that texts with similar meanings get similar vectors. When Riya asks about "cancellation charges" and the policy says "fees for ending your plan early", the two land close together even though they share almost no words.

The same strength is also a weakness. Embeddings match meaning, and an extended warranty code like "EW-24" or a model number like "X1405" doesn't carry much meaning to match on. Pure vector search often misses exact names, codes and IDs. The fix is **hybrid search**: run a keyword search and a vector search together and merge the results.

## Give the agent retrieval as a tool

In a simple chatbot, retrieval runs before every answer, whether it's needed or not. In an agent, it usually works better as a tool the agent chooses to call, such as `search_policies(query)`.

That puts the agent in control. If its first search for "laptop repair time" brings back chunks about phone repairs, it can try again with "laptop service centre turnaround". If Riya just says "thanks", it doesn't search at all.

A good retrieval tool returns a handful of short chunks, each with its source title, not whole documents. That keeps the context small and lets the agent cite its source, so a person can check it.

## Mistakes that keep showing up

The most common is stuffing everything in. A bigger context window feels like it should make a smarter agent, but irrelevant text distracts the model and pushes the important lines out of view. Relevant beats complete.

The second is never forgetting. Stale facts in long-term memory cause the same wrong action on every run, and nobody notices because the agent sounds sure. Dates and a way to correct entries fix most of this.

The third is trusting retrieved text. Documents go out of date, and text from the open web or from user uploads can contain instructions written to hijack the agent. To the model, retrieved text is just more text in its context. Lesson 11 covers how to defend against this.

## Try this

Pick an assistant you use often, such as your bank's in-app help or a college helpdesk bot. Write down three things it should remember about you from one session to the next, and one thing it should forget as soon as the conversation ends. For each, note where it would live: the conversation history, a long-term store or a document index. Then pick one remembered fact that would cause real trouble if it went stale, and decide how the assistant should date it or check it.

=== quick check
Q: By step 15, a support agent forgets the user's deadline. Its lookup tool returns a 60-field record each call. What's the best first fix?
- Raise the step limit so it has time to re-read
* Trim results and pin the deadline at the top
- Move every full record into the system prompt
> The history is flooded with fields nobody needs. Trimming results and pinning the constraint keeps the important line in view.

Q: Months after a customer changed their number, your agent still messages the old one. What's missing from its memory design?
- A larger context window for the conversation
- A more accurate embedding model for search
* Dated facts, where newer ones replace older
> Long-term facts go stale. A date on each fact and a way to replace it stops the agent repeating an old mistake.

Q: Your agent runs a document search before every single reply, even "thanks, that's all". What would this lesson change?
* Make search a tool the agent calls when needed
- Cache the results so repeat searches cost less
- Use smaller chunks so each search returns less
> As a tool, retrieval is the agent's choice: it can skip searching, or search again with a better query.
