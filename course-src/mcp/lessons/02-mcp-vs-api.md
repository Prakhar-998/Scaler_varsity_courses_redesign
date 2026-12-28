---
title: MCP vs API: REST, Function Calling and A2A
slug: mcp-vs-api
summary: How MCP differs from a REST API, from function calling and from A2A, and when a plain API call or a hard-coded tool is the better choice.
seo_title: MCP vs API: REST, Function Calling and A2A
seo_desc: MCP vs API explained: how MCP servers wrap REST APIs, how MCP differs from function calling and A2A, and when a plain API call is the simpler choice.
keyword: mcp vs api
---
## MCP usually sits on top of an API

"Why do I need MCP when I already have an API?" is a fair question, because many MCP servers are thin wrappers around APIs. Your courier partner has a REST endpoint for tracking a parcel, and an MCP server can offer it to AI apps as a tool. The API keeps doing the work. The server changes how that work is described and requested.

Suppose the endpoint is `GET /v1/shipments/{awb}`, where AWB is the tracking number on the parcel. A wrapper looks like this, with a made-up courier address that you'd replace with a real one.

```python
import json
import urllib.request
from urllib.error import URLError
from urllib.parse import quote

from mcp.server.mcpserver import MCPServer
from mcp.server.mcpserver.exceptions import ToolError

server = MCPServer("courier")
BASE_URL = "https://api.courier.example/v1"

@server.tool()
def track_shipment(awb: str) -> str:
    """Get the current location and expected delivery date of a parcel.

    awb is the courier tracking number printed on the shipping label.
    It is not the shop's order ID.
    """
    url = f"{BASE_URL}/shipments/{quote(awb, safe='')}"
    try:
        with urllib.request.urlopen(url, timeout=10) as reply:
            data = json.load(reply)
    except (URLError, TimeoutError):
        raise ToolError(f"Could not fetch tracking for {awb}. Check the number.")
    return f"{data['status']} at {data['city']}, due {data['eta']}"

if __name__ == "__main__":
    server.run()
```

Raising `ToolError` marks the result as failed, so the model knows the lookup didn't work. A real courier API would also need a key, which the server would read from an environment variable so that it never passes through the model.

## What MCP adds to a REST API

A REST API is designed for programmers. A developer reads the documentation, picks the endpoints and writes code that calls them. Every API makes its own choices about URLs, parameters, authentication and error formats. An OpenAPI file can describe those choices in a machine-readable way, but it doesn't say how an AI app should connect and call, and its descriptions are usually written for people who already know the product.

MCP adds three things. The first is **discovery at runtime**: a client asks a server what it offers, using `tools/list`, and gets back names, descriptions and argument schemas. The app doesn't need your endpoints written into it in advance, and a new tool on the server appears the next time the client asks.

The second is descriptions written for a model to read. In the wrapper above, "It is not the shop's order ID" is there because a model would otherwise pass whatever number the customer typed. A model picks tools by reading these words, so they're part of how the program behaves.

The third is a standard way for any host to connect. Every MCP server is listed and called with the same messages, so an app that supports MCP can use your courier server with no courier-specific code.

The wrapper has costs too. It's one more program to run, update and secure. A server that turns every endpoint of a large API into a tool also serves the model badly: forty near-identical tools are hard to choose between and take up context. Offer the few tasks people ask for.

## MCP vs function calling

**Function calling**, or tool calling, is the model API feature where you describe functions and the model replies with a request to call one. It happens between your app and the model. It says nothing about where the function lives or how another app could reuse it.

MCP is how tools are offered to an app. The two work together: the host gets tool definitions from MCP servers, hands them to the model as function definitions, and turns the model's request into an MCP `tools/call`. The translation is small.

```python
def to_function(tool):
    """Convert an MCP tool to a common function-calling shape."""
    return {
        "name": tool.name,
        "description": tool.description,
        "parameters": tool.input_schema,
    }
```

MCP calls the schema `inputSchema` on the wire, which the Python SDK exposes as `input_schema`. Many model APIs call the same thing `parameters`, though the exact wrapper differs between providers. You'll use this conversion when you build a client in lesson 9.

So if your app already uses function calling, nothing about that changes when you adopt MCP. What changes is that the definitions and the code behind them can live in a separate server that other apps use too.

## MCP vs A2A

Google announced the Agent2Agent protocol, **A2A**, in April 2025. It is for agents talking to other agents: one agent hands a task to another, perhaps built by a different company, and follows its progress. MCP connects a model or agent to tools and data.

A travel assistant might use MCP to search your company's travel policy and use A2A to ask an airline's booking agent to arrange a flight. The two can be used together, and most projects that start with one system and one assistant need only the MCP side.

## Side by side

| | REST API | Function calling | MCP | A2A |
|---|---|---|---|---|
| Connects | A program to a service | A model to your app's code | An AI app to tools and data | An agent to another agent |
| Who reads the description | A developer | The model | The model and the user's app | The other agent |
| How you learn what's available | Documentation or OpenAPI file | You list functions in each request | The client asks the server | The agent publishes what it can do |
| Reused across AI apps | Each app writes its own glue | No, it lives in one app | Yes, by any app that supports MCP | Yes, between agents that support A2A |

The columns aren't competitors. One request can pass through three of them: the model makes a function call, the host sends it as an MCP `tools/call`, and the server makes a REST request.

## When to skip MCP

Call the API directly when no model is choosing what to do. A nightly job that pulls yesterday's shipments into a report should make a plain HTTP request. It knows which endpoint it needs, so a protocol for discovery and a language model would only add cost and ways to fail.

Hard-code the tool when you have one app, a handful of functions and nobody else who wants them. You can define them as function-calling tools in the same codebase, with one process to deploy and debug. If a second app asks for them later, moving a clean Python function behind `@server.tool()` is a small job.

Choose MCP when several AI apps need the same system, when users should be able to add your service to an app you didn't write, or when the team that owns a system should own how AI reaches it. That last reason matters in larger companies: the payments team can decide what its server exposes and enforce limits there, in one place.

## Try this

Pick a public API you've used, or one at work. Choose three things people would ask an assistant to do with it, and write a tool name and a two-line description for each. Then count the endpoints you left out, and decide whether this needs an MCP server at all or whether a direct call or a hard-coded tool would do.

=== quick check
Q: A cron job copies each day's payments from a gateway's REST API into a sheet. No model is involved. What should it use?
* A direct API call from the job's own code
- An MCP server, so the job can discover the endpoints
- An A2A agent that asks the gateway for each day's data
> The job already knows what it needs. Discovery and model-facing descriptions add nothing when no model is choosing.

Q: An app uses function calling and now gets its tools from MCP servers. What happens to function calling?
- It is switched off, since MCP talks to the model directly
- It moves inside each server, which now runs the model
* It stays: the host passes MCP tools on as functions
> MCP offers tools to the app. The model still asks for one through function calling, and the host forwards the call.

Q: A wrapper turns all 60 endpoints of an ERP's API into tools, and the model often picks the wrong one. What is the best fix?
- Move the server to a larger machine with more memory
* Offer a few tools built around the tasks people ask for
- Replace the REST API underneath with an A2A agent
> Many similar tools are hard to tell apart and use up context. A small set shaped around real tasks works better.
