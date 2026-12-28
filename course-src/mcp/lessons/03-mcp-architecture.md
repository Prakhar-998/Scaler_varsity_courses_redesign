---
title: MCP Architecture: Hosts, Clients, Servers and Messages
slug: mcp-architecture
summary: How hosts, clients and servers fit together, what the JSON-RPC messages look like in the current protocol, and how stdio and Streamable HTTP carry them.
seo_title: MCP Architecture: Hosts, Clients and Servers
seo_desc: MCP architecture explained: hosts, clients and servers, real JSON-RPC messages for server/discover and tools/call, and stdio vs Streamable HTTP.
keyword: mcp architecture
---
## Three roles

The **host** is the AI application a person uses, such as Claude Desktop, ChatGPT or an IDE. It talks to the model, shows the conversation and decides what the model may do. A **server** is a program that offers capabilities from one system. A **client** is the component inside the host that speaks MCP to a server.

The host creates one client per server connection. If your editor is connected to a Git server, a database server and a ticket server, it runs three clients. Each keeps its server's traffic separate, so one server doesn't receive another's messages. The model isn't in this picture as a participant. It sees tool definitions and results that the host chooses to give it, and it never contacts a server itself.

## Messages are JSON-RPC

Client and server exchange **JSON-RPC 2.0** messages. A **request** has an `id`, a `method` and usually `params`. A **response** carries the same `id` with either a `result` or an `error`. A **notification** has no `id` and gets no reply. The `id` is how a client matches answers to questions when several are in flight.

The examples below follow the 2026-07-28 revision of the specification. They come from running this server with version 2 of the Python SDK. Save it as `server.py`.

```python
from mcp.server.mcpserver import MCPServer

server = MCPServer("orders-demo")

@server.tool()
def get_order_status(order_id: str) -> str:
    """Get the current status of one order, for example PB-48213."""
    return f"Order {order_id}: shipped, expected Friday."

if __name__ == "__main__":
    server.run()
```

## Finding out what a server supports

In this revision the protocol is **stateless**: each request carries what the server needs to handle it, inside a field called `_meta`. That includes the protocol version and the client's capabilities, and can include the client's name. A client can start by asking the server what it supports, with `server/discover`.

```json
{
  "jsonrpc": "2.0",
  "id": 1,
  "method": "server/discover",
  "params": {
    "_meta": {
      "io.modelcontextprotocol/protocolVersion": "2026-07-28",
      "io.modelcontextprotocol/clientInfo": {"name": "demo", "version": "1.0"},
      "io.modelcontextprotocol/clientCapabilities": {}
    }
  }
}
```

The server replies with the versions and capabilities it has. I've left out a `_meta` block in the responses, where the server states its own name.

```json
{
  "jsonrpc": "2.0",
  "id": 1,
  "result": {
    "resultType": "complete",
    "supportedVersions": ["2026-07-28"],
    "capabilities": {
      "tools": {"listChanged": true},
      "resources": {"listChanged": true, "subscribe": true},
      "prompts": {"listChanged": true}
    },
    "ttlMs": 0,
    "cacheScope": "private"
  }
}
```

A **capability** is a declared feature. A key under `capabilities` tells the client it may use that group of methods. `listChanged` means the server can report that a list has changed, to a client that subscribes. The SDK advertises resources and prompts here although our server has none, so their lists come back empty. `ttlMs` and `cacheScope` say how long a reply may be cached and whether it may be shared between users.

Servers on this revision must implement `server/discover`. Clients may call it, but don't have to: they can send a normal request with a version in `_meta`, and a server that doesn't support that version answers with an error listing the ones it does.

## Listing and calling a tool

To see the tools, the client sends `tools/list` with the same kind of `_meta`.

```json
{
  "jsonrpc": "2.0",
  "id": 2,
  "method": "tools/list",
  "params": {
    "_meta": {
      "io.modelcontextprotocol/protocolVersion": "2026-07-28",
      "io.modelcontextprotocol/clientCapabilities": {}
    }
  }
}
```

