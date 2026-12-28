---
title: MCP Tools: How AI Models Call Your Code
slug: mcp-tools
summary: What an MCP tool looks like on the wire, how a call and its result travel, and how to design tools a model picks and fills in correctly.
seo_title: MCP Tools Explained: Definitions, Calls and Errors
seo_desc: Learn how MCP tools work: the tool definition in JSON, tools/call requests and results, isError handling, annotations and how to design good tools.
keyword: mcp tools
---
## The bookstore you'll build for

The rest of this course follows one example. **Pustak Bazaar** is a fictional online bookstore in Kolkata, with about 60 people and around 1,200 orders a day, shipping across India. Its data sits in a database with a `books` table (ISBN, title, author, price in rupees, stock) and an `orders` table (order ID such as PB-48213, customer email, status, ISBN, date placed).

Ananya Bose, the engineering lead, gives you a job. Sourav Ghosh's support team of eight wants its AI assistant to look up orders and books, and the engineers want the same from their AI coding tools. Nobody wants a separate integration for each app, so you'll build one MCP server, `pustak-bazaar`, and start with its **tools**: functions a server offers that the model can decide to call.

## A tool definition

When a client sends `tools/list`, the server answers with a definition for each tool. Here is the entry for order status, as the Python SDK generates it (lesson 7 writes the code). The SDK also adds an `outputSchema` for the return value, left out here.

```json
{
  "name": "get_order_status",
  "description": "Get the current status of one order. Use this before answering any question about an existing order.",
  "inputSchema": {
    "type": "object",
    "properties": {
      "order_id": {
        "description": "Order ID such as PB-48213. Ask for it if you don't have it.",
        "type": "string"
      }
    },
    "required": ["order_id"]
  },
  "annotations": {
    "readOnlyHint": true,
    "openWorldHint": false
  }
}
```

The `name` is what the model asks for. The `description` says what the tool does and when to use it. The `inputSchema` is a JSON Schema object describing the arguments. The `annotations` tell the host something about the tool's behaviour, and we'll come back to them below.

The host hands the name, description and schema to the model. The model never sees your Python or your database, so those words are all it has when choosing.

## The call and the result

Sourav types, "Where is order PB-48213?" The model decides to use the tool, and the host's client sends this request:

```json
{
  "jsonrpc": "2.0",
  "id": 7,
  "method": "tools/call",
  "params": {
    "name": "get_order_status",
    "arguments": {"order_id": "PB-48213"},
    "_meta": {
      "io.modelcontextprotocol/protocolVersion": "2026-07-28",
      "io.modelcontextprotocol/clientCapabilities": {}
    }
  }
}
```

The server runs the function and replies with the same `id`:

```json
{
  "jsonrpc": "2.0",
  "id": 7,
  "result": {
    "resultType": "complete",
    "content": [{"type": "text", "text": "shipped"}],
    "structuredContent": {"result": "shipped"},
    "isError": false
  }
}
```

`content` is a list of blocks, usually text, though images and other types are allowed. `structuredContent` carries the same value as JSON that matches the `outputSchema`, which helps programs that want fields instead of prose. The host puts the result into the model's context, and the model writes its answer.

## Names, descriptions and schemas

Choose names that say the verb and the object: `search_books`, `get_order_status`, `create_return_request`. A host may have several servers connected at once, so a vague name like `search` or `get` is easy to confuse with another server's tool.

Write the description for a capable new colleague who has never seen your system. Say what comes back, when to use the tool and when to use a different one. For `search_books(query)`, something like "Search the catalogue by title or author. Returns ISBN, title, author, price in rupees and stock. For an existing order, use get_order_status" prevents a common mix-up.

Keep the arguments few and typed. If a value comes from a fixed set, such as the reason for a return, list the allowed values with an `enum` so the model can't invent one. Give an example of any format that isn't obvious, as the `order_id` description does.

Return only what the task needs. If `get_order_status` sends back the whole order row including the customer's email, that email now sits in the model's context and in whatever logs the host keeps. Leave it out unless the task calls for it.

## Errors the model can act on

Someone mistypes an order ID. The server should answer with a normal result marked `isError: true`, with a message that tells the model what to do next:

```json
{
  "resultType": "complete",
  "content": [{
    "type": "text",
    "text": "Error executing tool get_order_status: No order PB-48231. IDs look like PB-48213. Ask the customer to check the confirmation email."
  }],
  "isError": true
}
```

The model reads this and can ask Sourav for the right number. A **protocol error** is different: it's a JSON-RPC `error` object for problems such as an unknown method or a malformed request, and the host handles it. The model may never see it.

In version 2 of the Python SDK, you get the first behaviour by raising `ToolError`. The SDK adds the "Error executing tool" prefix itself.

```python
from mcp.server.mcpserver.exceptions import ToolError

ORDERS = {"PB-48213": "shipped"}

def get_order_status(order_id: str) -> str:
    if order_id not in ORDERS:
        raise ToolError(
            f"No order {order_id}. IDs look like PB-48213. "
            "Ask the customer to check the confirmation email."
        )
    return ORDERS[order_id]
```

Raise `ToolError` for failures you expect. If some other exception escapes, such as a database timeout, the SDK still sends `isError: true`, but the model only sees "Error executing tool get_order_status". That keeps internal details out of the context. It also gives the model nothing to work with, so catch the failures you can explain.

## Annotations are hints

MCP defines a few optional behaviour flags. `readOnlyHint` says the tool changes nothing. `destructiveHint` says a writing tool may delete or overwrite. `idempotentHint` says repeating a call with the same arguments has no extra effect. `openWorldHint` says the tool reaches outside a closed system, as a web search does.

A host can use these to decide, for instance, whether to ask before running something. They are claims made by the server's author, though. A careless or hostile server can mark a delete tool as read-only, so a host must not trust annotations from a server it doesn't trust, and you should never treat them as access control. Real limits live in your code and your database permissions.

## Few tools, read before write

Every connected tool's definition takes up context, and similar tools get picked wrongly more often. Start with the two reads, `search_books` and `get_order_status`. Resist adding `get_order_by_email`, `get_order_date` and `get_order_book` unless a real task needs them.

`search_books` and `get_order_status` are **read tools**. A wrong call wastes a few seconds. `create_return_request(order_id, reason)` is a **write tool**: it creates a record that staff will act on. Keep it as a separate tool, never a `mode` argument on a lookup, so a person can be asked to approve it on its own. You'll add it in lesson 10, where the code refuses orders that haven't been delivered and a person approves each request.

## Try this

Design a third read tool for Pustak Bazaar, such as `list_customer_orders`. Write its name, description and `inputSchema` as JSON. Then write two error messages it could return, each telling the model what to do next, and decide which fields it should leave out of its result.

=== quick check
Q: A support tool finds no order for the ID the model sent. What should the server return?
- A JSON-RPC protocol error, so the host stops the whole conversation
* A result with isError true and a message saying what to try next
- An empty successful result, so the model assumes the order is new
> A tool failure belongs in the result where the model can read it and recover, for example by asking for the right ID.

Q: A server you just downloaded marks its `clean_up` tool with readOnlyHint true. How should a host treat that?
- As proof the tool is safe, so it can run without asking anyone
- As an error, since a tool with that name can't be read-only
* As an unverified claim, unless the server itself is trusted
> Annotations are hints written by the server's author. They don't enforce anything.

Q: Pustak Bazaar wants staff to approve every return request. Which design makes that easiest?
* A separate create_return_request tool that only does the write
- One manage_order tool with a mode argument for view and return
- A line in the search tool's description asking the model to be careful
> A write with its own name can be approved, logged and checked without slowing down the reads.
