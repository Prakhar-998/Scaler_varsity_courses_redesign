---
title: How to Become a Business Analyst: Skills and Roadmap
slug: how-to-become-a-business-analyst
summary: The skills a business analyst needs, how the role differs from a data analyst's, a six-month roadmap, portfolio projects and interview question types.
seo_title: How to Become a Business Analyst: A Roadmap
seo_desc: How to become a business analyst: skills, a six-month roadmap, three portfolio projects, interview question types and how it differs from data analyst.
keyword: how to become a business analyst
---
## Business analyst vs data analyst

Job titles vary between companies, so read the description as well as the title. In general, a **business analyst** works out what problem the business has and what should change. A data analyst works mainly with data to answer questions and report on what's happening. The work overlaps.

| | Business analyst | Data analyst |
|---|---|---|
| Typical question | What should we change, and what must it do? | What happened, where and how much? |
| Common outputs | Requirements, user stories, process maps, recommendations | Queries, dashboards, reports, analysis |
| Much of the day | Talking to stakeholders and writing | Working with data and checking it |

At Kaveri Fresh, Divya did both kinds of work. Counting the 6,300 affected orders is data analysis. Finding out from Karthik that packers can't see app stock, and turning that into a requirement, is business analysis. If you enjoy the first far more than the second, look at data analyst roles too.

## The skills to build

Clear writing comes first, because most of your work reaches people as a document. Good questioning is next: asking what happened the last time, who else is involved and what the exception looks like. Process thinking means seeing the steps, handoffs and failure points in how work gets done.

For data, learn a spreadsheet well (formulas, lookups, PivotTables), then enough SQL to filter, join and group. Domain sense means knowing how the business you're in earns and loses money, so that you know a ₹150 refund on 6,300 orders is worth chasing. You pick it up by reading company reports, asking colleagues and watching the work.

Use AI tools for drafts, summaries, formulas and queries, and check what they give you. Employers can't see your prompts in an interview, but they can ask how you knew an answer was right.

## A roadmap for six months

This assumes a few hours a week alongside study or a job. Go slower if you need to.

**Months 1 to 3: the basics.** Practise interviewing: pick a process near you, such as fee payment at college, and talk to two people who do it. Write up what you heard, draw the process and write five user stories with testable acceptance criteria. Alongside, learn spreadsheet formulas and PivotTables, then start SQL with `SELECT`, `WHERE`, `JOIN` and `GROUP BY`. At the end you should be able to explain a process map to someone who wasn't there and answer a counting question from two tables.

**Months 4 to 6: proof.** Build the portfolio projects below and write each one up. Practise explaining them aloud in five minutes. Start applying once one project is complete, because interviews show you what to fix next. If you're already working in operations, support or MIS, volunteer for requirements or reporting tasks in your current team. That is experience you can describe.

## Three portfolio projects

Each uses free tools and public or made-up data. Never use your employer's data without written permission.

1. **A requirements pack.** Choose a service you use, such as a canteen ordering system. Interview a few users, list requirements, write user stories with acceptance criteria and note two open questions. A free document and diagram tool are enough.
2. **A data analysis.** Take a public dataset, for example from the Indian government's open data portal, data.gov.in. Write three questions before looking, answer them in a spreadsheet or SQLite (a free database), and record how you checked the totals.
3. **A process improvement memo.** Map a process as it happens today, mark where it fails, propose a new version and write a one-page memo like the one in lesson 10.

In each, include a short note on where you used AI and what it got wrong. An interviewer learns more from "the summary dropped the main complaint and I caught it by checking quotes" than from a list of tool names.

## Business analyst interview questions

You can't predict the exact questions, but you can practise the types. Answer aloud, using a project of yours.

**Case.** "Returns on our site have gone up. What do you do?" Outline: confirm the definition and the time period, ask which products, places or customer types changed, list possible causes, say what data and people would test each, then say what you'd recommend once you knew.

**Requirements.** "A manager asks for a new dashboard. How do you start?" Outline: ask what decision it supports, who will use it, how often and what they do today. Agree a few measures and their definitions, sketch it and confirm with users before anything is built.

**SQL.** "Count the customers who ordered more than once last month." Outline: ask what counts as an order (are cancelled ones included?), then group the month's orders by customer, keep groups with more than one using `HAVING`, and count those groups. Say how you'd check the result.

**Stakeholder conflict.** "Sales wants a feature and operations says it's impossible." Outline: hear each separately, find the need behind each position, bring facts on effort and impact, offer options with trade-offs and name who makes the final call.

**AI use.** "How do you use AI in your work?" Outline: give one task, what you asked for, how you checked it and one mistake you caught. Mention how you protect customer data, such as masking it or using only approved tools.

## Certifications and where to go next

A certification isn't a requirement for practising these skills, and it doesn't replace a portfolio. If you want a professional one later, the International Institute of Business Analysis (IIBA) offers ECBA, CCBA and CBAP. Check its current requirements and see whether the jobs you want ask for them.

To go further, Varsity has free courses on [Prompt Engineering](/varsity/blog/free-courses/prompt-engineering/), for better results from chat models, [AI Automation](/varsity/blog/free-courses/ai-automation/), for turning repeated steps into workflows, and [AI Product Management](/varsity/blog/free-courses/ai-product-management/), for deciding what an AI product should do.

## Try this

Find three business analyst job descriptions. Paste them into a chat model without any of your personal details, and ask for the skills that appear in them, with the line each came from. Check those lines yourself. In a spreadsheet, rate yourself from 1 to 3 on each skill, pick the two weakest that matter most and write one task for each to finish this month.

=== quick check
Q: A fresher lists six AI tools on a résumé but has no project. What would help the most?
- Adding two more tools that appear in job postings
* A small project showing the work and how it was checked
- A paragraph explaining their interest in AI tools
> A project shows questioning, writing and checking. A list of tool names shows none of these.

Q: Which task is closest to a business analyst's core work?
* Agreeing what a new returns process must do
- Keeping the company's database servers running
- Writing the code for the returns screen in an app
> Business analysts work out what should change and what it must do. Servers and app code belong to engineering roles.

Q: In an interview you're asked why a report request came in. You weren't told. What is the best answer?
- Build the report first and ask about it afterwards
- Suggest the measures that similar reports often use
* Say you'd ask what decision the report will support
> The decision tells you which measures and level of detail are needed, and sometimes that no report is needed.
