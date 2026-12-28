# Brief: write lessons for the free "AI Evals for Everyone: Test AI Quality Before Users Do" course

Repo: /Users/prakharjaiswal/varsity-free-courses (a WordPress plugin). This course lives in `course-src/evals/`.
Publisher: Varsity by InterviewBit (Indian ed-tech). Readers: product managers, QA testers, analysts, developers,
students and freshers, many in India, who work on or with AI products and need to know whether the AI is good
enough. "For everyone" means no coding is needed: every idea is shown with examples and tables. Two lessons
(5 and 7) add one short optional Python snippet each for readers who code.

## Your job
Write the lesson files you are assigned into `course-src/evals/lessons/`, using the file names, front matter
and scope below. You create the files.

**First read, closely: `course-src/pe/lessons/10-testing-and-improving-prompts.md` and
`course-src/lessons/10-evaluation.md`** (what the Prompt Engineering and Agentic AI courses already say about
evaluation; this course goes much deeper and must not contradict them), plus
`course-src/fde/lessons/04-scoping-a-customer-problem.md` for voice. Match their voice, structure and
quick-check format.

## Voice
- Plain, direct English. Short sentences mixed with medium ones. Contractions are fine.
- Concrete before abstract: show the actual question, the AI's answer, the label, the table of results.
  Numbers in examples should be small and checkable (e.g. "31 of 120 answers failed; 14 of those cited the
  wrong policy").
- Explain the *why*: what goes wrong if you skip this step.
- Prose first. A table or numbered list only where it really helps. No bullet walls. No heading with only one
  or two sentences under it. Bold only a term being defined, once.
- Honest about limits and costs (human review is slow, judges drift, metrics can be gamed).
- End the body with a short "Try this" exercise doable with a chat model and a spreadsheet.
- 1,000-1,400 words of body per lesson (excluding the quick check).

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
  things acting like people ("the metric tells a story", "the data speaks").
- Invented statistics about the industry, survey numbers, quotes, named real people or benchmark scores.
  Numbers inside the fictional case are fine and should add up.

## Accuracy (December 2026)
- Vendor-neutral. Don't name model versions, prices, or evaluation SaaS products. You may name: public
  benchmarks MMLU, HumanEval, SWE-bench (no scores); LMArena (formerly Chatbot Arena), which ranks models by
  people's votes between two anonymous answers; RAGAS, an open-source library for RAG evaluation (name it once
  as an example, don't teach its API).
- Safe facts: benchmark contamination (test questions leak into training data) and saturation (top models all
  score near the maximum) are known problems; a public benchmark measures general ability on its own tasks,
  not your use case. LLM judges have documented biases: position bias (favouring the first or second answer),
  verbosity bias (favouring longer answers) and self-preference (favouring text like their own). Agreement
  between two human labellers can be measured with Cohen's kappa (explain in plain words, no formula needed);
  a judge should be checked against human labels before you trust it. Binary pass/fail judgments with a
  written reason are usually more consistent than 1-10 scores. BLEU and ROUGE measure word overlap with a
  reference answer and correlate poorly with quality for open-ended answers.
- Error analysis method: read a sample of real outputs (start with 50-100), note what's wrong in each in your
  own words, then group the notes into failure categories and count them; fix the biggest category first;
  repeat. Don't name people associated with it.
- Code: correct Python 3.10+, standard library only, under ~30 lines a block, with a generic `call_model`
  helper the reader fills in. Run it with a stub before you finish.
- Markdown that build.py understands: `##`/`###` headings, paragraphs, **bold**, *italic*, `code`, fenced code,
  ordered/unordered lists, pipe tables, `> ` blockquotes. No HTML. No FAQ section.

## The running case (lessons 1-10; introduce it in lesson 1)
**PayNest** (fictional), an HR and payroll software company in Pune with about 400 client companies. It has
built **Mitra**, an AI assistant inside its app that answers employees' HR questions (leave balance rules,
reimbursements, PF and payslip questions, holiday lists) from each client's policy documents, using retrieval
(RAG). A later version (lesson 9) also acts: it can apply for leave and raise a reimbursement claim through
two tools. Mitra has been piloted with 6 client companies. Kavya Iyer, the product manager, must decide whether
it's good enough to roll out to all clients; Rohan Mehta is the engineer who built it. The reader is the person
Kavya asks to "find out how good Mitra really is". Typical failures to use: citing another client's policy,
quoting an outdated holiday list, inventing a leave rule when the document is silent, confident answers on
salary questions it should hand to HR, Hindi or Hinglish questions answered poorly, applying for leave on the
wrong dates. Keep details consistent across lessons.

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
Module 1, Why AI needs evals
1. `01-what-are-ai-evals.md`, slug `what-are-ai-evals`, keyword "ai evals". Introduce PayNest and Mitra. What an
   eval is; why AI needs different testing from normal software (open-ended outputs, same input different
   output, failures that look fluent); "vibe checks" vs evals; kinds of evals: code checks, human review, LLM
   judges; offline (before release) vs online (in production); what the course covers.
