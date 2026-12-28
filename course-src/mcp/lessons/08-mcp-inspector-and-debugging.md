---
title: MCP Inspector: Test and Debug Your Server
slug: mcp-inspector
summary: Test your server with the official MCP Inspector and plain Python, then fix the failures you're most likely to meet when a host runs it.
seo_title: MCP Inspector: Test and Debug MCP Servers
seo_desc: Use the MCP Inspector to list and call tools, read resources and get prompts, then fix common stdio errors: stdout noise, wrong paths and missing env vars.
keyword: mcp inspector
---
## Test without a model

When a tool misbehaves inside a chat app, you can't tell whether the fault is in your code, the config or the model's choice. The **MCP Inspector** is an official testing tool that connects to a server as a client and lets you send each request yourself, with no model involved.

It needs a recent version of Node.js for the `npx` command. From your project folder, with the virtual environment active, run:

```bash
npx @modelcontextprotocol/inspector "$(which python)" server.py
```

On Windows, give the path to `.venv\Scripts\python.exe` in place of `$(which python)`. The Python SDK also offers `mcp dev server.py`, which starts the Inspector for you. That route needs `uv` installed as well, because it launches your server through `uv run`.

The terminal prints a local address with a token in it. Open it in your browser and keep the token to yourself, since the Inspector can start programs on your machine.

## Walk through the server

The first screen shows a card for your server. Switch it on to connect. Tabs for Tools, Prompts and Resources appear, along with a side panel that has a Protocol view (the messages sent) and a Console view (your server's error output).

Under Tools, pick `get_order_status`. You'll see your description and a form built from the input schema. Run it with `PB-48213`, then with `PB-99999`, and check that the second is marked as an error and carries your message. Under Resources, read `policy://returns`, then fill the `books://{isbn}` template with `9780000000019`. Under Prompts, get `draft_customer_reply` and read the exact text a host would receive.

In the Protocol view you may see `initialize`, the older handshake from lesson 3. Version 2.21.0 connected that way by default, and SDK v2 servers answer both styles. The screens change between releases, so expect some differences.

The same checks run from the terminal in the Inspector's CLI mode, which suits scripts:

```bash
npx @modelcontextprotocol/inspector --cli "$(which python)" server.py \
  --method tools/call --tool-name get_order_status \
  --tool-arg order_id=PB-48213
```

## Test the functions as Python

The SDK's decorators leave your functions callable, so you can test the logic with no protocol at all. Save this as `test_server.py` and run `python test_server.py`:

```python
from mcp.server.mcpserver.exceptions import ToolError

import server

assert server.get_order_status(" pb-48213 ") == "shipped"
assert server.search_books("sen")[0]["stock"] == 0

try:
    server.get_order_status("PB-99999")
except ToolError as error:
    print("Got the expected error:", error)
print("All checks passed")
```

This catches wrong SQL and missing checks quickly. It doesn't check the schema or descriptions a client sees, so use both.

## Failures you're likely to meet

**Printing to stdout.** Over stdio, stdout is the channel for protocol messages. Put `print("Database ready")` after `init_db()` and the Python client logs `Failed to parse JSONRPC message from server`. In testing it carried on, but other hosts may drop the connection. SDK v2 redirects some stray output to stderr while it serves, yet text printed at startup, or left in Python's buffer, still reaches stdout. Don't use `print` for logging.

**The server never starts.** The host usually says only that the connection closed, and the real reason is in the server's stderr, which most hosts write to a log file. Run the exact `command` and `args` from your config in a terminal. `No module named 'mcp'` means the wrong Python. `can't open file` means a wrong or relative path.

**A missing environment variable.** A host doesn't necessarily pass your terminal's variables to the server. The Python SDK's client passes only a short list, such as `PATH` and `HOME`. So `PUSTAK_DB` can work in your terminal and be empty under a host, leaving the server on its default file. Set it in the config:

```json
"env": {"PUSTAK_DB": "/home/you/data/pustak.db"}
```

**Exceptions and schema mismatches.** If a tool raises something other than `ToolError`, the model sees only `Error executing tool get_order_status`, and the traceback goes to stderr. You get the same bare message if the function returns a value that doesn't match its return type, say a dictionary from a `-> str` function. A wrong argument type is different: the model is told which field failed, so it can retry. If it keeps failing, your type hint probably disagrees with what the description asks for.

**Old code, old tool list.** The host started your server process earlier and may also have saved the tool list. After editing `server.py`, restart or reconnect the server in the host, and restart the whole app if the change still doesn't appear.

## Log to stderr

Use Python's `logging` module. `MCPServer` already configures it to write to stderr at INFO level:

```python
import logging

log = logging.getLogger("pustak")

log.info("get_order_status called for %s", "PB-48213")
```

Put the `log =` line near the top of `server.py` and the `log.info` call inside a tool. You'll see it in the Inspector's Console. Log which tool ran and whether it worked, and leave out customer emails and secrets. MCP also has log notifications sent from server to client, but the 2026-07-28 revision marks them deprecated.

## Try this

Break your server on purpose three ways: add a `print` at startup, put a wrong path in your host config, and change `get_order_status` to return the whole row while keeping `-> str`. For each, write down what you see in the host, in the Inspector and in stderr. Then undo all three.

=== quick check
Q: A server works in your terminal but a host reports only "connection closed". What should you do first?
- Rewrite the tool descriptions so the model can understand them
* Run the config's command and args yourself and read the errors
- Switch the model in the host, as some models can't use MCP at all
> The connection failed before any model was involved, and the reason is in the server's error output.

Q: A tool reads a key with os.environ. It works from your shell but is empty under a host. Why?
* The host didn't pass your shell's variable to the server
- The stdio transport deletes variables while it is running
- The Inspector keeps the key in its token and hides it
> A host starts the server with its own environment. Put the variable in the config's env block.

Q: Where should a stdio server send its "request received" messages?
- To stdout with print, so that the host can show them to the user
- Into the tool's result, so that the model can keep track of them
* To stderr with the logging module, away from protocol traffic
> Stdout carries protocol messages, and tool results take up the model's context. Stderr is for logs.
