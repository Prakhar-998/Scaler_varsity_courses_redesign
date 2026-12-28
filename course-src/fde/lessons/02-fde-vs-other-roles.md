---
title: Forward Deployed Engineer vs Software Engineer
slug: fde-vs-software-engineer
summary: How a forward deployed engineer differs from a product software engineer, a solutions engineer, a consultant and a support engineer, and how to read a job description.
seo_title: Forward Deployed Engineer vs Software Engineer
seo_desc: Forward deployed engineer vs software engineer, solutions engineer, consultant and support engineer: what each owns and how to tell them apart in job ads.
keyword: forward deployed engineer vs software engineer
---
## One customer problem, five roles

Job titles in this area overlap badly. Two companies can use "forward deployed engineer" and "solutions engineer" for nearly the same work, and two others can use one title for very different work. The reliable way to tell roles apart is to ask what a person is on the hook for when things go wrong.

Picture a bank in Mumbai that has bought an AI product to help its staff check loan applications. Several kinds of people might touch that account.

| Role | Main goal | Works mostly with | Writes production code | Success looks like |
|---|---|---|---|---|
| Product software engineer | A product that works for all customers | Own product team | Yes | Features ship and stay reliable |
| Solutions or sales engineer | Help win the deal | Prospects and sales | Rarely, mostly demos | The customer signs |
| Consultant | Advise on what to change | Customer leadership | Usually not | The recommendation is accepted |
| Support engineer | Fix what's broken | Customers, through tickets | Sometimes, small fixes | Issues are resolved quickly |
| Forward deployed engineer | Make it work for this customer | Customer users and own product team | Yes | The customer's problem goes away |

Treat the table as the usual pattern. Real jobs bend it, especially in small companies where one person does three of these.

## Forward deployed engineer vs software engineer

Both are software engineers. Both write code, review it, debug it and get paged when it fails. The difference is in where the requirements come from and who the code is for.

A product engineer at the AI company builds the document-reading feature that every customer will use. Their requirements usually arrive filtered: a product manager has talked to many customers, picked what matters and written it down. They can spend time on a clean design because the code will live for years and thousands of people will depend on it.

The FDE on the bank account gets the requirements raw. A credit officer says the tool is "useless for self-employed applicants", and the FDE has to find out what that means. It might turn out that those applicants send three years of tax returns where salaried ones send three payslips, and the tool only looks for payslips. The FDE writes the code that handles it, this week, for this bank.

That changes what good engineering means. A product engineer asks whether a design will hold for every customer. An FDE asks whether it solves this customer's problem safely and can be maintained by whoever takes it over. A 60-line script that reshapes the bank's export can be exactly right. The same script copied into ten customer accounts and edited differently in each is a mess that someone will pay for, so a good FDE notices when a one-off should become a product feature.

The other difference is time. Product engineers can usually protect a few hours of focus. FDEs share their calendar with the customer's, and the customer's urgent problem rarely waits for a convenient moment.

## FDE vs solutions or sales engineer

A solutions engineer (some companies say sales engineer) works before the sale. When the bank is still comparing three vendors, they run the demo, answer the security questionnaire and build a small proof of concept to show the product can handle loan files. It's skilled technical work, and it takes real judgement about what to promise.

It usually ends around the signature. The FDE takes over, or in some companies joins just before, and has to make the proof of concept survive real volume, real permissions and real users. A demo can skip the applicant whose name is spelt three different ways across three documents. The deployment can't.

## FDE vs consultant

A consultant studies the bank's loan process, interviews teams and recommends changes, often with good reason: sometimes the process is the problem and no software will fix it. The usual deliverable is a report or a plan that someone else carries out.

An FDE also studies the process and will sometimes say "don't build this". But the FDE's deliverable is a running system. If the recommendation was wrong, they find out themselves, a few weeks later, when the thing they built doesn't help. That feedback keeps their advice practical. It also means they have less room to stay at the level of strategy.

## FDE vs support engineer

A support engineer handles problems after something is live: a login fails, an upload times out, an answer looks wrong. They work through tickets, reproduce faults, apply fixes or workarounds and pass real bugs to the product team. They see many customers and need to be quick and methodical with each.

An FDE goes deeper into fewer accounts and is responsible for building the thing in the first place. In practice the line blurs for a while after launch, when the FDE is still answering "why did it say this?" messages. A healthy deployment hands routine issues to support, with a runbook that says what to check. Lesson 10 covers that handover. An FDE who never hands anything over ends up as the bank's private help desk and can't take on the next customer.

## Reading a job description

Since titles are loose, read the duties. These questions usually settle what a role really is.

Ask what share of the week is writing code, and whether that code runs in production. If the answer is mostly demos and slide decks, it's closer to solutions engineering, whatever the title says. Ask when you join an account: before the contract, after it or both. Ask how many customers one engineer handles at a time, since two deep deployments and twelve light ones are very different jobs. Ask how much travel or on-site time is expected. Finally, ask how field feedback reaches the product team. If nobody has a clear answer, you may spend your time building the same workaround again and again.

None of these roles ranks above the others. They suit different people. If you most enjoy designing a system that will be used for years, product engineering will likely suit you better. If you like talking to the person with the problem and fixing it for them, look at FDE roles. Plenty of engineers move between the two, and each side is better for having done the other.

## Try this before the next lesson

Find three job postings for "forward deployed engineer" on any job site. For each one, highlight every line about building and running code in one colour, and every line about demos, sales or advice in another. Then decide which row of the table each posting is closest to. Note one question you'd ask in the interview to confirm your guess.

=== quick check
Q: A role involves building demos for prospects and ends once they sign. The posting calls it "FDE". What is it closest to?
- A consultant, because the person advises the customer on changes
- A support engineer, because the person answers technical questions
* A solutions engineer, because the work is mainly to win the deal
> Judge a role by what it's responsible for. Demos that stop at the signature are pre-sales work, whatever the title.

Q: A bank needs its odd export format handled this week. What is the most sensible FDE response?
* Write a small, clear script now, and flag it if others need it too
- Wait for the product team to add the format in a later release
- Fork the whole product so the bank can have its own version of it
> An FDE solves the customer's problem now, safely, and watches for one-off work that should become a product feature.

Q: What most separates an FDE's daily work from a product software engineer's?
- The FDE writes code that does not need reviews or testing
* The FDE gets requirements first hand from one customer's users
- The FDE spends the week advising and leaves the code to others
> Both engineer software. The FDE hears the raw problem from the people who have it and builds for their situation.
