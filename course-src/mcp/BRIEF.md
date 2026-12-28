# Brief: write lessons for the free "Model Context Protocol (MCP): Build and Connect AI Tools" course

Repo: /Users/prakharjaiswal/varsity-free-courses (a WordPress plugin). This course lives in `course-src/mcp/`.
Publisher: Varsity by InterviewBit (Indian ed-tech). Readers: developers, CS students and engineers, many in
India, who have heard "MCP" everywhere and want to understand it and build with it. They know basic Python and
what an API is. They may have used ChatGPT or Claude but not built an AI app.

## Your job
Write the lesson files you are assigned into `course-src/mcp/lessons/`, using the file names, front matter and
scope below. You create the files.

**First read `course-src/lessons/04-tool-calling.md` (owner-approved voice and depth for a technical lesson),
`course-src/lessons/08-frameworks-mcp.md` (what the Agentic AI course already says about MCP; this course goes
much deeper and must not contradict it) and `course-src/pe/lessons/07-structured-output.md`.** Match their
voice, structure and quick-check format.

## Voice
- Plain, direct English. Short sentences mixed with medium ones. Contractions are fine.
- Concrete before abstract: show the JSON message, the config file or the code, then explain it.
- Explain the *why* behind every design rule.
- Prose first. A table or numbered list only where it really helps. No bullet walls. No heading with only one
  or two sentences under it. Bold only a term being defined, once.
- Honest about limits, rough edges and trade-offs (MCP is young; specs change; not every integration needs it).
- End the body with a short "Try this" exercise.
- 1,000-1,500 words of body per lesson (excluding the quick check). Code blocks count.

## Banned (these make text read as AI-written; the owner checks for them)
- Words: delve, landscape, tapestry, seamless, robust, leverage, crucial, pivotal, harness, elevate, embark,
  realm, unlock, game-changer, journey, testament, showcase, foster, meticulous, intricate, multifaceted,
  holistic, ever-evolving, genuinely, truly, quietly, "in today's world", "it's important to note", "it's worth
  noting", "in conclusion", "in summary", furthermore, moreover, additionally, notably.
- Em dashes. Use a comma, colon, full stop or brackets.
- "Not just X, but Y", "It's not X, it's Y", "X rather than Y" more than once per lesson, "Not a X. A Y."
- Reveals and faux insight: "Here's the thing", "The truth is", "The key insight:", colon reveals.
- Hedge-only disclaimers; habitual triplets; rhetorical questions answered at once; summary paragraphs that
  repeat the section; a one-line "deep" closing sentence; signpost lines that only bridge to the next section;
  things acting like people ("the protocol remembers", "the schema carries the meaning").
- Invented statistics, adoption numbers, server counts, quotes or named real people.
- The USB-C analogy may appear once in lesson 1 only, attributed as the comparison MCP's own docs use.

## Accuracy (December 2026). Use only these facts for history and spec details
- Anthropic introduced MCP in November 2024 as an open standard. OpenAI, Google and Microsoft products have
  since added support, as have many developer tools. In December 2025 Anthropic donated MCP to the Agentic AI
  Foundation, a project of the Linux Foundation. The spec, SDKs and docs live at modelcontextprotocol.io.
- Messages are JSON-RPC 2.0: requests (with an id), responses, and notifications (no id). Methods include
  `tools/list`, `tools/call`, `resources/list`, `resources/read`, `resources/templates/list`, `prompts/list`,
  `prompts/get`.
