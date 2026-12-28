# Varsity Free Courses — context for Claude Code

WordPress plugin that runs the free courses on InterviewBit Varsity:
https://www.interviewbit.com/varsity/blog/free-courses/ (modelled on appliedaicourse.com/blog/free-courses/).
Owner: Prakhar Jaiswal (SEO, Varsity / Scaler). No tech team involved, so this repo is the whole product.

## Rules
- Commit as **Prakhar Jaiswal <prakhar.jaiswal@interviewbit.com>** only. No Claude co-author or trailer lines.
- Never edit or publish in Varsity WordPress yourself. Prakhar makes WP changes. You change code, push, and he clicks Update.
- Look (since v0.6.0, approved by Prakhar 2026-12-23): follows the Varsity brand at interviewbit.com/varsity, not the blog theme. Ember `#ff5a1f` and warm tones, square corners, Space Grotesk headings, DM Sans text (Google Fonts). Variables live at the top of `assets/vfc.css`. Some liberty with colours is fine; keep new work in this palette rather than reverting to the old navy look.
- In course or blog content, set every FAQ question heading to font size **M** (block editor's right-hand bar), even if it's already H3. `build.py` does this for H3s under an H2 that says FAQ / Frequently asked (`has-medium-font-size`).
- `_local/` holds old build zips and test files. It's gitignored, never commit it.

## How a change ships (the main workflow)
1. Edit and test (`php -l` on changed PHP, `node --check assets/vfc.js`; `tests/updater/run.sh` if you touched the updater).
2. Bump the version in **both** places in `varsity-free-courses.php`: the `Version:` header and `VFC_VERSION`. Patch for style fixes (0.4.0 → 0.4.1), minor for features.
3. Commit, then `git tag vX.Y.Z && git push origin main --tags`.
4. GitHub Actions (`.github/workflows/ci.yml`) lints, checks the tag matches the Version header, and attaches `varsity-free-courses.zip` to a release. The zip folder must be `Scaler_varsity_courses_redesign/`, because that's the folder name on the live site.
5. WordPress (`includes/updater.php`) reads the latest release using the token saved under Free Courses → Updates, and shows "Update available" on Plugins. Prakhar clicks Update, or it installs itself if auto-updates are on. The updater checks every 30 minutes; "Save and check now" on the Updates page forces a check.
- Repo: `Prakhar-998/Scaler_varsity_courses_redesign` (private). The header `Update URI: https://github.com/Prakhar-998/Scaler_varsity_courses_redesign` connects the plugin to the updater. Don't remove it.
- Don't add back the old `GitHub Plugin URI` header. Git Updater is installed on the site but needs a paid licence for private repos.

## Live site facts
- Plugin folder on the server is `Scaler_varsity_courses_redesign/`. An older inactive copy in `varsity-free-courses/` (0.3.1) may still need deleting.
- Course **Agentic AI** is course post ID 4895, at `/free-courses/agentic-ai/` (renamed from `agentic-ai-course` in 0.19.3: `old_slugs` in course.json lets the importer rename the existing post, and old course and lesson URLs 301 via `_wp_old_slug`).
  - 12 lessons in 4 modules, plus a final lesson at `/free-courses/agentic-ai/final-assessment/`.
  - Since 0.26.0 lessons are at `/free-courses/<course>/<lesson>/` again (team decision 2026-12-28: only the hub and course pages are indexed; noindex is set by post type in `seo.php`, so the URL needs no marker). The 0.12.0–0.25.x `/<course>/lesson/<lesson>/` URLs 301 to them.
  - Featured image: media ID 4909.
- PressPrimer Quiz **#1**: 40-question bank, 20 questions per attempt, 30 minutes, 70% to pass, guest access with email required.
- PressPrimer Certificate template **ID 1**, "Agentic AI Course Certificate". Email From name "Varsity Certificates", from prakhar.jaiswal@interviewbit.com.
- Mail goes through WP Mail SMTP with the Gmail mailer, sending as Prakhar's work account. A noreply address from IT is still pending.
- Since 0.20.0 the unlock form posts to admin-ajax `vfc_lead` (`includes/leads.php`), not to the Sheet. WordPress checks the fields (real-looking names, no throwaway or misspelt email domains, the domain receives mail, an Indian mobile that isn't 9999999999 or 9876543210), the optional Cloudflare Turnstile captcha (keys in Settings), 8 tries per IP per hour and time-on-form (under 2s: dropped silently), then forwards to the Sheet. The Sheet URL is no longer in the page. Test the checks with `vfc_check_lead()`.
- Leads go to the Google Sheet "Varsity Free Courses – Leads" (tab "Leads") through the Apps Script in `apps-script/Code.gs`. The deployed `/exec` URL is saved in Free Courses → Settings.
- NitroPack caches pages, and its WP plugin can only exclude whole post types. That's why `vfc_fresh_nonces` (admin-ajax) gives the final-assessment page fresh PressPrimer nonces.
- CloudFront in front of the blog ignores `?ver=` and keeps its own Brotli copy of static files: after 0.6.x it kept serving the 0.5.1 `vfc.css` to browsers. So `vfc_asset_url()` (frontend.php) copies `assets/vfc.css`/`vfc.js` and the site images (certificate preview background and QR, card art; since 0.15.1, after the old preview background kept showing) to `uploads/vfc-assets/<name>.<hash>.<ext>` and links those; a changed file gets a new name, so no purge is needed. Copies older than 30 days are deleted.
- The blog theme (Blocksy) colours links green via `--theme-link-*`; vfc.css resets those inside `.vfc` to ember.
- Preview mode: until "live" is ticked in Free Courses → Settings, visitors get a 404, pages are noindex, and courses are left out of the sitemap and site search.

## Code map
- `varsity-free-courses.php`: header, constants, requires.
- 0.19.0: course page hero shows the certificate name (`vfc_cert_title()`) as the big heading; the real H1 (post title, for SEO) is small above it. Hub hero certificate is as large as the course page's (500px). The programme band (IIT Delhi, bottom of course and lesson pages) forces white text over the theme's dark h2 (0.19.1); the Varsity footer below it keeps its light look. Settings → "Coming soon cards" (`hub_coming`: `Name | Category | picture` per line, `vfc_hub_coming()`) adds non-clickable cards to the hub; a card hides itself when a published course has the same name. New `agentic.svg` card art (agent loop: plan, tools, act, observe).
- `includes/settings.php`: `vfc_settings` option (live, lead_endpoint, gate_after=4, brand, programme link, consent text, hub_faq); `vfc_opt()`.
  - hub_faq: the FAQ at the bottom of the free courses page (closed `<details>` dropdowns, question only until clicked), `Q:`/`A:` blocks separated by blank lines (`vfc_hub_faqs()`); empty hides it.
- `includes/post-types.php`: CPTs `vfc_course` (archive `free-courses`) and `vfc_lesson`.
  - Rewrite rules: `free-courses/<course>/<lesson>/`, plus the old `free-courses/<course>/lesson/<lesson>/` (`VFC_LESSON_SEGMENT`) which only 301s; that more specific rule must stay first. Bump `VFC_REWRITE_VER` when rules change: rules are flushed once per value on init, because plugin updates don't run the activation hook.
  - Lesson slugs only need to be unique within their course.
- `includes/meta.php`: meta boxes, with keys `_vfc_<key>`.
  - Course: level, duration, format, skills, badge, programme_url/label/title/org/badge/hook/points, ppq_quiz_id, cert_template_id. Programme title/org/points come from `course-src/course.json` and fill the ember programme card in the lesson sidebar, the end-of-lesson pitch (`vfc_programme_strip`, above the pager) and the course-page band.
  - Course page (since 0.15.0, Figma "02 Course landing page"): peach hero with breadcrumb, FREE/CERTIFICATE tags, 4 stats (lessons, modules or chapters, hours from duration, level) and the certificate preview; then a "Who this is for" box (the content's "Who this course is for" section, moved out of the text) next to "What you'll learn" (outcomes); then "Course content", one row per lesson with its H2s as chapters (`vfc_lesson_chapters()`), and the final assessment row; then the rest of the editor content (intro, FAQs). Skills are no longer shown. cert_title is the course name on certificate previews.
  - category and card_art: the hub card's category label and filter chip, and its banner picture (`assets/img/card-art/<key>.jpg` Varsity-style 3D renders since 0.24.0, see card-art/CREDITS.md; `.svg` is the fallback: agentic, fde, default; drawn in Figma). Both fall back to a guess from the slug.
  - Programme card fields: programme_org/org_sub/monogram/badge/stats (`value|label` lines). `vfc_programme_band()` is the orange band at the bottom of course and lesson pages.
  - Bylines say "By <brand>" (Settings → brand, "Varsity"), not the WP author.
  - Lesson: course, module_no/title, order, read_time, summary, media_url, is_final, quick_check.
- `includes/helpers.php`: lesson ordering and modules, media embeds (YouTube-nocookie, Vimeo, Drive, mp4), quick-check parser.
  - Quick-check format: `Q:` for the question, `- wrong`, `* right`, `> why`, blank line between questions.
- `includes/frontend.php`: templates, the localized `VFC` JS object, the head unlock script, the gate form, the certificate preview.
- `includes/seo.php`: `vfc_robots_rule()`. Preview: everything noindex, nofollow. Live: only the hub and course pages are indexable. Every lesson (incl. final assessment) is noindex, follow (meta and X-Robots-Tag header) and out of the Yoast sitemap. Decided by the team 2026-12-23; don't make lessons indexable again without asking. PressPrimer's certificate pages (`/certificate/<id>/`) and the verify page are always noindex, nofollow (they show learners' names), and the verify page is kept out of the Yoast sitemap (0.18.1). JSON-LD: Course, ItemList, and Article on lessons with a registration-wall `hasPart` (`.vfc-gated`, isAccessibleForFree false) when the gate is on.
- `includes/pressprimer.php`: issues the PressPrimer certificate to guests on `pressprimer_quiz_quiz_passed`.
  - Name and email come from cookies `vfc_cert_name` / `vfc_cert_email`.
  - Duplicates are skipped by post meta.
  - Also contains `vfc_pp_create_assessment()` and `vfc_fresh_nonces`.
  - `vfc_ajax_resend_cert` (admin-ajax `vfc_resend_cert`, no nonce because of NitroPack): "Email my certificate" on the final page calls `PressPrimer_Certificate_Email_Service::resend()` for the certificate stored under `_vfc_cert_<md5(email or u<ID>)>`. 2 a day per learner and course, 10 a day per IP, admins unlimited.
  - `ppcert_issuer_name` filter sets the issuer on new certificates (PressPrimer source: plugins.svn.wordpress.org/pressprimer-certificate).
  - Issuer name: PressPrimer shows the site name ("Varsity Blog"). `option_blogname` is swapped for the `issuer` setting (default "Varsity by InterviewBit") only on `/ppcert/` REST routes, the verify-certificate page and while issuing. Sets cookie `vfc_cert_issued` so JS can push `vfc_certificate_issued`.
  - PressPrimer grades selected answers by **index**, not by ID.
- `includes/screens.php` (0.16.0, Figma 08–14): the final quiz and certificate screens. PressPrimer renders them; this adds our words and buttons through its hooks, and the "Quiz and certificate screens" block at the end of vfc.css styles them.
  - Quiz intro: eyebrow, lead, number tiles, "Before you start". Result: score ring (green pass, orange retry), "You passed" / "Almost there", Claim certificate (links to the learner's PressPrimer certificate page, found by the `_vfc_cert_` meta), Review lessons, the programme box. PressPrimer button words are renamed with `gettext_pressprimer-quiz`.
  - Certificate page `/certificate/<id>/` and the verify page get body class `vfc-cert-page`, vfc.css and the fonts. The certificate page adds the heading, LinkedIn / copy link / X buttons (`ppcert_view_page_actions`) and the programme box. The verify page adds the certificate picture and View course / Verify another under a verified result. Both pictures are PressPrimer's render of the issued certificate, so they always show the real design that certificate was issued with.
  - Varsity footer (0.17.0): a copy of the interviewbit.com/varsity footer (`vfc_site_footer_cols()`; update its links when the Varsity site changes), printed on `wp_footer` on every plugin page, so it sits under the theme's footer or is the only footer. Since 0.26.0 every footer link carries `utm_source=varsity_blog&utm_medium=free_course&utm_campaign=footer&utm_content=<course slug, free-courses on the hub, certificate on certificate pages>` (same scheme as the programme links) (`vfc_site_footer_utm()`).
  - PressPrimer Quiz can be tested locally: the scratch WordPress has it installed (downloaded from wordpress.org with Prakhar's OK, 2026-12-24).
- `includes/certificate-design.php`: Free Courses → Certificate design. "Apply Varsity design" writes `vfc_cert_layout()` (since 0.14.4: the "Certificate of Excellence" design Prakhar approved, `tools/cert-design.png`, with the medal and the stamp; since 0.23.2 the co-founder's signature, name and title are erased from the background (no approval yet) and "Varsity by InterviewBit" sits on the signature line with "Issued by" under it (since 0.23.3: `el_vissuer1`, `el_vissuedb`, `.vfc-cert-issuer`, `.vfc-cert-issued-by`). `tools/cert-bg.php` turns it into `assets/img/cert-bg.jpg` (PDF) and `cert-bg-web.jpg` (previews) by erasing the name, course, date, QR and ID; `vfc_cert_layout()` prints those live in Source Sans 3 bold, positions matched to the gaps) into the course's PressPrimer template through PressPrimer's own validator; the old layout is kept in option `vfc_cert_backup_<id>` for "Restore". Logos are imported once into Media (option `vfc_brand_media`). "Email me a test certificate" issues a forced manual certificate to the admin.
  - Since 0.24.2 the certificate and verify pages put PressPrimer's certificate picture into the page as a data URI (`vfc_cert_preview_inline()`), because its static PNG URL never changes and CloudFront kept the old picture.
  - Since 0.24.1 the first admin page load after a background change (option `vfc_cert_auto_v` = version + cert-bg.jpg hash) does Re-apply and Move older certificates by itself for templates already on the Varsity design, so certificate and verify pages show the current design.
  - Every issued certificate keeps a snapshot of its layout, so a new design (or resend) never changes certificates already issued.
  - Since 0.18.0 the same page shows "Move N older certificates to this design" when issued certificates still carry an older design. It copies the template's current layout into their snapshot (name, date, ID unchanged; the course name comes from the layout), clears their cached preview, and keeps each original snapshot in option `vfc_cert_snapshot_backup_<template>`. Revoked certificates are left alone.
- `includes/importer.php`: Free Courses → Import course.
  - Source: a course bundled in the plugin (`courses/*.php`) or an uploaded JSON file.
  - Updates the course and lessons in place, sets Yoast fields.
  - Creates the PressPrimer quiz once only. "Replace the quiz questions" builds a new bank and points the quiz's rule at it; the old bank stays for past attempts. Skipped if the questions hash (`_vfc_ppq_questions_hash`) is unchanged.
- `includes/updater.php`: GitHub release updater and the Free Courses → Updates page.
  - `vfc_gh_download()` hooks `upgrader_pre_download` at `PHP_INT_MAX - 10`, *after* other plugins. Git Updater (installed on the live site) has a hook that always returns `false`, which threw away our download when we ran first (0.5.1–0.6.1); WordPress then fetched the asset URL itself, got JSON, and failed with PCLZIP_ERR_BAD_FORMAT. Don't move it earlier.
  - It strips any Authorization header from the signed storage redirect, opens the zip with the same library WordPress will use, and records each step in option `vfc_gh_download` (shown on the Updates page: download, "Handed to WordPress", "Before unzip").
  - An update is run by the *installed* version's code, so updater fixes only take effect from the update after they're installed.
  - `tests/updater/run.sh` installs this checkout in a throwaway WordPress (SQLite) and updates it to a fake next release through the real upgrader, with GitHub mocked, with and without Git Updater, using ZipArchive and PclZip. CI runs it; no release is built unless it passes. Locally: `PHP=/path/to/php tests/updater/run.sh` (needs PHP with zip and pdo_sqlite).
- `templates/hub.php`, `course.php`, `lesson.php`: page templates. A theme can override them in `varsity-free-courses/`.
- `assets/img/varsity-logo.png` (with name) and `varsity-mark.png` (V only): transparent crops of the brand logos.
- Certificate preview on the site (`vfc_certificate_html()`, hub/course hero, lesson sidebar, gate) mirrors the PDF: `assets/img/cert-bg-web.jpg` with the live parts (name, course, date, a decorative `cert-qr.svg`, ID) placed in % of the A4 page, Source Sans 3. Change it together with `vfc_cert_layout()`.
- FAQs in course and lesson content (H3s under an FAQ H2) are turned into closed `<details>` dropdowns by `vfc_faq_dropdowns()` (frontend.php), styled like the hub FAQ.
- Free courses page (since 0.15.0, Figma "01 Free courses hub"): gradient hero with the certificate preview, "Pick a course" with a search box and category chips (shown when there are 2+ categories; vfc.js filters the cards), Figma cards (short title via `vfc_short_title()`), then the FAQ. No programme band on this page (removed 0.15.0, it showed one course's programme).
- Design checkpoint: git tag `checkpoint-design-v0.14.4` is the site before the Figma redesign. The new CSS is the last block of vfc.css (`.vfc-x`, `vfc-xh-*` hub, `vfc-xc-*` course), followed by the PressPrimer quiz colours (`--ppq-*` variables set to the brand guide colours, square corners, DM Sans).
- Brand colours (Downloads/varsity-brand-colors-guide.pdf): orange #FF5A1F, ink #1B1512, stone #F7F5F3, white; small orange text on white uses orange 75 #C24107.
- Lesson sidebar: programme card first, then the certificate card. If the sidebar is taller than the window, vfc.js hides the certificate picture (`.is-compact`) and, if needed, sticks it by its bottom edge.
- `gtm/`: GTM container import and the list of `vfc_*` events (`gtm/README.md`). Every event carries vfc_page_type, vfc_course, vfc_course_id, vfc_lesson; never names or emails.
- Wide lessons (0.8.1, on trial): body class `vfc-wide` when Settings → Lesson layout is ticked (default on). Above 1100px the lesson grows to 1640px and the text column to 800px; untick to get the 0.8.0 layout back. The CSS is the last block in vfc.css.
- `assets/vfc.css`, `assets/vfc.js`:
  - Lead gate: the first `gate_after` blocks are visible, the rest unlock with `html.vfc-unlocked` (localStorage `vfc_lead` plus cookie `vfc_unlocked`).
  - Progress: localStorage `vfc_done_<courseId>`.
  - The final assessment stays locked until every lesson is done. Logged-in users see an editor note instead.
  - Also: quick checks, reading bar, toast, dataLayer events `vfc_*`.
- `course-src/`: source for the Agentic AI course (`lessons/01–12.md`, `questions.json`, `landing.md`).
  - `build.py` writes `courses/agentic-ai-course.json` (for manual upload, kept out of the zip) and `courses/agentic-ai-course.php` (shipped in the zip; prints nothing if opened from the web, so the answer key stays private).
  - `build.py` refuses to build if the final quiz or any lesson quick check is guessable: right answer longest in over 30% of questions, unbalanced positions, or one right answer much longer than the rest.

## How content ships
1. Edit `course-src/`, run `python3 course-src/build.py` (Agentic AI) or `python3 course-src/build.py course-src/<folder>` (other courses, e.g. `course-src/fde`), then release as in "How a change ships".
2. After Prakhar updates the plugin: Free Courses → Import course → pick the bundled course → choose Published, or Private to check it on the live site first (since 0.25.0 only logged-in admins and editors see a Private course, at its real URLs; visitors get a 404 and still see its coming-soon card; import again with Published to launch) → Import. A course with no certificate template gets one on import (`vfc_cert_auto_template()`: a copy of another course's Varsity template, published, with this course's certificate title). Tick "Replace the quiz questions" only when `questions.json` changed.

## Open items
- Step 8: tick "live", and add a "Free Courses" item to the header menu pointing to `/varsity/blog/free-courses/`.
- Step 9: test in incognito with a real email, then request indexing in GSC.
- Content rewrite done 2026-12-23: all 12 lessons and quick checks rewritten in lesson 1's voice (lesson 7 builds the shopping assistant that lessons 8–12 refer back to). Re-import the course after each content release.
- Video embeds will come later from the content team (lesson field `media_url`).
- GTM: import `gtm/varsity-free-courses-gtm.json` into GTM-KL7SJVHZ and set up GA4 custom definitions/key events (steps in `gtm/README.md`).
- Certificate template ID 1: Prakhar to click Free Courses → Certificate design → Apply Varsity design, then send a test.
- Course 2, Forward Deployed Engineering (`course-src/fde/`, slug `forward-deployed-engineering`, certificate "Introduction to AI Forward Deployed Engineering", programme card links to `/varsity/iit-delhi/ai-engineering/`): written 2026-12-24 by Sonnet from `course-src/fde/BRIEF.md` (running case: Sahyadri Freight, Pune). Shipped in 0.25.0.
- Course 3, Prompt Engineering (`course-src/pe/`, slug `prompt-engineering`, certificate "Prompt Engineering Fundamentals: Write Prompts That Work", same IIT Delhi programme card as Agentic AI): written 2026-12-28 by Sonnet from `course-src/pe/BRIEF.md` (running case: Kesar Naturals, a D2C skincare brand in Jaipur). Shipped in 0.25.1. `pe/qc_check.py` has the longer banned-phrase list; copy it for the next course.
- Course 4, Model Context Protocol (`course-src/mcp/`, slug `mcp`, certificate "Model Context Protocol (MCP): Build and Connect AI Tools"): written 2026-12-28 by Sonnet from `course-src/mcp/BRIEF.md` (running case: Pustak Bazaar, an online bookstore in Kolkata). Teaches MCP Python SDK v2 (`MCPServer`; v1's `FastMCP` is gone) and the 2026-07-28 stateless protocol revision (`server/discover`, version in `_meta`); all code was run against SDK 2.4.1. Shipped in 0.25.2.
- Course 5, AI Evals for Everyone (`course-src/evals/`, slug `ai-evals`, certificate "AI Evals for Everyone: Test AI Quality Before Users Do", 10 lessons in 3 modules): written 2026-12-28 by Sonnet from `course-src/evals/BRIEF.md` (running case: PayNest, a Pune payroll company, and its HR assistant Mitra). Shipped in 0.25.3.
- Course 6, AI Automation (`course-src/automation/`, slug `ai-automation`, certificate "AI Automation: Automate Everyday Work with AI Workflows", 11 lessons in 4 modules, card AI for Business / ops): written 2026-12-28 by Sonnet from `course-src/automation/BRIEF.md` (running case: Desai Patel & Associates, a CA firm in Ahmedabad; names real tools Zapier, Make, n8n, no prices). Lesson 7 is an n8n build. Shipped in 0.25.4. This finishes the courses decided 2026-12-28.
- Courses decided 2026-12-28 (all written now): 10–12 lessons each as the topic needs, not a fixed count. Opus writes the brief and outline, Sonnet subagents write the lessons, Opus reviews. Make a folder like `course-src/fde/` (BRIEF.md, course.json, landing.md, questions.json, lessons/). A coming-soon card hides itself once a published course has the card's name inside its title or certificate title.
