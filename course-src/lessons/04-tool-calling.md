---
title: Tool Calling and Function Calling for AI Agents
slug: tool-calling-for-ai-agents
summary: How an LLM calls a tool: the schema, the request and the result. You'll learn to design tools a model uses correctly, put checks in code, and keep risky tools safe.
seo_title: Tool Calling for AI Agents: Function Calling Explained
seo_desc: How tool calling (function calling) works in AI agents: tool schemas, descriptions, results and errors, checks in code, and keeping risky tools safe.
keyword: tool calling ai agents
---
## What tool calling is

**Tool calling**, also called **function calling**, lets a language model ask your code to run a function. The model never runs anything. It replies with a structured request, something like "call `lookup_order` with `order_id` A-1093". Your code runs the function and sends the result back, and the model carries on from there.

This is how an agent reads a database, sends a WhatsApp message, searches your help articles or runs a calculation. Without tools, a model can only write text. With tools, it can find things out and change things, which is also why tools are where most of an agent's risk lives.

## One round trip, step by step

A single tool call goes through four stages.

1. You describe your tools in the request: a name, what the tool does, and its arguments as a JSON Schema.
2. The model decides to use one, and replies with the tool's name and the arguments.
3. Your code runs the function with those arguments.
4. You send the result back, tagged with the call it answers, and the model either calls another tool or gives its answer.

Here is a tool definition. The shape (a name, a description and a `parameters` object written in JSON Schema) is what most model APIs use, though some wrap it in an extra layer or call the schema field something else.

```json
{
  "name": "lookup_order",
  "description": "Get the status, items and expected delivery of one order. Use this before answering any question about an existing order.",
  "parameters": {
    "type": "object",
    "properties": {
      "order_id": {
        "type": "string",
        "description": "Order ID, for example A-1093. If the customer hasn't given one, ask for it.",
        "pattern": "^A-[0-9]+$"
      }
    },
    "required": ["order_id"],
    "additionalProperties": false
  }
}
```

When the model decides to use it, the API returns a tool call along these lines:

```json
{
  "id": "call_01",
  "name": "lookup_order",
  "arguments": {"order_id": "A-1093"}
}
```

Some APIs send `arguments` as a JSON string that you parse yourself, and others send it as an object. Either way, your code runs `lookup_order("A-1093")` and sends back the result with the same ID:

```json
{
  "tool_call_id": "call_01",
  "content": "{\"status\": \"shipped\", \"expected_by\": \"Friday\"}"
}
```

The ID matters because many models can ask for several tool calls in one reply, for example checking delivery for two products at once. The ID tells the model which result belongs to which request. You'll wire this up yourself in lesson 7.

## The description is part of the prompt

The model doesn't see your Python code. All it knows about a tool is the name, the description and the argument descriptions. Those words decide when it reaches for the tool and what it passes in, so they deserve the same care as the system prompt.

Write descriptions that say what the tool returns and when to use it. Mention the mistakes you've seen: "Dates must be YYYY-MM-DD", or "Pincodes are 6 digits; don't include the city". If a tool keeps getting called at the wrong moment, the description is the first thing to fix.

## Designing tools the model uses well

Most agent bugs turn out to be tool design bugs. A few habits prevent most of them.

Give each tool one clear job. A single `manage_order` tool with a `mode` argument for view, cancel and refund looks tidy, but it puts a harmless lookup and two risky actions behind one name. The model is more likely to pick the wrong mode, and you can't protect the risky ones without also slowing down the safe one. Separate `lookup_order`, `cancel_order` and `refund_order` tools are easier for the model to choose between and easier for you to guard.

Use few arguments, with types. Where a value comes from a fixed list, use an enum, such as `{"type": "string", "enum": ["open", "delivered", "cancelled"]}`. The model then can't invent a status like "pending-ish". Fewer arguments also means fewer ways to get one wrong.

Return only what's needed. If `lookup_order` sends back the customer's full 80-field record on every call, all 80 fields go into the context and stay there for the rest of the run. That costs tokens on every later step, and it gives the model more chances to latch onto the wrong field. Return the five or six fields it needs.

