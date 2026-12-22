# Varsity Free Courses

WordPress plugin for free courses on the Varsity blog, at `/varsity/blog/free-courses/`.

- **Hub** `/free-courses/` lists the courses.
- **Course page** `/free-courses/{course}/` has stats, skills, a certificate card, the editor content, the outline (built from the lessons) and a programme CTA.
- **Lesson page** `/free-courses/{course}/{lesson}/` has a contents sidebar, a progress bar, an "In this lesson" box, a video (hosted off WordPress), the body, a quick check and previous/next links.
- **Lead gate:** the first N blocks of a lesson are visible. A one-time form then unlocks every lesson on that device. The unlock is stored in localStorage plus a cookie, with no login. The full text stays in the HTML, so Google can index it. Leads go to a Google Sheet through Apps Script.
- **Final assessment:** a lesson with "Final assessment" ticked. Put the PressPrimer Quiz block in its content. PressPrimer Certificate issues the certificate, and WP Mail SMTP emails it.
- **Preview mode** is on until you tick "Go live" in Free Courses → Settings. In preview mode, course pages return 404 to visitors, are noindexed and are left out of Yoast sitemaps.
- **GTM events** (dataLayer): `vfc_lesson_view`, `vfc_gate_view`, `vfc_gate_submit`, `vfc_quick_check`, `vfc_lesson_complete`, `vfc_programme_click`.

## What lives where

| In Git (this repo) | In WP admin |
|---|---|
| Post types and URLs, templates, CSS/JS, gate, schema, tracking | Course and lesson text, FAQs, images, video links, quick checks |
| Apps Script source (`apps-script/Code.gs`) | Quiz bank (PressPrimer Quiz), certificate design (PressPrimer Certificate) |
| | Settings: endpoint, gate length, programme link, go-live |

## Adding content

1. **Free Courses → Add course:** title, excerpt (the subtitle and card text), featured image (the card), and body content (what it is, who it's for, FAQs). Fill in the Course details box. Use **Order** in Page Attributes to set its position on the hub.
2. **Free Courses → Lessons → Add lesson:** pick the course, module number and title, and lesson order. Optionally add a video URL, summary and quick check.
3. **Final assessment:** a lesson with "Final assessment" ticked and the PressPrimer Quiz block in its content.

Quick-check format, with a blank line between questions:

```
Q: Where does an FDE mostly work?
- Only on internal tools
* Alongside the customer
> FDEs embed with customer teams to ship.
```

## Release flow (Git Updater)

1. Make changes locally, then bump `Version:` in `varsity-free-courses.php` and `VFC_VERSION`.
2. `git commit`, then `git tag v0.1.1` and `git push && git push --tags`.
3. CI lint-checks PHP 7.4 and JS, checks that the tag matches the version, and publishes a GitHub release with a zip.
4. WP shows "Update available" (Git Updater). Click Update.
5. **To roll back:** in Git Updater → Install Plugin, pick the previous tag. Alternatively, upload the previous release zip with Plugins → Add New → Upload → Replace.

## Leads sheet

`apps-script/Code.gs` is bound to the "Varsity Free Courses – Leads" Google Sheet. Deploy steps are at the top of the file.
