---
title: How to Become a Forward Deployed Engineer
slug: how-to-become-a-forward-deployed-engineer
summary: A skills roadmap for students and working engineers, portfolio projects that show the right things, what the interviews test and a 30-day plan.
seo_title: Forward Deployed Engineer Roadmap and Interview Guide
seo_desc: A forward deployed engineer roadmap: skills for students and working engineers, portfolio projects, the interview loop and a 30-day plan.
keyword: forward deployed engineer roadmap
---
## What you're trying to prove

The Sahyadri Freight case took you from "we want an AI chatbot" to a narrow assistant that a support team can run. Hiring for FDE roles is mostly a search for someone who can do that whole arc. So a useful **roadmap** is a list of things you can show you've done, more than a list of technologies you've read about.

Three abilities carry most of the weight. You can build working software in a messy environment. You can find out what a customer needs, which is often different from what they asked for. And you can own the result, including the dull parts after the demo. Titles and duties vary between companies, so read each job description closely: some "FDE" roles are close to product engineering, and others are closer to pre-sales.

## The skills, in order

Start with plain engineering: one language well (Python is a common choice), HTTP and APIs, authentication, SQL, Git, the Linux command line and enough cloud to deploy a small service and read its logs. These come first because most problems in the field are ordinary ones, such as an expired token or a date in the wrong format.

Then add the AI layer: calling models, writing prompts, retrieval, tool calling and, above all, evaluation. Being able to say how you know a system works separates a serious candidate from someone with a nice demo.

The people skills come alongside, from the start. Practise asking questions before offering answers, writing a one-page summary that a non-engineer can follow, and saying "no, and here's what we can do instead" without getting defensive.

### If you're a student

You have time and little production experience, so build depth in the basics and then finish things. Deploy your projects where someone else can use them. Look for a real user with a real annoyance: a coaching class tracking fees in Excel, a college club answering the same queries on WhatsApp, a relative's shop reconciling orders by hand. A real person will change their mind, hand you bad data and use your tool in ways you didn't expect, which is the training you can't get from a tutorial.

An FDE role may not be open to you as a first job, since many employers want people who've run something in production. A software engineering, solutions or technical support role can be a sound way in.

### If you're a working engineer

You probably have the engineering. The gap is usually customer contact and ambiguity. Ask to join calls with users or clients, take an integration nobody wants, volunteer for on-call, and write the scope document for your next feature yourself. If you're at a services company, you may already have client exposure that's worth more than you think, so describe it in terms of problems you solved and decisions you made.

Be honest with yourself about the trade. The work can mean travel, odd hours around a customer's go-live, constant context switching and being blamed for gaps in a product you didn't design. Some excellent engineers would be miserable doing it, and that's worth knowing early.

## Portfolio: show a deployment

A to-do app with a chat box shows that you can follow instructions. A written account of a small deployment shows how you think, which is what the interviewer can't get from your code alone.

Pick one real problem and write two or three pages covering:

1. Who had the problem, and what they first asked for.
2. The questions you asked and how the scope changed.
3. Why you chose a script, a prompt, retrieval or an agent, and what you rejected.
4. How you tested it, including the failures you found.
5. What happened after people used it, and what you'd change.

Link the code and a short screen recording. Remove anyone's personal data, and get permission before naming the person or business. If the project failed, say why. A clear account of a wrong turn is more convincing than a story where everything went well.

One project done this way is worth more than five half-finished ones.

## The interview loop

Each company runs its own process, but expect some mix of four rounds.

**Problem decomposition.** You get a vague brief, such as "a hospital wants to cut missed appointments". The interviewer is watching whether you ask who's affected and what data exists before you design anything. Think aloud, choose one slice to build first and say what you're leaving out.

**Customer role-play.** The interviewer plays an unhappy or confused customer. Listen, restate the problem in their words, don't invent a promise to calm them down and end with a specific next step and a time for it.

**Coding.** Often practical: call an API, clean a messy file, join two data sources, handle the errors. Practise writing code that survives bad input, and still revise your data structures, because some companies ask standard coding questions.

**Past project deep dive.** You'll be asked why you made each choice, what broke and what you personally did. This is where your write-up pays off. Know your own numbers, and say "I didn't measure that" if you didn't.

## A 30-day plan

Thirty days won't make you an FDE from nothing. It's enough to produce one solid piece of evidence and practise the interviews around it.

In **week 1**, find a user and a problem. Sit with them while they do the task, collect sample data with their permission and write a one-page scope with a definition of done.

In **week 2**, build the roughest version that could work, then connect it to the real data source. Write 20 or 30 test cases from real examples and record how many pass.

In **week 3**, fix the worst failures, add logging and a fallback, deploy it and watch your user try it without coaching. Write down every moment they hesitate.

In **week 4**, write the case study and record the demo. Run two mock interviews with a friend: one decomposition and one role-play. Then apply, and keep improving the project while you wait.

If 30 days is too tight around exams or a full-time job, stretch it to 60 and keep the order.

## Try this now

Write the name of one real person with a repetitive problem you could help with, and three questions you'd ask them. None of the questions should mention AI. Send the message asking for half an hour of their time. That conversation is day one of your plan.

=== quick check
Q: Which portfolio piece tells an FDE interviewer the most?
- Five chatbot apps built from different tutorials
* A small tool for a real user, with a write-up
- A long list of certificates in AI frameworks
> A real user forces scoping, messy data and testing. The write-up shows your decisions, which tutorials mostly make for you.

Q: In a decomposition round you're told, "A school wants to use AI for parents." What should you do first?
- Propose a chatbot with retrieval over school notices
- List the models and tools you'd compare for it
* Ask what parents struggle with and who handles it
> The brief is vague on purpose. Finding the actual problem and the people involved comes before any design.

Q: A working engineer has strong coding skills and no customer exposure. What's the most useful next step?
* Join user calls and write the scope for a feature
- Learn another programming language in the evenings
- Solve more algorithm problems before applying
> The gap is dealing with people and vague needs, and only practice with real users closes it.
