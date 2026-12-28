---
title: How to Become a Prompt Engineer
slug: how-to-become-a-prompt-engineer
summary: What the prompt engineer role looks like today, which jobs use the skill, roadmaps for non-coders and developers, portfolio ideas, interview questions and a 30-day plan.
seo_title: How to Become a Prompt Engineer: An Honest Roadmap
seo_desc: How to become a prompt engineer: what the job looks like today, roles that use the skill, roadmaps, portfolio ideas, interview questions and a plan.
keyword: how to become a prompt engineer
---
## The job title and the skill

If you search for "prompt engineer" openings expecting many of them, you may be disappointed. Few companies hire for that title alone. Writing and testing prompts is one part of broader jobs, and employers usually want it alongside something else: code, a subject you know well, or a function such as support or marketing.

The skill still counts, because someone on a team has to turn "use AI for this" into a prompt that works on real inputs and can be checked. That was your role at Kesar Naturals: replies for Arjun's team, review tags, product descriptions and a returns summary for Ritu Sharma. None of those is a job called prompt engineer.

| Role | How prompting shows up | What you also need |
|---|---|---|
| AI engineer | System prompts, chains, retrieval, evaluation in an app | Programming, APIs |
| ML engineer | Prompts for labelling data, testing and comparing models | Machine learning, statistics |
| Product manager | Prototyping features, defining what a good answer is | User research, judgement |
| Content and marketing | Drafting in a brand voice, checking claims | Writing and editing |
| Analyst | Extracting and summarising from messy text | SQL or spreadsheets, domain knowledge |
| Support lead or agent | Reply drafts, escalation rules, quality checks | Knowing the customers |

Pick the row closest to where you already are. Adding prompting to a background you have is a shorter path than starting a new identity.

## A roadmap if you don't code

Start with the basics in this course: clear task and context, examples, output format and what to do when unsure. Practise on work you understand, because you can only judge an answer if you know what a right one looks like. A commerce student can test a model on invoice questions far better than on circuit design.

Next, learn to test. Keep a sheet of inputs, expected answers and results, and change one thing at a time. This habit separates you from people who only collect prompts.

Then learn the neighbouring skills: editing, spreadsheets, how to find and clean source documents for the context, and the safety basics from lesson 11. Reading simple JSON helps when you work with developers.

## A roadmap if you code

Learn the same fundamentals, then move into the application around the prompt. Call a model through an API and handle the system prompt and history yourself. Ask for structured output, parse it, validate it and retry on failure, as in lesson 7. Split large jobs into chains.

After that, build retrieval over a small document set and turn lesson 10's script into a test suite that runs whenever you change the prompt or the model. Then add tool use, with limits on what each tool can do and human approval for anything that can't be undone. At this point you're doing AI engineering, and prompting is one part of your week.

## Build a portfolio that shows testing

A list of fifty clever prompts shows little, since anyone can copy one and nobody can tell whether it works. One tested prompt says much more. Publish a small project with these pieces:

- the problem, in two or three lines
- the prompt, with its earlier versions
- a test set of 20 to 30 inputs with expected answers
- scores for each version and a failure log
- what still fails and how you'd handle it

Good projects are small and real: tagging reviews of a mobile app you use, answering questions from your college's published rules with quoted sources, or pulling dates and amounts from sample invoices. Use public or made-up data, and remove personal details.

A short note beside it might read: "Version 1 passed 18 of 25. Most misses were Hinglish. Adding two examples took it to 23. Sarcasm still fails, so those go to a person." An interviewer can ask you about every sentence of that.

## Interview questions and what a good answer covers

*"How would you improve a prompt that gives poor results?"* Ask to see failing inputs and the expected output first. Then describe grouping the failures, changing one thing, and rerunning the whole test set.

*"When would you use few-shot examples?"* When the format or a judgement call is hard to describe in words. Mention choosing varied examples, including edge cases, and the risk of the model copying them too closely.

*"How do you stop a model making things up?"* Say you can reduce it and not remove it: put the source in the context, allow "I don't know", ask for quotes, check facts in code and keep a person on high-risk answers.

*"What is prompt injection, and how would you handle it?"* Explain direct and indirect attacks, then say no wording stops them all. Talk about least privilege, output validation and approval before actions.

*"Is this a prompt problem at all?"* A good answer considers missing context, weak retrieval, a task better done with ordinary code, or an unclear definition of a right answer.

## A 30-day plan

About an hour a day is enough to finish with something to show.

| Days | Work | What you have at the end |
|---|---|---|
| 1 to 5 | Rewrite five prompts you use, adding context and format | Before-and-after pairs |
| 6 to 10 | Practise zero-shot, few-shot and step-by-step prompts on one task | Notes on what helped |
| 11 to 15 | Choose a project and collect inputs with expected answers | A test set of 25 |
| 16 to 22 | Test, fix one cluster at a time, log failures | Three or more scored versions |
| 23 to 26 | Try injection and odd inputs; developers add code checks | A list of known limits |
| 27 to 30 | Write it up and explain it aloud to a friend | A public project page |

If your friend can't follow why version 3 beats version 1, rewrite that part before you send it to anyone.

## Try this

Open three job descriptions for roles you'd want, in any of the rows above. Paste them into a chat model with this prompt: "List the skills these ask for. Quote the line for each, and don't add skills that aren't there." Check the quotes against the originals. Then circle the two skills you're missing that appear most, and put them in days 1 to 10 of your plan.

=== quick check
Q: A support executive wants to move into AI work. Which first step makes the most sense?
- Apply only to openings with "prompt engineer" in the title
* Build a tested reply prompt from support cases they know
- Memorise a large collection of prompts shared online
> Knowing the work lets them judge answers, and a tested project shows that. Openings with that title alone are few.

Q: Which portfolio piece tells an interviewer the most?
- Forty prompts for marketing, coding, study and travel
- One impressive answer from a model, shown as a screenshot
* One prompt with its test inputs, scores and known failures
> A test set and failure log show the prompt was checked on many inputs and that you know where it breaks.

Q: In an interview you're asked how to stop a chatbot inventing policies. What's the strongest answer?
* Supply the policy, allow "not sure" and verify the output
- Tell it in the system prompt that it must never be wrong
- Lower the temperature to zero so that it cannot make errors
> No single setting or instruction removes invented facts. Giving the source and checking the result reduces them.
