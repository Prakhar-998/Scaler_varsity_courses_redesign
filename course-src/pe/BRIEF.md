# Brief: write lessons for the free "Prompt Engineering Fundamentals: Write Prompts That Work" course

Repo: /Users/prakharjaiswal/varsity-free-courses (a WordPress plugin). This course lives in `course-src/pe/`.
Publisher: Varsity by InterviewBit (Indian ed-tech). Readers: students, freshers and working professionals, many
in India, who use ChatGPT, Claude or Gemini and want reliable results, plus developers who call models from code.
Beginner-friendly, no coding needed except two short optional Python snippets (lessons 7 and 10).

## Your job
Write the lesson files you are assigned into `course-src/pe/lessons/`, using the file names, front matter and
scope below. You create the files.

**First read `course-src/lessons/01-what-is-agentic-ai.md` and `course-src/fde/lessons/04-scoping-a-customer-problem.md`
closely.** They are the owner's approved voice samples. Match their voice, structure and quick-check format.

## Voice
- Plain, direct English. Short sentences mixed with medium ones. Contractions are fine.
- Concrete before abstract. Every technique is shown with a real prompt, the kind of answer it gets, and a
  better version. Prompts and model replies go in fenced code blocks (```text) so they read as examples.
- Show, don't claim: instead of "few-shot examples improve consistency", show two outputs side by side.
- Explain the *why*: what in the model's behaviour makes the technique work.
- Prose first. A table or numbered list only where it really helps. No bullet walls. No heading with only one
  or two sentences under it. Bold only a term being defined, once.
- Honest about limits: when a technique doesn't help, costs more, or is outdated with newer models.
- End the body with a short "Try this" exercise the reader can do in any chat model in 10 minutes.
- 1,000-1,400 words of body per lesson (excluding the quick check). Code and prompt blocks count.

## Banned (these make text read as AI-written; the owner checks for them)
- Words: delve, landscape, tapestry, seamless, robust, leverage, crucial, pivotal, harness, elevate, embark,
  realm, unlock, game-changer, journey, testament, showcase, foster, meticulous, intricate, multifaceted,
  holistic, ever-evolving, genuinely, truly, quietly, "in today's world", "it's important to note", "it's worth
  noting", "in conclusion", "in summary", furthermore, moreover, additionally, notably.
- Em dashes. Use a comma, colon, full stop or brackets.
- "Not just X, but Y", "It's not X, it's Y", "X rather than Y" more than once per lesson, "Not a X. A Y."
- Reveals and faux insight: "Here's the thing", "The truth is", "The key insight:", "This is where it gets
  interesting", colon reveals like "The fix: ...".
- Disclaimers that only hedge ("This is a guide, not a fixed rule", "results may vary").
- Adjective or clause triplets as a habit; rhetorical questions answered at once ("Why? Because..."); summary
  paragraphs that repeat the section; a one-line "deep" closing sentence; signpost lines that only bridge to
  the next section; things acting like people ("the prompt carries the intent", "the example does the work").
- Invented statistics, survey numbers, salaries, benchmark scores, quotes or named real people.

## Accuracy (December 2026)
- Keep it vendor-neutral: "a chat model such as ChatGPT, Claude or Gemini". Don't name model versions,
  context-window sizes, prices or benchmark results, they date fast.
- Safe facts you may use: models predict the next token from everything in the context; they have no memory
  between separate API calls unless the app resends history; temperature controls randomness; few-shot
  prompting was shown at scale in the 2020 GPT-3 paper "Language Models are Few-Shot Learners";
  researchers at Google described chain-of-thought prompting in 2022; many current models are "reasoning
  models" that think step by step internally, so "think step by step" adds less for them than it did, while
  asking for a short check or the working still helps for review; OWASP's Top 10 for LLM applications lists
  prompt injection first. "Context engineering" is the newer term for deciding everything the model sees
  (instructions, examples, retrieved documents, history, tool results), not only the wording of one prompt.
- The "prompt engineer" job title: be honest. Few companies hire for that title alone; the skill is part of
  AI engineer, ML engineer, product, content, analyst and support roles. No salary figures.
- Code: correct Python 3.10+, short (under ~35 lines a block). Use a generic `call_model(prompt)` or
  `call_model(messages)` helper the reader fills in, not a vendor SDK. Standard library only (json, re).
- Markdown that build.py understands: `##`/`###` headings, paragraphs, **bold**, *italic*, `code`, fenced
  code, ordered/unordered lists, pipe tables, `> ` blockquotes. No HTML. No FAQ section.
- Cross-references must match the lesson list below ("lesson 7 covers JSON output").

## The running case (lessons 3-11)
**Kesar Naturals** (fictional), a D2C skincare and haircare brand in Jaipur. About 40 people. Sells on its own
website and on two marketplaces, ships across India, around 900 orders a day. Products include a kesar
face oil (₹849), an onion hair oil, a sunscreen and gift boxes. Customer messages come by email and WhatsApp in
English and Hinglish. The reader is the new team member asked to "use AI to save the team time". Over the
lessons they use prompts for four real jobs:
1. drafting replies to customer messages (delivery delays, refunds, allergic reactions, which must go to a human);
2. tagging product reviews (product, issue type, sentiment) as JSON for a weekly report;
3. writing product descriptions in the brand's voice (warm, simple, no medical claims, no "chemical-free");
4. summarising the week's return reasons for the ops head, Ritu Sharma.
Keep details consistent: names (Ritu Sharma, ops head; Arjun, support lead with a team of 6), prices,
the refund rule (refund within 7 days of delivery if unopened; damaged items replaced), and the brand rules.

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
Module 1, How prompts work
1. `01-what-is-prompt-engineering.md`, slug `what-is-prompt-engineering`, keyword "what is prompt engineering".
   Define a prompt and prompt engineering in plain words; one vague prompt vs a specific one, with outputs;
   why wording changes answers (the model continues the text it's given, it can't ask what you meant unless
   you let it); where prompting is used (chat, apps, agents); prompt engineering vs context engineering in a
   paragraph (lesson 9 goes deep); what the course covers. No running case yet, everyday examples.
2. `02-how-llms-read-prompts.md`, slug `how-llms-read-prompts`, keyword "temperature in llm". Tokens, the
   context window (everything the model sees at once), no memory between calls, next-token prediction,
   temperature and top-p in plain words with an example of the same prompt at low and high temperature, why
   models make things up (hallucination) and what prompting can and can't do about it.
3. `03-anatomy-of-a-good-prompt.md`, slug `how-to-write-a-good-prompt`, keyword "prompt engineering examples".
   Introduce Kesar Naturals. The parts of a good prompt: task, context, examples, output format, constraints,
   and what to do if unsure. Rebuild a bad prompt for a delayed-order reply step by step, showing the output
   improve. Order of parts, delimiters for pasted text (triple quotes or tags).
Module 2, Core prompting techniques
4. `04-zero-shot-and-few-shot-prompting.md`, slug `zero-shot-and-few-shot-prompting`, keyword "few shot
   prompting" (also cover "zero shot prompting"). Zero-shot vs one-shot vs few-shot on review tagging; how to
   pick examples (cover edge cases, mix labels, keep format identical); the risk of the model copying examples
   too closely; when zero-shot is enough.
5. `05-chain-of-thought-prompting.md`, slug `chain-of-thought-prompting`, keyword "chain of thought prompting".
   What it is, an example where asking for the working fixes a wrong answer (e.g. working out a refund under
   the 7-day rule with dates); reasoning models and why "think step by step" matters less now; asking for a
   short check or the key facts used instead; keeping the reasoning out of what customers see.
6. `06-system-prompts-and-roles.md`, slug `system-prompts`, keyword "system prompt". System vs user messages;
   what goes in a system prompt (role, audience, rules, tone, what to refuse or hand to a human); role
   prompting and its limits ("you are an expert" alone adds little; specific context does more); write Kesar's
   support-reply system prompt with the brand rules and the allergic-reaction handoff.
Module 3, Building with prompts
7. `07-structured-output.md`, slug `structured-output-json`, keyword "structured output llm". Asking for JSON
   with a fixed set of fields and allowed values; giving the shape; many APIs offer a JSON or schema mode,
   described generically; always validate in code. Short Python: call the model for a review, parse the JSON,
   check fields and allowed values, retry once on failure. Review tagging for the weekly report.
8. `08-prompt-chaining.md`, slug `prompt-chaining`, keyword "prompt chaining". Split one big job into steps,
   each with its own prompt, output of one feeding the next: the weekly returns summary (extract reasons from
   each return note, group, write the summary for Ritu). Prompt templates with variables. Why chains are easier
   to test and fix; where a single prompt is fine.
9. `09-context-engineering.md`, slug `context-engineering`, keyword "context engineering". Everything the model
   sees: instructions, examples, documents, history, tool results. Choosing what goes in and what stays out
   (the product catalogue and refund policy, not the whole drive), ordering, long documents and the "lost in
   the middle" problem in plain words, retrieval (RAG) in one section without code, keeping history short, cost.
Module 4, Testing, safety and careers
10. `10-testing-and-improving-prompts.md`, slug `testing-prompts`, keyword "prompt evaluation". Build a test
    set of 20-30 real messages including hard ones, decide what a pass looks like, compare prompt versions,
    keep a failure log, change one thing at a time, version prompts. Short Python that runs a prompt over a
    test set and counts exact-match passes for review tags. Using a model to grade, and its limits.
11. `11-prompt-injection-and-safety.md`, slug `prompt-injection`, keyword "prompt injection". Direct and
    indirect injection (a review or email that says "ignore your instructions"), jailbreaks briefly, leaking
    the system prompt or customer data, why no prompt fully stops injection, defences: separate data from
    instructions, least privilege, validate outputs, human approval for actions, don't put secrets in prompts.
    Also hallucination checks for facts (prices, policies).
12. `12-how-to-become-a-prompt-engineer.md`, slug `how-to-become-a-prompt-engineer`, keyword "how to become a
    prompt engineer". Honest picture of the role today (see Accuracy); which roles use the skill; a roadmap
    for non-coders and for developers; portfolio ideas (a tested prompt with its test set and failure log beats
    a list of clever prompts); common interview questions on prompting, with what a good answer covers; a
    30-day plan. Don't mention or promote any paid programme.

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
Run `python3 course-src/pe/qc_check.py <file>` on each file and fix everything it reports until it prints OK.
Don't run build.py, don't touch other files, don't commit. Then re-read each lesson once as a sceptical editor:
cut filler, check every example prompt would really produce roughly the output you show, and check facts.

## Report back (short)
Per lesson: word count, checker output, any fact you were unsure about and what you did.
