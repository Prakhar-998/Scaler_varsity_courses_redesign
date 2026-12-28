---
title: Build an MCP Client in Python
slug: build-mcp-client
summary: Write a client that starts your server over stdio, offers its tools to a model and runs a short tool-calling loop that copes with errors.
seo_title: Build an MCP Client in Python With a Tool Loop
seo_desc: Build an MCP client in Python: start a server over stdio, list its tools, convert them for your model, run a tool-calling loop and handle errors.
keyword: mcp client
---
## What your client has to do

So far the client has been someone else's: a chat app or the Inspector. Writing one shows you what a host does with your server, and it's how you'd put `pustak-bazaar` inside an internal tool of your own. The job has four parts: connect, list the tools, offer them to a model, and run whatever the model asks for.

Create `client.py` in the same folder as `server.py`. This first block describes how to start the server and converts a tool into the format many model APIs expect.

```python
import asyncio
import json
import sys
from pathlib import Path

from mcp import Client, MCPError, StdioServerParameters

SERVER = StdioServerParameters(
    command=sys.executable,
    args=[str(Path(__file__).with_name("server.py"))],
)


def to_model_tool(tool):
    return {"type": "function", "function": {
        "name": tool.name,
        "description": tool.description,
        "parameters": tool.input_schema,
    }}
```

`sys.executable` is the Python running the client, so the server gets the same virtual environment. The conversion is short because MCP already describes arguments in JSON Schema. The SDK calls that field `input_schema`, and your model API may call it `parameters`.

## Run one tool call

```python
async def run_tool(client, name, raw_args):
    try:
        result = await client.call_tool(name, json.loads(raw_args))
    except (json.JSONDecodeError, MCPError) as error:
        return f"TOOL ERROR: {error}"
    text = "\n".join(b.text for b in result.content if b.type == "text")
    return f"TOOL ERROR: {text}" if result.is_error else text
```

A tool that fails still returns a result, with `is_error` set. Pass that text to the model, marked as an error, and it can correct an argument or tell the user. A protocol problem raises `MCPError` instead, and broken JSON from the model raises `JSONDecodeError`. Catching both keeps one bad call from ending the conversation.

A result's `content` is a list of blocks. This client keeps the text blocks and ignores images and other types.

## The loop

This is lesson 4's call and result, repeated until the model stops asking for tools.

```python
async def run_agent(client, question, call_model, max_steps=6):
    listed = await client.list_tools()
    tools = [to_model_tool(t) for t in listed.tools]
    messages = [{"role": "user", "content": question}]
    for step in range(max_steps):
        reply = call_model(messages, tools)
        messages.append(reply)
        if not reply.get("tool_calls"):  # no tool requested: final answer
            return reply["content"]
        for call in reply["tool_calls"]:
            name = call["function"]["name"]
            args = call["function"]["arguments"]
            result = await run_tool(client, name, args)
            print(f"{name}({args}) -> {result}")
            messages.append({"role": "tool", "tool_call_id": call["id"],
                             "content": result})
    return f"Stopped after {max_steps} steps without an answer."
```

The tool list comes from the server at run time. Add a tool to `server.py` and this client offers it on its next run with no change. `max_steps` stops a confused model from calling tools forever. Each result goes back with the `tool_call_id` it answers, so the model can match them up.

## Plug in a model

`call_model` takes the messages and tools and returns the model's next message. The message shape below is common, but check your provider's docs and convert where it differs. Until you connect a real model, this stand-in follows a script, so you can test everything else for free.

```python
def call_model(messages, tools):
    """Replace with your model's API. This stand-in follows a fixed script."""
    if not any(m["role"] == "tool" for m in messages):
        calls = [("call_1", "PB-48213"), ("call_2", "PB-99999")]
        return {"role": "assistant", "content": None, "tool_calls": [
            {"id": call_id, "type": "function", "function": {
                "name": "get_order_status",
                "arguments": json.dumps({"order_id": order_id})}}
            for call_id, order_id in calls]}
    return {"role": "assistant", "content":
            "PB-48213 has shipped. I couldn't find PB-99999, "
            "so please check that number."}
```

```python
async def main():
    async with Client(SERVER, read_timeout_seconds=30) as client:
        print("Connected, protocol", client.protocol_version)
        question = "Where are orders PB-48213 and PB-99999?"
        print(await run_agent(client, question, call_model))


if __name__ == "__main__":
    asyncio.run(main())
```

`async with Client(SERVER)` starts the server process, connects and shuts it down at the end. To connect, this SDK first sends `server/discover`, and falls back to the older `initialize` handshake if the server doesn't know that method. Run `python client.py` and you'll see your server's INFO log lines mixed in on stderr, plus:

```text
Connected, protocol 2026-07-28
get_order_status({"order_id": "PB-48213"}) -> shipped
get_order_status({"order_id": "PB-99999"}) -> TOOL ERROR: Error executing tool get_order_status: No order PB-99999. IDs look like PB-48213. Ask the customer to check the confirmation email.
PB-48213 has shipped. I couldn't find PB-99999, so please check that number.
```

The calls, results and error are real. Only the model's decisions are scripted.

If your server needs `PUSTAK_DB` or a key, pass it with the `env` argument of `StdioServerParameters`, since the server doesn't inherit your whole environment.

## What a real host adds

Your loop runs every tool the model names. That's acceptable for two read-only lookups on your own server. A host asks the user before running anything that writes, and shows the arguments so they can check them. `read_only_hint` can help decide which calls to ask about, but only for servers you trust.

A host also juggles many servers, with one client for each. It merges their tool lists, has to cope with two tools called `search`, and remembers which client each name came from. It follows `next_cursor` when a server splits its list into pages, which this client skips. It gives users a way to attach resources and pick prompts. For remote servers it handles sign-in, the subject of lesson 10.

If all you need is one fixed function inside one app, skip MCP and call the function directly. A client earns its place when the tools live in servers that other apps share, or that change without you.

## Try this

Add an approval step: before `run_tool`, print the tool name and arguments and ask `Run this? (y/n)` with `input()`. If the answer is no, send back a result saying the user declined. Then change the script to call `search_books` with the query `Sen`, and check that the book comes through.

=== quick check
Q: A tool result arrives with is_error set, saying a pincode needs 6 digits. What should the client do?
- Raise an exception and end the conversation with the user
- Drop the result and send the same request to the model again
* Send the error text back so the model can fix its arguments
> The message is written for the model to act on. Without it, the model can't know what went wrong.

Q: A server you connect to gains a new tool overnight. What must change in the lesson's client?
* Nothing, since it asks the server for its tools on each run
- The conversion function, which needs a new entry for the tool
- The call_model helper, which must be told the tool's name
> Tools are discovered with tools/list, so the client has no hard-coded names.

Q: Your agent can now send refunds through MCP. What should the client do before it runs that tool?
- Trust the model, provided the system prompt says to be careful
* Show a person the arguments and wait for them to approve it
- Run it twice and compare the two results before reporting them
> A write that moves money needs approval from a person, and the client is where that step lives.
