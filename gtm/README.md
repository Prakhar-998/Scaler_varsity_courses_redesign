# GTM tracking for the free courses

The plugin pushes `vfc_*` events to `dataLayer` on every free-course page.
`varsity-free-courses-gtm.json` holds one GA4 event tag that sends all of them to GA4 `G-X8J960R3BN` (the property Site Kit uses), plus its trigger and variables.

## Import (once)
1. GTM → container `GTM-KL7SJVHZ` → Admin → Import container.
2. Choose `varsity-free-courses-gtm.json`, workspace: new ("Free courses tracking"), option **Merge → Rename conflicting tags, triggers and variables**.
3. Preview on `/varsity/blog/free-courses/` and check the events below in Tag Assistant, then Submit → Publish.
4. GA4 → Admin → Custom definitions: add event-scoped dimensions `vfc_course`, `vfc_lesson`, `vfc_page_type`, `vfc_where`, `vfc_target`, `vfc_module`, and metrics `vfc_percent`, `vfc_score`.
5. GA4 → Admin → Key events: mark `vfc_gate_submit` (lead) and `vfc_certificate_issued`.

## Events
| Event | When | Extra parameters |
|---|---|---|
| vfc_hub_view | /free-courses/ opens | |
| vfc_course_view | course page opens | |
| vfc_lesson_view | any lesson opens | vfc_module, vfc_order |
| vfc_final_view | final-assessment page opens | |
| vfc_course_card_click | course card on the hub | vfc_target (course), vfc_link |
| vfc_start_click | "Start lesson 1" / "Continue" | vfc_where (course_hero, course_aside) |
| vfc_module_toggle | module opened/closed in the outline (lesson pages) | vfc_target, vfc_open |
| vfc_hub_filter / vfc_hub_search | category chip / search box on the free courses page | vfc_target (chip name; "typed" for search, never the text) |
| vfc_outline_click / vfc_toc_click | lesson link in the outline / lesson sidebar | vfc_link |
| vfc_lesson_nav | previous / next lesson | vfc_target |
| vfc_scroll | 25/50/75/100 % of a lesson or the course page | vfc_percent |
| vfc_gate_view / vfc_gate_submit | lead form seen / sent | vfc_role |
| vfc_quick_check | quick-check answer | vfc_correct |
| vfc_lesson_complete | lesson marked done | vfc_done, vfc_total |
| vfc_final_locked | final page opened before all lessons are done | vfc_left |
| vfc_quiz_start / vfc_quiz_submit | PressPrimer start / submit buttons | |
| vfc_quiz_result | results screen | vfc_passed (1/0), vfc_score (%) |
| vfc_certificate_issued | first results screen after a certificate was issued | |
| vfc_cert_resend | "Email my certificate" on the final page | vfc_ok (1/0) |
| vfc_programme_click | IIT Delhi programme links | vfc_where (lesson_sidebar, lesson_sidebar_title, lesson_band, course_band), vfc_link |
| vfc_outbound_click | any other off-site link inside a course page | vfc_link |

Every event also carries vfc_page_type, vfc_course, vfc_course_id and vfc_lesson. No names or emails are pushed.

- `vfc_gate_rejected`: the server refused the unlock form. `vfc_target` names the fields (e.g. `email,phone`) or `captcha`. Never the values.
