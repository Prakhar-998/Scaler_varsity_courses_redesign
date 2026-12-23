---
title: Build Your First AI Agent in Python
slug: build-ai-agent-python
summary: Build a working tool-using agent in about 60 lines of plain Python: define tools, run the loop, handle errors and add a step limit. No framework needed.
seo_title: Build an AI Agent in Python from Scratch (Step by Step)
seo_desc: Build a tool-using AI agent in plain Python, step by step: tool schemas, the agent loop, error handling and stopping rules, with full example code.
keyword: build ai agent python
---
## What you'll build

A small shopping assistant that can search a product catalogue and check delivery times. Given "Find me a laptop stand under ₹2,000 that can reach pincode 560001 by Friday", it decides which tools to call, in what order, and writes an answer.

You will write every part yourself, so you understand what frameworks do for you later. The example uses the `openai` Python package because its chat API format is widely supported; most other providers offer the same pattern with small naming differences.

## Setup

```
pip install openai
export OPENAI_API_KEY="your-key"
```

You need an API key from a provider and a model that supports tool calling. Put the model name in `MODEL` below.

## Step 1: the tools

Tools are ordinary Python functions. Here they use fake data so you can run the example safely.

```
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
    return json.dumps(hits) if hits else "No products found. Try a broader query."

def delivery_days(product_id: str, pincode: str) -> str:
    product = next((p for p in CATALOGUE if p["id"] == product_id), None)
    if product is None:
        return "Error: unknown product_id."
    if not (pincode.isdigit() and len(pincode) == 6):
        return "Error: pincode must be 6 digits."
    days = 2 if product["warehouse"] == "BLR" and pincode.startswith("56") else 5
    return json.dumps({"product_id": product_id, "days": days})

TOOL_FUNCTIONS = {"search_products": search_products, "delivery_days": delivery_days}
```

Notice that both tools **return error messages as text** instead of raising exceptions. The agent will read them and recover.

## Step 2: describe the tools to the model

```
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
            "product_id": {"type": "string"},
            "pincode": {"type": "string", "description": "6-digit Indian pincode"}},
            "required": ["product_id", "pincode"]}}},
]
```

## Step 3: the loop

```
from openai import OpenAI

client = OpenAI()
MODEL = "your-model-name"  # any model with tool calling

SYSTEM = ("You are a shopping assistant. Always use the tools to check prices and "
          "delivery; never guess. If nothing fits, say so and suggest the closest option.")

def run_tool(name, raw_args):
    try:
        args = json.loads(raw_args)
        return TOOL_FUNCTIONS[name](**args)
    except KeyError:
        return f"Error: no tool named {name}."
    except Exception as e:          # bad arguments, tool bugs
        return f"Error running {name}: {e}"

def run_agent(goal, max_steps=8):
    messages = [{"role": "system", "content": SYSTEM},
                {"role": "user", "content": goal}]
    for step in range(max_steps):
        response = client.chat.completions.create(
            model=MODEL, messages=messages, tools=TOOLS, temperature=0)
        msg = response.choices[0].message
        messages.append(msg.model_dump(exclude_none=True))

        if not msg.tool_calls:              # no tool requested: final answer
            return msg.content

        for call in msg.tool_calls:         # run every requested tool
            result = run_tool(call.function.name, call.function.arguments)
            print(f"[step {step + 1}] {call.function.name}({call.function.arguments}) -> {result}")
            messages.append({"role": "tool", "tool_call_id": call.id, "content": result})

    return "Stopped after the step limit. Here is what I found so far: " + str(messages[-1]["content"])

print(run_agent("Find a laptop stand under 2000 rupees that reaches 560001 within 3 days."))
```

## What happens when you run it

A typical run looks like this:

```
[step 1] search_products({"query": "laptop stand", "max_price": 2000}) -> [P1, P3 ...]
[step 2] delivery_days({"product_id": "P1", "pincode": "560001"}) -> {"days": 2}
[step 2] delivery_days({"product_id": "P3", "pincode": "560001"}) -> {"days": 5}
The Aluminium laptop stand (₹1,499) reaches 560001 in about 2 days. The cheaper foldable
stand (₹899) takes about 5 days, so it misses your 3-day limit.
```

The model chose to search first, then checked delivery for both results, in parallel in step 2, then compared them. You never wrote that sequence.

## How each part maps to the lessons so far

| Code | Concept |
|---|---|
| `SYSTEM` | Instructions and rules (lesson 3) |
| `TOOLS` + functions | Tool calling (lesson 4) |
| `messages` list | Short-term memory (lesson 5) |
| `for step in range(max_steps)` | The loop and its step limit (lesson 2) |
| Error strings from tools | Errors as observations (lesson 2) |

## Make it better

Try these small upgrades:

1. **Log every run** (goal, each tool call, result, final answer) to a file. You'll need this for evaluation (lesson 10).
2. **Add a cost guard**: read `response.usage` and stop if total tokens pass a budget.
3. **Add a write tool** like `place_order`, and require the user to type "yes" before your code runs it (lesson 11).
4. **Detect loops**: stop if the same tool is called with the same arguments twice in a row.

## Key takeaways

- A working agent is a loop around an LLM call, plus tools and a message list.
- Tools are plain functions; their schemas tell the model how to use them.
- Run every requested tool, send results back with the matching call ID, repeat.
- Return errors as text, cap the steps, and log everything.
- Writing one by hand makes frameworks much easier to understand.

=== quick check
Q: How does the loop know the agent has finished?
- After exactly three steps
* The model replies without requesting any tool calls
- When a tool returns an error
> No tool calls in the reply means the model is giving its final answer.

Q: Why does each tool result include the tool_call_id?
* So the model can match each result to the call that requested it
- To encrypt the result
- It is only used for billing
> When the model makes several calls at once, IDs link each result to its request.

Q: What does run_tool do when the model passes bad arguments?
- Crashes the program
* Returns an error message as the tool result, so the agent can correct itself
- Silently skips the tool
> Returning errors as text keeps the loop running and lets the model recover.
