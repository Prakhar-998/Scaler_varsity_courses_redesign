---
title: MCP Resources and Prompts
slug: mcp-resources-and-prompts
summary: The two server features that the model doesn't drive: resources the application attaches and prompts the user picks, plus a short look at client features.
seo_title: MCP Resources and Prompts Explained, With Examples
seo_desc: How MCP resources, URI templates and prompts work, who controls tools, resources and prompts, and what sampling, roots and elicitation are for.
keyword: mcp resources
---
## Data that doesn't need a tool call

Sourav's team checks the return policy before almost every reply about a damaged or unwanted book. You could write a `get_return_policy` tool and hope the model calls it. MCP also has a more direct option: publish the policy as data the application can attach to a conversation.

A **resource** is a piece of data a server offers for reading, identified by a URI. Pustak Bazaar's policy gets the URI `policy://returns`. The `policy://` part is a scheme you choose yourself. It's an address inside your server, and nothing on the web answers to it.

A client discovers resources with `resources/list` and fetches one with `resources/read`, naming the URI. Here is the result of reading the policy:

```json
{
  "resultType": "complete",
  "ttlMs": 0,
  "cacheScope": "private",
  "contents": [
    {
      "uri": "policy://returns",
      "mimeType": "text/plain",
      "text": "Unread books: return within 10 days of delivery. Damaged books: replaced free."
    }
  ]
}
```

The `mimeType` tells the application what kind of data it received. Binary files travel as base64 in a `blob` field instead of `text`. The `ttlMs` and `cacheScope` fields are caching hints from the current spec revision, saying how long a client may reuse the answer and whether it may be shared between users.

## Templates for many items

The catalogue has far too many books to list one by one. A **resource template** is a URI with a blank in it, such as `books://{isbn}`. The client gets templates from `resources/templates/list`:

```json
{
  "uriTemplate": "books://{isbn}",
  "name": "book",
  "description": "Catalogue record for one book: title, author, price in rupees, stock.",
  "mimeType": "application/json"
}
```

It then fills in the blank and reads the finished URI, for example `books://9780000000019`, with the same `resources/read` method. If no book matches, the server returns a JSON-RPC error. In a resource handler, that's `ResourceNotFoundError` in the Python SDK.

Validate whatever lands in the blank. The `isbn` comes from outside your server, so treat it like any user input: check its shape and pass it to the database as a query parameter.

## Who decides to use a resource

With a tool, the model decides to call it. With a resource, the application decides. A host might show a picker so Sourav can attach the policy, add it to every support conversation, or let its own code choose what's relevant. The protocol only says how to list and read. What happens next is the host's choice.

The reason is control over context. Data the app attaches is there before the model starts writing, so the answer doesn't depend on the model remembering to fetch it. The app can also show the user exactly what went in, and no action is taken, because reading a resource shouldn't change anything.

This has a practical catch. Hosts vary a lot in how much of MCP they support, and tools tend to be supported first. If your app has no way to attach a resource, the model can't reach `policy://returns` on its own. Check the hosts your team uses. When the model must be able to look something up mid-task, a small read-only tool is often the safer choice, and there's nothing wrong with offering both.

## Prompts the user picks

Support agents answer the same kinds of email all day, and each person writes their own instructions to the AI, with mixed results. A **prompt** in MCP is a message template the server offers, with named arguments, that the user chooses on purpose. Many hosts show prompts as slash commands or menu entries.

Pustak Bazaar offers `draft_customer_reply`, which takes an `order_id`. `prompts/list` describes it:

```json
{
  "name": "draft_customer_reply",
  "description": "Draft a reply to a customer about their order.",
  "arguments": [
    {"name": "order_id", "required": true}
  ]
}
```

Sourav picks it and types PB-48213. The client calls `prompts/get` with that argument, and the server sends back ready-made messages:

```json
{
  "resultType": "complete",
  "description": "Draft a reply to a customer about their order.",
  "messages": [
    {
      "role": "user",
      "content": {
        "type": "text",
        "text": "Draft a short, polite reply to the customer about order PB-48213. Look up its status first. We accept returns of unread books within 10 days of delivery and replace damaged books free. Don't promise anything else."
      }
    }
  ]
}
```

The host adds those messages to the conversation and the model carries on, calling `get_order_status` if it needs to. Here the policy is written straight into the message, so the prompt works even in an app that can't attach resources. A real server should build both from one source, so a policy change doesn't leave a stale copy behind.

Because the wording lives in the server, Sourav can ask for a change once ("never apologise twice") and everyone's next draft follows it. A prompt is only a starting instruction, though. It can't force the model to obey, so a person should still read the reply before it goes to a customer.

## The three side by side

| Feature | Who decides to use it | What it's for | Pustak Bazaar example |
|---|---|---|---|
| Tools | The model | Looking things up or acting, mid-task | `get_order_status` |
| Resources | The application | Data to put in the context | `policy://returns`, `books://{isbn}` |
| Prompts | The user | A repeatable request, started on purpose | `draft_customer_reply` |

When you're unsure which to use, ask who should be in charge of the moment it happens. A book lookup can reasonably be both a resource template and part of `search_books`, because an app attaching a known book and a model searching for one are different situations.

## Client features

Servers offer the three features above. MCP also defines things a server can ask of the client, and support for these varies even more between hosts.

**Elicitation** lets a server ask the user for input through the host, for example "Which of these two orders do you mean?" In the current revision, the server replies to your request with "input required", and the client collects the answer and sends the request again. Passwords and payment details must never be collected in an elicitation form. There is a separate URL mode that sends the user to a web page for such things.

**Sampling** lets a server ask the host's model for a completion, and **roots** tell a server which folders or locations it may work in. Both are marked deprecated in the 2026-07-28 revision. You'll meet them in older servers and tutorials, but don't design a new server around them. Lesson 3 covers how the protocol's versions differ.

## Try this

Pick a tool you use at college or work, such as a ticket tracker or a course portal. List three things its MCP server could offer: one tool, one resource (write its URI or template) and one prompt with its arguments. For each, say who decides when it's used and why that's the right person or program.

=== quick check
Q: A college wants its exam rules attached to every student-help chat, without depending on the model to fetch them. Which fits best?
- A tool named get_exam_rules that the model may call if it wishes
* A resource that the application adds to the conversation itself
- A prompt that each student has to remember to select by hand
> With a resource, the application is in charge, so it can attach the rules every time.

Q: A server offers the template `orders://{order_id}`. What should it do with the value in the blank?
- Trust it, since the client built the URI from the server's own template
- Paste it into the SQL text, as URIs can't contain harmful characters
* Check its format and pass it to the database as a parameter
> The value comes from outside the server, so it needs the same checks as any user input.

Q: You want support staff to start a standard "explain the delay" message when they choose to. What do you add to the server?
* A prompt with an argument for the order ID
- A resource template with a blank for the order ID
- A tool that the model calls whenever an order is late
> Prompts are the user-controlled feature: a person picks the template and fills in its arguments.
