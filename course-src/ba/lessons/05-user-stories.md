---
title: User Stories Examples: Write and Check Them With AI
slug: user-stories
summary: Write user stories and testable acceptance criteria with AI help, using real examples for substitutes, packer alerts and stock updates at Kaveri Fresh.
seo_title: User Stories Examples With Acceptance Criteria
seo_desc: User stories examples with Given/When/Then acceptance criteria, how to fix vague AI drafts, a quick INVEST check, edge cases and a short BRD outline.
keyword: user stories examples
---
## From requirements to stories

Divya's requirements list says what has to change: customers need a say when an item isn't there, packers need a warning when stock is running low and the app needs fresher stock figures. A developer can't build from those lines yet. They don't say who does what on which screen, or how anyone will know it works.

A **user story** is a short description of one thing a particular person needs, usually written as "As a ..., I want ..., so that ...". The last part matters most. "As a customer, I want a substitute option" leaves the team guessing about the reason. Add "so that I don't discover a missing item at my door" and they can weigh other designs against the same goal.

## Acceptance criteria

A story is a headline. **Acceptance criteria** are the conditions that must be true before anyone calls it done. A common format is Given (the starting situation), When (the action) and Then (the result you can observe).

The test of a criterion is simple: could two people watch the screen and agree on pass or fail? If they could argue about it, rewrite it.

## Seven user stories examples from Kaveri Fresh

These cover the three fixes Divya is considering, plus the empty-shelf report on the requirements list. The numbers in them are proposals, to be confirmed with Ramesh, Arjun and Salma and with the order data.

**1. Choosing in advance.** As a customer, I want to choose "substitute" or "refund" for each item at checkout, so that my order isn't changed without my say.

- Given my cart has a fresh vegetable or dairy item, when I reach checkout, then I see both choices for that item, with "refund" selected by default.

**2. Picking the substitute.** As a customer, I want to see which product would replace mine, so that I can reject one I don't want.

- Given I pick "substitute", when the choice opens, then the app shows one named product with its price and pack size.
- Given the substitute costs more, when it's packed, then I pay only the original price.

**3. Refund without a call.** As a customer, I want the money for a missing item returned automatically, so that I don't have to raise a ticket.

- Given an item is marked missing and my choice is "refund", when the packer closes the order, then a refund for that item's price is started and I get a message naming the item.

**4. Following the choice.** As a packer, I want to see the customer's choice next to each item, so that I can act without asking anyone.

- Given an item is not on the shelf, when I mark it missing, then my screen shows "refund" or the named substitute within 2 seconds.

**5. Packer alert.** As a packer, I want a "last few left" flag on the pick list, so that I can check the shelf for those items first.

- Given the store system shows 5 or fewer units of an item, when a pick list containing it opens, then that line is flagged and moved to the top.

**6. Fresher stock.** As a customer, I want sold-out items to stop showing as available, so that I don't order something the store doesn't have.

- Given an item is on the list of 200 fast-selling items and the store system shows zero, when the next update runs (at most 30 minutes later), then the app marks it out of stock for that store.

**7. Reporting an empty shelf.** As a packer, I want to report an empty shelf from my screen, so that the app stops selling what isn't there.

- Given an item is on my pick list and the shelf is empty, when I report it, then it takes no more than two taps and the shift lead sees it.

## Where AI helps and where the drafts go wrong

Divya pastes the requirements list into an approved chat model and asks for stories with Given/When/Then criteria, marking anything it had to assume. A dozen drafts arrive in under a minute, in a tidy format, which makes them easy to accept without reading closely. Several criteria look like these.

| AI draft | What's wrong | Divya's version |
|---|---|---|
| The app should be fast | No number, so nothing can fail | The checkout screen with choices loads within 3 seconds on a mobile network |
| Packers are notified in time | "In time" for what? | The flag is visible when the pick list opens |
| Stock is updated frequently | "Frequently" could mean daily | The 200 fast-selling items update every 30 minutes |
| The substitute is suitable | Nobody can test "suitable" | Same category, same or larger pack, in stock at that store |

The numbers on the right didn't come from the model. Divya gets them from people: Salma says what the data pipeline can manage, Arjun says what the app team can hold the screen to, and Lakshmi says how a shift works. If a model offers a number, treat it as a placeholder until someone who owns it agrees.

## A quick INVEST check

**INVEST** is a checklist for stories: independent, negotiable, valuable, estimable, small and testable. Independent means it can be built without waiting for another story. Negotiable means the how is still open. Small means it fits in one sprint.

Story 6 fails "small" at first, because it changes how the store system sends data and how the app shows it. Divya splits it into "send updates every 30 minutes for the listed items" and "show out of stock in the app". Story 4 isn't independent, since it needs the choice from story 1, so the order is noted in the backlog.

## Ask AI for the gaps

Models are useful critics. Divya asks: "Here are my stories. List situations they don't cover. For each, say which story it affects."

Some answers are noise. Some are real:

- An item runs out after checkout and the chosen substitute has run out too. Rule: refund, and tell the customer why.
- A customer doesn't answer a question. Since the choice is made at checkout, the packer never waits for a reply.
- The order is cancelled after packing has started.
- A customer has a food allergy and receives a different brand. Substitution stays off unless the customer picks it.

Divya takes these to Karthik, who adds one the model missed: a tomato pack that is on the shelf but too soft to send. "Missing" has to include damaged stock, or packers will have nowhere to record it.

## A short BRD around the stories

A business requirements document (BRD) holds the context the stories sit in. A short one can follow this outline.

| Section | What AI can draft | What Divya must supply |
|---|---|---|
| Problem and goal | Wording from the notes | 7% affected orders in November, target 4% by March 2027 |
| Scope | A first in and out list | What Ramesh has agreed to leave out |
| Stakeholders | A table layout | Real names and who signs off |
| Requirements and stories | Drafts and formatting | Every number and rule |
| Risks and assumptions | A long list of candidates | Which ones are real here |

Teams name and lay out these documents differently, so use your company's template if it has one. Keep the BRD short enough that Ramesh will read it.

## Try this

Pick something you use often, such as a library's book renewal or a canteen pre-order. Ask a chat model for four user stories with Given/When/Then criteria. Put them in a doc and highlight every word that can't be tested, such as "quickly" or "easy". Replace each with a number or a visible result. Then ask the model for five situations your stories miss, and keep only the ones you believe could happen.

=== quick check
Q: A criterion says "search results should appear quickly". What is the best fix?
- Add a line saying that speed is a high priority
* Give a time limit and the conditions it applies to
- Ask the model to choose a stronger word than "quickly"
> A limit such as 2 seconds on a mobile network can pass or fail. "Quickly" lets everyone keep their own idea of it.

Q: AI drafts a story for a hostel app: "As a student, I want to book a washing machine." What is missing?
- The name of the database the bookings go into
- A list of every screen the developer should build
* The reason the student wants it and how to test it
> Without "so that" the team can't judge designs, and without criteria nobody can say when the story is done.

Q: A story covers paying fees, emailing receipts and building the yearly report. Which INVEST point does it fail first?
* Small, because it holds three separate pieces
- Valuable, because nobody benefits from paying fees
- Negotiable, because reports have a fixed layout
> Each piece can be built and tested alone, so splitting it makes estimating and delivery easier.
