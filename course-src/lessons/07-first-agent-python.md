---
title: Build Your First AI Agent in Python
slug: build-ai-agent-python
summary: Build a working tool-using agent in plain Python, with no framework: write two tools, describe them to the model, run the loop, test it without an API key, then connect a real model.
seo_title: Build an AI Agent in Python from Scratch (Step by Step)
seo_desc: Build a tool-using AI agent in plain Python, step by step: tools and schemas, the agent loop, error handling, a step limit and a test you can run offline.
keyword: build ai agent python
---
## What you'll build

In this lesson you'll write a small agent from scratch in plain Python, with no framework. It's a shopping assistant for an online store. Ask it "Find a laptop stand under ₹2,000 that reaches pincode 560001 within 3 days" and it decides which tools to call, in what order, and writes the answer.

Every piece is one you've already met: the instructions (lesson 3), tools and their schemas (lesson 4), the message history as short-term memory (lesson 5) and the loop with its step limit (lesson 2). Writing them yourself once is the quickest way to understand what a framework does for you in lesson 8.

You'll build it in five parts. Put them all in one file, `agent.py`, in the order shown. Parts 1 to 4 need nothing except Python 3.10 or newer, so you can run and test the whole agent before you spend anything on API calls.

## Part 1: the tools

Tools are ordinary functions. These use a fake three-item catalogue, so nothing real can go wrong.

```python
import json

CATALOGUE = [
    {"id": "P1", "name": "Aluminium laptop stand", "price": 1499, "warehouse": "BLR"},
    {"id": "P2", "name": "Adjustable laptop stand", "price": 2299, "warehouse": "DEL"},
    {"id": "P3", "name": "Foldable laptop stand", "price": 899, "warehouse": "DEL"},
]

def search_products(query: str, max_price: int = 100000) -> str:
    words = query.lower().split()
    hits = [p for p in CATALOGUE
            if all(w in p["name"].lower() for w in words) and p["price"] <= max_price]
    if not hits:
        return "No products found. Try fewer words or a higher max_price."
    return json.dumps([{"id": p["id"], "name": p["name"], "price": p["price"]} for p in hits])

def delivery_days(product_id: str, pincode: str) -> str:
    product = next((p for p in CATALOGUE if p["id"] == product_id), None)
    if product is None:
        return f"Error: no product with id {product_id}. Use an id from search_products."
    if not (pincode.isdigit() and len(pincode) == 6):
        return "Error: pincode must be exactly 6 digits."
    days = 2 if product["warehouse"] == "BLR" and pincode.startswith("56") else 5
    return json.dumps({"product_id": product_id, "pincode": pincode, "days": days})

TOOL_FUNCTIONS = {"search_products": search_products, "delivery_days": delivery_days}
```

Two details here are deliberate. Both tools return problems as text instead of raising exceptions, so the model can read "pincode must be exactly 6 digits" and try again, as you saw in lesson 2. And `search_products` returns only the id, name and price. The warehouse code matters to the delivery tool, not to the model, so it stays out of the history.

## Part 2: describe the tools to the model

The model never sees your Python. It sees these descriptions, in the JSON-schema style from lesson 4. This is the layout OpenAI-style APIs use, with each tool wrapped in `"type": "function"`.

```python
TOOLS = [
    {"type": "function", "function": {
        "name": "search_products",
        "description": "Search the catalogue. Returns matching products with id, name and price in rupees.",
        "parameters": {"type": "object", "properties": {
            "query": {"type": "string", "description": "Product words, e.g. 'laptop stand'"},
            "max_price": {"type": "integer", "description": "Maximum price in rupees"}},
            "required": ["query"]}}},
    {"type": "function", "function": {
        "name": "delivery_days",
        "description": "Estimated delivery time in days for one product to an Indian pincode.",
        "parameters": {"type": "object", "properties": {
            "product_id": {"type": "string", "description": "An id returned by search_products"},
            "pincode": {"type": "string", "description": "6-digit Indian pincode"}},
            "required": ["product_id", "pincode"]}}},
]
```

Treat these descriptions as part of your prompt. "An id returned by search_products" tells the model the order to use the tools in, without you writing that order into the code.

## Part 3: the loop

