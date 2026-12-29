# Brief: write lessons for the free "AI Product Management: Plan, Build and Launch AI Features" course

Repo: /Users/prakharjaiswal/varsity-free-courses (a WordPress plugin). This course lives in `course-src/aipm/`.
Publisher: Varsity by InterviewBit (Indian ed-tech). Readers: product managers moving into AI products, aspiring
PMs, engineers, designers, analysts and founders, students and freshers, many in India. No coding. Ideas are
shown through one product team's decisions, with the actual documents: a use-case table, PRD sections, a cost
sum, a metrics table, a launch plan.

## Your job
Write the lesson files you are assigned into `course-src/aipm/lessons/`, using the file names, front matter and
scope below. You create the files.

**First read, closely: `course-src/automation/lessons/02-what-to-automate.md`,
`course-src/evals/lessons/01-what-are-ai-evals.md` and `course-src/fde/lessons/04-scoping-a-customer-problem.md`**
for voice and structure. This course must not contradict the AI Evals course (lessons 7 and 9 here point to it
for depth) or the Prompt Engineering course. Match their voice, structure and quick-check format.

## Voice
- Plain, direct English. Short sentences mixed with medium ones. Contractions are fine.
- Concrete before abstract: show the actual PRD section, the table of use cases, the cost sum, the screen copy.
  Numbers in examples should be small and checkable.
- Explain the *why*: what goes wrong if a PM skips this (a feature nobody trusts, a cost that grows faster than
  revenue, a launch rolled back in a day).
- Prose first. A table or numbered list only where it really helps. No bullet walls. No heading with only one or
  two sentences under it. Bold only a term being defined, once.
- Honest about trade-offs and limits: AI features are probabilistic, cost money per use, need upkeep, and some
  problems are better solved without AI.
- End the body with a short "Try this" exercise doable with a chat model, a doc and a spreadsheet.
- 1,000-1,400 words of body per lesson (excluding the quick check).

## Banned (these make text read as AI-written; the owner checks for them)
- Words: delve, landscape, tapestry, seamless, robust, leverage, crucial, pivotal, harness, elevate, embark,
  realm, unlock, game-changer, journey, testament, showcase, foster, meticulous, intricate, multifaceted,
  holistic, ever-evolving, genuinely, truly, quietly, "in today's world", "it's important to note", "it's worth
  noting", "in conclusion", "in summary", furthermore, moreover, additionally, notably, supercharge, streamline,
  synergy, "north star" (use "main metric").
- Em dashes. Use a comma, colon, full stop or brackets.
- "Not just X, but Y", "It's not X, it's Y", "X rather than Y" more than once per lesson, "Not a X. A Y."
- Reveals and faux insight: "Here's the thing", "The truth is", "The key insight:", colon reveals.
- Hedge-only disclaimers; habitual triplets; rhetorical questions answered at once; summary paragraphs that
  repeat the section; a one-line "deep" closing sentence; signpost lines that only bridge to the next section;
  things acting like people ("the data tells us", "the roadmap wants"); hype.
- Invented statistics about the industry, salary figures, survey numbers, quotes or named real people. Numbers
  inside the fictional case are fine and must add up.