- **The protocol changed in 2026; teach the current version.** Spec revisions are dated: 2024-11-05,
  2025-03-26, 2025-06-18, 2025-11-25 and 2026-07-28 (the latest, per the installed SDK). Up to 2025-11-25 a
  connection began with an `initialize` request (protocol version and capabilities exchanged) then the
  `notifications/initialized` notification, creating a stateful session. The 2026-07-28 revision is
  stateless: each request carries the protocol version in its `_meta` (key
  `io.modelcontextprotocol/protocolVersion`), and servers must implement `server/discover`, which advertises
  supported versions and capabilities (clients may call it). Lesson 3 explains the current model and says in a
  short paragraph that older servers and many tutorials use the initialize handshake, which SDKs still support.
  **Before writing about any of this, read the docstrings in the installed SDK** (`mcp_types/_types.py`,
  `mcp_types/version.py` under the venv's site-packages) and describe only what they confirm; keep wire-format
  examples minimal and correct for 2026-07-28, or label an example clearly as the older handshake.
- Roles: a **host** is the AI application (e.g. Claude Desktop, an IDE, ChatGPT); it creates one **client**
  per server connection; a **server** exposes capabilities.
- Server features: **tools** (model-controlled: the model decides to call them), **resources** (application-
  controlled: data the app chooses to attach, identified by URIs, with URI templates), **prompts** (user-
  controlled: templates the user picks, often shown as slash commands). Client features: **sampling** (server
  asks the host's model for a completion), **roots** (which folders/locations a server may work in),
  **elicitation** (server asks the user for input through the host). Mention client features briefly.
- Tool definitions have name, description, `inputSchema` (JSON Schema), optionally `outputSchema` and
  annotations such as `readOnlyHint`, `destructiveHint`, `idempotentHint`, `openWorldHint`. Annotations are
  hints, and a host must not trust them from a server it doesn't trust. Tool errors are returned as a result
  with `isError: true` so the model can see them; protocol errors are JSON-RPC errors.
- Transports: **stdio** (host launches the server as a local subprocess; messages on stdin/stdout, so a stdio
  server must never print anything else to stdout; log to stderr) and **Streamable HTTP** (remote servers; it
  replaced the older HTTP+SSE transport in 2025). The spec is versioned by date; tell readers to check the
  current version at modelcontextprotocol.io rather than naming one.
- Authorization for HTTP servers is based on OAuth 2.1. The spec's security guidance forbids "token
  passthrough" (a server accepting a token not issued for it and forwarding it to another API). stdio servers
  usually take credentials from environment variables instead.
- MCP Inspector: an official tool for testing servers, run with `npx @modelcontextprotocol/inspector`; with
  the Python SDK, `mcp dev server.py` starts it against your server.
- Google announced the Agent2Agent (A2A) protocol in April 2025 for agents talking to other agents; MCP
  connects a model or agent to tools and data. They can be used together.
- Security risks to cover (lesson 11): prompt injection through tool results and resources, **tool poisoning**
  (malicious instructions hidden in a tool's description), a server changing its tool definitions after you
  approved it, over-broad permissions and the confused-deputy problem, leaking secrets, installing unknown
  servers (they run code on your machine). Defences: trusted sources, pinned versions, least privilege, human
  approval for actions, reviewing tool descriptions, sandboxing, validating inputs in the server.
- Host apps change fast. Name Claude Desktop, Claude Code, VS Code and Cursor as examples of hosts, but show
  config in the generic `mcpServers` JSON shape and tell readers to check their app's docs for the file location.

## Code: it must run
- Python 3.10+, the official MCP Python SDK **version 2** (installed: 2.4.1, at
  /private/tmp/claude-501/s/506047143176/scratchpad/mcpenv; use `.../mcpenv/bin/python`, don't reinstall or
  create another venv). In v2 the high-level server class is `MCPServer` (`from mcp.server.mcpserver import
  MCPServer`); in v1 it was `FastMCP`, which most online tutorials still show. Lesson 7 should mention that in
  one sentence so readers aren't confused. Decorators `@server.tool()`, `@server.resource(...)`,
  `@server.prompt()` and `server.run()` / `server.run(transport="streamable-http")` exist in v2, but **verify
  every name, argument and import against the installed source** (`mcp/server/mcpserver/server.py`,
  `mcp/client/`), including how a client connects over stdio in v2. Actually run your server and client code
  with that Python. If anything in this brief is wrong for the SDK, follow the SDK and say so in your report.
- `mcp dev server.py` (from `mcp[cli]`) starts the Inspector; it needs Node's npx, which may not be available
  here, so you don't have to run it.
- Use only the standard library besides `mcp` (sqlite3, json). Keep blocks under ~40 lines; split longer code.
- The LLM side stays generic: a `call_model(messages, tools)` helper the reader fills in, as in the Agentic AI
  course. Don't tie the course to one vendor's SDK.

## The running case (lessons 4-11)
**Pustak Bazaar** (fictional), an online bookstore in Kolkata. About 60 people, ships books across India,
around 1,200 orders a day. Data lives in a database with `books` (isbn, title, author, price_inr, stock) and
`orders` (order_id like "PB-48213", customer_email, status, isbn, placed_on). Return policy: returns within
10 days of delivery for unread books; damaged books replaced free. The reader is a backend developer asked to
let the support team's AI assistant and the engineers' AI coding tools look things up, without writing a
separate integration for each AI app. Over the lessons they design and build the `pustak-bazaar` MCP server:
tools `search_books(query)`, `get_order_status(order_id)` and later `create_return_request(order_id, reason)`
(a write action that needs approval); resource `policy://returns` and a template `books://{isbn}`; prompt
`draft_customer_reply(order_id)`. Lessons 7-9 use a small SQLite database the code creates with a few rows.
Named people: Sourav Ghosh, head of support (team of 8); Ananya Bose, engineering lead. Keep details consistent.

## Lessons (file, front matter, scope)
Front matter format (exactly these keys):
```
---
title: ...
slug: ...
summary: one or two sentences
seo_title: under 60 characters, contains the keyword
seo_desc: 140-155 characters
keyword: ...
---
```
Module 1, Understanding MCP
1. `01-what-is-mcp.md`, slug `what-is-mcp`, keyword "what is mcp". The integration problem (every AI app x
   every tool = custom glue, the N x M problem) and how a shared protocol turns it into N + M; what an MCP
   server and client are in one paragraph each; a concrete before/after; who created it and who supports it
   (facts above only); what MCP is not (not a model, not an agent framework, doesn't make a model smarter);
   what the course builds. No running case yet.
2. `02-mcp-vs-api.md`, slug `mcp-vs-api`, keyword "mcp vs api". MCP vs a REST API (MCP servers often wrap
   APIs; MCP adds discovery at runtime, descriptions written for models, a standard way for any host to
   connect); MCP vs function calling (function calling is how a model asks for a tool inside one app; MCP is
   how tools are offered to any app); MCP vs A2A briefly; one comparison table; when a plain API call or a
   hard-coded tool is simpler and better.
3. `03-mcp-architecture.md`, slug `mcp-architecture`, keyword "mcp architecture". Host, client, server; one
   client per server; JSON-RPC message examples (`tools/list` and a `tools/call` request and response, valid
   for 2026-07-28, with the version in `_meta` as the SDK shows); `server/discover` and how capabilities are
   advertised; the older initialize handshake in one short paragraph; stdio vs Streamable HTTP; local vs
   remote servers.
Module 2, MCP building blocks
4. `04-mcp-tools.md`, slug `mcp-tools`, keyword "mcp tools". Introduce Pustak Bazaar. A tool definition in
   JSON; the call and result; writing names, descriptions and schemas a model uses correctly; returning errors
   with isError so the model can recover; annotations as hints; keeping tools few and focused; read vs write tools.
5. `05-mcp-resources-and-prompts.md`, slug `mcp-resources-and-prompts`, keyword "mcp resources". Resources:
   URIs, templates, read, why the app (not the model) picks them, examples `policy://returns`, `books://{isbn}`.
   Prompts: user-picked templates with arguments, `draft_customer_reply`. A table of who controls each of the
   three. Client features (sampling, roots, elicitation) in one short section.
6. `06-using-mcp-servers.md`, slug `how-to-use-mcp-servers`, keyword "mcp server list". Connecting existing
   servers to a host with the `mcpServers` JSON config (command, args, env for stdio; url for remote); kinds of
   servers people use (filesystem, Git/GitHub, databases, browsers, docs, internal tools) without inventing
   specific package names beyond the official reference servers at github.com/modelcontextprotocol/servers;
   how to judge a server before installing (source, maintainer, permissions, what it can reach); how many
   tools to enable (too many confuses the model and costs context).
Module 3, Building with MCP
7. `07-build-an-mcp-server.md`, slug `build-mcp-server-python`, keyword "mcp server". Build the pustak-bazaar
   server with `MCPServer` (SDK v2) step by step: setup, SQLite seed data, `search_books`, `get_order_status` (with a
   not-found error), the `policy://returns` resource, `books://{isbn}` template, `draft_customer_reply` prompt,
   run over stdio, connect it to a host with config. Type hints and docstrings become the schema and
   description: show what the model sees.
8. `08-mcp-inspector-and-debugging.md`, slug `mcp-inspector`, keyword "mcp inspector". Run the Inspector
   against the server, list and call tools, read resources, get prompts; common failures and fixes (printing to
   stdout breaks stdio, wrong path or Python in config, missing env var, exceptions, schema mismatch, the host
   caching an old tool list); logging to stderr; testing tools as plain Python functions too.
9. `09-build-an-mcp-client.md`, slug `build-mcp-client`, keyword "mcp client". Write a client that starts
   the server over stdio, initializes, lists tools, converts them to the model's tool format and runs a short
   tool-calling loop with `call_model`; handle isError results; what a host does beyond this (approval UI,
   many servers, auth).
Module 4, MCP in production
10. `10-remote-mcp-servers.md`, slug `remote-mcp-server`, keyword "remote mcp server". Run the server over
    Streamable HTTP; local vs remote trade-offs; authentication with OAuth 2.1 at a high level (who issues the
    token, scopes, per-user access, no token passthrough); adding `create_return_request` with approval; rate
    limits, logging, timeouts; deploying behind HTTPS. Code only for switching transport, no full OAuth code.
11. `11-mcp-security.md`, slug `mcp-security`, keyword "mcp security". The risks and defences from the
    Accuracy list, each with a concrete Pustak Bazaar example (a poisoned tool description, a book review in the
    database that tells the model to issue refunds); a short checklist before connecting or shipping a server;
    then a final short section "Where to go next" with project ideas (no paid programme promotion).

## Quick check (end of each file)
Exactly this format, 3 questions:
```
=== quick check
Q: question text
- wrong option
* right option
- wrong option
> one or two sentences on why the right one is right
```
- Exactly 3 options, one right (`*`), wrong ones plausible to someone who skimmed.
- Options about the same length (right one at most 1.3x the average of the wrong ones, and the longest in at
  most one of the three questions). Vary the right answer's position across the three questions.
- Test an idea from this lesson applied to a small new scenario. Blank line between questions.

## Check your work
Run `python3 course-src/mcp/qc_check.py <file>` on each file and fix everything it reports until it prints OK.
Run every code block that is meant to run. Don't run build.py, don't touch other files, don't commit. Then
re-read each lesson once as a sceptical editor: cut filler, check every JSON example is valid and matches the
spec facts above, check cross-references.

## Report back (short)
Per lesson: word count, checker output, which code you ran and the result, any fact or API you were unsure
about and what you did.
