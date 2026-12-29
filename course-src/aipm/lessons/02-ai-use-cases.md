---
title: AI Use Cases: How to Pick the Right One
slug: ai-use-cases
summary: Start from the customer problem, score candidate AI ideas in one table, spot the ones plain rules can handle and choose what GharSeva builds first.
seo_title: AI Use Cases: How to Choose the Right One
seo_desc: Learn to choose AI use cases from real problems: score ideas on value, risk, data and cost, spot where rules work better, and pick a safe first one.
keyword: ai use cases
---
## Start with the problem

A **use case** is a specific job that a particular user needs done, together with the way you propose to help. "Use AI in support" is too loose to count. "Draft a reply for an agent who is answering a rescheduling chat" is one.

Sneha Reddy begins with the problem GharSeva already pays for. Of about 60,000 bookings a month, roughly 10,800 (18%) need a second visit, which is 360 a day. At about ₹250 each in lost margin and goodwill, that is around ₹27,00,000 a month. No feature will remove all of it, since some faults can only be found on site and some parts are out of stock. But the size tells her where effort might pay.

She then reads job notes and support chats for recent second visits. A customer booked "plumber" for a leak that came from the AC drain. A technician was given 30 minutes for a job that needed two hours. A carpenter arrived without the right hinge. In most of these, somebody knew too little at the time of booking.

## List the ideas, including the loud ones

Sneha collects suggestions from the team, the CEO and support.

1. **Smart Describe:** the customer describes the problem in words, voice or a photo, and AI suggests the service type, likely issue, parts and price range.
2. **Agent assist:** AI drafts replies for the 40 support agents.
3. **Review summaries:** a short summary of each professional's reviews.
4. **Dynamic pricing:** prices that change with demand.
5. **A chatbot for everything:** one assistant for booking, complaints, refunds and advice.

Writing them side by side matters. An idea that arrives alone, especially from a senior person, tends to get planned before anyone asks what else the same three months could do.

## Score them

Sneha rates each idea from 1 to 3 on six questions, where 3 is always the better end. How much does it help the user? How often will it be used? Can a wrong answer be caught before it does harm? Is the data available? Is it cheap to run? Does it need AI, or would rules or plain software do (3 means it needs AI)?

| Idea | User value | Frequency | Catchable | Data | Cost | Needs AI | Total |
|---|---|---|---|---|---|---|---|
| Smart Describe | 3 | 3 | 2 | 2 | 2 | 3 | 15 |
| Agent assist | 2 | 3 | 3 | 3 | 2 | 2 | 15 |
| Review summaries | 1 | 2 | 2 | 3 | 3 | 2 | 13 |
| Dynamic pricing | 1 | 3 | 1 | 2 | 3 | 1 | 11 |
| Chatbot for everything | 2 | 3 | 1 | 1 | 1 | 2 | 10 |

The numbers are judgements, and Arvind or Farah might move one by a point. They're useful because people can argue about one cell at a time. When Vikram says the chatbot is a 3 on data, Farah can ask which records would tell it the refund rules for each kind of job.

Catchable deserves the most attention. With agent assist, a trained person reads every draft before it goes out. With Smart Describe, the customer confirms the suggestion, but many customers can't tell whether "faulty capacitor" is right. That earns a 2. Dynamic pricing changes what people pay with no one checking each price, and a chatbot that promises a refund has already promised it.

## When not to use AI

Models are probabilistic and cost money on every use, so plain software should get the first chance. If the answer can be written as a rule, write the rule. A booking reminder needs a timer. A service-area check needs a list of PIN codes. "Reschedule up to two hours before" needs one condition in the code.

Dynamic pricing scores 1 on needing AI because demand by area and hour can start as a simple rule that a manager can read and change. If customers ever ask why the price went up, "the model decided" is a poor answer.

Ask the same of the main problem. A better booking form, with a few questions for each appliance, would catch some second visits, and Meera Iyer can build it without any model. It struggles when customers don't know the category, type in English, Hindi, Telugu or Kannada, or would rather send a photo than answer questions. That mixed, open input is where a model earns its cost.

Skip AI as well when a wrong answer is expensive and nobody will see it in time, or when you have no way to tell right from wrong. In the second case you can't test it, so you can't improve it.

## Why Smart Describe goes first

Two ideas tie at 15, so the total doesn't settle it. Agent assist is safer and has better data. It would make support faster, but by the time a customer is chatting with an agent, the booking is often made and the wrong technician may be on the way. Smart Describe acts at the moment the mistake happens. It aims at the problem Sneha chose.

She keeps agent assist as the next candidate and review summaries after that. The chatbot is parked until there's a narrower job for it. She writes down why, so the argument doesn't restart every Monday.

The choice carries real risk. A confident wrong diagnosis could send the wrong part and set the wrong price expectation, and the customer may blame GharSeva for both. Data on what was fixed is patchy in places. Sneha writes these under the pick, where the next lessons have to answer them.

## One part that AI must never decide

A customer types, "Gas smell coming from kitchen, stove not lighting." A model that is good at appliance repair might suggest "stove ignition fault" and offer a slot tomorrow at 4 pm. That could get someone hurt.

So the safety check sits outside the model. A fixed list of danger words and phrases in all four languages, covering gas smell, sparks, smoke and electric shock, triggers an emergency screen with safety steps and a number to call. No booking suggestion appears above it. A voice note is converted to text and checked the same way, and the booking screen also asks plainly whether the customer smells gas or sees sparks.

The model may raise an extra alarm when it notices something the list missed, but it can never cancel one. The list will sometimes fire on "no gas smell, just a slow burner". Sneha accepts that. A needless warning costs a few seconds, and a missed leak can cost far more. A photo can't carry a smell at all, which is another reason the question stays on the screen.

## Try this

Pick a service you know, such as a college hostel office or a neighbourhood clinic. Write down one problem that happens often, then five ideas for it, at least two without AI. Score them in a spreadsheet using the six questions. Ask a chat model to argue against your top pick. Finally, name one decision in that service that should stay with a fixed rule or a person, and say why.

=== quick check
Q: A gym wants to remind members a day before their fee is due. What should it build?
- A model that writes a fresh reminder for every member
- A chatbot that members can ask about their due date
* A scheduled message based on the due date on record
> The job follows a clear rule and the data is already there. A model would add cost and chances of error without helping.

Q: A clinic's two top ideas tie on score. Its problem is patients missing appointments. How should the PM choose?
* Pick the one that acts on missed appointments directly
- Pick the one that will look more impressive to the board
- Build both at once, since the scores can't separate them
> A scoring table supports a decision and doesn't make it. The tie is broken by which idea works on the problem you chose.

Q: An app suggests repairs with AI. How should it handle messages about sparking wires?
- Tell the model in its prompt to treat such messages with care
* Use a fixed rule that shows an emergency screen
- Let the model rank how risky each message seems to be
> Safety routing shouldn't depend on a probabilistic answer. A fixed rule runs the same way every time, and the model may add alarms but not remove them.
