---
title: AI UX Design: Designing for Wrong Answers
slug: ai-ux-design
summary: Design an AI feature people can trust and correct: set expectations, show reasons, allow edits, admit doubt, handle emergencies and keep a path without AI.
seo_title: AI UX Design: Patterns for Trust and Control
seo_desc: AI UX design explained with real screen copy: set expectations, show reasons, let users edit and undo, say when unsure and keep a non-AI path open.
keyword: ai ux design
---
## Design for the wrong answer

**AI UX design** is the design of screens and words for a feature that will sometimes be wrong. Smart Describe's prototype already showed misses, and no amount of prompt work will remove all of them. Meera's job is to make a wrong suggestion easy to spot and cheap to fix.

The risk Sneha worries about is a customer who trusts a bad diagnosis. The app says "faulty capacitor", the professional arrives with a capacitor and the fan motor has burnt out. That's a second visit, and the screen helped cause it.

## Set expectations before the first answer

The entry point tells people what they'll get and what they can do with it.

> **Tell us what's wrong**
> Type, speak or add a photo. We'll suggest a service, and you can change it before booking.

It doesn't say "Our AI will diagnose your problem". That promises something a few lines of text and one photo can't deliver. It does tell people the suggestion is automated, on the next screen, in plain words: "This suggestion is generated automatically and can be wrong."

The box accepts English, Hindi, Telugu and Kannada without asking people to pick first. After a voice note, the app shows the words it heard so the customer can correct them. That step matters. If a Telugu note is misread and the customer only sees the final suggestion, they can't tell why it's strange.

## Show the suggestion and why

Here is the main screen for the AC case.

> **Looks like: AC not cooling**
> Service: AC technician
> Because you said the AC runs but the room stays warm.
> The professional will carry: gas refill kit, filter cleaning kit
> Estimated ₹600 to ₹2,200. Lower if it only needs cleaning, higher if gas needs refilling.
> **[Confirm and book]** [Change]

The "because" line lets the customer check the reasoning against what they meant. The parts list does the same job. Someone who knows their gas was refilled last month will question that kit. Keep the reason short and tied to the customer's own words. A long explanation gets skipped, and a model's account of its reasoning can sound convincing while being wrong.

The price is a range with a sentence about what moves it. A single figure reads as a promise, and the complaint arrives when the bill differs. A bare range such as "₹600 to ₹2,200" looks evasive, so say what puts a job at each end.

## Let people edit and undo

**Change** opens the service, the issue and the parts, each editable. The issue offers the two next most likely options and "Something else". Editing should take one or two taps. If correcting the app is harder than ignoring it, people will confirm whatever it says, and the professional gets bad information.

After booking, the customer can still edit the problem details until the professional sets out. There's also a plain undo on a removed photo or a deleted voice note. These are ordinary design habits, but they carry more weight here because the first answer is a guess.

Edits are useful data too. If many people change "capacitor" to "something else" for ceiling fans, Farah knows where to look.

## Say when you're unsure

When the model can't tell, the screen shouldn't dress a guess up as an answer.

> **We're not sure what this is**
> A clearer photo of the switchboard would help, or pick a service yourself.
> [Add photo] [Electrician] [See all services]

Avoid showing "62% confident". Most customers can't act on that number, and a model's own confidence figure is often a poor guide to whether it's right. Words that lead to an action work better. For a middling case, "This could be a blocked drain or a damaged pipe. The plumber will check both." is honest and still useful.

Following the Wizard-of-Oz result, Smart Describe asks at most one follow-up question, and asks for a photo mainly on AC and plumbing problems.

## The emergency screen

A gas smell leaves this flow completely. No suggestion card, price or booking button appears.

> **Gas smell: act now**
> Don't switch anything on or off. Don't light a flame.
> Open doors and windows and get everyone out.
> Call your gas supplier's emergency number from outside.
> [Call GharSeva support]

Sparks and smoke get their own version, which says to switch off the main supply only if it's safe to reach, stay clear and call for help. The text is written by people, checked by a qualified professional and translated into all four languages in advance. The model never writes it. The screen is large and short because the reader may be frightened.

## The failure state and the path without AI

If the model times out or the upload fails, the customer lands on the normal booking form with their words already filled in. The message is one line: "We couldn't suggest a service just now. Pick one below." An error code or a spinner that never ends loses the booking.

**Browse services** stays on the home screen, as before. Some people know they need a carpenter. Others don't want to record their voice or photograph their bathroom. Forcing everyone through Smart Describe would raise the usage number and annoy people who were booking happily.

## Ask after the job

The model can't learn from a visit nobody reports. After the job, the customer gets one question: "Did the professional find the problem we suggested?" with Yes, No and Not sure. The professional marks what was wrong and which part was used, in two taps.

The professional's record is the stronger signal, since a customer may not know a capacitor from a regulator. A thumbs up on the suggestion screen is weaker still, because at that moment nobody knows if it's right.

Meera tests the screens with a few customers on cheap phones, in each language, with a screen reader and with large text. Translated copy often runs longer and breaks buttons. Lesson 7 turns edits, confirmations and feedback into metrics.

## Try this

Take an AI feature you've used that once got something wrong. In a doc, rewrite three of its screens: the suggestion, the "not sure" state and the failure state. Keep each under 40 words and give every screen a next action. Ask a chat model to read your copy as a hurried first-time user and say what it expects each button to do. Then test the same screens on one real person, and trust their confusion over the model's opinion.

=== quick check
Q: A crop app tells farmers "This is leaf blight" from one photo. Which change helps most when it's wrong?
- Show the disease name in larger, bolder type
- Add a note that the app uses advanced technology
* Show why, other likely options and a way to correct it
> A reason and alternatives let the farmer check the answer and fix it instead of acting on a single guess.

Q: A bank's AI can't tell what a customer is asking about. What should the screen do?
* Say it isn't sure and offer choices they can pick
- Give its best guess in the usual confident wording
- Show a confidence score and keep the same answer
> Plain words with a next step let the person move forward. A guess or a bare score leaves them stuck or misled.

Q: Why keep "Browse services" next to the new AI booking box?
- It lets the team switch off monitoring for the AI path
* Some people know what they need or won't use the AI
- It raises the share of bookings made with the AI box
> A non-AI path serves people the feature doesn't suit, and it still works if the model fails.
