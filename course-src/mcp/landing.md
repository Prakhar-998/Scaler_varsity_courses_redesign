## What is MCP?

The Model Context Protocol (MCP) is an open standard for connecting AI applications to tools and data. You write one MCP server for a system, such as a ticketing tool or a database, and AI apps that support MCP can use it. Without a shared protocol, each app needs its own integration for each system.

The protocol covers the messages an app and a server send each other. You still have to design good tools and decide what the model is allowed to do, and you practise both by building a server and a client in Python for Pustak Bazaar, a fictional online bookstore in Kolkata.

## Who this course is for

- **Students and freshers** who keep hearing about MCP and want to understand it by building with it.
- **Software developers** who want AI apps and coding tools to reach their APIs and databases.
- **Engineers and tech leads** who have to decide which MCP servers to trust and how to run one safely for a team.

You need basic Python and an idea of what an API is. No AI experience is needed.

## Frequently asked questions

### Is this MCP course free with a certificate?

Yes. Every lesson and the certificate are free. You fill in one short form to unlock the full lessons, and there is no payment and no password.

### How do I get the MCP certificate?

Pass the final assessment: 20 questions drawn from a bank of 40, with a 30-minute limit and a 70% pass mark. The certificate arrives by email with a verification link you can add to LinkedIn.

### What is an MCP server?

An MCP server is a program that offers capabilities from one system to AI apps. It can offer tools the model may call, resources the app can attach and prompts the user can pick. A ticketing server, for example, might offer a tool that looks up one ticket.

### Is MCP only for Claude?

No. Anthropic introduced MCP in November 2024 as an open standard, and products from OpenAI, Google and Microsoft have since added support, as have many developer tools. In December 2025 Anthropic donated it to the Agentic AI Foundation, a project of the Linux Foundation.

### Do I need to know Python to learn MCP?

You need basic Python to get the most from this course, because you build a server and a client with it. The early lessons on what MCP is and how it works are readable without writing code.

### Does the course use the latest MCP version?

Yes. It uses version 2 of the official Python SDK and the 2026-07-28 revision of the protocol, the latest when the course was written. It also explains the older `initialize` handshake, which many existing servers and tutorials still use.
