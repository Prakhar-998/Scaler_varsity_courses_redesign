---
title: Deploying AI Agents and Careers in Agentic AI
slug: deploying-ai-agents-careers
summary: What it takes to run an agent for real users: a launch checklist, cost per successful task, observability and a gradual rollout. Then the roles that use these skills, what to learn and what to build next.
seo_title: Deploying AI Agents to Production and Agentic AI Careers
seo_desc: How to deploy AI agents safely: a launch checklist, cost control, observability and gradual rollout, plus agentic AI roles, skills and portfolio projects.
keyword: deploy ai agents
---
## From demo to production

A demo agent runs a handful of times, for you, on tasks you picked. A production agent runs thousands of times, for strangers, on tasks you never imagined. Someone will paste a whole email thread into it. Someone will ask it in Tamil. Someone will try to get it to give them a refund they aren't owed.

Most of what it takes to survive that you've already met: a test set and pass rates (lesson 10), and guardrails enforced in code (lesson 11). This lesson covers the rest of the engineering around them, and then what these skills mean for your career.

## A launch checklist

Before real users touch your agent, you should be able to tick every item on this list. Each one is there because skipping it causes a specific, common kind of failure.

1. **A written scope.** What the agent does, what it doesn't, and what it says when asked something outside that. Without one, it tries to help with everything.
2. **A test set and a target score agreed in advance.** If you decide the bar after seeing results, the bar tends to move to wherever the results landed.
3. **Guardrails in code.** Limits, argument checks and approval for risky actions, as in lesson 11.
4. **Budgets per run.** Maximum steps, time and spend, so one confused run can't cost what a thousand normal ones do.
5. **Logging of every run,** with personal data masked or stored according to your privacy rules. You can't fix what you can't see.
6. **A fallback.** When the model provider is down or the agent gives up, the user should land somewhere useful: a person, a simpler fixed flow, or at least a clear message and a ticket number. Retrying forever or returning nothing are both worse.
7. **A kill switch and someone on call.** If refunds start going out wrong, you need to stop the agent in one step, and a named person needs to know it's their job.

## Cost per successful task

Agents make many model calls per task, and each call resends the growing history, so cost needs watching. The trap is measuring the wrong number.

Cost per call is easy to see on your provider's bill, but it misleads. What you care about is **cost per successful task**: everything you spent, including retries and the cost of handling failures, divided by the number of tasks the agent actually got right.

Here's a made-up example to show why. Model A costs ₹1 per task and succeeds 80% of the time. Model B costs ₹2 per task and succeeds 90% of the time. A looks like the obvious choice at half the price. But every failure gets handed to a support person, and their time costs about ₹30 per ticket. Over 100 tasks, A costs ₹100 plus 20 failures at ₹30, which is ₹700, for 80 successes: about ₹8.75 each. B costs ₹200 plus 10 failures at ₹30, which is ₹500, for 90 successes: about ₹5.56 each. The model that's twice as expensive per call is cheaper where it counts. Your numbers will differ; the point is to do the sum with your own.

Once you're measuring the right thing, the usual ways to bring it down are these. Use the smallest model that passes your tests for each step, and save the strong one for the hard decisions. Keep context short by trimming tool results and summarising old steps (lesson 5). Cache answers that don't change, like a lookup of the returns policy. And cap steps, so a stuck agent can't keep spending.

## Observability: seeing what it did

**Observability** means that for any run, you can answer "what did the agent do, and why?" without guessing. At minimum, record the input and final output, every model call with its token count and time taken, every tool call with its arguments, result and any error, and which version of the prompt, tools and model was in use.

That last one is easy to forget. When success drops on a Wednesday, the first question is "what changed?", and you can only answer it if every run is tagged with its versions.

Most agent frameworks and several specialist tools can show a run as a **trace**, a timeline of each step that you can click into. Whatever you use, set aside time every week to read a sample of real runs. They'll show you failures your test set never thought of.

## Roll out in stages

Don't switch an agent on for everyone at once. Go in stages, and only move to the next one when the numbers say so.

