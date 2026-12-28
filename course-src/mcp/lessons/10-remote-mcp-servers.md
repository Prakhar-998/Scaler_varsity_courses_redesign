---
title: Remote MCP Servers: Streamable HTTP, Auth and Deployment
slug: remote-mcp-server
summary: Turn the Pustak Bazaar server into a remote MCP server over Streamable HTTP, add a write tool that waits for a person's approval, and plan authentication and deployment.
seo_title: Remote MCP Server: HTTP, OAuth and Deployment
seo_desc: Run a remote MCP server over Streamable HTTP in Python, add OAuth 2.1 sign-in, a write tool with human approval, rate limits, logging and HTTPS.
keyword: remote mcp server
---
## Why move off your laptop

So far the host has started `server.py` itself and talked to it over stdio. That's fine for one developer. Sourav Ghosh's support team has eight people, and with stdio each of them would need Python, a copy of the code and a way to reach the database from their own machine. A bug fix would mean eight updates.

A **remote MCP server** runs once, somewhere central, and hosts connect to it by URL over the Streamable HTTP transport. You update it in one place, and the database password stays on the server. The price is that you now run a network service. It can go down, it needs sign-in, and anyone who can reach the URL can try to use it.

| Question | Local (stdio) | Remote (Streamable HTTP) |
|---|---|---|
| Who runs it | Each user's host | Your team, on a server |
| Who is calling | Whoever is at the machine | Proved by a token |
| Updates | Every machine | One deployment |
| Good for | Personal and developer tools | Shared business systems |

Ananya Bose, the engineering lead, keeps both. Engineers run the server over stdio against a test database while they work, and the support team uses the remote one.

## Switch the transport

The tools, resources and prompt stay as they are. In `server.py`, change the last lines:

```python
if __name__ == "__main__":
    server.run(
        transport="streamable-http",
        host="127.0.0.1",
        port=8000,
    )
```

Run `python server.py` and the server listens at `http://127.0.0.1:8000/mcp`. You start it yourself now. To check it, save this as `try_http.py` and run it in a second terminal:

```python
import asyncio

from mcp import Client


async def main():
    async with Client("http://127.0.0.1:8000/mcp") as client:
        result = await client.list_tools()
        print([tool.name for tool in result.tools])


asyncio.run(main())
```

It's the client from lesson 9 with a URL where the launch command used to be. Keep the server on `127.0.0.1` for now. It has no sign-in yet, so only your own machine should be able to reach it.

## Add a write tool that waits for approval

Support staff also want to file returns from their assistant. This is the first tool that changes data, so it files a request and stops there. A person approves it in the support team's own system, which the model has no tool for.

Add this above the `if __name__` block. It reuses `DB`, `closing`, `ToolError` and `ToolAnnotations`, which `server.py` already has from lesson 7.

```python
import logging

log = logging.getLogger("pustak")

with closing(sqlite3.connect(DB)) as db, db:
    db.execute("CREATE TABLE IF NOT EXISTS return_requests "
               "(order_id TEXT PRIMARY KEY, reason TEXT, state TEXT)")

@server.tool(annotations=ToolAnnotations(
    read_only_hint=False, destructive_hint=False,
    idempotent_hint=True, open_world_hint=False))
def create_return_request(order_id: str, reason: str) -> str:
    """File a return request for a delivered order. It does not approve
    or refund anything: a person on the support team reviews it first.
    Call this only when the user asks to file a return."""
    if not 5 <= len(reason) <= 500:
        raise ToolError("Give a reason of 5 to 500 characters.")
    order_id = order_id.strip().upper()
    with closing(sqlite3.connect(DB, timeout=5)) as db, db:
        row = db.execute("SELECT status FROM orders WHERE order_id = ?",
                         (order_id,)).fetchone()
        if row is None:
            raise ToolError(f"No order with ID {order_id}.")
        if row[0] != "delivered":
            raise ToolError(f"{order_id} is '{row[0]}', not delivered.")
        cur = db.execute("INSERT OR IGNORE INTO return_requests VALUES "
                         "(?, ?, 'pending_approval')", (order_id, reason))
    log.info("return request %s new=%s", order_id, cur.rowcount == 1)
    if cur.rowcount == 0:
        return f"A return request for {order_id} already exists."
    return f"Return request for {order_id} filed. Waiting for approval."
```

