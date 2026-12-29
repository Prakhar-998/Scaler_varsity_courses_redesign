---
title: What Is an AI Product Manager?
slug: ai-product-manager
summary: What an AI product manager does, how AI products differ from ordinary software and what stays the same, using a home-services app called GharSeva.
seo_title: AI Product Manager: What the Role Involves
seo_desc: What does an AI product manager do? See how AI products differ from ordinary software, what stays the same, and who you'll work with on a real case.
keyword: ai product manager
---
## Meet GharSeva

All eleven lessons in this course follow one team. **GharSeva** is a fictional home-services app in Hyderabad and Bengaluru. Customers use it to book electricians, plumbers, AC technicians and carpenters. It takes about 60,000 bookings a month, or about 2,000 a day. A team of 40 support agents handles about 1,500 chats a day.

About 18% of jobs need a second visit. That is roughly 10,800 jobs a month, mostly because the wrong professional, the wrong part or the wrong time estimate was booked. A customer picks "AC service", the technician arrives, finds a failed part they aren't carrying and comes back two days later. The customer takes another half day off, and GharSeva loses about ₹250 in margin and goodwill.

**Sneha Reddy** is a product manager at GharSeva. She has shipped ordinary features such as saved addresses and a new payment screen, and she now leads the company's first AI work. She works with Arvind Rao, the engineering lead, Farah Khan, a data scientist, and Meera Iyer, the designer. The CEO, Vikram Nair, has asked for "AI in the app this quarter".

## What the role is

An **AI product manager** is a product manager responsible for a product or feature whose behaviour comes partly from a machine learning model. Sneha's job is still to choose a problem worth solving, decide what to build, get it shipped and check that it helped.

Vikram's sentence is a good test of the role. It names a technology and a date, and no customer problem. A PM who takes it as given might ship a chat bubble that says "Ask me anything", announce it in the quarter and leave second visits at 18%. Sneha's first move is to ask what Vikram wants to be true by the end of it. Fewer repeat visits is an answer she can work with.

The feature she ends up shipping is **Smart Describe**. The customer describes the problem in words, voice or a photo. AI suggests the service type, the likely issue, the parts the professional should carry and a price range. The customer confirms or edits before booking.

## How AI products differ

On the payment screen, Sneha could write down exactly what should happen: tap "Pay", and the amount is charged once. A tester checks it, and it behaves the same tomorrow. Smart Describe is different in five ways.

The output is **probabilistic**, which means the same input can give different results and a wrong answer can sound as sure as a right one. A customer writes "water dripping from the AC indoor unit". One reply may suggest a blocked drain pipe and another a gas leak in the cooling circuit. Sneha has to plan for the wrong one: what the customer sees, how they correct it and what it costs.

It depends on data. The model knows about air conditioners in general. It doesn't know which parts GharSeva's technicians ended up replacing in Hyderabad flats unless the company gives it that information, and the records may be patchy. "Fixed, done" in a job note teaches nothing.

It costs money each time it runs. Saving an address is close to free once built. A model call is billed, and longer text and photos cost more. GharSeva's planning figure works out to about ₹1.00 per booking, which lesson 8 calculates in full.

Testing becomes part of the spec. "Suggest the right service" can't be checked unless someone writes example problems and the answers that count as right. These repeatable tests are called evals. The free AI Evals course on Varsity covers them in depth, and here you'll see the parts a PM has to own.

The ground also moves faster. A hosted model can be updated or withdrawn by its provider, and a cheaper one may appear halfway through your project. Behaviour that passed last month needs testing again after a switch.

## What stays the same

Most of the job is familiar. You talk to users and watch them work. You find the problem behind the request. You trade scope against time, say no to good ideas and measure whether anything changed.

Sneha still has to learn that a customer in Kukatpally types in Telugu, that many people can't name the broken part and that some will skip any form longer than two questions. No model tells you this unprompted. A PM who spends the first month comparing models and none of it with customers will build a confident answer to the wrong question.

The hardest trade-offs are product ones too. Should the price range be narrow and sometimes wrong, or wide and less useful? Is it acceptable to add three seconds to booking to get a better parts list? Engineers can say what each option takes. Someone has to choose, and write down why.

## Who you work with

AI work pulls more people in earlier than a payment screen does, and each of them needs something specific from Sneha.

| Partner | What Sneha brings them | What she needs back |
|---|---|---|
| Arvind (engineering) | The user flow, speed and cost limits, what happens on failure | Effort, risks, a way to switch the feature off |
| Farah (data science) | Examples of right and wrong answers, which mistakes matter most | What the data can support, how quality is measured |
| Meera (design) | When the suggestion may be wrong | Screens that let customers check and correct it |
| Legal | What is collected (photos, voice), why and for how long | Consent wording and limits on use |

Support agents and the professionals belong on the list as well. Agents hear the complaints first. A technician who doesn't trust the parts list will ignore it, and then the best suggestion in the world saves no visits.

One thing Sneha can't hand to anyone is the definition of acceptable. Farah can report that suggestions were right in some share of test cases. Sneha has to say whether that is good enough to ship, and which kinds of wrong are never allowed. A customer who types "I can smell gas near the stove" must get an emergency message, whatever the model thinks about appliance repair.

## What this course follows

You'll take Smart Describe from idea to launch. This module picks the use case and the strategy. The second writes the PRD, tests a prototype and designs the screens. The third covers metrics, costs and launch. The last deals with responsible AI and how to move into this work yourself. You don't need to code.

## Try this

Open an app you use often and pick one feature that seems to rely on AI, such as photo search or suggested replies. In a doc, write the user problem it solves in one sentence. Then answer four questions: what does a wrong answer look like, can the user notice it, what data would the feature need, and what would you test before release? Ask a chat model to challenge your answers, and keep only the objections you agree with.

=== quick check
Q: A CEO asks for "AI in our library app by March". What should the PM do first?
- Compare hosted models to see which one suits a library app
* Ask which reader problem should be smaller by March
- Add a chat assistant early so there is time to improve it
> The request names a technology and a date. Without a problem, there's nothing to judge a model or a feature against.

Q: A recipe app's AI gives a different shopping list for the same dish on two tries. What does this mean for the PM?
- The model is broken and should be swapped for another one
- The feature can't be tested, so it has to ship on trust
* The spec must say which variations are acceptable
> Model output can vary from run to run. The PM has to define what counts as right and which mistakes aren't allowed, then test against that.

Q: Which part of an AI feature's cost behaves differently from a saved-address feature?
* A charge on each request, which rises with use
- A design effort to lay out the screens well
- A round of testing before the first release
> Each model call is billed, so cost grows with requests, text length and photos. Design and testing apply to both features.
