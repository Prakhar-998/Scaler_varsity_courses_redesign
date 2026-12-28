---
title: What Is MCP? The Model Context Protocol Explained
slug: what-is-mcp
summary: What the Model Context Protocol (MCP) is, the integration problem it solves, what servers and clients do, and what MCP doesn't do for you.
seo_title: What Is MCP? Model Context Protocol Explained
seo_desc: What is MCP? Learn how the Model Context Protocol connects AI apps to tools and data, what servers and clients do, and what it can't do for your model.
keyword: what is mcp
---
## The problem: every app, every tool

A language model on its own only has its training data and whatever you type into it. To be useful at work, it has to reach your systems: the ticketing tool, the database, the code repository, the calendar. So someone writes an **integration**, a piece of code that describes a system's actions to the model and runs them when the model asks.

One integration is an afternoon's work. The trouble starts when a company uses several AI apps. Say the support team has an AI chat app, developers have an assistant in their code editor, and there's an internal bot in the team's messaging tool. All three need to look up support tickets. Each app has its own way of adding tools, so you write the ticket lookup three times. When the ticketing system changes a field, you fix it three times, and usually one copy gets forgotten.

Now add the database, the document store and the calendar. Three apps and four systems is up to twelve pieces of glue code. Five apps and eight systems is up to forty. This is often called the **N x M problem**: the work grows with the number of apps multiplied by the number of systems.

## What a shared protocol changes

The **Model Context Protocol (MCP)** is an open standard for connecting AI applications to tools and data. A protocol is an agreement about messages: what you send, what comes back and in what shape. If every app and every system follows the same agreement, you no longer write glue for each pair.

You write one MCP server for the ticketing system. Each AI app needs to support MCP once. Five apps and eight systems becomes five plus eight, thirteen pieces of work instead of forty, and many of those thirteen may already exist. MCP's own documentation compares this to a USB-C port: one kind of socket that many devices can plug into.

## Servers and clients

An **MCP server** is a program that offers capabilities from one system. A ticketing server might offer "search tickets" and "get one ticket". It can offer actions the model may call (tools), data the app can read and attach (resources), and ready-made prompts the user can pick. The server holds the credentials and the business rules for its system, and it doesn't need to know which AI app is calling.

An **MCP client** is the part of an AI application that talks to a server. It asks what the server offers, passes requests along and brings results back. You rarely see it: you add a server in the app's settings, and the app creates a client for it. The application itself is called the **host**, and lesson 3 shows how the three fit together.

## Before and after

Here's a complete, if tiny, MCP server for the ticket lookup, written with the official Python SDK (`pip install "mcp>=2"`, Python 3.10 or later).

```python
from mcp.server.mcpserver import MCPServer

server = MCPServer("tickets")

TICKETS = {"T-4821": "Open. Customer says a UPI refund hasn't arrived."}

@server.tool()
def get_ticket(ticket_id: str) -> str:
    """Get the status and summary of one support ticket."""
    return TICKETS.get(ticket_id, f"No ticket with ID {ticket_id}.")

if __name__ == "__main__":
    server.run()
```

The function is ordinary Python. The decorator publishes it as a tool, using the function's name, its docstring as the description and the type hint to describe the argument. A real server would call your ticketing system where this one reads a dictionary.

To connect it, many apps accept a small JSON config along these lines. The file's location differs between apps, so check your app's documentation.

```json
{
  "mcpServers": {
    "tickets": {
      "command": "python",
      "args": ["/home/you/tickets_server.py"]
    }
  }
}
```

The app starts that command, its client asks the server for a tool list, and `get_ticket` becomes available to the model. When a user asks "what's happening with T-4821?", the model requests the tool, the app sends the request to your server, and the answer goes back to the model.

Before MCP, you'd have written that lookup inside each app, in each app's own format. Now the chat app, the code editor and the bot can all point at the same server, and a fix in `get_ticket` reaches all of them. The bot's developer still has to add MCP support to the bot, once, and then every other MCP server works with it too.

## Who created it and who supports it

Anthropic introduced MCP in November 2024 as an open standard. Products from OpenAI, Google and Microsoft have since added support, as have many developer tools, including hosts such as Claude Desktop, Claude Code, VS Code and Cursor. In December 2025 Anthropic donated MCP to the Agentic AI Foundation, a project of the Linux Foundation. The specification, SDKs and documentation live at modelcontextprotocol.io.

MCP is young, and the specification has changed several times. Each revision is named by its date. An app and a server can support different sets of features, so "supports MCP" doesn't promise that everything works everywhere. Check the current specification and your app's documentation when something behaves unexpectedly.

## What MCP is not

MCP isn't a model. It doesn't generate text or decide anything. It isn't an agent framework either: the loop that lets a model call a tool, read the result and choose the next step lives in the host application or in your own code.

It also doesn't make a model smarter. Connecting a ticketing server gives the model access to tickets, and the model can still misread one, call the wrong tool or invent an answer when a lookup fails. A vague tool description causes the same mistakes over MCP as it would anywhere else. And a server can do whatever its code and credentials allow, so MCP gives you no safety by itself.

You don't need it for every project, too. If you're building one app with two functions that nothing else will use, defining the tools directly in your code is simpler. Lesson 2 draws that line in detail.

## What you'll build

This course goes from ideas to working code. You'll learn the messages MCP sends and its building blocks, then connect existing servers to an AI app. After that you'll write your own server in Python, test it with the official MCP Inspector, and write a client that runs a model's tool calls against it. The last module covers running a server remotely with authentication, and the security problems you need to handle before real users touch it. Basic Python and a rough idea of what an API is are enough to start.

## Try this

List the AI apps you or your team use, then the systems you wish they could reach. Multiply the two numbers, then add them. For one system on your list, write down two read actions and one write action a server for it could offer, and note whose permission you'd need before building the write action.

=== quick check
Q: A firm has 4 AI apps and 6 internal systems. With every app supporting MCP, roughly how many integration pieces are needed?
- 24, one custom connector for each app and system pair
* 10, one server per system and MCP support in each app
- 6, because the apps need no work to speak the protocol
> A shared protocol turns apps times systems into apps plus systems. Each app still has to support MCP once.

Q: A team connects an MCP server for their order database, and the model still misreads delivery dates. What does this show?
- The server must be rebuilt, as MCP should fix model errors
- The host needs a second client to check the first one
* MCP gives access to data but doesn't improve the model
> MCP is a way of connecting. How well the model reads a result depends on the model and on how clear that result is.

Q: Which project is the weakest case for building an MCP server?
* One script with one function that no other app will use
- A CRM lookup wanted in a chat app and a code editor
- An internal search tool that several teams' bots need
> MCP pays off through reuse across apps. With a single caller, a function defined in your own code is simpler.
