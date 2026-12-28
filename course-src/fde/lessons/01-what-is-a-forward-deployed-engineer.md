---
title: What Is a Forward Deployed Engineer?
slug: what-is-a-forward-deployed-engineer
summary: What a forward deployed engineer does, where the role came from, why AI companies are hiring for it now and what an FDE is responsible for.
seo_title: What Is a Forward Deployed Engineer? Role Explained
seo_desc: What is a forward deployed engineer? The FDE role in plain English: where it came from, why AI companies hire FDEs and what the engineer actually owns.
keyword: what is a forward deployed engineer
---
## The job in one sentence

A **forward deployed engineer** (FDE) is a software engineer who works closely with one customer, or a few, and gets the company's product to solve that customer's real problem in their own systems.

Each part of that sentence matters. An FDE writes and ships code, so this is an engineering job. The work sits close to the customer: in their office some weeks, on their calls and chat groups the rest of the time. And the finish line is a problem that has actually gone away. A feature that was released, or a demo that went well, doesn't count until someone at the customer is using it to do their work.

The phrase "forward deployed" is borrowed from the military, where it describes people stationed close to where the action is instead of back at base. For an engineer, base is the product team's office. Forward is wherever the customer's work happens: a hospital billing desk, a bank's loan operations floor, a warehouse with patchy Wi-Fi.

## What it looks like in practice

Say a hospital chain in Hyderabad buys an AI platform from a software company. The sales deck showed the AI reading insurance claim documents and filling in the claim form. The contract is signed for ₹40 lakh, and everyone is pleased.

Then the FDE arrives and finds out what the documents look like. Discharge summaries are photos taken on a phone, some sideways. Each insurer has a different form. One hospital in the chain uses a different billing system from the other five. The staff who file claims keep a notebook of "things this insurer always rejects", and none of it is written anywhere a computer can read.

None of this is a bug in the product. The product does what it was built to do. It just wasn't built for this hospital's photos, forms and notebook, and no product team could have built it that way in advance.

So the FDE sits with the claims staff for two days and watches them work. They write code that straightens and checks the photos before the model sees them. They turn the notebook into written rules. They connect the billing systems, start with the two insurers that make up most of the claims, and show the staff a rough version within the first fortnight. The staff point out what's wrong with it, and the FDE fixes that next.

A lot of the job is in that last step. An FDE shows unfinished work early, to the people who will use it, because they're the only ones who can say whether it helps.

## Where the role came from

Palantir, a US data software company, is the one that made the title well known. Its customers, many of them government agencies and large enterprises, had messy data spread across many systems and problems that couldn't be solved by handing over a login and a manual. So Palantir sent engineers to work inside those organisations. Internally, its forward deployed engineers were nicknamed "Deltas".

The idea underneath is older than the title. Companies that sell complex software have long sent technical people to make it work at the customer's end. What the FDE model added was the expectation that these people are strong engineers who write real code, make design decisions on the spot and report back to the product team what they learned.

## Why AI companies are hiring FDEs now

AI companies such as OpenAI and Anthropic, and many data and AI startups, now hire forward deployed engineers. The reason comes down to a gap.

Today's models are general. The same model can draft a legal notice, answer a question about a refund and write a SQL query. A customer's situation is the opposite of general. Their data sits in particular places, in particular formats, with particular gaps. Their process has exceptions that three people know about. Their definition of a correct answer may depend on a rule that changed last April and lives in an email.

Between "the model can do this kind of thing" and "our team now does this faster, and trusts the result" there's a lot of engineering. Someone has to find the right data and get permission to use it, decide what the model should see, connect it to the systems people already use, test it on real cases and handle the times it gets things wrong. A product team can't do that separately for every customer, and most customers don't yet have the in-house experience to do it alone.

That gap is where an AI deal most easily stalls. A demo runs on clean examples chosen by the seller. The deployment runs on whatever the customer has. An FDE is the person responsible for getting from one to the other.

## What an FDE owns

The easiest way to understand the role is to look at what lands on your desk and stays there.

First, **the problem definition**. Customers often ask for a solution ("we want a chatbot") when what they have is a problem ("our team spends all day answering the same four questions"). The FDE works out which problem is worth solving and agrees with the customer what "solved" will mean.

Second, **the working system**. That includes the integration code, the prompts, the data pipelines, the tests and whatever plain glue code holds them together. If it breaks on Saturday morning, the question comes to you, even when the cause is the customer's own server.

Third, **the outcome**. A system can run without errors and still fail because nobody uses it. The claims staff might not trust it, or it might save two minutes on a task and add three minutes of checking. An FDE watches for this and changes the design.

Fourth, **the message back home**. You see where the product falls short before anyone else does. If three customers need the same workaround, the product team should hear about it in a form they can act on. Lesson 11 covers how to do that.

An FDE doesn't own everything. Pricing and the contract usually belong to sales, and the core product belongs to the product team. But when the customer asks "is this going to work for us?", the honest answer has to come from you.

## Who tends to enjoy it

People who like this job usually like finding out how a business really runs, and don't mind that the answer is untidy. People who want long quiet weeks on one well-specified system often don't enjoy it, and that's a fair preference. Lesson 3 goes through a typical week, including the tiring parts.

The rest of the course follows the work in order: discovery, building, shipping and then the career itself. From lesson 4 you'll work through one customer case, a logistics company in Pune, from the first vague request to a system its support team uses.

## Try this before the next lesson

Pick a small business or office you know well: a coaching centre, a clinic, your college's admissions desk. Imagine they've just bought a general AI model and asked you to "make it useful". Write down one task their staff repeat every day, where the information for that task lives, and one exception that only an experienced person would know about. If you can't fill in all three, ask someone who works there. That conversation is the first thing an FDE does.

=== quick check
Q: An AI demo reads invoices perfectly, but fails on a customer's blurry, handwritten ones. Whose job is it to close that gap?
- The sales team's, since they ran the demo and closed the deal
* The FDE's, since it needs engineering around the customer's data
- The customer's, since the product already works on clean invoices
> The product working on clean examples doesn't solve the customer's problem. Getting it to work on their data is the FDE's job.

Q: Why does the spread of general-purpose AI models create a need for FDEs?
- Models change so often that customers need someone to install updates
- Models are too costly for customers to run without a specialist
* Each customer's data and workflow is specific, while the model is not
> A general model knows nothing about one company's formats, rules and exceptions. Fitting it to them takes engineering.

Q: An FDE's tool runs without errors, but staff at the customer have stopped opening it. What is the right view?
* It's still the FDE's problem, because the outcome hasn't been reached
- It's finished work, because the system does what the scope described
- It's a training issue, so the FDE should pass it to the customer's HR
> An FDE owns whether the problem goes away. Unused software hasn't solved it, however well it runs.
