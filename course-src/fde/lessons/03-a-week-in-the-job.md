---
title: A Week as a Forward Deployed Engineer: Work and Skills
slug: a-week-as-a-forward-deployed-engineer
summary: A realistic week in the life of a forward deployed engineer, the technical and people skills the job uses, and the downsides worth knowing before you choose it.
seo_title: Forward Deployed Engineer Skills: A Week in the Job
seo_desc: Forward deployed engineer skills seen through a realistic week: discovery calls, debugging, demos and hard conversations, plus the downsides of the job.
keyword: forward deployed engineer skills
---
## A week on one account

No two FDE weeks look alike, so treat this one as an example. The customer is an insurance company in Gurugram. Your company's AI product is meant to help their claims team read motor claim files and draft a first assessment. You're five weeks in, with a second, quieter account on the side.

**Monday** starts with a 9:30 am call with the claims head. She says the drafts are "mostly wrong". You ask for examples, and by noon you have eleven claim numbers. You read all of them. Seven are fine apart from wording. Four have the same fault: when a garage estimate is a scanned table, the parts and labour columns get mixed up. "Mostly wrong" was really one bug that hurt badly whenever it showed up.

**Tuesday** is code. You reproduce the fault, try two ways of reading the tables and write a check that flags any estimate where the line items don't add up to the total. The flag matters as much as the fix, because a draft that says "I couldn't read this table" is far safer than one that invents a number. In the afternoon the customer's IT team says your access to the claims database expires on Friday and needs a fresh approval. You file the form before you forget.

**Wednesday** you're at their office. You sit beside an assessor and watch her work through six files. She opens the policy document in one window, the photos in another and a spreadsheet of past garage rates that nobody had mentioned to you. She checks that spreadsheet on every claim. This is the most useful hour of your week, and you'd never have got it from a call.

**Thursday** is split. The other account has a failed nightly job, which takes the morning: their vendor changed a date format without telling anyone. After lunch you write to your product team about the table problem, with two sample files (with personal details removed), what you did about it and how many claims it affects.

**Friday** you show the claims head the new drafts. Nine of the eleven are right, and two are flagged as unreadable. She's pleased, then asks whether it can also detect fraud. It can't, not as scoped, and you say so, then offer to note it for a later conversation with a clear list of what that would need. You end the day writing down what changed, what's pending and who owes whom an answer.

## The technical skills

The week used a wide spread of **forward deployed engineer skills**, and only some of them are about AI.

You need to be a solid general programmer, usually in Python and SQL, with enough comfort in a web stack to put a simple screen in front of a user. You need to read other people's systems quickly: an unfamiliar API, a database with columns named `flag_2`, a log file at 11 pm. Debugging matters more than clever design, because in the field you're often the only person who can trace a fault from the screen back to the source file.

On the AI side you need to know how to write and test prompts, how to give a model the right documents, when a tool call is better than asking the model to guess, and how to measure whether answers are good. Lessons 6 to 9 work through these. You also need the basics of deployment and security: environments, secrets, access rights, monitoring and what you're allowed to do with customer data.

Depth in every one of these isn't required on day one. Being able to learn the next one in two days, while the customer is waiting, counts for more.

## The people skills

The claims head didn't send a bug report. She said "mostly wrong". Turning a complaint into something testable is a skill, and it starts with asking for examples instead of defending the product.

Watching is another one. People can't tell you everything they do, because much of it has become habit. The garage rate spreadsheet was so obvious to the assessor that she never thought to mention it.

Saying no, clearly and early, protects everyone. An FDE who agrees to fraud detection on Friday to keep the room happy will be explaining a missed promise a month later. The useful version of no includes what you can do, what the other thing would take and who needs to decide.

Writing may be the most underrated of the lot. Your customer, your manager and your product team each see a slice of the work. A short note after every meeting, saying what was agreed and by whom, prevents most arguments about what was promised.

## The downsides

The job has real costs, and you should know them before you apply.

**Context switching** is constant. You can be deep in a table parsing bug when the other account breaks. Many engineers find this draining, and it doesn't fully go away with practice.

**You'll be blamed for product gaps.** When the model misreads a scan or a feature doesn't exist, the customer's frustration lands on the person in the room. You didn't build the gap, but you have to own the conversation about it without trashing your own company or making excuses.

**Travel and odd hours** come with many of these roles. How much depends on the company and the customer, so ask. A go-live week can easily run into the weekend.

**The work can feel unfinished.** Some of your code is a one-off that gets replaced. Some projects stall because the customer's sponsor moves to another department, and no amount of good engineering fixes that.

**You may go wide at the cost of depth.** A year spent on integrations and customer calls is valuable, but it won't teach you what a year on one large system would. Decide what you want to learn and make time for it.

In return you see quickly whether your work helps, you learn how whole businesses run and you get practice at judgement that many engineers meet much later in their careers. Whether that trade is good depends on what gives you energy.

## Try this before the next lesson

Think of the last vague complaint you heard, such as "the app is slow" or "the timetable never works". Write three questions that would turn it into something you could test. At least one should ask for a specific example, and one should ask what the person was trying to do at the time. If you can, ask them and see how different the real problem is from your first guess. Lesson 4 builds on exactly this skill.

=== quick check
Q: A customer says your tool "never gets the dates right". What should you do first?
* Ask for a few real examples and check what they have in common
- Explain that the product has passed its tests on date handling
- Rewrite the date parsing code so it covers more formats at once
> A complaint becomes fixable once you can see real cases. Defending the product or rewriting code first means guessing.

Q: Why is sitting beside a user often worth more than another status call?
- It shows the customer's managers that the vendor is working hard
- It lets you gather data without asking for any access approval
* People leave out habitual steps when they describe their own work
> Routine steps, like checking a side spreadsheet, rarely get mentioned. You find them by watching.

Q: In a Friday demo, the customer asks for a feature outside the agreed scope. What is the best reply?
- Agree to it now, and work out the details with your team later
* Say it's not in scope, what it would need and who has to decide
- Say the product can't do it, and move on to the next agenda item
> A clear no with a path forward keeps trust. A quick yes creates a promise you may not be able to keep.
