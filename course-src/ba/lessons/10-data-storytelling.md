---
title: Data Storytelling: Turn Analysis Into a Decision
slug: data-storytelling
summary: Turn findings into a one-page memo with one chart per point, check every number an AI summary states, and answer the sponsor's questions.
seo_title: Data Storytelling: From Analysis to Decision
seo_desc: Data storytelling with a real example: a one-page memo, one chart per point, headlines that state the finding and checks on AI summaries in BI tools.
keyword: data storytelling
---
## What data storytelling is for

**Data storytelling** is presenting analysis so that someone can understand it and decide what to do. It uses numbers, a few charts and plain sentences, in an order that follows the reader's decision.

Divya has a folder of queries, spreadsheets, interview notes and a process map. Ramesh Iyer, the head of operations, has about fifteen minutes and one choice to make: whether to spend the app and store teams' time on this problem. A walk through every step of the work would put the finding near the end, after Ramesh has stopped listening. Divya starts from the decision and keeps only what bears on it.

## The one-page memo

Divya writes the memo before any slides, because a memo shows gaps in the reasoning that a slide can hide. It has five parts: the problem, the finding, the recommendation, the cost of doing nothing and the ask.

> **Three stores account for 40% of app orders with missing items**
>
> **Problem.** In November, 6,300 of 90,000 app orders (7%) had at least one item missing at packing. We refunded ₹9,45,000, an average of ₹150 per affected order, and received 1,800 support tickets about missing items. The target is 4% by March 2027.
>
> **Finding.** Coimbatore RS Puram, Chennai Velachery and Chennai Anna Nagar had 2,520 affected orders out of 18,000 (14%). The other 35 stores had 3,780 out of 72,000 (5.25%). Fresh vegetables and dairy make up about 60% of missing items. The app's stock updates every 4 hours, so it can sell items a store has run out of, and packers can't see what the app is showing.
>
> **Recommendation.** Update stock every 30 minutes for the 200 fast-selling items. Let customers choose a substitute or a refund at checkout. Give packers a "last few left" alert. A way for packers to report an empty shelf is also on the requirements list, to follow.
>
> **Cost of doing nothing.** Refunds stay near ₹9,45,000 a month, with the tickets and unhappy customers that go with them. At 4%, affected orders would be 3,600 and refunds ₹5,40,000, a saving of ₹4,05,000 a month.
>
> **Ask.** Approve a pilot in the three stores, with time from Arjun's app team and Salma to build and measure it.

The ₹4,05,000 is an estimate, and the memo should say what it rests on: November's order volume and average refund holding steady. It also leaves out build cost, which Divya doesn't know. The memo says "to be estimated by Arjun and Salma" with no guess filled in.

One claim needs care. The stale stock explains why items could be sold after running out, and Karthik's account supports it. The order data alone doesn't prove it's the main cause in those three stores. Divya says so, and the pilot is how they'll find out.

## One chart for each point

A chart should make one comparison that a reader gets in a few seconds. Divya uses two.

| Point | Chart | What it shows |
|---|---|---|
| The problem is concentrated | Two bars | Affected rate: three stores 14%, other 35 stores 5.25% |
| Fresh items dominate | Sorted bars | Missing items by category, vegetables and dairy highlighted |

The title of each chart states the finding. "Missing items by store" makes the reader work out the point. "Three stores miss items in 14% of orders, the rest in 5.25%" gives it to them, and the bars back it up. Bar charts start at zero, or a small gap can look enormous. Divya drops a map of all 38 stores, which looked good and answered nothing Ramesh had asked.

## Using AI in BI tools

BI (business intelligence) tools such as Power BI have AI assistants, such as Copilot, that can draft a visual or write a summary under a chart. Features and plans change, so check what your version offers and whether your company allows it.

The drafts save time on layout. The sentences need checking one by one. Earlier in the project, an AI summary of a chart said missing items rose every week, and the weekly counts didn't show that. A summary like this sounds like something an analyst would write, which is why it slips through.

Divya copies every number and every trend word ("rose", "highest", "mostly") into a list and ticks each against the query results. Anything that can't be traced gets deleted. Divya can also ask a chat model to act as a doubtful head of operations and list questions about the memo, using totals only, with no customer data.

## The conversation with Ramesh

Ramesh reads the memo and asks questions. These are the ones that change the decision.

**"If we fix only those three stores, do we reach 4%?"** No. If the three came down to the other stores' rate of 5.25%, they would have 945 affected orders instead of 2,520. The company total would be 4,725 out of 90,000, which is 5.25%. Reaching 4% needs improvement in the other stores too, and the stock refresh and checkout choice can apply to all 38.

**"Won't substitutions just move the problem?"** Partly they could. A substituted item isn't counted as missing, so the rate can fall while some customers are unhappy with what they got. Divya proposes tracking substitutions, rejected substitutes and tickets alongside the affected rate.

**"What don't you know?"** Why these three stores differ. They may sell out faster, restock at different hours or record items differently. Divya plans to sit with Lakshmi at RS Puram and watch a busy evening.

Saying "I don't know yet" with a plan to find out costs less than a confident answer that falls apart in a month.

## What happens next

Ramesh approves the pilot in the three stores. Before it starts, Divya writes down how it will be judged: the affected rate in those stores against their 14% starting point, the other 35 stores over the same weeks for comparison, substitutions and refunds, and the number of missing-item tickets. Divya also fixes the review date and who decides on the wider rollout.

The comparison matters. A festival week or a supply problem can move every store's numbers, and without the other 35 you could credit the pilot for a change it didn't cause.

## Try this

Take a small dataset you know, such as your monthly spending by category. Ask a chat model to suggest three findings from a table with no personal details, then check each against the sheet. Pick the one that would change a decision. Write a one-page memo with the five parts and one chart whose title states the finding. Ask a friend to read it for one minute and tell you what you want them to do.

=== quick check
Q: Which chart title works best for a sponsor deciding where to spend on delivery delays?
- Delivery delays across all of our zones in the month
- A detailed comparison of zone-wise delivery timing
* Two zones cause half of all late deliveries
> A title that states the finding tells the reader the point before they study the bars. The others only name the topic.

Q: An AI summary under your sales chart says "sales grew steadily". What do you do?
* Check the figures behind it and cut it if they differ
- Keep it, since the assistant reads from the same chart
- Soften it to "sales mostly grew" and send the report
> AI summaries can state trends that aren't in the data. Softening the wording doesn't check it.

Q: A pilot store's complaints fell after a change. What helps most in judging whether the change caused it?
- A longer memo explaining why the change should work
* The same measure in similar stores without the change
- A chart of the pilot store with a smoothed trend line
> Other stores show what happened anyway over the same weeks, such as a seasonal dip in orders.
