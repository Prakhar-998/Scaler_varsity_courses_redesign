---
title: Building an AI Prototype in a Day
slug: ai-prototype-in-a-day
summary: How to build a rough AI prototype fast, with a short Python example on Sahyadri Freight's delay sheet, plus what to fake and what not to promise.
seo_title: AI Prototype in a Day: A Field Guide for Engineers
seo_desc: Build an AI prototype in a day: a short Python example on real delay data, what to fake, what to show the customer and what you shouldn't promise yet.
keyword: ai prototype
---
## What a prototype is for

An **AI prototype** is the smallest working thing that can prove your plan wrong. You build it to learn, quickly and cheaply, whether the model can do the job with the data the customer actually has. A demo comes out of it too, but that's the second purpose.

The order matters. If you build for the demo, you pick the three questions that work and polish the screen. If you build to learn, you feed it the messiest rows you can find and write down where it breaks. The second habit is the one that saves you in week six, when a support agent types something you never tried.

At Sahyadri Freight you've already scoped the problem and chosen the approach: a narrow assistant that helps the support team answer "where is my shipment and why is it late". It will look up delay reasons, call the transport management system (TMS) and the GPS vendor, and hand over to a person when it can't answer. A day isn't enough for all of that, so pick the riskiest part and build only that.

## Start with the riskiest part

The two APIs are ordinary engineering. They might be slow or badly documented, but you know roughly what you'll get back. The delay sheet is the unknown. The ops team types it by hand, so one row might say "vehicle breakdown near Satara, replacement sent" and the next just "BD". If a model can't turn those notes into a reply a support agent would send, the rest doesn't matter much.

So the first prototype does one thing: take a question, find the matching rows in the delay sheet and ask the model to draft a reply using only those rows. Ask for a CSV export through the access route you agreed, without the columns you don't need (customer names, phone numbers). Run it wherever Sahyadri's IT team has approved, which is rarely your personal laptop.

For this example, assume the export has three columns called `shipment_id`, `updated_at` and `delay_reason`, and shipment IDs look like `SF-10482`. Fill in `call_model` with whichever model you're using.

```python
import csv
import re

def call_model(messages):
    """Send messages to your model and return its reply as text."""
    raise NotImplementedError("plug in your model here")

def load_delays(path):
    with open(path, newline="", encoding="utf-8-sig") as f:
        return list(csv.DictReader(f))

def answer(question, rows):
    ids = re.findall(r"SF-\d+", question.upper())
    matches = [r for r in rows if r["shipment_id"].strip().upper() in ids]
    if not matches:
        return "HANDOFF: no delay record found for this question."
    records = "\n".join(
        f"{r['shipment_id']} | {r['updated_at']} | {r['delay_reason']}"
        for r in matches
    )
    system = (
        "You draft replies for a freight company's support team. "
        "Use only the delay records given. Mention when they were updated. "
        "If the records don't answer the question, reply HANDOFF."
    )
    user = f"Delay records:\n{records}\n\nCustomer asks: {question}"
    return call_model([
        {"role": "system", "content": system},
        {"role": "user", "content": user},
    ])

if __name__ == "__main__":
    rows = load_delays("delay_reasons.csv")
    print(answer("Why is SF-10482 late?", rows))
```

There's no vector database here. A support question about a shipment usually carries an ID, and an exact match on an ID is more reliable than a similarity search. This is still retrieval: you fetch the relevant records and put them in front of the model.

Notice the two ways it can give up. The code hands off when there's no matching row, without calling the model at all, and the prompt tells the model to hand off when the rows don't answer the question. Put the first kind of check in code whenever you can, because code does the same thing every time.

## Read the output like a sceptic

Run it on thirty or forty real questions from past tickets and read every reply yourself. Sit next to a support agent for an hour if they'll have you. They'll spot things you can't, such as that "held at check post" needs a different reply from "held at customer gate", or that nobody should ever tell a customer the driver "didn't report".

Keep a plain list of failures as you go. Typical ones are abbreviations the model guesses at, two rows for one shipment that disagree, an old reason that was never cleared, and IDs typed as "SF 10482" that the pattern misses. Some you fix in the prompt, some in code, and some only the ops team can fix by changing how they fill the sheet. That list is the real product of the day.

## What to fake

Fake anything whose behaviour you already understand. You don't learn much by building it early, and it costs you the day.

| Part | In the prototype | Why it's safe to fake |
|---|---|---|
| TMS and GPS data | A few hand-written sample responses | Integration comes next, in lesson 8 |
| Login and permissions | One user, your test environment | No new question to answer yet |
| Screen | Terminal or a bare web form | Looks don't change the reply quality |
| Handoff | Print the word HANDOFF | Routing to a person is a later build |

Don't fake the data you're testing. Ten clean rows you typed yourself will make any model look brilliant. And when you show the thing, say out loud which parts are faked. If Meera sees a truck location on screen and assumes it's live, you've made a promise without meaning to.

## What not to promise

The demo goes well and someone asks, "So this can go live next month?" It's tempting to say yes. You've seen it work on a few dozen questions, with no live data and no load, and you have no measure of how often it's wrong. Say what you've seen and what you'll check next: "On the questions we tried, it drafted usable replies when the sheet had a clear reason. It struggled with short codes. I want to test it properly before we talk dates."

Be careful with three kinds of promise. Accuracy figures need a test set, which you'll build in lesson 9. Dates depend on API access you may not have yet. New features ("can it also raise a claim?") go on a list to discuss against the scope from lesson 4, however easy they sound in the room.

The code itself is disposable. Keep the failure list, the sample questions and the prompt, and expect to rewrite the rest. A prototype that quietly becomes production, with its hardcoded path and no error handling, is one of the more common ways FDEs end up debugging at 11 pm.

## Try this

Make a CSV of fifteen delayed deliveries, or delayed anything, written the way a busy person would type them: short codes, a missing reason, two rows that contradict each other. Run the snippet on it with any model you have access to. Ask ten questions, including two about IDs that don't exist, and write down every reply you wouldn't send to a customer. For each one, decide whether the fix belongs in the prompt, the code or the data.

=== quick check
Q: You have one day for a first prototype. Which part of the Sahyadri build should you do first?
* Drafting replies from the hand-typed delay notes
- Building a polished chat screen for the demo
- Setting up logins for all the support agents
> The hand-typed notes are the biggest unknown. A screen and logins are well-understood work that teaches you little this early.

Q: The prototype shows sample GPS data during a demo to the head of operations. What should you do?
- Keep quiet, since live data will be added later
* Say clearly that the location shown is a sample
- Remove the location so that nobody asks about it
> Anything on screen that looks live will be taken as live. Naming the faked parts stops a demo turning into a promise.

Q: A reply is wrong because the sheet has two conflicting rows for one shipment. What's the most useful next step?
- Switch to a larger model and run the question again
- Delete the older row and leave it out of your notes
* Record the failure and ask ops how they update rows
> A stronger model can't know which row is true. The failure list and the people who type the sheet can settle it.