## Accuracy (December 2026)
- Vendor-neutral: say "a hosted model through an API", "an open-weight model you run yourself", no model names,
  versions or prices. Show cost arithmetic with clearly made-up round prices in the case ("say ₹0.40 per
  request") and tell readers to check current pricing.
- Safe concepts: models are probabilistic (same input can give different outputs; fluent wrong answers);
  options to customise: prompting, retrieval (RAG), fine-tuning, in that order of effort; most teams start with
  an API and prompting; open-weight models can run on your own servers for data or cost reasons but need
  engineering; costs scale with tokens (text in and out), so long prompts, long context and many steps cost more;
  latency matters for UX; evals before launch and monitoring after (point to the free AI Evals course on Varsity
  for depth); staged rollouts (internal, small % of users, wider), A/B tests, kill switch or feature flag;
  human-in-the-loop for high-stakes actions; AI UX patterns: set expectations, show sources, let users edit,
  undo and give feedback, show uncertainty in plain words, offer a non-AI path, design the failure state.
- Responsible AI: fairness and bias, privacy, transparency (tell users when AI is involved), safety and misuse,
  accountability (a named owner), human oversight. India's Digital Personal Data Protection Act, 2023 (DPDP Act)
  in plain words (collect only what you need, use it for the stated purpose, keep it safe, consent), no legal
  advice, no rule dates. You may mention the EU AI Act exists and sorts uses by risk level, without dates or
  details. Don't cite any other law.
- Careers (lesson 11): no salary numbers, no company-specific claims, no invented hiring statistics. Skills,
  portfolio projects, how to practise, interview question types with sample answers in outline.
- Markdown that build.py understands: `##`/`###` headings, paragraphs, **bold**, *italic*, `code`, fenced blocks,
  ordered/unordered lists, pipe tables, `> ` blockquotes. No HTML. No FAQ section.

## The running case (lessons 1-11; introduce it in lesson 1)
**GharSeva** (fictional), a home-services app in Hyderabad and Bengaluru: customers book electricians,
plumbers, AC technicians and carpenters. **Sneha Reddy** is a product manager who has shipped ordinary features
and now leads GharSeva's first AI work. **Arvind Rao** is the engineering lead, **Farah Khan** a data scientist,
**Meera Iyer** the designer, **Vikram Nair** the CEO who wants "AI in the app this quarter".
Fixed numbers (use, don't change): about 60,000 bookings a month; 40 support agents handle about 1,500 chats a
day; about 18% of jobs (roughly 10,800 a month) need a second visit, mostly because the wrong professional,
part or time estimate was booked; customers type problems in English, Hindi, Telugu and Kannada, often with a
photo; a second visit costs GharSeva about ₹250 in lost margin and goodwill (a case number, fine to use).
Shared planning numbers (every lesson that needs them uses exactly these): 30 working days a month (the app runs
daily); target adoption 40% of bookings (24,000 a month) use Smart Describe; target second-visit rate for those
bookings 14% (down from 18%); made-up model prices ₹0.40 for a text-only request and ₹1.20 with a photo, about
half of requests include a photo, average 1.25 requests per booking (some customers retry), so about ₹1.00 per
booking and about ₹24,000 a month at 40% adoption; the 4-point drop on 24,000 bookings avoids 960 second visits,
worth about ₹2,40,000 a month; launch stages: internal (support agents) for 1 week, 5% of Hyderabad users for 2
weeks, 25% of both cities, then everyone. Lesson 8 shows the full arithmetic; other lessons only refer to it.
The AI feature Sneha ships: **Smart Describe**. The customer describes the problem in words, voice or a photo;
AI suggests the service type, the likely issue, parts the professional should carry and a price range; the
customer confirms or edits before booking. Later candidates: an agent-assist tool that drafts replies for
support agents, and AI summaries of reviews. Things that go wrong to use: a gas smell treated as a routine
appliance job (safety: must route to an emergency message, not a booking), price ranges systematically higher
for one area, Telugu voice notes misread, customers trusting a wrong diagnosis, cost per booking higher than
planned because photos make prompts large, a launch metric that looked good (more bookings) while second visits
didn't fall.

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
Module 1, The AI product manager
1. `01-what-is-an-ai-product-manager.md`, slug `ai-product-manager`, keyword "ai product manager". Introduce
   GharSeva, the team, the numbers and Vikram's ask. What an AI PM does; how AI products differ (probabilistic
   output, data dependence, cost per use, evals as part of the spec, faster model change); what stays the same
   (users, problems, trade-offs); the AI PM's working relationships (engineering, data science, design, legal);
   what the course follows: Smart Describe from idea to launch.
2. `02-ai-use-cases.md`, slug `ai-use-cases`, keyword "ai use cases". Start from the problem, not the model:
   second visits. List candidate ideas (Smart Describe, agent assist, review summaries, dynamic pricing, a
   chatbot for everything) and score them: user value, frequency, can a wrong answer be caught, data available,
   cost, could rules or plain software do it. A table. When not to use AI. Sneha picks Smart Describe and why;
   the gas-smell case shows a part that must never be AI-decided.
3. `03-ai-product-strategy.md`, slug `ai-product-strategy`, keyword "ai product strategy". Build, buy or API:
   a vendor tool vs a hosted model through an API vs an open-weight model; prompting, RAG and fine-tuning in
   order of effort; what GharSeva's own data adds (past jobs: problem text, what was actually fixed, parts used)
   and why that is the lasting advantage; choosing a model on quality on your own test cases, latency, cost,
   languages, data terms; staying able to switch models. Sneha's one-page strategy note.
Module 2, Defining the AI product
4. `04-ai-prd.md`, slug `ai-prd`, keyword "ai prd". Writing a PRD for Smart Describe: problem and goal (cut second
   visits), users, the AI behaviour described with example inputs and expected outputs (a table of 6-8 cases,
   including Telugu voice, a blurry photo, gas smell), what it must never do, failure handling, the human step
   (customer confirms), success metrics and launch thresholds, eval plan, open questions. Show real excerpts.
5. `05-ai-prototyping.md`, slug `ai-mvp`, keyword "ai mvp". Prototype before building: a prompt in a chat tool
   with 30 real past problem descriptions; a Wizard-of-Oz test (a person behind the screen) with 50 customers; a
   small pilot. What each answers; what Sneha learned (e.g. customers skip long questions, photos help most for
   AC and plumbing). Mistakes: demo with hand-picked examples, judging on five tries.
6. `06-ai-ux-design.md`, slug `ai-ux-design`, keyword "ai ux design". Working with Meera: set expectations ("a
   suggestion, you can change it"), show why (the parts list and the reason), let users edit and undo, price as a
   range with what changes it, language and voice input, uncertainty in plain words ("we're not sure, pick a
   service"), the emergency screen for gas or sparks, feedback after the job, a non-AI path (browse services as
   before). Screen copy examples.
Module 3, Shipping and measuring
7. `07-ai-product-metrics.md`, slug `ai-product-metrics`, keyword "ai product metrics". Layers: model quality
   (suggestion correct on the test set, measured with evals; point to the free AI Evals course), product (share
   of bookings using Smart Describe, edit rate, time to book), business (second-visit rate, support chats per
   booking), guardrails (safety routing never missed, complaints, latency). The trap: bookings rose but second
   visits didn't fall at first; finding why (customers overrode correct suggestions, or professionals ignored
   the parts list). A metrics table with targets.
8. `08-ai-product-costs.md`, slug `ai-product-cost`, keyword "ai product cost". Unit economics: cost per request
   (made-up round prices), requests per booking, photos make it costlier; monthly cost at 60,000 bookings with
   say 40% adoption; compare with savings from fewer second visits at ₹250 each; levers: shorter prompts, a
   smaller model for easy cases, caching, limits on retries; latency vs cost vs quality; pricing AI features to
   customers in general (included, usage-based, credits) and why GharSeva keeps it free. All sums must add up.
9. `09-ai-product-launch.md`, slug `ai-product-launch`, keyword "ai product launch". Launch plan: internal use by
   support agents, 5% of Hyderabad users, then wider; feature flag and kill switch; what to monitor daily;
   go/no-go thresholds from the PRD; A/B test design (compare second-visit rate); the Telugu voice issue found at
   5% and fixed before widening; incident playbook; communicating with support staff and professionals;
   iterating after launch.
Module 4, Responsibility and career
10. `10-responsible-ai.md`, slug `responsible-ai`, keyword "responsible ai". The principles in product terms:
    fairness (price ranges higher for one area: find it by slicing results, fix it), privacy (photos of homes,
    voice notes; DPDP Act in plain words; keep only what's needed), transparency (say it's AI), safety (gas
    smell routing, tested every release), accountability (a named owner, a review before each launch),
    human oversight. A one-page responsible AI review Sneha runs. EU AI Act named once as an example of
    risk-based regulation.
11. `11-how-to-become-an-ai-product-manager.md`, slug `how-to-become-an-ai-product-manager`, keyword "how to
    become an ai product manager". Paths in (from PM, engineering, design, analytics, freshers); skills (product
    basics, enough AI to judge trade-offs, evals, cost sums, writing); a portfolio: three project ideas a reader
    can do with free tools (e.g. a PRD plus prototype plus eval for an AI feature in an app they use); interview
    question types with outline answers (product sense, AI trade-offs, metrics, a case); a 90-day learning plan;
    "where to go next": the free AI Evals, Prompt Engineering and Agentic AI courses on Varsity (no paid
    programme promotion in the text).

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
Run `python3 course-src/aipm/qc_check.py <file>` on each file and fix everything it reports until it prints OK.
Also search your file for "streamline", "supercharge", "synergy" and "north star". Check every number in your
examples adds up. Don't run build.py, don't touch other files, don't commit. Then re-read each lesson once as a
sceptical editor: cut filler, check facts and cross-references to other lessons.

## Report back (short)
Per lesson: word count, checker output, any number or fact other lessons must match, anything you were unsure of.