Start in **shadow mode**. The agent runs alongside the current process and makes its decisions, but none of them take effect. Your support team handles tickets as usual, and you compare what the agent would have done with what they actually did. This is the safest way to measure quality on real traffic, because nobody is affected if it's wrong.

Next, a small rollout. The agent now acts for real, but only for a small share of users or for one team. Watch success, cost and escalation rates closely. Then expand step by step while those numbers hold.

Throughout, keep every prompt, tool definition and model choice under version control, so that if a change makes things worse you can go back to the last good version in minutes instead of trying to remember what the prompt used to say.

## Careers that use these skills

You'll see agentic AI skills asked for in several kinds of roles. Titles vary a lot between companies, so read the job description, not the title.

| Role | What the agent work looks like |
|---|---|
| AI engineer or software engineer working on AI features | Builds agents into products: tools, retrieval, prompts, evaluation, deployment |
| Forward deployed engineer | Works inside a customer's business to take an AI system from demo to daily use |
| ML engineer | Trains, fine-tunes, evaluates and serves the models that agents run on |
| AI product manager | Decides where an agent fits, how much it may do alone and how success is measured |
| Automation or operations engineer | Uses agents and workflows to automate processes across business tools |

The skills underneath are mostly ordinary engineering skills, used carefully. Solid Python and comfort with APIs and JSON come first. Then: one LLM SDK well enough to build the lesson 7 loop from memory, writing tool definitions and prompts that are specific and testable, building evaluation sets and reading traces to debug, enough SQL to work with real data, and enough cloud basics to deploy a small service and keep its secrets safe. Clear writing matters more than people expect, because so much of this work is writing instructions, rubrics and explanations of trade-offs.

## What to build for a portfolio

A course certificate shows you finished a course. Projects show you can do the work. Interviewers for these roles tend to ask why you made a design choice, what failed and how you know it works, and a good project lets you answer all three.

Three project ideas, each small enough to finish:

1. **A document assistant with citations.** Answer questions from a set of PDFs you care about, such as your university's academic rules or a company's HR policies, and cite the page for every answer. Build a 30-question test set and report how often the answer and citation are both right.
2. **An expense sorter with approval.** Read a bank statement exported as CSV, categorise each transaction, flag anything unusual, and ask you to confirm before writing anything to your budget sheet. This shows tool design, guardrails and human-in-the-loop in one project.
3. **An issue triager for a code repository.** Read new GitHub issues, label them, find likely duplicates and draft a first reply. Compare its labels with a person's labels on 50 past issues.

For each one, write a short README that covers the problem, why you chose an agent or a workflow, your guardrails, your evaluation results with real numbers, and what still fails. Most people leave out that last part, and it's often what makes an interviewer take the project seriously.

## Try this

Take the task you listed in lesson 1, or the shopping agent from lesson 7, and write a one-page launch plan for it. Go through the seven checklist items and write one or two lines for each: what the scope is, what score it must hit, which actions need approval, what the budget per run is, what gets logged, what the fallback is, and who would press the kill switch. Then write what you'd watch during shadow mode, and the numbers that would convince you to move to a small rollout.

=== quick check
Q: Your new refund agent will run in shadow mode for two weeks. What happens to its decisions?
- They apply to a small share of customers so you can compare
- They take effect, but a person reviews a sample every day
* None take effect; you compare them with what people decided
> In shadow mode the agent decides but never acts, so nobody is affected while you measure its quality on real traffic.

Q: Model X is cheaper per call than Model Y, but fails more often on your tasks. What should you compare?
- The price per call that each provider lists on its website
* Total cost per successful task, including handling failures
- How each model scores on the provider's public benchmarks
> Failures cost money too, in retries and in people's time. A cheaper model can cost more per task it gets right.

Q: The model provider has an outage and your support agent can't run. What should users get?
* A hand-over to a person or a simpler fixed flow
- A loop that keeps retrying the model until it works
- An empty reply, so nothing wrong is said to the user
> A planned fallback keeps users served. Endless retries waste money and time, and an empty reply leaves them stuck.
