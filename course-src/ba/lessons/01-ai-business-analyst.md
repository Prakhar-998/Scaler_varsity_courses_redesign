---
title: AI Business Analyst: What Changes and What Doesn't
slug: ai-business-analyst
summary: Meet Kaveri Fresh and its missing-items problem, then see which parts of a business analyst's work AI speeds up and which stay with you.
seo_title: AI Business Analyst: What the Role Involves
seo_desc: What does an AI business analyst do? See which tasks AI speeds up, which judgements stay with you, and the worked case this free course follows.
keyword: ai business analyst
---
## A grocery order with things missing

**Kaveri Fresh** is a fictional grocery chain with 38 stores in Chennai and Coimbatore. It also has a home delivery app, and app orders are packed by staff in the stores. A customer orders tomatoes, curd, rice and soap at 6 pm. The bag arrives with the rice and soap. The tomatoes and curd are refunded, dinner plans change and the customer writes to support.

This happens a lot. November 2026 is the month the team looks at:

| November 2026 | Figure |
|---|---|
| App orders | 90,000 |
| Orders with at least one item missing at packing | 6,300 (7%) |
| Average refund for each affected order | ₹150 |
| Total refunded (6,300 × ₹150) | ₹9,45,000 |
| Support tickets about missing items | 1,800 |

**Divya Raman** is a business analyst at Kaveri Fresh with two years in the role, mostly spent on Excel and requirements. **Ramesh Iyer**, the head of operations and sponsor of the project, gives Divya the problem. Ramesh's ask is short: find out why this happens and what we should change, and use AI tools where they help. Together they agree a target of cutting the affected-order rate from 7% to 4% by March 2027.

You'll meet others as the course goes on. Lakshmi Sundaram manages the RS Puram store in Coimbatore. Arjun Menon is the app's product manager, Salma Basheer is a data engineer and Karthik packs orders in one of the stores.

## What a business analyst does

A **business analyst** works out what a business problem is and what has to change to fix it. The work has five parts, and Divya will do all of them on this one problem.

First, understand the problem: what goes wrong, for whom, how often and what it costs. Second, elicit requirements, which means drawing out what people need by asking, watching and reading, then writing it down clearly enough to build. Third, analyse data to test what people told you. Fourth, recommend a change, with its cost and its expected effect. Fifth, help the change land, because a new packer screen that nobody has been trained on fixes nothing.

Skipping a part has a price. If Divya jumps from "items are missing" to "the app needs better stock data", Kaveri Fresh could spend months on a data project when some of the trouble sits on the shelf or at checkout. A requirement nobody asked about, such as what packers can see on their screens, never gets built.

## Where AI helps

An **AI business analyst** is a business analyst who uses AI tools inside this same work. The tools are good at first drafts and at turning one form of material into another.

Divya can ask a chat model (ChatGPT, Claude or Gemini, for example) for a list of interview questions for a store manager, then cut and edit it. After an interview it can turn rough notes into a summary. It can draft user stories from a list of findings, propose an Excel formula, write a first SQL query or outline five slides for Ramesh. In each case Divya starts by editing something, which is often quicker than starting from a blank page.

The speed comes with a catch. A model produces likely-sounding text, and its output varies from run to run. It can report a rise in a data file that isn't there, or write a query that counts items when you meant orders. Both look finished. Nothing on the screen marks them as wrong.

## What stays with you

Choosing the questions stays with Divya. A model can suggest twenty, but it doesn't know that RS Puram gets its vegetables late in the day unless someone has told it. Reading people stays too. When a manager says "stock is mostly fine" and looks away, an analyst notices and asks again.

Checking is the analyst's job, every time: the quote against the notes, the total against the source file, the formula against a few rows counted by hand. So is judgement about what matters. A complaint raised once by one packer can matter more than a theme raised forty times. And the recommendation belongs to Divya. When Ramesh asks why Kaveri Fresh should spend money on a change, "the tool suggested it" is no answer.

| Task | AI can | Divya still does |
|---|---|---|
| Interviews | Draft questions | Ask, listen, follow up |
| Notes | Summarise | Check against what was said |
| Data | Propose formulas and queries | Verify the numbers |
| Recommendation | Draft the memo | Decide, and defend it |

## Will AI replace business analysts?

Some of the tasks that used to fill a junior analyst's week, such as tidying notes and writing first drafts, take less time now. An analyst whose whole value is producing documents has reason to adapt. The harder parts of the job are finding out what's really happening, getting people with different interests to agree and being accountable for a recommendation. A model can't stand beside Karthik at a half-empty shelf or be answerable to Ramesh. Nobody can promise how the role will look in a few years. The sensible response is to use the tools well and get better at the parts that need you.

## What this course follows

The course stays with Divya and this one problem. You'll pick AI tools and keep data safe (lesson 2) and write prompts for analysis work (lesson 3). Then you'll gather requirements, write user stories and map the packing process. After that come the order data in Excel and SQL, a one-page memo for Ramesh and, in lesson 11, how to become a business analyst.

## Try this

Pick a small problem you've seen, such as food orders arriving late at your college canteen. In a doc, write what goes wrong, for whom, how often and what it costs, marking each figure as counted or guessed. Then ask a chat model for ten questions to investigate it. Delete the weak ones, add two that only someone who has seen the place would ask, and count the events for a few days in a spreadsheet.

=== quick check
Q: A clinic manager asks why patients miss appointments. An AI tool gives a neat list of likely reasons. What should the analyst do next?
- Send the list to the manager as the findings of the study
* Test the reasons against patients, staff and clinic records
- Ask the tool to rank the reasons, then build for the top one
> The list is a set of guesses about clinics in general. Only people and records at this clinic can show which reasons apply.

Q: Which task in a returns project is the safest one to hand to AI first?
- Deciding which change the company should pay for this year
- Judging whether a warehouse lead is holding something back
* Drafting interview questions that you will then edit
> A draft list is cheap to check and fix before anyone sees it. The other two need judgement and accountability.

Q: An analyst's summary says refunds cost ₹4,00,000 last month, a figure an AI tool produced from a file. What is the right step?
* Recompute the total from the file before sharing it
- Share it, since tools add up numbers without errors
- Round it down so that any error matters much less
> A model can state a wrong number with full confidence. Recomputing from the source is quick and protects the decision.
