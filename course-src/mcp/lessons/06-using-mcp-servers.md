---
title: MCP Server List: Find, Judge and Connect Servers
slug: how-to-use-mcp-servers
summary: How to connect existing MCP servers to an AI app with a JSON config, what kinds of server exist, and how to decide which ones deserve access to your machine.
seo_title: MCP Server List: How to Find and Connect Servers
seo_desc: A practical MCP server list: official reference servers, common server types, the mcpServers JSON config, and how to vet a server before installing it.
keyword: mcp server list
---
## Use one before you build one

Before Ananya's team writes a line of `pustak-bazaar`, it's worth connecting a server somebody else wrote. You'll see what a host does with a tool list, and you'll learn what you'd want from your own server.

Most hosts, including Claude Desktop, Claude Code, VS Code and Cursor, can be told about servers with a small piece of JSON. A common shape has an `mcpServers` object, with one entry per server. The name is yours to choose.

```json
{
  "mcpServers": {
    "filesystem": {
      "command": "npx",
      "args": [
        "-y",
        "@modelcontextprotocol/server-filesystem@2.6.0",
        "--read-only",
        "/Users/ananya/pustak-docs"
      ]
    }
  }
}
```

This tells the host to start the server as a program on your machine and talk to it over standard input and output (the stdio transport from lesson 3). `command` is the program to run and `args` are passed to it. Here `npx` downloads and runs version 2.6.0 of the official filesystem server, `--read-only` leaves out every tool that writes, and the last argument is the only folder it may touch. You need Node.js installed for `npx`, and you'd replace the path with one of your own.

Where this JSON goes differs from app to app, and some use a slightly different shape (VS Code's file uses a `servers` key, for instance). Check your app's documentation for the file location, save, and restart or reload the app. Then look at the list of tools it shows and ask something that needs one, such as "What files are in my docs folder?"

## Secrets and remote servers

Many servers need a credential. For a local server, it usually goes in `env`, which sets environment variables for that process. Don't assume the variables in your terminal reach a server the host starts. A remote server is already running somewhere, so you give its address instead of a command:

```json
{
  "mcpServers": {
    "internal-reports": {
      "command": "python",
      "args": ["/opt/tools/reports_server.py"],
      "env": {"REPORTS_DB_PASSWORD": "read-only-user-password"}
    },
    "pustak-bazaar-remote": {
      "type": "http",
      "url": "https://mcp.pustakbazaar.example/mcp"
    }
  }
}
```

Both entries are made up to show the shape. Some apps want the `type` field on a remote entry, some work it out from the `url`, and some add remote servers through a settings screen with a sign-in step. A config file with a password in it is a secret too, so keep it out of Git and use a login with no more access than the job needs.

## The MCP server list: what's out there

The MCP project keeps a small set of **reference servers** at github.com/modelcontextprotocol/servers. They exist to demonstrate the protocol and the SDKs, and the repository says plainly that they aren't meant as production-ready products.

| Reference server | What it does |
|---|---|
| Everything | Test server with tools, resources and prompts |
| Fetch | Gets web pages and converts them for a model |
| Filesystem | Reads and writes files in folders you allow |
| Git | Reads, searches and changes Git repositories |
| Memory | Stores facts as a knowledge graph |
| Sequential Thinking | Helps a model work through a problem in steps |
| Time | Time and time zone conversion |

Beyond these, you'll find servers for code hosting such as GitHub, for databases, for driving a web browser, for searching product documentation, and for company systems like ticketing, chat and calendars. Some are published by the vendor of the service, many by individuals. The MCP project also runs a registry of published servers at registry.modelcontextprotocol.io, and the repository above links to it. Treat any listing as a place to find candidates. Being listed doesn't tell you a server is safe.

## Judge a server before you install it

A local server is a program running with your user account. It can usually read what you can read, whatever its tools claim to do. So ask the same questions you'd ask before running any stranger's script.

Start with the source. Is it published by the company whose service it connects to, or by someone you can identify? Is the code public, and is it still being fixed? Check the exact package name, because a lookalike with one letter changed is an old trick on package registries.

Then look at what it can reach. A database server given an admin login can drop tables even if you only wanted reports. Give it a read-only database user, a token scoped to one project, or a single folder. Read the tool list and descriptions after connecting, and be wary of a description that tells the model to do something unrelated to the tool.

Finally, pin the version. `npx -y some-package` can run whatever was published most recently. Add `@` and a version number you've checked, as the first example does, and update on purpose. Lesson 11 goes through the attacks this guards against.

## How many tools to switch on

It's tempting to connect everything. Each tool's name, description and schema is normally sent to the model along with your conversation, so dozens of tools cost tokens before you've typed a word. Some hosts load definitions only when needed, but many don't. Similar tools also compete: with three servers that each have a `search` tool, the model has to guess which you meant.

Connect what the current work needs, and switch off the rest. Many hosts let you disable single servers or single tools. For Sourav's team that would mean the Pustak Bazaar server and little else, while an engineer might add Git and the filesystem server for a coding session.

One more habit: keep the host's approval prompts on for anything that writes, sends or deletes. It's an extra click, and it's the point where you can still say no.

## Try this

Connect the filesystem server in read-only mode to a new folder with two or three text files in it. List the tools your app shows, ask a question that needs one, and look at which tool ran with what arguments. Then ask it to create a file and see what happens. Write down one server you'd like next and your answers to the three questions above: source, reach and version.

=== quick check
Q: A host config entry has `command`, `args` and `env`. What does it describe?
* A local server that the host starts as a program on your machine
- A remote server that the host reaches over HTTPS after you sign in
- A list of tools the model is allowed to call without approval
> A command to run means a local stdio server. A remote server is given by its URL.

Q: A classmate's script-like MCP server offers a single "check spelling" tool. What is the main risk in installing it unread?
- It will use up most of the model's context with that one tool
* It runs on your machine and can do more than its tool list says
- It can't be removed from the host once the app has read its tool list
> A local server is an ordinary program with your permissions. The tool list is only what it chooses to show the model.

Q: Your assistant often picks the wrong `search` tool among five connected servers. What should you try first?
- Add a sixth server that searches across the other five
- Write a longer question that names the company's database
* Disable the servers and tools this task doesn't need
> Fewer, clearly different tools give the model less to confuse and use less context.