```python
SYSTEM = ("You are a shopping assistant for an Indian online store. Use the tools to check "
          "prices and delivery times; never guess them. If nothing fits the request, "
          "say so and suggest the closest option.")

def run_tool(name, raw_args):
    if name not in TOOL_FUNCTIONS:
        return f"Error: there is no tool called {name}."
    try:
        args = json.loads(raw_args)
        return TOOL_FUNCTIONS[name](**args)
    except Exception as e:  # bad JSON, a wrong argument name, a bug in the tool
        return f"Error running {name}: {e}"

def run_agent(goal, call_model, max_steps=8):
    messages = [{"role": "system", "content": SYSTEM},
                {"role": "user", "content": goal}]
    log = {"goal": goal, "tool_calls": [], "reply": None}
    for step in range(1, max_steps + 1):
        reply = call_model(messages, TOOLS)
        messages.append(reply)
        if not reply.get("tool_calls"):  # no tool requested: this is the final answer
            log["reply"] = reply["content"]
            return log
        for call in reply["tool_calls"]:  # run every tool the model asked for
            name, raw_args = call["function"]["name"], call["function"]["arguments"]
            result = run_tool(name, raw_args)
            print(f"[step {step}] {name}({raw_args}) -> {result}")
            log["tool_calls"].append({"name": name, "args": raw_args, "result": result})
            messages.append({"role": "tool", "tool_call_id": call["id"], "content": result})
    found = [c["result"] for c in log["tool_calls"]]
    log["reply"] = f"Stopped after {max_steps} steps without finishing. Found so far: {found}"
    return log
```

Read `run_agent` slowly, because it's the whole agent. Each time round, it sends the full message list to the model. If the reply asks for no tools, that reply is the final answer and the loop ends. Otherwise the code runs every tool the model asked for and adds each result to the history, tagged with the `tool_call_id` of the call that asked for it. The model can request several calls in one reply, and the ID is how it knows which result belongs to which call.

`run_tool` is the safety net. An unknown tool name, JSON the model mangled, a misspelt argument, a bug in your own function: each one comes back as a short error string the model can read, instead of a crash. The `for` loop is the step limit. If the agent hasn't finished in eight rounds, the code stops it and reports what it found, so a confused run costs eight model calls and not eight hundred.

Notice that `call_model` is passed in, not written into the loop. The loop doesn't care who makes the decisions, and that's what lets you test it in the next part.

## Part 4: test it without a model

```python
def fake_model(messages, tools):
    """Stands in for the LLM by playing back a fixed script, one reply per call."""
    script = [
        [("search_products", {"query": "laptop stand", "max_price": 2000})],
        [("delivery_days", {"product_id": "P1", "pincode": "560001"}),
         ("delivery_days", {"product_id": "P3", "pincode": "560001"})],
        "The Aluminium laptop stand (₹1,499) reaches 560001 in 2 days.",
    ]
    turn = sum(1 for m in messages if m["role"] == "assistant")
    if isinstance(script[turn], str):
        return {"role": "assistant", "content": script[turn]}
    return {"role": "assistant", "content": None, "tool_calls": [
        {"id": f"call_{turn}_{i}", "type": "function",
         "function": {"name": name, "arguments": json.dumps(args)}}
        for i, (name, args) in enumerate(script[turn])]}

log = run_agent("Find a laptop stand under 2000 rupees that reaches 560001 within 3 days.", fake_model)
print(log["reply"])
```

Run `python3 agent.py` and you should see:

```
[step 1] search_products({"query": "laptop stand", "max_price": 2000}) -> [{"id": "P1", "name": "Aluminium laptop stand", "price": 1499}, {"id": "P3", "name": "Foldable laptop stand", "price": 899}]
[step 2] delivery_days({"product_id": "P1", "pincode": "560001"}) -> {"product_id": "P1", "pincode": "560001", "days": 2}
[step 2] delivery_days({"product_id": "P3", "pincode": "560001"}) -> {"product_id": "P3", "pincode": "560001", "days": 5}
The Aluminium laptop stand (₹1,499) reaches 560001 in 2 days.
```

The fake model doesn't think. It plays back a script, and that's the point: it proves the tools, the history and the loop work, with no API key and no cost. When a real model does something odd later, you'll know the problem isn't in your plumbing. Try breaking the script on purpose, for example by changing the pincode to `"5600"`, and watch the error come back as a tool result instead of a crash.

## Part 5: connect a real model

