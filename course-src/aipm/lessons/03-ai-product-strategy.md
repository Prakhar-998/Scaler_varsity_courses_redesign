---
title: AI Product Strategy: Build, Buy or API
slug: ai-product-strategy
summary: Choose between a vendor tool, a hosted model and an open-weight model, decide how far to customise, and write a one-page AI strategy note.
seo_title: AI Product Strategy: Build, Buy or Use an API
seo_desc: AI product strategy made practical: compare build, buy and API options, know when to try RAG or fine-tuning, and write a one-page strategy note.
keyword: ai product strategy
---
## What the strategy has to answer

Sneha Reddy has picked Smart Describe, the feature that reads a customer's words, voice or photo and suggests a service type, likely issue, parts and price range. An **AI product strategy** says how you'll get that capability, what will make it better than a copy and what you're prepared to change later.

Without one, the choice gets made by accident. An engineer tries a model on a free evening, the demo goes well, and six months later the product depends on it. Nobody can say why that model, what it costs or how hard it would be to leave.

## Three ways to get the capability

Arvind Rao lays out the options.

| Option | What GharSeva does | Good for | Cost of choosing it |
|---|---|---|---|
| Buy a vendor tool | Plug in a ready product for problem intake | Fast start, little engineering | Limited control, may not fit local languages or parts |
| Hosted model through an API | Send text and photos to a model run by a provider | Control over behaviour, quick to try | Charge per request, data leaves your servers |
| Open-weight model you run yourself | Run a downloadable model on your own servers | Data stays with you, can be cheaper at high volume | Engineering, hardware and upkeep are yours |

Buying makes sense when the job is the same everywhere. GharSeva wouldn't build its own SMS sender. Problem intake is closer to the core of the business, and a general tool is unlikely to know which parts its professionals carry.

Running an open-weight model needs people to set up servers, handle load at 8 am on a summer Monday and keep the model current. GharSeva's planned use comes to about ₹24,000 a month in model charges at made-up round prices (lesson 8 shows the sum). That is too small a bill to justify the extra work, so check your own volume and current prices before deciding.

Sneha and Arvind choose a hosted model through an API, with a date to review the choice after launch. Most teams start there.

## Customise in order of effort

Three methods change how a model behaves, and it pays to try them from the cheapest.

**Prompting** means writing instructions and examples that go with each request: the list of GharSeva's services, the format of the answer, what to do when unsure. It takes days, and a change can be tested the same afternoon. The free Prompt Engineering course on Varsity covers the craft.

**Retrieval-augmented generation** (RAG) means fetching relevant records first and giving them to the model along with the question. For a message about a noisy washing machine, the system finds similar past jobs and the part price list, then asks the model to suggest from those. It helps when the model lacks facts that you have. It adds a search step to build and keep accurate, and longer requests cost more and can be slower.

**Fine-tuning** means training a model further on your own examples. It can help with a consistent style or a narrow sorting task that prompting keeps getting wrong. It needs clean examples in quantity, and the work has to be repeated when you change the base model. It's also a weak way to store facts that change, such as prices.

The order matters because each step tells you whether you need the next. If a good prompt with the service list already gets the service type right, nobody has to build training data for it. If parts are often wrong because the model has never seen your job history, that points to retrieval.

## Your data is the lasting advantage

A competitor can call the same hosted model tomorrow and copy a prompt by guessing at it. What they can't copy is GharSeva's record of past jobs: what the customer wrote, what the professional found and fixed, and which parts were used.

That record connects "AC making tak-tak sound" to the part that solved it in real homes in Hyderabad and Bengaluru. It also covers how people here write, mixing Telugu or Hindi with English. Each completed job can add one more checked example, so the advantage can grow with use.

It only works if the record is good. Farah Khan finds notes that say "done" or "part changed" with no part named. Sneha asks for a short closing screen for professionals: pick the fault and the parts from a list. It's ordinary product work with no AI in it, and it may be the most valuable item in the plan. Much of it is also personal data. Under India's Digital Personal Data Protection Act, 2023, GharSeva should collect only what it needs, have consent, use it for the stated purpose and keep it safe.

## Choosing the model

Public rankings tell you little about a customer in Miyapur describing a leaking geyser. Farah builds a set of past jobs where the true fault is known and runs each shortlisted model on the same set.

| Question | What Sneha checks |
|---|---|
| Quality | Right service and parts on GharSeva's own cases |
| Latency | How long a customer waits, with and without a photo |
| Cost | Price per request at expected length and volume |
| Languages | English, Hindi, Telugu and Kannada, typed and spoken |
| Data terms | Whether the provider stores inputs or trains on them, and where |

Test each language separately, because a good overall score can hide weak Telugu. Data terms can rule out a model however well it scores. If voice needs a separate speech-to-text service, judge that too, since a misheard word spoils everything after it.

## Stay able to switch

Providers change prices, update models and retire old ones. Arvind puts one layer of code between the app and the model, so that changing provider doesn't mean rewriting the booking flow. The team keeps its prompts, job records and test cases in its own systems.

Switching is still work. A prompt tuned for one model may behave worse on another. The test set is what makes the move safe: run it on the new model and compare before any customer sees the change.

## Sneha's one-page note

| Part | Smart Describe |
|---|---|
| Goal | Fewer second visits |
| Approach | Hosted model through an API; prompting first, then retrieval from past jobs |
| Not now | Fine-tuning, own servers, a vendor tool |
| Advantage | Job records linking the description to the fix and parts |
| Model choice | Own test set, then latency, cost, languages, data terms |
| Fallback | Customers can browse services and book as before |
| Revisit when | Volume or price changes the sums, or quality stalls |

Vikram asked for AI this quarter. The note gives him a plan he can question, and it says what the team is choosing to leave out.

## Try this

Choose an AI feature for a business you know, such as answering admission queries at a coaching class. In a doc, compare the three options in a table and pick one. List the data the business already has that a competitor doesn't. Then give a chat model five realistic inputs, including one in a mix of two languages, and note in a spreadsheet which failures a better prompt could fix and which need facts the model doesn't have.

=== quick check
Q: A tutoring app's assistant gets fee and batch timings wrong because it has never seen them. What should the team try?
- Fine-tune the model on last year's fee and batch sheets
* Retrieve the current records and pass them to the model
- Move to an open-weight model on the company's servers
> The model lacks facts that change. Retrieval supplies current records at the time of the request, while fine-tuning stores changing facts poorly.

Q: Two rival apps use the same hosted model. What is hardest for one to copy from the other?
- The wording of the instructions sent with each request
- The choice of provider and the version of the model
* A record of past cases with their checked outcomes
> Prompts and providers can be matched quickly. Outcome data comes from doing real work over time.

Q: A team wants to move to a cheaper model. What makes this safe?
* Running its own test cases on the new model first
- Checking the new model's rank on a public leaderboard
- Keeping the prompt exactly the same as it was before
> A model can behave differently on the same prompt. Your own test cases show whether quality holds for your users before they see it.
