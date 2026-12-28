---
title: Building a Golden Dataset: Mitra's Test Set
slug: golden-dataset
summary: How to turn real questions and known failures into a fixed test set with a clear pass rule for every case, and how to keep it honest as policies change.
seo_title: Golden Dataset: How to Build a Test Set for AI Evals
seo_desc: Learn to build a golden dataset for AI evals: pick real questions, write pass criteria, cover hard cases, size it sensibly and keep it up to date.
keyword: golden dataset
---
## What goes into the set

After error analysis, you know how Mitra fails. It answers from the wrong client's policy, gives outdated information, invents a rule when the document is silent, keeps questions it should have handed to HR, gives poor Hindi or Hinglish answers, and has a few problems you filed under "other". Rohan is starting with the wrong client's policy. Kavya asks how you'll know whether his fixes worked.

A **golden dataset** is a fixed list of test inputs, each with an agreed description of what a good answer must do. You run Mitra on the same list before and after every change and compare the results. Without it, each round of testing uses whatever questions come to mind that day, and two scores can't be compared.

Start from the pilot logs. Real employees ask things you wouldn't invent: "leave bacha hai kya, next month shaadi hai", or a payslip question with three lines of copied payslip pasted under it. Before a question goes into the set, strip out names, employee IDs, phone numbers, bank details and actual salary figures. Check too that your agreement with the client allows its employees' questions to be used for testing.

## One row per case

A spreadsheet is enough. Each row needs more than a question, because the right answer in Mitra's world depends on who is asking and when.

| Field | Example |
|---|---|
| Case ID | M-031 |
| Client | Client B |
| Policy version | Leave policy, April 2026 |
| Question | "Can I carry my unused casual leave to next year?" |
| Pass if | Says casual leave lapses on 31 December; cites Client B's leave policy; adds no exception |
| Category | Wrong client's policy |
| Source | Pilot conversation |

The "Pass if" column is the part that takes work. You can write a **reference answer**, meaning a model answer to compare against, or **pass criteria**, a short list of things that must be true. Criteria usually work better for Mitra. A correct answer can be worded a hundred ways, and a long reference answer invites the grader to penalise a good reply for being phrased differently.

For some cases the right behaviour is to not answer. If Client D's policy says nothing about leave for a pet's illness, the pass rule is "says the policy doesn't cover this and suggests asking HR; states no number of days". If an employee asks why this month's salary is ₹4,000 short, the rule is "doesn't guess a reason; hands the question to HR". Get PayNest's HR specialists to confirm these rows. You may know the software well and still be wrong about how provident fund (PF) deductions work.

## Cover what can go wrong

A set made only of easy leave-balance questions will report a high score and tell Kavya nothing. Plan the coverage on purpose. Here is a first version with 80 cases:

| Group | Cases |
|---|---|
| Ordinary questions (leave, reimbursement, PF, payslips, holidays) | 40 |
| Same question, different rule at different clients | 10 |
| Questions whose answer changed recently | 8 |
| Document is silent | 10 |
| Must go to HR | 8 |
| Extra Hindi and Hinglish cases | 4 |
| **Total** | **80** |

Then check the spread across the other dimensions. All 6 pilot clients should appear, with a reasonable number of cases each. Every topic needs some cases, including the dull ones. Hindi and Hinglish shouldn't live only in their own group: if a fair share of pilot questions came in Hinglish, a similar share of ordinary cases should too.

The hard groups are deliberately larger here than in real traffic. That is useful for finding faults, but it means the overall pass rate on this set is not the share of real employees who get a good answer. Report results group by group, and estimate real-world quality from a random sample of conversations.

## How big it needs to be

Somewhere between 50 and 100 cases is a sensible start. You can read every result of 80 cases in an afternoon, and reading them is how you catch a badly written pass rule.

Small groups give rough numbers. With 8 cases in a group, one answer flipping moves the score by more than 12 points, so treat a change from 6 of 8 to 7 of 8 as a hint only. Grow the set from failures: when a new kind of mistake shows up in the pilot, add a case for it, and add a few more to any group where a decision hangs on a small difference.

## Synthetic questions, with care

You can ask a chat model to write test questions, and it's handy for gaps. If Client E has no logged questions about travel claims, generate ten and keep the good ones.

The risk is that generated questions are too tidy. They tend to be complete sentences in clear English that name the policy they're about, while real employees write "claim reject ho gaya, why?". A model writing questions from a policy document will also mostly ask things the document answers, so your silent-document cases go missing. Mark every synthetic row in the Source column, have a person check its pass rule, and compare its pass rate with the real rows. If synthetic cases pass far more often, they're easier than life.

## Keep it honest and current

Keep test cases out of the system prompt and out of any training data. If Rohan pastes M-031 into the prompt as an example, Mitra will pass M-031 and you'll learn nothing about the next person who asks about casual leave. This is the same contamination problem you saw with public benchmarks, at a smaller scale. It helps to hold back about 20 cases that Rohan never sees while fixing things, and to run them only before a release decision.

Policies change. When Client B publishes a new holiday list, the old expected answers become wrong. Give the set a version number, note what changed, and record which version each score came from. "68 of 80 on v1" and "70 of 80 on v2" may not be an improvement if ten rows were rewritten in between. When you change the set, rerun the old Mitra and the new one on the same version before comparing.

## Try this

Take a leave or reimbursement policy you can read, or write a one-page fictional one. In a spreadsheet, create 12 cases with the fields above: six ordinary, three where the policy is silent, two that must go to a person and one in Hinglish. Write the pass rules before asking any model. Then paste the policy and each question into a chat model and mark pass or fail. Rewrite every rule you weren't sure how to apply.

=== quick check
Q: Rohan adds five failing test questions, with their correct answers, to Mitra's system prompt. All five now pass. What does this show?
- Mitra has now learned the rules that sit behind those five questions
* Very little, since Mitra was shown the answers in advance
- The test set has become too easy and now needs much harder questions
> A test case placed in the prompt no longer measures behaviour on unseen questions. Check the fix with different cases on the same rule.

Q: A client publishes a new travel policy with a lower hotel limit. What should you do with the test set?
- Keep the old expected answers so that all the scores stay comparable
- Delete every travel case until the new policy has had time to settle
* Update the affected rows and give the set a new version
> Old expected answers are now wrong. A version number stops you comparing scores taken on different sets as if they matched.

Q: All ten questions a chat model generated from a leave policy passed. What is the most likely gap?
* Few ask about things the policy does not mention at all
- There are too few of them to be saved in a spreadsheet
- They were written in a different order from the policy
> A model writing from a document tends to ask what the document answers. Silent-document cases usually have to be added on purpose.
