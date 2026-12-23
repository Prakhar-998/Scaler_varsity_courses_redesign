---
title: Tool Calling and Function Calling for AI Agents
slug: tool-calling-for-ai-agents
summary: How an LLM calls a tool: the JSON schema, the request and the result. You'll learn how to design tools agents use correctly, and how to keep risky tools safe.
seo_title: Tool Calling for AI Agents: Function Calling Explained
seo_desc: Learn how tool calling (function calling) works in AI agents: JSON schemas, tool descriptions, handling results and errors, and designing safe tools.
keyword: tool calling ai agents
---
## What tool calling is

**Tool calling** (also called **function calling**) lets a language model ask your code to run a function. The model never runs anything itself. It replies with a structured request, such as "call `get_weather` with `city = Pune`", your code runs the function, and you send the result back to the model.

This is how an agent reads a database, sends an email, searches the web or runs a calculation. Without tools, an LLM can only talk. With tools, it can act.

## The four steps

1. **You describe your tools** to the model: name, what each does, and the arguments it takes as a JSON schema.
2. **The model decides** to call one, and returns the tool name and arguments as JSON.
3. **Your code runs** the function with those arguments.
4. **You send the result back** as a tool message, and the model continues: it calls another tool or answers.

## Describing a tool

Here is a tool definition in the JSON-schema style most LLM APIs use:

```
{
  "name": "lookup_order",
  "description": "Get the status, items and delivery date of one order. Use this before answering any question about an existing order.",
  "parameters": {
    "type": "object",
    "properties": {
      "order_id": {
        "type": "string",
        "description": "Order ID, for example A-1093. Ask the customer if you don't have it."
      }
    },
    "required": ["order_id"]
  }
}
```

The model reads the **name, description and parameter descriptions** to decide when and how to use the tool. Those words are effectively part of your prompt, and they matter as much as the code behind them.

## What a tool call looks like

When the model decides to use the tool, the API returns something like:

```
{
  "type": "tool_call",
  "name": "lookup_order",
  "arguments": {"order_id": "A-1093"}
}
```

Your code runs `lookup_order("A-1093")` and sends back the result, linked to that call:

```
{
  "type": "tool_result",
  "content": "{\"status\": \"shipped\", \"delivery_date\": \"2026-12-26\"}"
}
```

The exact field names differ between providers, but every major API follows this request-and-result shape. Many also let the model request **several tool calls at once** when they don't depend on each other, which saves time.

## Designing tools an agent uses well

Most agent bugs are tool-design bugs. These rules prevent most of them:

- **One clear job per tool.** `lookup_order` and `cancel_order` are better than one `manage_order` tool with a mode flag.
- **Descriptive names and descriptions.** Say what the tool returns and when to use it. Mention common mistakes: "Dates must be YYYY-MM-DD."
- **Few, typed arguments.** Use enums for fixed choices (`"status": ["open", "closed"]`) so the model cannot invent values.
- **Short, relevant results.** Return the fields the model needs, not the whole database row. Large results waste context and confuse the model.
- **Helpful errors.** Return "No order with ID A-1093. Check the ID or search by email." instead of raising an exception.
- **Keep the toolset small.** With dozens of similar tools, models pick the wrong one more often. Group or remove tools the agent rarely needs.

## Validate before you run

The model can produce arguments that are well-formed but wrong: an order ID that doesn't exist, an amount larger than allowed, an email to the wrong domain. Always check arguments in code before running the tool:

```
def cancel_order(order_id: str, reason: str) -> str:
    order = db.get(order_id)
    if order is None:
        return "Error: order not found."
    if order.status == "delivered":
        return "Error: delivered orders can't be cancelled. Offer a return instead."
    db.cancel(order_id, reason)
    return f"Cancelled {order_id}."
```

Validation in code is a guarantee. An instruction in the prompt is only a request.

## Read tools and write tools

Separate tools by risk:

- **Read tools** fetch information: search, lookups, reading files. They are safe to run freely.
- **Write tools** change something: sending email, updating records, paying, deleting. Mistakes here have real consequences.

For write tools, add protection that matches the risk: limits on amounts, an allow-list of recipients, a "dry run" mode that shows what would happen, or **human approval** before the action runs (lesson 11). A good default is that any irreversible action needs a person to confirm.

## Tools beyond your own code

Tools don't have to be functions you write. Common tool types include:

- **APIs** of services you already use: CRM, ticketing, payments, calendar.
- **Retrieval** over your documents (lesson 5).
- **Code execution** in a sandbox, so the agent can calculate or analyse data exactly.
- **Browsers** that let the agent read and act on web pages.
- **MCP servers**, a standard way to plug ready-made tools into many different agents (lesson 8).

## Key takeaways

- Tool calling is a request-and-result exchange: the model asks, your code runs and replies.
- Tool names, descriptions and schemas are part of the prompt; write them carefully.
- One job per tool, typed arguments, short results and helpful errors.
- Validate every argument in code before running the tool.
- Treat write tools as risky: add limits, dry runs or human approval.

=== quick check
Q: In tool calling, who actually runs the function?
- The language model
* Your application code
- The user
> The model only returns a structured request. Your code runs the function and sends back the result.

Q: Which tool design is most likely to work reliably?
- One tool called do_everything with a mode argument
* Separate tools with one clear job each, typed arguments and clear descriptions
- Tools with no descriptions, to save tokens
> Clear, single-purpose tools with good descriptions are easier for the model to choose and use correctly.

Q: Your agent can call a send_payment tool. What protection matters most?
- A longer tool description
- A higher temperature
* Limits checked in code and human approval before the payment runs
> Irreversible, costly actions need guarantees in code and a person to confirm.
