# Brief: write lessons for the free "AI for Business Analysts: Turn Requirements and Data into Insights" course

Repo: /Users/prakharjaiswal/varsity-free-courses (a WordPress plugin). This course lives in `course-src/ba/`.
Publisher: Varsity by InterviewBit (Indian ed-tech). Readers: business analysts, students and freshers, data and
MIS analysts, PMs, consultants, operations staff and career switchers, many in India. Little or no coding: lesson 8
uses Excel formulas and lesson 9 short SQL, each explained line by line. Ideas are shown through one analyst's
work on one problem, with the actual artefacts: interview questions, notes, user stories, a process map in text,
a table of data, a formula, a query, a one-page memo.

## Your job
Write the lesson files you are assigned into `course-src/ba/lessons/`, using the file names, front matter and
scope below. You create the files.

**First read, closely: `course-src/aipm/lessons/04-ai-prd.md`, `course-src/automation/lessons/02-what-to-automate.md`
and `course-src/evals/lessons/01-what-are-ai-evals.md`** for voice and structure. Match their voice, structure
and quick-check format. Don't contradict the Prompt Engineering course (`course-src/pe/`) on prompting.

## FAQ (already done, for reference)
The course page FAQ in `landing.md` was written first, around searches checked in Ahrefs (India): business
analyst skills, business analyst interview questions, how to become a business analyst, business analyst roadmap,
ai business analyst, ai in excel, text to sql, data storytelling, business analyst vs data analyst. Lessons don't
need a FAQ, but they should answer these naturally where their scope covers them.

## Voice
- Plain, direct English. Short sentences mixed with medium ones. Contractions are fine.
- Concrete before abstract: show the actual interview question list, the user story, the formula, the query, the table of results.
  Numbers in examples should be small and checkable.
- Explain the *why*: what goes wrong if an analyst skips this (a requirement nobody asked for, a total that counts
  orders twice, a chart that tells the wrong story).
- Prose first. A table or numbered list only where it really helps. No bullet walls. No heading with only one or
  two sentences under it. Bold only a term being defined, once.
- Honest about trade-offs and limits: AI output is probabilistic, can invent numbers and facts, and some tasks are
  faster and safer by hand.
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
- Tools: you may name a general chat model generically ("a chat model such as ChatGPT, Claude or Gemini"), Copilot
  in Microsoft Excel, Gemini in Google Sheets, Copilot in Power BI, and Excel features (formulas, PivotTables,
  XLOOKUP, COUNTIFS, SUMIFS, Power Query). No prices, no plan names, no claims about exact menus or buttons, which
  change; say "features and plans change, check your version". Never claim a tool can do something specific you
  aren't sure of; describe the habit (ask, check, verify) instead.
- Data safety: don't paste customer personal data or confidential company data into a tool your company hasn't
  approved; use an approved enterprise tool, or remove or mask names, phones, emails and addresses; share a sample
  or the column structure instead of the whole file. India's Digital Personal Data Protection Act, 2023 (DPDP Act)
  in plain words only (collect what you need, use it for the stated purpose, keep it safe), no legal advice.
- AI mistakes to teach with real examples from the case: invented numbers or trends in a summary of a CSV; a
  formula that looks right but uses the wrong range; SQL that joins orders to order items and then counts rows,
  so orders are counted several times; a summary of an interview that drops the one complaint that mattered;
  user stories that sound fine but have untestable acceptance criteria. Always check against the source.
- SQL: standard SQL that runs in PostgreSQL and MySQL (COUNT(DISTINCT ...), GROUP BY, JOIN, WHERE, simple date
  filters with literal dates like '2026-11-01'). Every query must be correct for the schema below and its result
  must match the case numbers. Explain each line.
- Excel formulas must be correct (COUNTIFS, SUMIFS, XLOOKUP, IF, AVERAGEIFS); show the cell ranges you assume.
- Careers (lesson 11): no salary numbers, no company names as employers, no invented hiring statistics. You may
  name IIBA and its certifications (ECBA, CCBA, CBAP) once as optional professional certifications, without fees
  or exam details. Business analyst vs data analyst in plain words.