2. `02-llm-benchmarks.md`, slug `llm-benchmarks`, keyword "llm benchmarks". What public benchmarks and
   leaderboards measure, contamination and saturation, why a model that tops a leaderboard can still fail
   Mitra's questions, how to use benchmarks sensibly (shortlisting models), and why you need your own evals.
3. `03-error-analysis.md`, slug `error-analysis`, keyword "llm error analysis". Read 100 Mitra conversations
   from the pilot; write a note on each failure; group into categories; count them in a table; decide what to
   fix first; repeat after fixes. Why you do this before choosing metrics.
Module 2, Building an eval
4. `04-building-a-test-set.md`, slug `golden-dataset`, keyword "golden dataset". Build Mitra's test set from
   real questions plus hard cases found in lesson 3; reference answers or pass criteria per case; coverage
   (clients, topics, languages, "document is silent" cases); size (start with 50-100, grow from failures);
   synthetic questions and their risks; keeping it fresh and out of prompts/training; versioning.
5. `05-llm-evaluation-metrics.md`, slug `llm-evaluation-metrics`, keyword "llm evaluation metrics". Choosing
   metrics: pass rate on pass/fail criteria, code checks (format, length, contains a citation, no salary
   advice), exact match for classification, precision and recall with a small worked example (Mitra's
   "hand to HR" decision), BLEU/ROUGE and their limits, latency and cost as metrics, one metric per failure
   category. Optional Python: compute precision and recall from a list of labels.
6. `06-human-evaluation.md`, slug `human-evaluation-of-ai`, keyword "human evaluation". When people must
   judge; writing a rubric with pass/fail criteria and examples; who reviews (domain experts: PayNest's HR
   specialists); two reviewers on a sample and measuring agreement (Cohen's kappa in plain words); resolving
   disagreements by improving the rubric; cost and time; sampling.
7. `07-llm-as-a-judge.md`, slug `llm-as-a-judge`, keyword "llm as a judge". A judge prompt for one failure
   category (e.g. "answer uses only the client's policy"), binary verdict with a reason first; checking the
   judge against 100 human labels (agreement, how often it misses real failures and how often it flags good
   answers); known biases and mitigations; don't use the same judge for everything; re-check when the model
   or prompt changes. Optional Python: compare judge verdicts with human labels.
Module 3, Evals in the real world
8. `08-rag-evaluation.md`, slug `rag-evaluation`, keyword "rag evaluation". Evaluate retrieval and generation
   separately: did the right policy passage come back (recall at k, in plain words), is the answer supported by
   the retrieved text (faithfulness or groundedness), does it answer the question; diagnose Mitra's
   "another client's policy" bug as a retrieval failure; RAGAS named once as an example tool.
9. `09-ai-agent-evaluation.md`, slug `ai-agent-evaluation`, keyword "ai agent evaluation". Mitra v2 applies for
   leave: judge the end state (was the right leave filed?) and the path (right tool, right arguments, no extra
   actions, asked to confirm); test in a sandbox with fake accounts; scenario tests including refusals and
   ambiguous dates; safety checks for actions; cost and number of steps.
10. `10-evals-in-production.md`, slug `evals-in-production`, keyword "llm observability". After launch: log and
    sample conversations, user feedback (thumbs, edits, escalations) and its biases, online checks and alerts,
    a regression suite that runs before every prompt or model change, A/B tests, red teaming in a short section
    (people try to make Mitra fail or leak other employees' data), a release checklist Kavya can use; a short
    "where to go next" (no paid programme promotion).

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
Run `python3 course-src/evals/qc_check.py <file>` on each file and fix everything it reports until it prints OK.
Check every number in your examples adds up. Don't run build.py, don't touch other files, don't commit. Then
re-read each lesson once as a sceptical editor: cut filler, check facts and cross-references.

## Report back (short)
Per lesson: word count, checker output, code run results if any, any fact you were unsure about.
