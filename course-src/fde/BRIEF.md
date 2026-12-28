# Brief: write lessons for the free "Introduction to AI Forward Deployed Engineering" course

Repo: /Users/prakharjaiswal/varsity-free-courses (a WordPress plugin). This course lives in `course-src/fde/`.
Publisher: Varsity by InterviewBit (Indian ed-tech). Readers: students and working engineers, many in India,
who have heard of "forward deployed engineer" (FDE) roles and want to know what the job is and how to get one.
Beginner-friendly, but with real engineering depth. Light code: a few short Python snippets in lessons 7-9 only.

## Your job
Write the lesson files you are assigned into `course-src/fde/lessons/`, using the file names, front matter and
scope given below. Nothing exists yet; you create the files.

**First read `course-src/lessons/01-what-is-agentic-ai.md` closely.** It is the owner's approved voice sample
(from another course). Match its voice, structure and quick-check format.

## Voice
- Plain, direct English. Short sentences mixed with medium ones. Contractions are fine.
- Concrete before abstract: specific scenarios with real-feeling detail (a ₹40 lakh contract, a 9:30 am call
  with the ops head, a CSV export with 14 columns, two of them always empty). Indian context where it fits.
- Explain the *why*. Every rule or list comes with the reason it matters.
- Prose first. A table or numbered list only where it really helps. No bullet walls. No heading with only one
  sentence under it. Bold only the term being defined, once.
- Honest about the job's downsides and trade-offs (travel, context switching, being blamed for product gaps).
- End the body with a short "Try this" exercise, like lesson 1.
- 1,000-1,400 words of body per lesson (excluding the quick check).

## Banned (these make it sound AI-written)
- Words: delve, landscape, tapestry, seamless, robust, leverage, crucial, pivotal, harness, elevate, embark,
  realm, unlock, game-changer, journey, "in today's world", "it's important to note", "in conclusion",
  furthermore, moreover, additionally.
- Em dashes. Use a comma, colon, full stop or brackets.
- "Not just X, but Y" and "It's not X, it's Y" constructions; adjective triplets; rhetorical questions as
  section openers; summary paragraphs that repeat the section; motivational filler.
- Invented statistics, salaries, survey numbers, quotes or named real people. If unsure a fact is true, leave
  it out. No salary figures at all.

## Accuracy
- Today is December 2026. Prefer timeless explanations over company news. Safe facts: Palantir popularised the
  FDE role (internally its forward deployed engineers were nicknamed "Deltas"); AI companies such as OpenAI and
  Anthropic and many data and AI startups now hire FDEs. Don't claim specific team sizes, dates or pay.
- India's Digital Personal Data Protection Act, 2023 (DPDP Act) can be named; describe it in general terms
  (consent, purpose limitation, data minimisation), don't quote sections or penalties.
- Code: correct, runnable Python 3.10+, short (under ~40 lines per block). Use a generic
  `call_model(messages)` helper the reader fills in rather than a specific vendor SDK.
- Cross-references must be accurate. Lessons and their scope are listed below.
- Markdown that build.py understands: `##`/`###` headings, paragraphs, **bold**, *italic*, `code`, fenced
  code, ordered/unordered lists, pipe tables, `> ` blockquotes. No HTML. No FAQ section.