The result holds an array of definitions, trimmed here to its main fields. The SDK also sends an `outputSchema` describing the return value.

```json
{
  "jsonrpc": "2.0",
  "id": 2,
  "result": {
    "resultType": "complete",
    "tools": [{
      "name": "get_order_status",
      "description": "Get the current status of one order, for example PB-48213.",
      "inputSchema": {
        "type": "object",
        "properties": {"order_id": {"type": "string"}},
        "required": ["order_id"]
      }
    }],
    "ttlMs": 0,
    "cacheScope": "private"
  }
}
```

The host passes these definitions to the model. When the model asks for the tool, the client sends `tools/call` with the name and arguments.

```json
{
  "jsonrpc": "2.0",
  "id": 3,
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

The reply carries `content`, a list of blocks the model can read. This SDK adds `structuredContent`, the same value as data your code can use.

```json
{
  "jsonrpc": "2.0",
  "id": 3,
  "result": {
    "resultType": "complete",
    "content": [
      {"type": "text", "text": "Order PB-48213: shipped, expected Friday."}
    ],
    "structuredContent": {"result": "Order PB-48213: shipped, expected Friday."},
    "isError": false
  }
}
```

Failures come in two kinds. If a tool runs into trouble, the server returns a normal result with `isError: true` and a message, so the model can see it and try something else. If the request itself is wrong, such as an unknown method, the response has a JSON-RPC `error` with a code and no `result`.

## The older handshake

Up to the 2025-11-25 revision, a connection began with an `initialize` request, in which client and server exchanged versions and capabilities, followed by a `notifications/initialized` notification. That created a stateful session, and later requests didn't repeat the information. Many servers and tutorials still work this way, and the SDKs still support it. The Python client tries `server/discover` first by default and falls back to `initialize`.

## Two transports

A **transport** is how the messages travel. With **stdio**, the host starts the server as a subprocess on the same machine, writes requests to its standard input and reads replies from its standard output, one JSON message per line. Because stdout carries the protocol, a stray `print()` can corrupt the stream (lesson 8 shows how this looks in practice). Send logs to stderr.

With **Streamable HTTP**, the server runs as a web service and the client sends each message as an HTTP POST. In the current revision each request stands alone, with no session ID, and the reply is either plain JSON or a stream of events when the server has progress to report. This transport replaced the older HTTP+SSE one in 2025.

A local stdio server is easy to set up and can reach files on your laptop, but every user installs and updates their own copy. A remote server is deployed once and serves a whole team, and in exchange you have to run it, secure it and know who is calling, usually with OAuth. Lesson 10 covers that.

## Try this

With `server.py` saved, run `python server.py` in a terminal. It waits silently. Paste this `tools/list` request, which must stay on one line, and press Enter.

```text
{"jsonrpc":"2.0","id":2,"method":"tools/list","params":{"_meta":{"io.modelcontextprotocol/protocolVersion":"2026-07-28","io.modelcontextprotocol/clientCapabilities":{}}}}
```

Read the reply. Then change the version to `2099-01-01`, send it again and find the list of supported versions in the error. Press Ctrl+C to stop.

=== quick check
Q: An IDE connects to a Git server, a database server and a docs server. How many MCP clients does it create?
- One, shared by all three servers to keep things simple
- Two, one for local servers and one for remote servers
* Three, one client for each server it is connected to
> The host creates one client per server connection, which keeps each server's traffic separate.

Q: Under the 2026-07-28 revision, a client skips server/discover and sends tools/list first. Is that allowed?
* Yes, as long as the request carries the version in _meta
- No, every client must discover before any other request
- No, it must send initialize and wait for the reply first
> The protocol is stateless, so each request brings its own version and capabilities. Calling discover is optional.

Q: A stdio server works in tests but breaks in a host after someone adds print("got request"). Why?
- The host treats printed text as a new tool to register
* Stdout carries the protocol, so extra text corrupts it
- Printing slows the server until the host's request times out
> Over stdio, the client reads stdout as protocol messages. Logs belong on stderr.
