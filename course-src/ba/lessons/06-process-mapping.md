---
title: Process Mapping With AI: As-Is, To-Be and Gaps
slug: process-mapping
summary: Map how an app order really gets packed, use AI to turn shadowing notes into swimlanes and a to-be process, and check the map with the people who do the work.
seo_title: Process Mapping With AI: As-Is to To-Be Guide
seo_desc: Process mapping with a real example: an as-is order flow, shadowing notes, AI-drafted swimlanes, a to-be process and a gap analysis table you can copy.
keyword: process mapping
---
## What a process map is for

**Process mapping** is writing down the steps of a piece of work in order, with who does each one and where decisions happen. The map of how it works today is called the **as-is** process. The map of how it should work is the **to-be** process.

Divya needs both. User stories describe single needs, and a missing item is the result of a chain: the app shows stock, a customer orders, a store receives the list, a packer walks the aisles. A fix at one point can fail because of the step before it. Without a map, a team may build a "last few left" alert and never notice that the figure behind it is hours old.

## The as-is process on paper

The store has a written standard operating procedure (SOP) for app orders. Divya starts there, and it reads cleanly.

| Step | Who | What happens |
|---|---|---|
| 1 | Customer | Picks items the app shows as available and pays |
| 2 | App | Sends the order to the store |
| 3 | Packer | Opens the pick list and collects items |
| 4 | Packer | Marks any item not found as missing |
| 5 | Packer | Packs the order and closes it |
| 6 | Billing system | Refunds missing items |
| 7 | Delivery partner | Delivers the order |
| 8 | Customer | Receives it, and may raise a ticket |

If the work ran like this, there would be little to explain. In November 2026, 6,300 of 90,000 orders (7%) still had at least one item missing at step 4.

## Shadowing Karthik

Lakshmi lets Divya spend a shift at RS Puram beside Karthik, who packs app orders. Divya doesn't correct or suggest anything. Divya watches, asks "what made you do that?" and writes it down with the time.

The notes show steps the SOP doesn't have:

- When a shelf is empty, Karthik checks the back room before marking an item missing. New stock is sometimes there, still in crates.
- Walk-in shoppers buy from the same shelves. Something available when the order was placed can be gone by packing time.
- Karthik can't see what the app is showing. If the curd has run out, there's no way to tell the app, so more orders for curd keep arriving.
- Karthik writes empty shelves on a slip of paper and hands it to the shift lead later in the day.
- Damaged vegetables are marked missing, because there's no other option on the screen.

The third point explains a lot. The app's stock levels update from the store systems every 4 hours, so for part of that window the app can sell what the shelf no longer holds, and the person who knows has no way to say so.

## Turning notes into swimlanes with AI

A **swimlane** map puts each role in its own lane, so handoffs are visible. Divya types up the notes, leaves out customer names and phone numbers, and asks an approved chat model: "Turn these notes into a swimlane outline with lanes for customer, app, store system, packer and shift lead. Show each decision as a yes or no question. Use only steps in my notes. List anything you had to assume."

The outline comes back well organised:

```
Customer:     places order
App:          checks its stock copy -> sends order to store
Packer:       opens pick list -> item on shelf?
              yes: pick it
              no:  item in back room?
                   yes: pick it
                   no:  checks app stock -> marks missing
Store system: sends stock levels to app every 4 hours
Shift lead:   receives paper slip of empty shelves
```

One line is wrong. "Checks app stock" isn't in the notes, and Karthik can't do it. The model has seen many descriptions of retail processes and filled in what a sensible system would have. The list of assumptions didn't mention it.

This kind of mistake is dangerous because it reads as normal. A manager skimming the map would believe packers already had that view, and nobody would ask for it. Divya checks every box against a note, deletes this one and adds the true step: the packer has no way to report an empty shelf to the app.

## The to-be process

Divya then asks the model to propose changes for each problem in the corrected map, one at a time, with the problem it solves. Divya rejects "count all shelves every hour", which no store has the staff for. The draft that survives is this:

1. The store system sends stock for the 200 fast-selling items to the app every 30 minutes.
2. At checkout the customer chooses substitute or refund.
3. The pick list flags items with few units left, and the packer takes them first.
4. The packer checks the shelf, then the back room.
5. If the item isn't there or is damaged, the packer marks the reason and follows the customer's choice.
6. The shift lead sees these marks during the shift and arranges restocking.

## Gap analysis

A **gap analysis** puts the two maps side by side and names what has to change. It turns a picture into a work list.

| As-is | To-be | Gap | Change needed |
|---|---|---|---|
| Stock updates every 4 hours | 200 fast sellers every 30 minutes | Data too old | Salma: more frequent feed |
| No choice for the customer | Substitute or refund at checkout | No way to record it | Arjun: app screen and packer view |
| No low-stock warning | Flag on pick list | Packer finds out at the shelf | Pick list change |
| Paper slip to shift lead | Live marks with reasons | Late and easily lost | Reason codes and a shift view |

Each row has an owner or a system to change. A gap with neither tends to stay on the page.

## Check the map with the people who do the work

Some diagram tools can draw boxes and arrows from a text outline, and chat models can produce the text in a diagram format. This saves fiddling with shapes. Features change, so check what your tool accepts, and use only tools your company has approved for process details.

A neat diagram looks finished, which discourages questions. Divya prints the map and walks Karthik through it box by box, then does the same with Lakshmi. Karthik points out that during the evening rush the back-room check often gets skipped. That goes on the map too, with a note that the to-be process has to work when the store is busy.

## Try this

Watch or recall a process with at least two people in it, such as ordering at a college canteen. Write the steps as you think they happen, then observe once and mark the differences. Paste your notes into a chat model and ask for a swimlane outline and a list of assumptions. Check each box against your notes and delete any step you didn't see. Finish with a three-row gap table in a spreadsheet.

=== quick check
Q: An AI map of a clinic shows the receptionist "checks the doctor's live calendar". Your notes don't mention it. What should you do?
- Keep it, as most clinics are likely to have one
* Verify it with the receptionist before it stays in
- Move it to the to-be map and treat it as agreed
> A model can fill gaps with what usually happens elsewhere. Only the people doing the work can confirm a step exists here.

Q: Why shadow a worker when a written procedure already exists?
- To measure which staff member is working too slowly
- To replace the written procedure with the worker's own opinions
* To find the workarounds and steps the document misses
> Procedures describe the planned work. Watching shows the extra checks, paper notes and shortcuts where problems often sit.

Q: In a gap table, one row reads "orders are late" with no change or owner. What is missing?
* What has to change and who will act on it
- A colour code to show how serious it feels
- A longer description of the late orders
> A gap analysis is meant to produce work. A row with no change or owner records a complaint and leads nowhere.
