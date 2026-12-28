---
title: Zero-Shot and Few-Shot Prompting
slug: zero-shot-and-few-shot-prompting
summary: When to ask a model directly, when to show it examples first, and how to choose examples, using product review tagging at Kesar Naturals.
seo_title: Few Shot Prompting vs Zero Shot Prompting, with Examples
seo_desc: Few shot prompting and zero shot prompting compared on real review tagging: how to choose examples, avoid copying, and know when to skip them.
keyword: few shot prompting
---
## A new job: tagging reviews

Kesar Naturals gets product reviews from its website and both marketplaces. Someone reads them on Fridays and counts complaints by hand. You want a model to tag each one with three things: the product, the type of issue and the sentiment.

Here are three reviews you'll use:

```text
A. "Face oil is lovely but the bottle leaked in the box."
B. "Sunscreen se mere face pe white patches aa gaye, not happy"
C. "Ordered gift box for Diwali. Came after Diwali."
```

## Zero-shot: just ask

**Zero-shot prompting** means giving the task with no examples. You describe what you want and rely on what the model already knows.

```text
Tag each review with product, issue and sentiment.
```

```text
A. Product: Face oil | Issue: Leaking bottle | Sentiment: Mixed
B. Product: Sunscreen | Issue: White cast on skin | Sentiment:
   Negative
C. Product: Gift box | Issue: Late delivery, missed festival |
   Sentiment: Disappointed
```

The model understood all three, including the Hinglish one. The trouble shows when you try to count. "Leaking bottle" today may be "Packaging damage" next Friday, and "Negative" and "Disappointed" land in different columns. Each tag makes sense alone and the set doesn't add up to a report. Review B is also tagged as a simple white cast, but patches on the skin could be a reaction that a person should look at.

The first fix is still zero-shot: state the allowed values.

```text
issue: one of damaged, delivery_delay, skin_reaction,
  smell_or_texture, price, other, none
sentiment: one of positive, negative, mixed
```

This solves much of the naming problem, and you should always try it first. It doesn't say where the borders are. Is a bottle that drips "damaged" or "other"? Are white patches "smell_or_texture" or "skin_reaction"? Those are your company's decisions, and the model can't know them.

## One-shot: show one

**One-shot prompting** adds a single worked example before the real input.

```text
Review: "Onion hair oil smells very strong, I wash it out fast."
onion_hair_oil | smell_or_texture | negative
```

Now the model has your format: three values in a fixed order with vertical bars between them. One example fixes shape well. It teaches little about the borders, and it can pull the model too far towards itself. With only a negative example, a neutral or happy review may get nudged towards a complaint.

## Few-shot: show the borders

**Few-shot prompting** gives several examples. The 2020 GPT-3 paper, "Language Models are Few-Shot Learners", showed at scale that a model can pick up a task from examples in the prompt, with no retraining.

```text
Tag each review as: product | issue | sentiment

product: kesar_face_oil, onion_hair_oil, sunscreen, gift_box,
  unknown
issue: damaged, delivery_delay, skin_reaction,
  smell_or_texture, price, other, none
sentiment: positive, negative, mixed

<examples>
Review: "Box was crushed and the hair oil cap had cracked."
onion_hair_oil | damaged | negative

Review: "Face itching after using the sunscreen two days."
sunscreen | skin_reaction | negative

Review: "Gift box bahut sundar tha, mummy loved it"
gift_box | none | positive

Review: "Nice glow from the face oil but it feels too sticky."
kesar_face_oil | smell_or_texture | mixed
</examples>

Review: "Face oil is lovely but the bottle leaked in the box."
```

```text
kesar_face_oil | damaged | mixed
```

The first example told the model that packaging failures count as `damaged`. The second shows that itching is a skin reaction and should be kept apart from complaints about smell or feel. Run review B with this prompt and you'd expect `sunscreen | skin_reaction | negative`, which can then go to Arjun's team. For the late gift box, `gift_box | delivery_delay | negative` is the likely tag. A tag is only a filter, though. Someone should still read what lands there, and spot-check what doesn't.

## How to choose examples

Pick the cases where two people on your team might disagree. An obvious five-star review teaches nothing the model didn't know. "Late, but the courier's fault, product is great" teaches a decision, and you have to make that decision before you can write it down.

Mix the labels. If three of four examples are negative, the model may lean negative. Vary the order too, so that the answers don't form a pattern it can continue.

Keep the format identical. Same separators, same spelling, same capitals. A model treats your examples as the standard, including their mistakes.

Use real messages with real messiness, including Hinglish and typos, after removing names and phone numbers. Neat invented sentences prepare the model for customers you don't have.

## When examples get copied too closely

Examples are strong signals, sometimes stronger than you meant. Ask for product descriptions with one sample that starts "Meet your new morning friend" and you may get five descriptions that all open that way. For writing tasks, give two or three samples that differ from each other, and say what they have in common:

```text
These show the tone I want: warm and simple. Don't reuse their
opening lines or sentence patterns.
```

For tagging, close copying is mostly what you want. For creative work it usually isn't.

## When zero-shot is enough

Current models do a great deal with no examples. Translating a message, summarising a complaint or fixing grammar rarely needs any. Examples cost tokens on every call, which adds up over thousands of reviews, and they need updating when your categories change. Start with a clear zero-shot prompt with allowed values. Run it on twenty real reviews. Where it gets things wrong, add an example for that kind of mistake, then run the twenty again. Lesson 10 turns this into a proper test, and lesson 7 turns these tags into JSON that code can check.

## Try this

Write ten short reviews of something you use, such as a hostel mess or a food delivery app, making three of them hard to classify. Ask a chat model to tag them with no examples and note the inconsistencies. Then decide your allowed labels, add three examples that cover the hard cases and run all ten in a new chat. Check whether the hard ones changed, and whether any easy one broke.

=== quick check
Q: A zero-shot prompt labels similar tickets "refund", "money back" and "return". What should you try first?
- Lower the temperature and keep the prompt as it is
- Add twenty examples taken from last week's tickets
* List the allowed labels and tell it to pick one
> A fixed list of values is the cheapest fix for drifting names. Add examples where the borders between labels are still unclear.

Q: You can include four examples for sorting feedback. Which set helps most?
* Borderline cases, with a mix of the different labels
- Four very clear complaints, each labelled negative
- Four neat sentences you made up to look consistent
> Examples are most useful where the decision is hard, and a mix of labels avoids pushing the model towards one of them.

Q: Every caption the model writes starts like your single sample. What is the likely cause?
- The model has run short of room in its context
* The model is copying the one pattern it was shown
- The task was too hard to attempt without examples
> One example can be copied closely. Giving varied samples and saying what they share reduces this.