## The running case (lessons 4-12)
**Sahyadri Freight** (fictional), a mid-size logistics company in Pune: about 300 trucks, a warehouse in
Chakan, customers are manufacturers who ship parts across Maharashtra and Karnataka. Their support team of 12
spends most of the day answering "where is my shipment and why is it late" by checking three systems: the
transport management system (TMS, has an API), a GPS tracking vendor's portal (has an API with rate limits),
and an Excel sheet of delay reasons the ops team updates by hand. The customer asked for "an AI chatbot".
The FDE (the reader) is from the AI company that sold them its platform. Over lessons 4-12 the reader scopes
this, deals with data access, picks an approach (it ends up being a narrow assistant with retrieval and two
tool calls, plus a human handoff, not a general chatbot), prototypes it, integrates it, evaluates it, ships
it, and feeds lessons back to their own product team. Keep details consistent across lessons.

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
Module 1, The forward deployed engineer role
1. `01-what-is-a-forward-deployed-engineer.md`, slug `what-is-a-forward-deployed-engineer`, keyword
   "what is a forward deployed engineer". The job in one sentence; where the role came from; why AI companies
   hire FDEs now (models are general, every customer's data and workflow is specific); what an FDE owns.
2. `02-fde-vs-other-roles.md`, slug `fde-vs-software-engineer`, keyword "forward deployed engineer vs software
   engineer". FDE vs product SWE vs solutions/sales engineer vs consultant vs support engineer. One table.
3. `03-a-week-in-the-job.md`, slug `a-week-as-a-forward-deployed-engineer`, keyword "forward deployed engineer
   skills". A realistic week; the skills it needs (technical and with people); the downsides honestly.
Module 2, Discovery
4. `04-scoping-a-customer-problem.md`, slug `scoping-a-customer-problem`, keyword "customer discovery for
   engineers". Introduce Sahyadri Freight. Turning "we want an AI chatbot" into a scoped problem: who, which
   questions, how often, what good looks like, a definition of done, what is out of scope. A one-page scope.
5. `05-customer-data-and-security.md`, slug `working-with-customer-data`, keyword "customer data security".
   Access requests, least privilege, test vs production data, PII, the DPDP Act in general terms, logging,
   what to never do (copy prod data to a laptop). Sahyadri's three systems.
6. `06-choosing-the-approach.md`, slug `prompt-rag-or-agent`, keyword "rag vs agent". Prompt only, RAG, tool
   calling/agent, a plain rules-based script, or no AI. A decision process applied to Sahyadri.
Module 3, Building in the field
7. `07-first-prototype.md`, slug `ai-prototype-in-a-day`, keyword "ai prototype". Build a rough prototype fast:
   one short Python snippet that loads the delay sheet and asks the model with that context. What a prototype
   is for (learning, the demo), what to fake, and what not to promise.
8. `08-integrations.md`, slug `integrating-with-customer-systems`, keyword "api integration". TMS and GPS APIs:
   auth, rate limits, retries, timeouts, caching, webhooks vs polling; a short snippet with retry and timeout
   (standard library or `requests`). What to do when the customer's system is the problem.
9. `09-evaluating-a-deployment.md`, slug `evaluating-an-ai-deployment`, keyword "llm evaluation". Build a test
   set from real past tickets, score answers, track failure types, a small eval script; agreeing pass criteria
   with the customer before go-live.
Module 4, Shipping and the FDE career
10. `10-demo-to-production.md`, slug `from-demo-to-production`, keyword "ai deployment". Monitoring, cost per
    query, fallbacks and human handoff, rollout to a few agents first, runbooks, handover and documentation.
11. `11-feeding-back-to-product.md`, slug `feeding-back-to-product`, keyword "product feedback". What an FDE
    reports back, how to write it so it gets acted on, custom code vs product feature, avoiding one-off forks.
12. `12-becoming-an-fde.md`, slug `how-to-become-a-forward-deployed-engineer`, keyword "forward deployed engineer
    roadmap". Skills roadmap for students and for working engineers, portfolio projects (a scoped deployment
    write-up beats a toy app), the interview loop (problem decomposition, customer role-play, coding, a past
    project deep dive), and a 30-day plan. Do not mention or promote any paid programme.

## Quick check (end of each file)
Exactly this format, 3 questions (see lesson 1 of the other course):
```
=== quick check
Q: question text
- wrong option
* right option
- wrong option
> one or two sentences on why the right one is right
```
- Exactly 3 options, one right (`*`), wrong ones plausible to someone who skimmed.
- Options about the same length (right one at most 1.3x the average of the wrong ones; the longest in at most
  one of the three questions). Vary the right answer's position across the three questions.
- Test an idea from this lesson, ideally applied to a small new scenario. Blank line between questions.

## Check your work
Run `python3 course-src/fde/qc_check.py <file>` on each file and fix everything it reports until it prints OK.
Don't run build.py, don't touch other files, don't commit. Re-read each lesson once as a sceptical editor and
cut filler.

## Report back (short)
Per lesson: word count, checker output, any fact you were unsure about and what you did.
