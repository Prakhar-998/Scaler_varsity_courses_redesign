---
title: AI Product Cost: Work Out the Unit Economics
slug: ai-product-cost
summary: Calculate what an AI feature costs per request, per booking and per month, set it against what it saves, and decide what to cut and what to charge.
seo_title: AI Product Cost: Per-Request and Monthly Maths
seo_desc: Work out AI product cost step by step: per request, per booking and per month, compared with savings, plus ways to cut it and how to price AI features.
keyword: ai product cost
---
## Why the sum comes before the launch

**AI product cost** is what it takes to run a feature whose every use calls a model. Saving an address costs close to nothing once it's built. Smart Describe costs money each time a customer asks it something, so the bill grows with use. A feature can be popular and lose money, and a PM who finds out from the monthly invoice has few good options left.

Models are usually billed by the **token**, a small chunk of text, often part of a word. You pay for what goes in (your instructions, the customer's words, any photo) and for what comes out. A long prompt, a large image, a long answer or a second model call each add to it. Sneha works with made-up round prices for this case. Check current pricing with your provider before using any figure.

## The cost per booking

| Request type | Price per request |
|---|---|
| Text only | ₹0.40 |
| With a photo | ₹1.20 |

Assume that turning a voice note into text is covered by these prices. In a real product it may be billed separately, so ask.

About half of requests include a photo, so the average is 0.5 × ₹0.40 + 0.5 × ₹1.20 = ₹0.20 + ₹0.60 = **₹0.80 per request**.

Customers don't always ask once. Some add a photo after the first try or record the voice note again. The planning figure is 1.25 requests per booking, so ₹0.80 × 1.25 = **₹1.00 per booking**.

## The monthly bill

GharSeva takes about 60,000 bookings a month. The target is for 40% of them to use Smart Describe.

1. 60,000 × 40% = 24,000 bookings.
2. 24,000 × 1.25 = 30,000 requests.
3. Half have a photo: 15,000 × ₹1.20 = ₹18,000.
4. Half are text only: 15,000 × ₹0.40 = ₹6,000.
5. Total: ₹18,000 + ₹6,000 = **₹24,000 a month**.

The app runs daily, so over 30 days that's 800 Smart Describe bookings and ₹800 a day. People who ask and then don't book also cost money. Sneha keeps them inside the 1.25 and checks that figure against real logs after launch.

## What it saves

The target is to bring the second-visit rate for these bookings from 18% to 14%, and each second visit costs GharSeva about ₹250.

| Step | Sum | Result |
|---|---|---|
| Second visits today | 24,000 × 18% | 4,320 |
| Second visits at target | 24,000 × 14% | 3,360 |
| Visits avoided | 4,320 − 3,360 | 960 |
| Money saved | 960 × ₹250 | ₹2,40,000 a month |

Savings of ₹2,40,000 against model charges of ₹24,000 is ten to one, leaving ₹2,16,000 a month. That figure isn't profit. It still has to pay for the team's time, monitoring, photo storage and people checking results.

The saving is also a forecast, while the bill is nearly certain once people use the feature. So Sneha asks what drop would only just cover the model charges. ₹24,000 ÷ ₹250 = 96 visits, and 96 out of 24,000 is 0.4 points. The rate has to fall from 18% to 17.6% to pay for the calls. Below that, the feature loses money even before salaries.

## When the assumptions move

Change one input at a time and see what happens to the ₹24,000.

| What changes | Sum | Monthly cost |
|---|---|---|
| Every request has a photo | 30,000 × ₹1.20 | ₹36,000 |
| 2 requests per booking | 24,000 × 2 × ₹0.80 | ₹38,400 |
| Every booking uses it | 60,000 × ₹1.00 | ₹60,000 |

All three are still small beside the target saving. In a product with a longer prompt, several model calls per task or a tiny saving per use, the same changes could decide whether it survives.

## Ways to cut the cost

**Shorten the prompt.** An early version may send the full list of services, parts and prices with every request. Sending only what belongs to the likely service cuts the input. Prices can be looked up by ordinary code after the model has named the job.

**Use a smaller model for easy cases.** "Tap leaking" probably doesn't need the same model as a blurry photo with a mixed-language voice note. Suppose a smaller model cost a made-up ₹0.15 and handled 10,000 of the text requests. The saving would be 10,000 × ₹0.25 = ₹2,500 a month. That is modest here, and it means two models to test and monitor, so Sneha leaves it for later.

**Cache what repeats.** If the same request arrives twice, reuse the stored result. Free text rarely matches exactly, but some providers charge less for a repeated fixed part of a prompt, such as the instructions.

**Limit retries.** After three tries on one problem, show the service list. A customer on a fourth attempt needs a different route, and a fault in the app can't run up thousands of calls.

Run the test set after any change. A cheaper set-up that picks the wrong professional more often saves paise per booking and adds ₹250 visits.

## Speed, cost and quality

These three pull against each other. A larger model or an extra checking step may improve the likely issue, and both add seconds and money. Sneha's limit is a suggestion within 8 seconds for 95 requests in 100. An option that is slightly more accurate but breaks that limit is rejected, since customers who give up waiting get no benefit from it.

## Should customers pay?

There are three common ways to charge for AI features. You can include them in the existing product, charge for usage (per document or per minute), or sell **credits**, a prepaid allowance that each use draws down. Usage and credits protect you when heavy users cost far more than light ones, and they make people think before each use.

GharSeva keeps Smart Describe free. It costs about ₹1.00 per booking, and its value comes from customers using it, because fewer wrong bookings is the gain. A fee of even a few rupees would give people a reason to skip it and pick a service by guesswork. If a later feature cost ₹20 a use, Sneha would have to ask the question again.

## Try this

Take an AI feature such as photo-based expense entry for a small business. In a spreadsheet, put your own made-up price per request, requests per task, the share with images and tasks per month. Calculate the monthly cost, then the money or time saved. Find the break-even point, then double the requests per task and see whether your conclusion holds. Ask a chat model to check your formulas.

=== quick check
Q: A feature has 5,000 tasks a month, 2 requests per task and ₹0.50 per request. What is the monthly model cost?
- ₹2,500
* ₹5,000
- ₹10,000
> 5,000 × 2 gives 10,000 requests, and 10,000 × ₹0.50 is ₹5,000.

Q: An AI feature's cost doubled while the number of tasks stayed the same. What should you check first?
* Requests per task and the size of each input
- The total number of users who have signed up
- The price customers pay for the main product
> With tasks unchanged, the rise comes from more calls per task, bigger inputs or a price change. Retries and longer prompts are common causes.

Q: When does charging per use make most sense for an AI feature?
- When each use is very cheap and you want everyone to try it
- When the feature exists to cut the company's own costs
* When some users cost far more to serve than others do
> Usage pricing ties what a person pays to what they consume, which protects you from heavy users.