Install the `openai` package and set your key:

```
pip install openai
export OPENAI_API_KEY="your-key"
```

Then add this to the end of the file:

```python
from openai import OpenAI

client = OpenAI()  # reads OPENAI_API_KEY from the environment
MODEL = "your-model-name"  # any model that supports tool calling

def openai_model(messages, tools):
    response = client.chat.completions.create(model=MODEL, messages=messages, tools=tools)
    msg = response.choices[0].message
    reply = {"role": "assistant", "content": msg.content}
    if msg.tool_calls:
        reply["tool_calls"] = [
            {"id": c.id, "type": "function",
             "function": {"name": c.function.name, "arguments": c.function.arguments}}
            for c in msg.tool_calls]
    return reply

log = run_agent("Find a laptop stand under 2000 rupees that reaches 560001 within 3 days.", openai_model)
print(log["reply"])
```

This uses the chat completions format because many providers, and local model runners, offer an endpoint that accepts it. For those, pass `base_url` and `api_key` to `OpenAI(...)` as their docs describe. If your provider has its own SDK instead, only `openai_model` changes: its job is to turn the provider's reply into the plain dictionary the loop expects. If your model accepts a temperature setting, keep it low for decisions like these (lesson 3). It's left out here because some models reject it.

A real run usually searches first, then checks delivery for both stands in one reply, then answers along these lines: the aluminium stand at ₹1,499 arrives in 2 days, while the ₹899 foldable one takes 5 and misses your limit. Your model may word it differently or take an extra step, which is normal. You never wrote the order of those steps, and the model still found the trade-off you cared about. That's the agentic part. Once the real run works, you can delete the fake run from Part 4.

## Bring back your lesson 1 list

In lesson 1 you wrote down the steps of a weekly task and marked each one *always the same* or *depends on what I find*. Get it out now, because it maps straight onto this code.

The "depends on what I find" steps are where the model's choices go, and the actions inside them become tools. The "always the same" steps usually don't need a model at all. Put them in plain Python before or after `run_agent`, where they're cheaper and never surprise you.

Take filing expenses. Downloading the month's card statement is always the same, so that's code. Matching each charge to a receipt depends on what you find: some receipts are in email, some are photos on your phone, some are missing and need chasing. That part could be an agent with tools like `search_email(query)` and `list_photos(date)`. If your list came out almost all "always the same", that's a useful answer too. Build it as a workflow with a single model call where one is needed, and skip the loop.

## Make it better

These four upgrades turn the toy into something closer to what you'd run for real:

1. Save every run. `run_agent` already returns a log of each tool call and the reply, so append it to a file with `open("runs.jsonl", "a").write(json.dumps(log) + "\n")`. You'll need these logs to evaluate the agent in lesson 10.
2. Catch repeated calls. If the model makes the same call with the same arguments twice in a row, it's stuck. Stop it, as the lesson 2 loop does, instead of letting it use up the step limit.
3. Add a spending cap. Each API response reports the tokens it used in `response.usage`. Add them up across the run and stop when the total passes a budget you set.
4. Handle awkward requests. Try a goal with no pincode, one where nothing fits the budget, and one that asks for something neither tool can do, such as tracking an old order. A good run asks for the missing detail, says plainly when nothing fits, and admits what it can't do instead of inventing an answer.

Both tools only read data, and that's on purpose. An agent that can only look things up can't do much damage while you're learning. Tools that change things, like placing an order, need guardrails first, which is what lesson 11 is about.

=== quick check
Q: The model's reply has text in it and no tool calls. What does run_agent do?
- Asks the model to confirm it has really finished
* Returns that reply as the agent's final answer
- Runs search_products again to double-check it
> No tool calls means the model has chosen to answer, so the loop records the reply and stops.

Q: The model asks for delivery_days twice in one reply. Why does each result carry a tool_call_id?
* So the model knows which result answers which call
- So the provider can bill each tool call separately
- So run_tool can tell which Python function to run
> Several calls can arrive in one reply. The ID links each result back to the request that asked for it.

Q: The model calls delivery_days with "pin_code" instead of "pincode". What happens?
- Python raises a TypeError and the program stops
- run_tool skips the call and moves on to the next
* The error goes back as a tool result for the model
> run_tool catches the exception and returns it as text, so the model can see its mistake and call again correctly.
