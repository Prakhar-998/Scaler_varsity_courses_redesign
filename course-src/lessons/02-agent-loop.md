---
title: How AI Agents Work: The Agent Loop
slug: how-ai-agents-work
summary: The loop at the heart of every agent: observe, think, act, check. You'll trace a ReAct run step by step, see why errors are just more information, and learn how an agent should stop.
seo_title: How AI Agents Work: The Agent Loop and ReAct Explained
seo_desc: How AI agents work, step by step: the observe, think, act loop, a ReAct trace you can follow, handling tool errors, and the stopping rules agents need.
keyword: how ai agents work
---
## The loop in plain words

Lesson 1 said an agent picks the next step, carries it out, looks at what happened and keeps going. That sentence is the whole design. In code, it is a loop with four parts:

1. **Observe**: read the goal, the instructions and everything that has happened so far.
2. **Think**: decide on one next step.
3. **Act**: call a tool, or give the final answer.
4. **Check**: read what the tool returned and add it to the record.

Then it goes round again. It ends when the model gives a final answer, when it asks a person for help, or when your code says "that's enough".

Everything else in this course (tools, memory, planning, guardrails) exists to make this loop behave. Understand the loop and you can find your way around any agent's code.

## Watching it run: a ReAct trace

In 2022, researchers described a simple way to run the loop and called it **ReAct**, short for *Reasoning and Acting*. The model writes a short thought, takes one action, then reads the observation that action produced. Thought, action, observation, again and again.

Here's a ReAct trace for a support agent at a food delivery app. The customer's message: "I was charged twice for order A-1093. Please fix this."

```
Thought: I should see what payments exist for this order.
Action: get_payments(order_id="A-1093")
Observation: [{"id": "PAY-71", "amount": 649, "method": "UPI", "status": "success"},
              {"id": "PAY-72", "amount": 649, "method": "UPI", "status": "failed"}]

Thought: The second payment failed, so the money should go back automatically.
         I'll check whether that has started.
Action: get_reversal_status(payment_id="PAY-72")
Observation: {"status": "reversal initiated", "expected_within_days": 5}

Thought: There's nothing for me to refund. The customer needs to know the
         money is already on its way back.
Final answer: You were charged once for this order. The second ₹649 debit was a
failed UPI attempt, and its reversal has already started. It should be back in
your account within 5 days.
```

Look at what the agent did not do. It didn't apologise and issue a ₹649 refund, which is what a polite but blind chatbot might have done. That would have paid the customer twice: once from the refund, once from the bank's reversal.

Three things in this trace matter.

Each thought is short and only about the next step. The agent didn't plan the whole conversation in advance. It decided to check the reversal only after it saw that one payment had failed.

The observations come from your systems, not from the model. The model can't know what happened to PAY-72; it can only find out. This is what keeps an agent honest. Ask a model without tools about today's date, a train's delay or a payment's status and it will guess, often confidently. Give it a tool and it reads the real answer.

The final answer is just one more action the model can choose. Nobody told it "you're done after two steps". It stopped because it had enough to answer.

Real agents rarely write "Action:" lines as text now. Model APIs have built-in tool calling (lesson 4), where the model returns a structured request instead. The pattern underneath is still ReAct.

## What the model sees on each turn

Here's the part that surprises most people. The model remembers nothing between calls. Every time the loop goes round, your code sends it the whole story again: the system prompt, the customer's message, the first tool call, its result, the second tool call, its result. The model reads all of it and returns one next step.

That has two effects you'll feel quickly.

The input grows with every step. The fifth call in a run carries everything from the first four, so it costs more and takes longer than the first, even if the customer's message was one line. On a long task this is the biggest cost in the whole agent. Lesson 5 covers how to keep it in check.

Whatever sits in that history shapes the next decision. If a tool returns three clean fields, the model's next step is usually sensible. If it returns a 400-line dump, the model has to find the one useful line, and sometimes it doesn't. Short, relevant tool results make for a better agent.

## Errors are observations too

Tools fail. An API times out, an order ID has a typo, a search finds nothing. A badly built agent crashes at the first failure. A good one treats the error as one more thing it has learned:

```
Action: get_order(order_id="A-1039")
Observation: Error: no order with ID A-1039.
Thought: The customer may have swapped two digits. I'll look up their
         recent orders by phone number instead.
Action: find_orders(phone="98XXXXXX21")
```

For this to work, your tool code has to return the error as a short message, not raise an exception that ends the loop. "No order with ID A-1039" gives the model something to work with. A 40-line Python stack trace mostly gives it noise, and an exception that kills the run gives it nothing at all.

## Knowing when to stop

An agent that doesn't know when to stop is the most common beginner bug. The model will usually stop on its own when it's done, but "usually" isn't good enough when every extra step costs money. So the loop needs stopping rules written in code:

| Rule | Why you need it |
|---|---|
| Final answer | The normal finish: the model answers instead of calling a tool |
| Step limit | Caps the damage when the model wanders, say at 10 or 15 steps |
| Time or cost limit | Long tasks can get expensive without ever looking stuck |
| Same call twice in a row | Repeating an identical call means it's stuck, not making progress |
| Needs a person | It's missing information, or wants to do something that needs approval |

When a limit hits, don't fail silently. Return what the agent found so far and why it stopped. "Stopped after 15 steps. I found two matching orders but couldn't confirm which one was delivered" lets a support person carry on in seconds. A blank screen throws all that work away.

Here is a short sketch of the loop with these rules in place. `call_model` is a helper you write for your model provider; here it returns either `{"answer": "..."}` or `{"tool": "name", "args": {...}}`.

```python
import json

def run_agent(goal, call_model, tools, max_steps=15):
    history = [{"role": "user", "content": goal}]
    last_call, result = None, None
    for step in range(max_steps):
        reply = call_model(history)
        if "answer" in reply:
            return reply["answer"]
        this_call = (reply["tool"], json.dumps(reply["args"], sort_keys=True))
        if this_call == last_call:
            return f"Stopped: called {reply['tool']} twice with the same input. Last result: {result}"
        last_call = this_call
        try:
            result = tools[reply["tool"]](**reply["args"])
        except Exception as e:
            result = f"Error: {e}"
        history.append({"role": "assistant", "content": json.dumps(reply)})
        history.append({"role": "user", "content": f"Result of {reply['tool']}: {result}"})
    return f"Stopped after {max_steps} steps. Last result: {result}"
```

That's an agent. The model makes the choices; the code keeps the history, runs the tools, turns errors into text and decides when enough is enough. You'll build a full version against a real model API in lesson 7.

## Why a loop instead of one big prompt

You could paste the customer's message into a single prompt and ask for a reply. The model would have to guess whether a payment failed, and it might guess wrong in either direction. The loop lets it fetch facts at the moment it needs them, and change course when something surprises it, like a failed payment it didn't expect.

That flexibility has a price. Every step is another model call, so agents are slower and cost more than a single prompt, and the same request can take a different path on two different days. Use the loop when the next step really does depend on what the agent finds.

## Try this

Take the double-charge example and change one observation: make both payments show "success". Write out, as Thought, Action and Observation lines, what the agent should do next. Which tool would it need that isn't in the trace? Where in your trace should it stop and ask a person before acting? Then write the stopping rules you'd set for this agent: a step limit, a cost limit and one situation where it must hand over to a human.

=== quick check
Q: In a ReAct trace, the agent writes "Observation: status failed". Where did that text come from?
- The model, predicting what the tool would most likely say
* The tool your code ran, which read your payment system
- The system prompt, which lists the possible payment states
> Observations are real results from tools. That's what stops the agent guessing about things it can't know.

Q: An agent's tenth model call costs much more than its first, though the user asked one short question. Why?
- Providers charge a higher rate for later calls in a run
- The model spends longer thinking as the task gets harder
* Each call resends the whole history, tool results included
> The model is stateless, so every turn carries all earlier steps. The input grows each time round the loop.

Q: An agent hits its step limit before finishing. What should it return?
* What it found so far, and the reason it stopped
- Nothing, so a half-finished answer isn't shown
- Its best guess, written up as a complete answer
> Reporting progress and the reason lets a person pick up where the agent left off instead of starting again.