The annotations tell a host that this tool writes, only adds records, and is safe to repeat. Many hosts ask the user before running a tool that writes, but annotations are hints and each host decides for itself. The `pending_approval` state is the check you control, and it holds with any host.

The primary key on `order_id` means a retry after a dropped connection can't file the same return twice. The 10-day window isn't checked, because our `orders` table has `placed_on` and no delivery date, so the approver has to check it. MCP also has elicitation, where the server asks the user a question through the host. It suits a quick "file this return?" confirmation, but only in hosts that support it.

## Sign-in with OAuth 2.1

MCP's authorization for HTTP servers is based on OAuth 2.1. There are three parties. An authorization server, usually your company's identity provider, signs people in and issues access tokens. Your MCP server checks the token on every request. The host's MCP client gets the token and sends it in the `Authorization` header.

In practice, the client calls your server without a token and gets a `401` reply that points to a small metadata document. That document names the authorization server. The host opens a browser, the person signs in, and the client comes back with a token. In the Python SDK you give `MCPServer` an `auth=AuthSettings(...)` object and a `token_verifier` that you write. Set `validate_token_resource=True`, or check the audience in your verifier, so a token issued for another service is refused.

A **scope** is a named permission inside a token, such as `orders:read` or `returns:write`. The `required_scopes` setting applies to every request, so require only the read scope there. Inside `create_return_request`, read the caller's token with `get_access_token()` (from `mcp.server.auth.middleware.auth_context`), refuse if `returns:write` is missing, and log the token's `subject` so you know who filed the request. Per-user access rules go in the same place.

Suppose the server later calls a courier's tracking API. It must not forward the user's token there. The spec forbids this **token passthrough**: your server accepts only tokens issued for itself, and calls the courier with its own credential.

## Deploy behind HTTPS

Tokens sent over plain HTTP can be read on the way, so put a reverse proxy or a managed platform in front that handles HTTPS. When the server is bound to `127.0.0.1`, the SDK by default accepts only localhost in the `Host` header, a defence against DNS rebinding attacks from web pages. A proxy that passes on your public name gets a `421` error until you allow it:

```python
from mcp.server.transport_security import TransportSecuritySettings

security = TransportSecuritySettings(
    allowed_hosts=["mcp.pustakbazaar.example"],
)
```

Pass it to `server.run` as `transport_security=security`. Hosts then connect with a URL entry. Some apps want extra fields, so check your app's documentation.

```json
{
  "mcpServers": {
    "pustak-bazaar": {
      "url": "https://mcp.pustakbazaar.example/mcp"
    }
  }
}
```

## Limits, logs and timeouts

A model stuck in a loop can call a tool hundreds of times. Rate limit per user, at the proxy or in the server, and set a much lower limit on write tools than on searches. Give every database query and outside API call a timeout, so one slow dependency doesn't pile up requests. A client can set its own limit with `read_timeout_seconds` on `call_tool`.

Log who called which tool, when, and whether it worked. Keep tokens and customer emails out of the logs. When Sourav asks who filed a strange return, this log is how you answer.

## Try this

Make the switch, then add `create_return_request`. From a client script, call it for a delivered order, call it again, then call it for an order that hasn't been delivered (in lesson 7's data, PB-48214 is delivered and PB-48213 is shipped). Check the `return_requests` table after each call. Then write down which scopes you'd give a new support hire and which you'd give their team lead.

=== quick check
Q: A library's MCP server receives a user's token and needs data from a separate payments API. What should it do?
- Forward the user's token, since that user has already signed in
* Call the payments API with a credential issued to the server
- Ask the model to request the payments token from the user
> Forwarding the token is token passthrough, which the spec forbids. A token should only be used by the service it was issued for.

Q: A clinic's tool cancels appointments. Which control still works if a host never asks the user to confirm?
- A destructive_hint annotation set on the tool definition
- A line in the description telling the model to ask first
* A pending state in the server that staff must approve
> Annotations and descriptions are read by the host and the model, which may ignore them. The server's own state is under your control.

Q: Your server works on localhost, but behind the company proxy every request returns 421. What is the likely cause?
* The public host name is missing from the allowed hosts
- The database timeout is too short for proxied requests
- The server must be switched back to the stdio transport
> A server bound to 127.0.0.1 accepts only localhost Host headers by default. Add the public name to the transport security settings.