- Markdown that build.py understands: `##`/`###` headings, paragraphs, **bold**, *italic*, `code`, fenced blocks
  (use ```sql for SQL), ordered/unordered lists, pipe tables, `> ` blockquotes. No HTML. No FAQ section.

## The running case (lessons 1-11; introduce it in lesson 1)
**Kaveri Fresh** (fictional), a grocery chain with 38 stores in Chennai and Coimbatore and an app for home
delivery; app orders are packed in the stores. **Divya Raman** is a business analyst (two years in the role,
mostly Excel and requirements work) who is asked to use AI tools in her next project. **Ramesh Iyer** is head of
operations and the project sponsor, **Lakshmi Sundaram** manages the Coimbatore RS Puram store, **Arjun Menon** is
the app's product manager, **Salma Basheer** a data engineer, **Karthik** a store packer Divya shadows.
The problem: app orders that arrive with items missing, which cause refunds and complaints.
Fixed numbers (use, don't change; November 2026 is the month analysed):
- About 90,000 app orders a month (November 2026: exactly 90,000).
- 6,300 of them (7%) had at least one item missing at packing; refunds average ₹150 per affected order, so
  6,300 x ₹150 = ₹9,45,000 refunded in November.
- 1,800 support tickets in November were about missing items.
- The app's stock levels update from the store systems every 4 hours, so the app sells items a store has run out of.
- Three stores (Coimbatore RS Puram, Chennai Velachery, Chennai Anna Nagar) had 2,520 of the 6,300 affected
  orders (40%). These three stores packed 18,000 orders in November, so their rate was 14%; the other 35 stores
  packed 72,000 orders with 3,780 affected (5.25%).
- Most-missed categories: fresh vegetables and dairy, about 60% of missing items.
- Target agreed with Ramesh: cut the affected-order rate from 7% to 4% by March 2027.
- What Divya finds and recommends (lesson 10): update stock every 30 minutes for the 200 fast-selling items,
  let customers choose a substitute or refund at checkout, and give packers a "last few left" alert. Estimated
  saving if the rate falls to 4%: 3,600 affected orders a month at ₹150 = ₹5,40,000 a month (from ₹9,45,000).
- Data (lesson 9 schema, keep it exactly):
  `orders(order_id, store_id, order_date, customer_id, order_value)`,
  `order_items(order_id, sku, qty, status)` with status 'packed', 'missing' or 'substituted',
  `stores(store_id, store_name, city)`, `products(sku, product_name, category)`.
  An order is "affected" if it has at least one order_items row with status 'missing'. The double-counting trap:
  joining orders to order_items and using COUNT(*) counts items, not orders; COUNT(DISTINCT o.order_id) is right.
  In the lesson the wrong query returns 8,950 (missing item rows) instead of 6,300 affected orders.
- Things that go wrong to use: the AI summary of interview notes leaves out Karthik's point that packers can't see
  app stock; an AI chart summary says "missing items rose every week" when they didn't; an AI formula averages the
  whole column including blank rows; AI-drafted user stories with acceptance criteria like "the app should be fast";
  Divya nearly pastes a file with customer phone numbers into a public chat tool and masks it first.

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
Module 1, AI and the business analyst
1. `01-ai-business-analyst.md`, slug `ai-business-analyst`, keyword "ai business analyst". Introduce Kaveri Fresh,
   the team, the problem and the numbers, and Ramesh's ask. What a business analyst does (understand the problem,
   elicit and write requirements, analyse data, recommend, help the change land); which tasks AI speeds up (drafts,
   summaries, first-pass analysis, formulas, SQL, slides) and which stay with the analyst (choosing questions,
   reading people, checking, judgement, owning the recommendation). Will AI replace business analysts: answer
   honestly in a paragraph, without statistics. What the course follows.
2. `02-ai-tools-for-business-analysts.md`, slug `ai-tools-for-business-analysts`, keyword "ai tools for business
   analysts". The tool types: general chat models, AI in spreadsheets, AI in BI tools, meeting transcription and
   summary tools, diagram tools. What each is good and bad at. Data safety in detail (approved tools, masking, sharing
   structure or a sample, DPDP Act in plain words); Divya masks the phone numbers. A table: task, tool type, what to
   check.
3. `03-prompts-for-business-analysts.md`, slug `prompts-for-business-analysts`, keyword "prompts for business
   analysts". Prompting for analysis work: give role, context, the input, the output format and what to do when
   unsure; ask for assumptions and questions; paste the source and ask it to quote; iterate. Five reusable prompts
   from Divya's work (interview prep, summary of notes with quotes, user stories, formula help, SQL help), shown in
   full. Point to the free Prompt Engineering course on Varsity for depth.
Module 2, Requirements with AI
4. `04-requirements-gathering.md`, slug `requirements-gathering`, keyword "requirements gathering". Stakeholder
   map (Ramesh, Lakshmi, Arjun, Salma, packers, customers via tickets); preparing interview questions with AI and
   editing them; running interviews (AI can't); transcripts and summaries; the summary that dropped Karthik's point,
   and how Divya catches it by checking quotes; sorting tickets into themes with AI on a masked sample of 200 and
   checking a few by hand; turning findings into a requirements list (business, functional, non-functional).
5. `05-user-stories.md`, slug `user-stories`, keyword "user stories examples". User stories ("As a ..., I want ...,
   so that ...") and acceptance criteria (Given/When/Then); 5-6 real examples for the substitute-or-refund choice,
   the packer alert and the stock refresh; AI drafts, Divya fixes the vague ones ("should be fast" becomes a number);
   INVEST in brief; asking AI to find gaps and edge cases (item runs out after checkout, customer doesn't answer);
   a short BRD outline and what AI can draft in it.
6. `06-process-mapping.md`, slug `process-mapping`, keyword "process mapping". As-is process for an app order from
   order to delivery (steps as a numbered list or table with who does what); Divya shadows Karthik and finds steps
   the written SOP lacks; AI turns her notes into a swimlane outline and a to-be process; where AI's map was wrong
   (it assumed packers see app stock); gap analysis table (as-is, to-be, gap, change needed). Diagram tools can draw
   from text; check it with the people who do the work.
Module 3, Data analysis with AI
7. `07-ai-for-data-analysis.md`, slug `ai-for-data-analysis`, keyword "ai for data analysis". The analysis plan
   (questions first: how many, where, what, when); cleaning with AI help (duplicates, blanks, store names spelt two
   ways, dates as text); exploring with a chat model on a masked extract; the invented "rose every week" trend and
   checking it with a weekly count; the store table (3 stores at 14% vs 5.25%); rules: ask for the method, recompute
   key numbers yourself, keep a log of what you checked.
8. `08-ai-in-excel.md`, slug `ai-in-excel`, keyword "ai in excel". Using AI to write and explain formulas (COUNTIFS
   for affected orders per store, SUMIFS for refunds, XLOOKUP to bring in city, AVERAGEIFS); the formula that
   averaged blank rows and the fix; PivotTables for store x week; Copilot in Excel and Gemini in Sheets in general
   terms; checking AI formulas with a small hand-made test table; when to move to SQL (size, repeat jobs).
9. `09-text-to-sql.md`, slug `text-to-sql`, keyword "text to sql". Asking AI for SQL: give the schema and the
   definition of "affected order"; the wrong COUNT(*) query (8,950) and the right COUNT(DISTINCT ...) query (6,300);
   affected rate per store with a JOIN and GROUP BY; top missing categories; read every line, run on a small known
   sample, compare with a number you trust (6,300 from the ops report); never run UPDATE or DELETE from AI; ask
   Salma about table meaning. 3-4 queries in full, each line explained.
Module 4, Insights and career
10. `10-data-storytelling.md`, slug `data-storytelling`, keyword "data storytelling". From analysis to decision:
    the one-page memo for Ramesh (problem, finding, recommendation, cost of doing nothing, ask), with the real
    numbers; choosing one chart per point; AI in BI tools (Copilot in Power BI) for draft visuals and summaries, and
    checking every number it states; writing the headline as the finding; the presentation: what Ramesh asked and
    how Divya answered; what happened next (pilot in the three stores).
11. `11-how-to-become-a-business-analyst.md`, slug `how-to-become-a-business-analyst`, keyword "how to become a
    business analyst". Business analyst vs data analyst; skills (writing, questioning, process thinking, Excel, SQL,
    domain sense, AI tools with checking); a roadmap in stages (first 3 months, 6 months); three portfolio projects
    with free tools and public data; types of business analyst interview questions with outline answers (case,
    requirements, SQL, stakeholder conflict, AI use); optional certifications (IIBA named once); "where to go next":
    the free Prompt Engineering, AI Automation and AI Product Management courses on Varsity (no paid programme
    promotion in the text).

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
Run `python3 course-src/ba/qc_check.py <file>` on each file and fix everything it reports until it prints OK.
Also search your file for "streamline", "supercharge", "synergy" and "north star". Check every number in your
examples adds up and matches the fixed numbers. Don't run build.py, don't touch other files, don't commit. Then
re-read each lesson once as a sceptical editor: cut filler, check facts and cross-references to other lessons.

## Report back (short)
Per lesson: word count, checker output, any number or fact other lessons must match, anything you were unsure of.
