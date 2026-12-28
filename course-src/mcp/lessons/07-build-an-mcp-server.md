---
title: Build an MCP Server in Python, Step by Step
slug: build-mcp-server-python
summary: Build the pustak-bazaar MCP server with version 2 of the Python SDK: two tools, two resources and a prompt over SQLite, then connect it to a host app.
seo_title: Build an MCP Server in Python: Step by Step
seo_desc: Build an MCP server in Python with SDK v2: add tools, resources and a prompt over SQLite, return useful errors and connect it to a host app over stdio.
keyword: mcp server
---
## Set up the project

You'll write the whole `pustak-bazaar` server in one file, `server.py`. You need Python 3.10 or newer. Make a folder, create a virtual environment and install the official SDK:

```bash
mkdir pustak-bazaar && cd pustak-bazaar
python3 -m venv .venv
source .venv/bin/activate   # Windows: .venv\Scripts\activate
pip install "mcp[cli]>=2,<3"
```

This course uses version 2 of the SDK, where the server class is `MCPServer`. Many online tutorials show `FastMCP`, its name in version 1, so their imports won't work here.

## The data

Real data would live in the company's database. Here the server creates a small SQLite file with three books and two orders, so you can run everything on your laptop. Start `server.py` with this, and add each later block below it.

```python
import os
import sqlite3
from contextlib import closing
from pathlib import Path
from typing import Annotated

from mcp.server.mcpserver import MCPServer
from mcp.server.mcpserver.exceptions import ResourceNotFoundError, ToolError
from mcp_types import ToolAnnotations
from pydantic import Field

DB = os.environ.get("PUSTAK_DB", str(Path(__file__).with_name("pustak.db")))

server = MCPServer("pustak-bazaar")

BOOKS = [
    ("9780000000019", "Monsoon in Shyambazar", "R. Mitra", 350, 12),
    ("9780000000026", "The Last Tram to Esplanade", "P. Sen", 299, 0),
    ("9780000000033", "Python for Busy People", "A. Iyer", 499, 40),
]
ORDERS = [
    ("PB-48213", "meera@example.com", "shipped", "9780000000019", "2026-12-20"),
    ("PB-48214", "arjun@example.com", "delivered", "9780000000033", "2026-12-12"),
]
```

The file path comes from the `PUSTAK_DB` environment variable, with a default next to `server.py`. A host may start your server from any folder, so a bare `"pustak.db"` could point somewhere unexpected. Next come the two functions that touch the database:

```python
def init_db():
    with closing(sqlite3.connect(DB)) as db, db:
        db.execute("CREATE TABLE IF NOT EXISTS books (isbn TEXT PRIMARY KEY,"
                   " title TEXT, author TEXT, price_inr INTEGER, stock INTEGER)")
        db.execute("CREATE TABLE IF NOT EXISTS orders (order_id TEXT PRIMARY KEY,"
                   " customer_email TEXT, status TEXT, isbn TEXT, placed_on TEXT)")
        db.executemany("INSERT OR IGNORE INTO books VALUES (?, ?, ?, ?, ?)", BOOKS)
        db.executemany("INSERT OR IGNORE INTO orders VALUES (?, ?, ?, ?, ?)", ORDERS)


def run_sql(sql, params=()):
    with closing(sqlite3.connect(DB)) as db:
        db.row_factory = sqlite3.Row
        return [dict(row) for row in db.execute(sql, params)]


init_db()
```

`init_db()` runs when the file is loaded, outside any `if __name__` block, so the tables exist even when another program imports the server. `run_sql` takes values as parameters, which stops text from a model being run as SQL.

## Add the tools

A function becomes a tool when you decorate it with `@server.tool()`.

```python
READ_ONLY = ToolAnnotations(read_only_hint=True, open_world_hint=False)


@server.tool(annotations=READ_ONLY)
def search_books(query: str) -> list[dict]:
    """Search the catalogue by title or author. Returns ISBN, title, author,
    price in rupees and stock. For an existing order, use get_order_status."""
    like = f"%{query.strip()}%"
    return run_sql("SELECT * FROM books WHERE title LIKE ? OR author LIKE ?"
                   " LIMIT 5", (like, like))
```

```python
@server.tool(annotations=READ_ONLY)
def get_order_status(
    order_id: Annotated[str, Field(
        description="Order ID such as PB-48213. Ask for it if you don't have it.")],
) -> str:
    """Get the current status of one order. Use this before answering any question about an existing order."""
    rows = run_sql("SELECT status FROM orders WHERE order_id = ?",
                   (order_id.strip().upper(),))
    if not rows:
        raise ToolError(f"No order {order_id}. IDs look like PB-48213. "
                        "Ask the customer to check the confirmation email.")
    return rows[0]["status"]
```