Return errors as text. "No order with ID A-1039. Check the ID or search by phone number" gives the model a way forward. An exception ends the loop. This is the same idea as lesson 2's errors-as-observations, applied inside the tool.

Keep the toolset small. With a handful of tools, models pick well. With dozens of similar ones, they pick the wrong one more often. If the agent hardly ever uses a tool, remove it.

## Checks belong in code

The model can produce arguments that are perfectly formed and still wrong: an order ID that doesn't exist, a refund bigger than the order, a cancellation for something already delivered. The schema catches the wrong shape. It can't catch the wrong value.

So check inside the tool, before anything happens:

```python
ORDERS = {
    "A-1093": {"status": "shipped"},
    "A-1101": {"status": "delivered"},
}

def cancel_order(order_id: str, reason: str) -> str:
    order = ORDERS.get(order_id)
    if order is None:
        return f"Error: no order with ID {order_id}. Check the ID or search by phone number."
    if order["status"] == "delivered":
        return "Error: delivered orders can't be cancelled. Offer a return instead."
    if order["status"] == "cancelled":
        return f"{order_id} is already cancelled."
    order["status"] = "cancelled"
    order["cancel_reason"] = reason
    return f"Cancelled {order_id}."

print(cancel_order("A-1101", "Changed my mind"))
print(cancel_order("A-1093", "Ordered by mistake"))
```

Suppose your system prompt says "Never cancel delivered orders" and the agent still tries now and then. Writing the rule again in capital letters won't fix it. The check in `cancel_order` will, because it runs every time whatever the model decided. A rule in the prompt is a request. A check in the tool is a guarantee.

## Read tools and write tools

It helps to sort tools by what they can do to the world. **Read tools** only fetch information: `search_help_articles`, `get_delivery_estimate`, `list_recent_orders`. If the model calls one at the wrong moment, you lose a few seconds and some tokens. These can run freely.

**Write tools** change something: they send a message, update a record, move money or delete data. A mistake here reaches a real customer or a real bank account. These need protection that matches the damage they could do. That could be a limit checked in code (no refund above ₹5,000 without approval), an allow-list (messages only go to the customer on this ticket), a dry-run mode that shows what would happen, or a person who approves before it runs.

A sensible default: anything that can't be undone, such as `delete_customer_account` or `send_payment`, waits for a person to confirm. Lesson 11 shows how to build that approval step.

## Where tools come from

Tools don't have to be functions you wrote from scratch. Most are thin wrappers around things you already have: the APIs of your CRM, ticketing system, payment gateway or calendar. Retrieval over your own documents is a tool too (lesson 5). So is a sandbox that runs code, which lets an agent do exact calculations or analyse a spreadsheet. Some agents use a browser as a tool to read and fill in web pages.

There's also a standard way to package tools so that many different agents and apps can use them, called the Model Context Protocol (MCP). Lesson 8 covers it.

## Try this

Pick an app you use often, such as a food delivery, ticket booking or banking app. Write down five tools an agent would need to handle its most common support requests. For each one, write a one-line description the model would read, and mark it read or write. Then choose one write tool and list the checks its code should run before it acts, and say whether it should need a person's approval and why.

=== quick check
Q: An agent has one tool, account_action, with a mode argument for view, block_card and close_account. What's the better design?
- Keep it, and explain each mode carefully in the system prompt
- Keep it, but make mode an enum so the model can't invent values
* Split it into separate tools, each with one job and its own checks
> One job per tool. Mixing a safe read with risky writes makes mistakes likelier and the risky actions harder to guard.

Q: Your prompt says "Never refund more than the order value", yet the agent sometimes tries. Where does the real fix go?
* In the refund tool's code, which checks the amount first
- In the tool description, marked as a very important rule
- In a lower temperature, so the model follows rules better
> A prompt or description only asks. A check in the tool's code runs every time, whatever the model decided.

Q: Which of these tools should need a person's approval by default?
- get_delivery_estimate, which checks a pincode
* delete_customer_account, which removes all data
- search_help_articles, which reads the help centre
> Deleting an account is a write action that can't be undone. Read tools are safe to run freely.
