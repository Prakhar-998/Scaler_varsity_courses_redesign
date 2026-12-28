---
title: How LLMs Read Prompts: Tokens, Context and Temperature
slug: how-llms-read-prompts
summary: How a language model turns your prompt into an answer: tokens, the context window, next-token prediction, temperature, and why models make things up.
seo_title: Temperature in LLM Explained, with Tokens and Context
seo_desc: Temperature in LLM settings explained with examples, plus tokens, the context window, why chat models forget, and why they sometimes make things up.
keyword: temperature in llm
---
## Your text becomes tokens

A model doesn't read letters or words the way you do. It breaks text into **tokens**, which are chunks of text from a fixed vocabulary. A common short word is often one token. A longer or rarer word may be split into several, and punctuation gets tokens too. A sentence in an Indian script often takes more tokens than the same sentence in English.

Two things follow for you. Length limits and API costs are counted in tokens, so a long pasted document is bigger than it feels. And because the model sees chunks, tasks about individual characters, such as counting the letters in a word, can trip it up even when it handles much harder questions well.

## The context window

The **context window** is everything the model can see at one time, measured in tokens. It holds any instructions the app has added, your messages, the files you pasted, the model's earlier replies and the answer it's writing now. The window is large in current models but it has an end, and very long material can be read less carefully than short material.

If something isn't in the window, the model can't use it in this answer. It still has general knowledge from training, but your order history, yesterday's meeting and the PDF you meant to attach aren't part of that.

## No memory between calls

This surprises many people. When developers send a request to a model through an API, the model doesn't remember the previous one. A chat feels continuous because the app sends the earlier messages again with every new one. Some APIs store the conversation for you, but the earlier turns are still fed back into the model.

Here is what the app might send on your second turn:

```text
User: Suggest a name for my tiffin service in Indore.
Assistant: How about "Dabba Express"?
User: Make it sound more homely.
```

The model reads all three lines and can tell what "it" means. Send only the last line and you'd get something like "Sure, what would you like me to make more homely?"

Some chat apps have a memory feature that saves notes about you. Those notes are added back into the context behind the scenes, so the rule still holds. It also explains why a very long chat can drift: an instruction from the start is now one line among hundreds, and the app may have trimmed or summarised it. Starting a fresh chat with the important points restated often helps.

## Predicting the next token

The model's basic operation is simple to state. It looks at all the tokens in the context, works out how likely each possible next token is, picks one, adds it to the context and repeats. A whole answer is built this way, one token at a time.

Take the text "I'd like a cup of". Tokens such as "tea" and "coffee" get high probability, and "cement" gets almost none. Change the earlier text to "The mason mixed the mortar and asked for another bag of" and "cement" jumps to the top. Your prompt is what shifts these probabilities. Naming your audience, pasting the source material or showing an example all make some continuations more likely and others less.

## Temperature and top-p

The model doesn't have to pick the most likely token every time. **Temperature** is the setting that controls how much chance is involved. At low temperature it almost always takes the top choice. At high temperature, less likely tokens get picked more often.

Here is one prompt run three times at each setting:

```text
Write a one-line tagline for a tea stall near a railway station.
```

```text
Low temperature
1. Hot chai for every traveller.
2. Hot chai for every traveller.
3. Hot chai for every weary traveller.

High temperature
1. Miss the train, never the chai.
2. Platform one for sleepy souls.
3. Where delays taste of ginger.
```

The low runs are safe and nearly identical. The high runs vary, and some are better while others ("Platform one for sleepy souls") make less sense. Push temperature very high and the text can fall apart into nonsense.

Use low values when there is one right answer: tagging, pulling details out of a document, anything code will read. Use higher values for names, ideas and drafts where you'll pick the best. Even at zero, don't count on byte-for-byte identical answers.

**Top-p** is a related dial. It limits the choice to the smallest set of likely tokens whose probabilities add up to p. With top-p at 0.9, the long tail of unlikely tokens is cut off before picking. Change one of the two at a time, or you won't know which one caused the difference.

You'll usually find these settings in APIs and developer playgrounds. Ordinary chat apps mostly don't show them, and some models, especially reasoning models, restrict them.

## Why models make things up

A **hallucination** is an answer that reads well and is false: a book that doesn't exist, a wrong date, a refund policy no company ever wrote. It follows from how generation works. The model produces likely text, and a confident sentence with a specific date is very likely text, whether or not the date is right.

It happens most when you ask for precise details about things the model has seen rarely or never, such as a small local business, last week's news or your own company's rules.

Prompting can lower the risk. Paste the source and ask the model to answer only from it. Give it a way out:

```text
Using only the notice below, what is the last date to pay the
hostel fee? If the notice doesn't say, reply "Not mentioned".
Quote the sentence you used.
```

The quoted sentence lets you check the answer in seconds. Prompting can't remove the problem, though. A model can still misread the source or invent the quote, so anything with money, health, law or a deadline attached needs checking against the original. A low temperature doesn't help with facts either. It makes the model repeat its favourite answer, including a wrong one.

## Try this

In a chat model, ask for five names for a study group, then start a new chat and ask again. Note how much the lists overlap. Next, ask about something very local that you know well, such as the history of your school or a shop on your street, and mark what's invented. Finally, paste a short paragraph of real information about it, add "answer only from this text, and say 'not mentioned' if it isn't there", and ask one question the paragraph covers and one it doesn't.

=== quick check
Q: A script sends "Translate that into Hindi" as its only message, after an earlier call. What happens?
* The model can't tell what "that" refers to
- The model translates its answer from the earlier call
- The model translates once it reloads the past chat
> Each API call stands alone. The app has to send the earlier text again for "that" to mean anything.

Q: You are pulling invoice numbers from emails into a spreadsheet. Which temperature suits this?
- A high one, so that it looks at more possibilities
- A medium one, so that it balances care and variety
* A low one, since each email has one right answer
> Extraction has a single correct result, so variety only adds errors. High temperature is for ideas and drafts.

Q: Why can a model state a wrong date for a small college fest with full confidence?
- It was set to a temperature that was far too low
* It produces likely text, which need not be true
- It copied the date from your earlier private chats
> A specific, confident sentence is a likely continuation even when the model has no solid information behind it.