The SDK builds the tool definition from your code. The function name becomes the tool name, the docstring becomes the description and the type hints become the input schema. `Annotated` with `Field` adds a description to one argument. Here is what a client receives for `search_books`, without the `outputSchema`:

```json
{
  "name": "search_books",
  "description": "Search the catalogue by title or author. Returns ISBN, title, author,\nprice in rupees and stock. For an existing order, use get_order_status.",
  "inputSchema": {
    "type": "object",
    "properties": {"query": {"type": "string"}},
    "required": ["query"]
  },
  "annotations": {"readOnlyHint": true, "openWorldHint": false}
}
```

This is all a model knows about the function. If it picks the wrong tool or sends odd arguments, improve the docstring first.

`get_order_status` raises `ToolError` for a missing order. The client gets a result with `isError: true` and your message, so the model can ask for the right number. Other exceptions also come back as errors, but with the message hidden. On success the tool returns only the status, which keeps customer emails out of the model's context.

## Add the resources and the prompt

```python
RETURN_WINDOW = "10 days of delivery"
RETURN_POLICY = (f"Unread books: return within {RETURN_WINDOW}. "
                 "Damaged books: replaced free.")


@server.resource("policy://returns")
def returns_policy() -> str:
    """The current return policy."""
    return RETURN_POLICY


@server.resource("books://{isbn}", mime_type="application/json")
def book(isbn: str) -> dict:
    """Catalogue record for one book: title, author, price in rupees, stock."""
    rows = run_sql("SELECT * FROM books WHERE isbn = ?", (isbn,))
    if not rows:
        raise ResourceNotFoundError(f"No book with ISBN {isbn}")
    return rows[0]


@server.prompt()
def draft_customer_reply(order_id: str) -> str:
    """Draft a reply to a customer about their order."""
    return (
        f"Draft a short, polite reply to the customer about order {order_id}. "
        "Look up its status first. We accept returns of unread books within "
        f"{RETURN_WINDOW} and replace damaged books free. "
        "Don't promise anything else."
    )


if __name__ == "__main__":
    server.run()
```

The `{isbn}` in the URI makes `books://{isbn}` a template, and the function's argument must have the same name. A missing book raises `ResourceNotFoundError`, which reaches the client as a protocol error.

The prompt returns a string, which the SDK sends as one user message. The policy and the prompt share `RETURN_WINDOW`, so changing the number of days once updates both.

`server.run()` with no arguments uses stdio.

## Run it and connect a host

Run `python server.py`. Nothing appears, because a stdio server waits for a client to write to its standard input. Press Ctrl+C. To call the tools by hand, use the Inspector in the next lesson.

Then add the server to a host such as Claude Desktop, Claude Code, VS Code or Cursor. The file's location and exact layout differ, so check your app's docs. The common shape is:

```json
{
  "mcpServers": {
    "pustak-bazaar": {
      "command": "/home/you/pustak-bazaar/.venv/bin/python",
      "args": ["/home/you/pustak-bazaar/server.py"]
    }
  }
}
```

Use full paths. `command` must be the Python inside your virtual environment, because that's the one with `mcp` installed. Restart or reload the host, then ask, "What's the status of order PB-48213?" You should see it call `get_order_status`, possibly after asking your permission, and answer that the order has shipped.

## Try this

Add a row to `ORDERS` with the ID PB-48215 and a status of `packed`, restart the server and ask the host about it. Then change the `get_order_status` docstring to just "Gets data." and ask again. Note whether the model still picks the tool, and put the good description back.

=== quick check
Q: You add a tool in Python with the docstring "Helper". The model rarely calls it. What should you change first?
* The docstring, to say what the tool returns and when to use it
- The function's body, so that it runs faster when the model calls it
- The transport, from stdio to HTTP, so the model can see the tool
> The docstring becomes the tool's description, which is what the model reads when it chooses.

Q: A host's config uses "command": "python", and the server fails with "No module named 'mcp'". What's the fix?
- Add the line pip install mcp to the top of the server file
* Point command at the Python inside your virtual environment
- Rename server.py to mcp.py so the host can find the module
> The host ran a different Python from the one where you installed the SDK. A full path to the right one fixes it.

Q: A lookup tool should tell the model that a coupon code doesn't exist. Which line does that in SDK v2?
- print("No such coupon code"), so the model reads the output
- raise ValueError("No such coupon code"), with your message
* raise ToolError("No such coupon code. Ask for it again.")
> ToolError passes your message to the model. Other exceptions reach it only as a generic error.
