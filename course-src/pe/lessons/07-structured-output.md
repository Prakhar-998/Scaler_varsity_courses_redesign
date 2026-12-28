---
title: Structured Output: Getting JSON You Can Trust
slug: structured-output-json
summary: How to get a model to return JSON with fixed fields and allowed values, and how to check it in code before it reaches your report.
seo_title: Structured Output LLM Guide: Reliable JSON Replies
seo_desc: Structured output from an LLM explained: fix the fields and allowed values, show the JSON shape, then validate in Python and retry when the check fails.
keyword: structured output llm
---
## Why a paragraph is hard to use

In lesson 4 you got a model to tag reviews as `kesar_face_oil | damaged | mixed`. Now those tags have to feed a weekly report, so software needs to read them without help. Suppose a colleague runs the job with this prompt.

```text
Tag this review with product, issue and sentiment.

"Hair oil is nice but the cap was broken and half of it spilled
in the box. Not happy."
```

```text
Sure! This review is about your hair oil. The main issue is
packaging damage (broken cap, leakage). The customer's sentiment is
mostly negative, although they do like the oil itself.
```

A person can read that. A spreadsheet can't. The next review might say "Product: Hair Oil" on three lines, and the one after might call the same problem "leaking bottle". You can't count labels that change wording every time. **Structured output** means a reply in a fixed format that software can read, most often JSON.

## Fix the fields and the allowed values

Asking for "JSON" settles the punctuation and nothing else. You also have to decide the field names and, wherever you plan to count, the exact values each field may take.

```text
Tag the product review inside <review> tags.

Return only a JSON object with exactly these fields:
"product": one of "kesar_face_oil", "onion_hair_oil",
  "sunscreen", "gift_box", "unknown"
"issue": one of "damaged", "delivery_delay", "skin_reaction",
  "smell_or_texture", "price", "other", "none"
"sentiment": one of "positive", "negative", "mixed"

If the review doesn't name or clearly describe a product, use
"unknown". No text before or after the JSON.

<review>
Hair oil is nice but the cap was broken and half of it spilled
in the box. Not happy.
</review>
```

```text
{"product": "onion_hair_oil", "issue": "damaged", "sentiment": "mixed"}
```

Now every leaking bottle is `damaged`, and you can count them. These are the labels from lesson 4, and the two catch-all values in them matter. Without `unknown`, a review that says only "loved it" forces the model to pick a product, and it will pick one. Without `other`, a complaint you didn't foresee gets squeezed into the nearest label. When `other` starts filling up, read those reviews and add a value.

Look at the sentiment too. The customer likes the oil and is unhappy about the delivery, and "Not happy" could justify `negative`. If your team wants that, write the rule in: "Use negative when the customer says they're unhappy, even if they praise something." Disagreements like this come from unclear definitions, and a JSON format won't settle them.

## Show the shape

A short description of each field works, as above. Adding one or two filled examples removes more doubt, especially about edge cases such as a review with two problems. Lesson 4 covers choosing examples. Keep their format identical to what you want back, down to the quotes, because models copy what they see.

Watch for extras around the JSON. Models sometimes wrap it in a code fence or add "Here are the tags:" in front. "Return only the JSON object" reduces this but doesn't end it.

## JSON and schema modes

Many model APIs offer a **JSON mode**, which makes the reply parse as JSON, or a **schema mode**, where you describe the fields and types and the service constrains the reply to match. If your API has a schema mode, use it. It's stronger than a written request.

It still can't tell you the tag is right. A reply can match the schema perfectly and call a face oil review a sunscreen review. Modes differ between providers in what they enforce, a long reply can be cut off midway, and a model may refuse. So check the output in your own code every time.

## Validate, then retry once

This part is optional if you don't code. Fill in `call_model` with whatever sends a prompt to your model and returns its reply as text.

```python
import json

ALLOWED = {
    "product": {"kesar_face_oil", "onion_hair_oil", "sunscreen",
                "gift_box", "unknown"},
    "issue": {"damaged", "delivery_delay", "skin_reaction",
              "smell_or_texture", "price", "other", "none"},
    "sentiment": {"positive", "negative", "mixed"},
}

def call_model(prompt):
    raise NotImplementedError("send the prompt to your model here")

def is_valid(tags):
    if not isinstance(tags, dict) or set(tags) != set(ALLOWED):
        return False
    return all(isinstance(tags[k], str) and tags[k] in ALLOWED[k]
               for k in ALLOWED)

def tag_review(review, instructions):
    prompt = f"{instructions}\n<review>\n{review}\n</review>"
    for attempt in range(2):
        try:
            tags = json.loads(call_model(prompt))
        except json.JSONDecodeError:
            continue
        if is_valid(tags):
            return tags
    return None  # send this review to a person
```

`json.loads` fails on anything that isn't pure JSON, including a code fence around it. `is_valid` then rejects a missing field, an extra field or a label you didn't allow, such as `"leakage"`.

The loop tries twice and stops. A one-off slip often goes away on a second try. A review that fails twice usually has something odd about it, such as two products in one message, and retrying ten times would spend money to get another guess. Returning `None` keeps it visible, so put those reviews in a list for someone to tag by hand. Don't silently count them as `other`, or your report will look complete when it isn't.

## Keep a sample under human eyes

Code checks the form of a tag. For the meaning, pick 20 tagged reviews each week and tag them yourself without looking at the model's answer, then compare. Where you disagree, either the model is wrong or your definitions are loose. Lesson 10 turns this into a test set you can rerun after every prompt change.

Also treat review text as untrusted. It's written by strangers, and a review can contain instructions aimed at your model. The `<review>` tags and the allowed-values check limit the damage, and lesson 11 explains why they don't remove the risk.

## Try this

Collect five reviews of any product from a shopping app, including a very short one and one that both praises and complains. Remove names. Write a prompt with three fields and a fixed list of values for each, and run all five in a chat model. Check that every reply has the same fields and only your labels. Then add a sixth review in Hinglish, or one about two products, and see which of your definitions breaks.

=== quick check
Q: A gym tags feedback with a free-text "topic" field and can't count the results. What is the best fix?
- Ask the model to keep its topic wording short and consistent
* List the allowed topic values, including one for "other"
- Raise the temperature so the model tries more topic names
> A fixed list means the same complaint gets the same label every time, and "other" catches what you didn't foresee.

Q: Your API's schema mode returns output that matches the schema. What can still be wrong?
- The field names, since the mode only checks the punctuation
- The JSON syntax, since brackets are often left unclosed
* The values, since a valid label can describe the wrong thing
> A schema constrains the form of the reply. Whether "sunscreen" is the right product for this review needs a separate check.

Q: A record fails validation twice in your tagging script. What should happen next?
* Set it aside for a person to read and tag
- Count it under "other" so totals still add up
- Keep retrying until the model returns valid JSON
> Hiding the failure makes the report look complete when it isn't, and endless retries cost money for another guess.
