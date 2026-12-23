---
title: Agent Frameworks and the Model Context Protocol (MCP)
slug: ai-agent-frameworks-mcp
summary: What agent frameworks add on top of the loop you built, the main types of framework, how to choose one, and how the Model Context Protocol (MCP) lets agents plug into tools.
seo_title: AI Agent Frameworks and MCP (Model Context Protocol) Explained
seo_desc: Compare types of AI agent frameworks, learn when to use one, and understand the Model Context Protocol (MCP): clients, servers, tools and resources.
keyword: ai agent frameworks
---
## What a framework adds

In lesson 7 you wrote the loop yourself. Frameworks give you that loop ready-made, plus the parts that become painful as agents grow:

- **State and persistence**: saving where a long task is, so it can pause, resume or survive a crash.
- **Control flow**: branches, retries, parallel steps and human approval points.
- **Multi-agent coordination**: handing work between agents (lesson 9).
- **Integrations**: ready-made connectors for models, vector databases and tools.
- **Tracing**: a record of every step, for debugging and evaluation.

The trade-off is another layer to learn, and less visibility into what is sent to the model. Many teams start with a hand-written loop and move to a framework when they need these features.

## The main types of framework

The agent framework landscape changes quickly, so it's more useful to know the types than to memorise names.

| Type | Idea | Good for | Examples |
|---|---|---|---|
| Graph-based | You define steps as nodes and transitions as edges; the framework runs the graph and keeps state | Complex flows with branches, loops and approvals | LangGraph |
| Role-based teams | You define agents by role and goal, and the framework coordinates them | Quick multi-agent prototypes | CrewAI |
| Conversation-based | Agents collaborate by sending each other messages | Research on agent collaboration | AutoGen |
| Model-provider SDKs | Lightweight toolkits from model providers, close to their APIs | Production agents on one provider | OpenAI Agents SDK, Claude Agent SDK, Google ADK |

Check each project's current documentation before choosing: features, names and best practices move fast.

## How to choose

Ask these questions in order:

1. **Do I need a framework at all?** A single agent with a few tools often works best as plain code.
2. **How complex is the control flow?** Branches, retries and approvals point towards a graph-based framework.
3. **Which models will I use?** Provider SDKs are simplest on their own provider; general frameworks make switching easier.
4. **How will I debug it?** Prefer tools with good tracing, or add your own logging.
5. **Who maintains it?** Look at release activity, documentation and community size.

## The Model Context Protocol (MCP)

Every agent needs tools, and every tool used to be wired into every agent separately. The **Model Context Protocol (MCP)** is an open standard, introduced by Anthropic in November 2024, that gives agents and AI apps one common way to connect to tools and data. It is often compared to a USB-C port for AI: build a connector once, and any compatible app can use it.

MCP has three roles:

- **Host**: the AI application the user works in, such as a desktop assistant or an IDE.
- **Client**: the part of the host that talks to one MCP server.
- **Server**: a small program that exposes capabilities, for example "your company's ticketing system" or "the local file system".

A server can offer:

- **Tools**: actions the model can call, like `create_ticket` or `search_files`.
- **Resources**: data the app can read, like files or database records.
- **Prompts**: reusable prompt templates for common tasks.

Servers can run on your own machine (talking over standard input and output) or remotely over HTTP.

## Why MCP matters for agents

- **Reuse**: write a server for your internal API once, and use it from many agents and apps.
- **Separation**: the team that owns a system can own its MCP server, with its own access controls.
- **Ecosystem**: many ready-made servers already exist for common services, and MCP support is now built into many AI apps and frameworks.

## MCP and security

Connecting an agent to a server gives the model new powers, so treat servers like any other software you install:

- Use servers from sources you trust, and review what tools they expose.
- Give each server the **least access** it needs: read-only where possible, scoped API keys.
- Remember that text returned by a server goes into the model's context. A malicious or compromised server, or a document it fetches, can contain instructions meant to hijack the agent (lesson 11).
- Require approval for write actions, whatever protocol the tool uses.

## Key takeaways

- Frameworks add state, control flow, coordination, integrations and tracing to the basic loop.
- Know the types: graph-based, role-based, conversation-based and provider SDKs.
- Choose by control-flow complexity, model choice, debugging and maintenance, or use plain code.
- MCP is an open standard connecting AI apps to tools, resources and prompts via servers.
- Treat MCP servers as software with access: trust, least privilege and approvals.

=== quick check
Q: When is a hand-written loop often the best choice?
* A single agent with a few tools and simple control flow
- Any agent used in production
- Only when using open-weight models
> Frameworks pay off as control flow and coordination grow; simple agents are often clearer in plain code.

Q: In MCP, what does a server do?
- Hosts the language model
* Exposes tools, resources or prompts that AI apps can use
- Stores the user's chat history
> MCP servers expose capabilities; hosts and clients connect to them.

Q: Why should you review the MCP servers you connect to an agent?
- They slow down the model
* They give the agent new powers, and their output enters the model's context
- They replace the system prompt
> A server can act on your systems and feed text to the model, so trust and least privilege matter.
