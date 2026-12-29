---
title: Requirements Gathering with AI, Step by Step
slug: requirements-gathering
summary: Map stakeholders, prepare and run interviews, check AI summaries against the source, theme support tickets and write a requirements list.
seo_title: Requirements Gathering with AI: A Worked Case
seo_desc: Requirements gathering with AI: map stakeholders, prepare interviews, check summaries, theme support tickets and write a clear requirements list.
keyword: requirements gathering
---
## Start with who knows what

**Requirements gathering** is finding out what a change has to do, and for whom, before anyone builds it. Miss a person and you miss their requirement, which tends to surface after launch as a complaint.

Divya starts with a **stakeholder map**, a list of the people who affect the work or are affected by it.

| Stakeholder | What they know or want | How Divya reaches them |
|---|---|---|
| Ramesh (operations head, sponsor) | The target and the budget | Interview |
| Lakshmi (RS Puram store manager) | Daily stock and staffing | Interview |
| Packers, including Karthik | What happens at the shelf | Shadowing and short chats |
| Arjun (app product manager) | What the app can show and change | Interview |
| Salma (data engineer) | How stock data reaches the app | Interview |
| Customers | What a missing item costs them | Support tickets |

AI is useful for one check here. Divya pastes the list into a chat model and asks who might be missing. It suggests delivery riders, the finance team that processes refunds and the support agents. Divya adds support and finance to the list to speak to, because both deal with the aftermath. The model's suggestion is a prompt to think, and Divya decides.

## Prepare the questions, then edit them

Divya uses the interview prompt from lesson 3. The draft for Lakshmi includes "How accurate is your inventory management system?" and "Would better stock data solve the problem?" The first gets a shrug or a defence. The second hands Lakshmi the answer. Divya rewrites them:

1. Tell me about the last app order that went out with something missing.
2. What did the packer do when the item wasn't on the shelf?
3. Which items run out most, and at what time of day?
4. When you know something has run out, what do you do, and when does the app find out?
5. What have you already tried?
6. What would make your packers' evenings easier?

Questions about a specific past event get specific answers. Divya keeps six and leaves room for follow-ups.

## Run the interview yourself

A model can't sit across from Lakshmi, notice a hesitation or ask "what do you mean by sometimes?". Lakshmi mentions that vegetables are often gone by evening, and Divya follows that thread instead of moving to question three. Arjun confirms that the app offers no substitute-or-refund choice at checkout. Salma explains that the app's stock levels update from the store systems every 4 hours, so it can sell an item the store has already run out of.

At RS Puram, Divya talks to Karthik between orders and types this note: "Karthik: we can't see what the app shows as in stock. I find the shelf empty, but I don't know whether the app is still selling it, and I've no quick way to say so."

## The summary that dropped a point

Back at the desk, Divya pastes all the notes into the approved chat tool and asks for a summary. It comes back tidy: vegetables and dairy run out in the evening, stock updates are slow, customers want to be told earlier and packers are under time pressure. Karthik's point is gone. The model folded it into "stock updates are slow", which is a different thing. A faster update fixes what the app knows. It does nothing to show a packer what the app is selling or to let the packer report an empty shelf.

Divya catches it because every summary gets the same check. Ask for a quote under each point, then go through the notes line by line and tick each one that appears in the summary. Karthik's line has no tick. The check takes perhaps fifteen minutes, and without it a requirement would have vanished before anyone debated it.

## Sort the tickets into themes

November had 1,800 tickets about missing items. Divya takes a random sample of 200, masks names, phones and addresses as in lesson 2, and asks the approved tool to give each ticket one main theme from a short list and to use "unsure" when none fits. After Divya sorts the unsure ones by hand, the counts are:

| Main theme | Tickets |
|---|---|
| Not told until the bag arrived | 88 |
| Wanted a substitute | 46 |
| Refund slow or unclear | 38 |
| Other | 28 |
| Total | 200 |

Then Divya reads 20 tickets at random and labels them without looking at the model's labels. The two sets differ on 3, mostly where a customer complains about two things at once. That's acceptable for spotting themes, so Divya reports the shares as approximate. A sample of 200 can't tell you the exact figure for all 1,800.

## Write the requirements list

Findings become requirements in three groups. A **business requirement** states the outcome the organisation wants. A **functional requirement** says what a system or person must do. A **non-functional requirement** sets a quality or limit on how it's done.

| ID | Type | Requirement | Source |
|---|---|---|---|
| B1 | Business | Cut the affected-order rate from 7% to 4% by March 2027 | Ramesh |
| F1 | Functional | Update stock for fast-selling items more often than every 4 hours | Salma, Lakshmi |
| F2 | Functional | Let customers choose a substitute or refund at checkout | Arjun, tickets |
| F3 | Functional | Alert packers when an item has few units left | Karthik |
| F4 | Functional | Let packers report an empty shelf from their screen | Karthik |
| N1 | Non-functional | A packer can report an empty shelf in no more than two taps | Karthik |
| N2 | Non-functional | Packer screens don't show customer phone numbers | Data safety |

The source column lets you go back and confirm. How often F1 should update, and how few units count as "few", stay open until the data has been looked at. Divya sends the list to each person to check their own lines. A requirement its source doesn't recognise is one to fix now.

## Try this

Choose a service you use, such as a hostel mess. Draw a stakeholder table with four rows. Interview one person for ten minutes with five questions about past events, taking notes by hand. Ask a chat model to summarise the notes with a quote for each point, then tick every line of your notes against the summary. Finish with one business, two functional and one non-functional requirement in a doc.

=== quick check
Q: A library's AI summary of staff interviews reads well. What check best shows whether it dropped something?
- Ask the model if it has left any point out of it
* Tick each line of the notes against the summary
- Check that every point has a clear, short heading
> Missing points can only be found by starting from the source. A summary looks complete whether or not it is.

Q: Which question is best for a restaurant cashier about billing mistakes?
- Would a new billing system stop most of the errors?
- Do you agree that the menu codes are too confusing?
* What happened the last time a bill was wrong?
> It asks about a real event and suggests no cause. The other two invite agreement with the analyst's idea.

Q: A requirement says "The booking page must load within 3 seconds on mobile data". What type is it?
* Non-functional, a limit on quality
- Business, an outcome for the firm
- Functional, an action to perform
> It sets how well something must be done. A functional requirement would say what the page lets a user do.
