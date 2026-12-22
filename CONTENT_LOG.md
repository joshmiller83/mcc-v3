# Content log

A running record of content and structure changes made outside of code — menu links, aliases,
node retirements, Canvas page edits — so that a future re-run of the D7 migration can be
reconciled against what has happened since.

**Why this exists:** the migrations in `web/modules/custom/mcc_migration/migrations/` are
re-runnable with `--update`, and doing so overwrites node fields from the D7 source. Anything
recorded here as "edited in D11" will be *lost* on a re-import unless the migration is fixed
first. Anything recorded as "retired" will come *back*.

Newest entries at the top. Each entry: what changed, why, and what a re-import would do to it.

---

## 2026-12-22 — D7 re-synced into `db`: Christmas Eve in, Sundays kept and extended through 2027

**Cutoffs.** Last import 2026-11-28 20:10:44 UTC, as logged below. **Next sync's cutoffs: D7
edits after 2026-12-15 21:58:29 UTC** (the newest change in today's copy; dump completed
12:53:08), **edits here after the 2026-12-22 import** (read it from `migrate_last_imported`).

**Refresh.** Snapshot `pre-sync-2026-12-22`. Dev, test, live and the local `db` all read 1017
nodes, newest 1687, last change 2026-11-28 20:18:28, with no config drift, so the tip was not
re-pulled. `mcc-church.live` dumped into `legacy` (1,026 nodes); the 11-28 copy is kept as
`.ddev/.downloads/legacy-2026-11-28.sql.gz`. Only the four new files were rsynced.

**Import.** `migrate:import --group=mcc`, then `mcc_calendar_event --update
--idlist=463,1177,1213,1492,1540`. Zero errors. Created: 4 files, 4 image and 4 document media,
1 announcement (1688 ← D7 1643), 3 calendar events (1689–1691 ← D7 1641, 1644, 1645), 3
redirects. Updated from D7, none of them edited here: 463 Elders Meeting (now 1 PM, was 6 PM),
1177 Ministry Heads (dates only, now to 2031-02), 1213 Deacons Meeting (7 PM, was 7:30), 1492
Worship Team Rehearsal (to 2028-04), 1540 Pearl Harbor Day (to 2035).

**Sundays: this site's version kept, by the user's decision.** On 12-15 the office turned D7's
1325 from 10:30 church into 9:30 Sunday School, deleted 1553 (the old Sunday School entry), added
1644 (10:30 church from 2027-01-03) and gave 1523 FaceBookLive every Sunday again. Here 1325 is
still church, 1553 still Sunday School and 1523 unchanged. `scripts/calendar-service-dates.php`
(new) adds the missing 2027 Sundays to 1325 (20) and 1553 (47), so both run to 2027-12-26, and
holds 1690 (D7 1644) unpublished because it would list church twice.

**Christmas Eve, by the user's decision.** D7's 1645 Candle Light Service repeats at 7 PM on the
24th of every month. The same script makes 1691 repeat every December 24, 2026 through 2030.

**Retired** by `scripts/retire-d7-deleted.php`: 1683 Women's Bible Study teaser (D7 1640 deleted)
→ 1625, and 1333 Candlelight Service (D7 deleted) → 1691. 1677 used to land on 1683 and now lands
on 1625. The script also moves every redirect that pointed at a retired node; the old D7 URLs of
1500, 1554 and 1333 had been landing on unpublished pages.

**1688 Christmas Eve Candlelight Service rebuilt from its flyer** by
`scripts/announcements-content.php`: 655×562 from (24,20), as
`mcc_theme/images/announcements/christmas-eve-candlelight.jpg`, media 3973.

**For the office:**

- December 24, 2026 at 7 PM is on the calendar twice, as "Christmas Eve Candlellight Service"
  (1689, spelled that way in D7) and "Candle Light Service" (1691).
- 1523 FaceBookLive still has the Sundays 2027-04-18 → 08-15, next to 1325, which already says
  "(on Facebook Live)".

**Checks.** The 22 months that gained an event, plus 2027-01: every print sheet is one page with
nothing clipped. Front page: four cards, passes at both widths.

**What a re-import does to this.** A plain `--group=mcc` import changes nothing. `--update` of
1325, 1523, 1644 or 1645 takes D7's version back; re-run `scripts/calendar-service-dates.php`
(it aborts if 1325's title has changed). 1553 no longer exists in D7, so no import can reach it.

---

## 2026-11-28 — D7 re-synced into `db`: four calendar items, one teaser in, three teasers retired

**Cutoffs.** Read from `db`: the last import was the 10-24 one. **Next sync's cutoffs: D7 edits
after 2026-11-10 21:34:30 UTC** (the newest change in today's copy; dump completed 20:09:35),
**edits here after 2026-11-28 20:10:44 UTC** (this import).

**Refresh.** Snapshot `pre-sync-2026-11-28`. `mcc2026.dev`, `mcc2026.live` and the local `db`
all read 1012 nodes, newest 1682, last change 2026-10-24 14:45:58, so nothing had been edited
on either Pantheon environment and the tip was not re-pulled. `mcc-church.live` dumped into
`legacy` (1,025 nodes); the 10-24 copy is kept as `.ddev/.downloads/legacy-2026-10-24.sql.gz`.
Only D7's `home_teasers/` was rsynced, for the one new file (fid 1797).

**Edited in D7 since the last import:** no existing node. New: 1636 IDES Rep Preaches
(11-15), 1637 Gary Baker HRCA Preaching (2027-04-25), 1638 and 1639 MCC serves at Shalom
(12-08, 11-10) — calendar; 1640 Women's Bible Study — homepage teaser. **Deleted:** teasers
1621 Women's Bible Study (replaced by 1640), 1634 Ministry Fair, 1635 Light the Night. D7's
count went 1,023 → 1,025 with five added, so those three are all.

**Import.** `migrate:import --group=mcc`, no `--update` (nothing D7 edited was already here).
Created: 1 file, 1 image media, 1 document media, 1 announcement (1683 ← D7 1640), 4 calendar
events (1684–1687 ← D7 1636–1639), 4 redirects. Zero errors. No new duplicates.

**Retired** by `scripts/retire-d7-deleted.php` (three rows added): 1677 Women's Bible Study,
`/announcements/womens-bible-study` → 1683; 1679 Ministry Fair, `/announcements/ministry-fair`
→ 1631 (its 2026 calendar entry); 1680 Light the Night, `/announcements/light-night` → 1549.
The rebuilt flyer content on 1677, 1679 and 1680 stays in their revisions. The new 1683 has the
alias `/announcements/womens-bible-study-0`, because the old alias was still taken when it was
imported.

**Front page.** Four cards: Women's Bible Study (new), Adult Sunday School Class, Young Adult
Bible Study, Shalom Meals. `scripts/homepage-review.mjs` passes at both widths in both
sessions (the first anonymous 390 pass caught the new image's derivative mid-generation and
passed on the rerun). **1683 rebuilt from its flyer** by `scripts/announcements-content.php` (D7 1640, at the
user's request, as before): the Case for Christmas cover cropped out at 527×653 from (17,5) as
`mcc_theme/images/announcements/womens-bible-study-christmas.jpg`, media 3964, revision for
the body. A `--update` of `mcc_announcement` puts the flyer back; re-run the script.

**What a re-import does to this.** A plain `--group=mcc` import changes nothing. D7's 1621,
1634 and 1635 no longer exist, so no import can bring 1677, 1679 or 1680 back.

---

## 2026-10-31 — Tip hand-off landed; mcc2026 test and live created

**Database replaced on `mcc2026.dev`** with `db-post-flyers-2026-10-24.sql.gz`, so the tip now
holds both the 10-01 and 10-24 syncs, all seven flyer rebuilds and the 23 Canvas folders. Before:
953 nodes, newest 1623, last change 2026-09-05 (unchanged since the hand-off was written, so
nothing was lost). After: 1012, 1682, 2026-10-24 14:45:58. The undo is the backup
`mcc2026_dev_2026-10-31T20-39-15_UTC_database.sql.gz`. Local files were rsynced up first, without
`--delete`.

**`mcc2026.test` and `mcc2026.live` created** from dev at 20:49 and 20:52 UTC, with copies of its
database and files. Live serves `new.mechanicsburgchristian.com` once DNS is in. Nothing has been
edited on either. Which environment content is edited on from now on is not decided yet (see the
[2026-10-31 update](docs/agents/updates/2026-10-31-new-subdomain-live.md)).

A re-import changes nothing here that the 10-24 entries don't already cover.

---

## 2026-10-24 — Ministry Fair and Light the Night rebuilt from their flyers

**Edited in D11** (`scripts/announcements-content.php`, at the user's request, the same
treatment as the five on 2026-10-01). Both arrived with the sync below as 1275×1650 Word-page
flyers with no body. Each picture was cropped out at its native size: Ministry Fair 534×697 from
(7,6), Light the Night 512×768 from (12,4). The crops ship as
`mcc_theme/images/announcements/ministry-fair.jpg` and `light-the-night.jpg`, and the flyer's
words are now the body (`content_format`). Wording is verbatim; Light the Night was all caps and
is now sentence case. The words printed inside each picture (the Psalm 1:3 verse and sign-up
dates; the time, address and activities) are its alt text.

| Node | D7 | Revision | New media | Flyer media, now unreferenced |
| ---- | -- | -------- | --------- | ----------------------------- |
| 1679 Ministry Fair | 1634 | 5037 | 3960 | 3953 |
| 1680 Light the Night | 1635 | 5038 | 3961 | 3954 |

Both live at `public://announcements/`. A second run reported all seven unchanged. The front
page check passes in both sessions at both widths, six cards, and both pages render with no
overflow or nested anchors at 1280 and 390.

**For the office:** the Ministry Fair flyer disagrees with itself. The picture says sign-up runs
"Oct 12 thru Oct 26th"; the text beside it says the fair runs October 18 to November 1. Both are
kept as the flyer had them. Light the Night is today, 2026-10-24. Nothing takes an announcement
down by date, so it stays on the front page until someone unpublishes it in D7 and the next sync
carries that over.

*A `migrate:import mcc_announcement --update` puts the flyers and empty bodies back*; re-run the
script after one.

## 2026-10-24 — D7 calendar re-synced into `db`; youth entries retired; two teasers in

**Cutoffs.** Read from `db`: every migration last ran 2026-10-01 14:43:50 UTC, as the entry
below says. D7 edits were taken against the newest `changed` in the copy that import read,
2026-09-26 16:25:49 UTC — not the import time, which would miss an office edit made between
the dump and the import. **Next sync's cutoffs: D7 edits after 2026-10-23 19:44:45 UTC** (the
newest change in today's copy; dump completed 13:49:05), **edits here after 2026-10-24
14:03:12 UTC** (this import's first start, `10:03:12` in `migrate:status`).

**Refresh.** Snapshot `pre-sync-2026-10-24`. The tip was *not* pulled: it still answers 504,
and its database has not changed since 2026-09-05 (953 nodes, newest 1623, migrations last run
08-21), so the local `db` — the tip plus the 10-01 sync, the announcements and the 10-03 dedupe
— is a strict superset of it. `mcc-church.live` dumped (2.0 MB, "Dump completed on 2026-10-24
13:49:05") into `legacy`: 1,023 nodes, newest edit 10-23 19:44:45. The 10-01 copy is kept as
`.ddev/.downloads/legacy-2026-10-01.sql.gz` and was loaded as the scratch database
`legacy_1001` to diff against. Files: the source site rsynced `-rltz`, which re-sent 1,770 of
its 1,782 files (350 MB; the local copies' mtimes no longer matched). Afterwards every
`file_managed` row in `db` is on disk except eleven old D7 files the live site is missing too
(fids 9, 306, 728, 1053, 1121, 1123, 1124, 1127, 1182, 1216, 1283). The tip's files were not
pulled; its media last changed 08-28.

**Edited in D7 since the last import** — all by `pat`, 10-06 → 10-23. New: 1632 Congregational
Meeting, 1633 Congregational Meal (calendar); 1634 Ministry Fair, 1635 Light the Night
(homepage teasers). Edited: 526, 1325, 1549, 1553, 1600, 1625, 1626. **Deleted:** 1500 Youth
Church Services and 1554 Youth Sunday School (calendar), 1156 Highway 52 Youth Group (teaser —
the front page's card 1673). D7's node count went 1,022 → 1,023 with four added, which is how
the deletions showed; a migration never deletes, so they are found through the maps (recipe in
`scripts/retire-d7-deleted.php`). No bio, page, ministry, term or user changed in D7.

**Edited here since the last import:** nothing on the tip; locally only the 10-01 announcement
rebuild and the 10-03 dedupe, neither on a node D7 edited.

**Three-way compare** of every node edited on both sides, the three left open on 10-01
included. Base is each node's first revision here — an `--update` mints no revision, so that is
the imported state. The tip's 09-05 body edits on 526, 1154 and 1177 are each exactly the
removal of a `<span style="font-size: large;">` wrapper (39 characters), which `content_format`
strips at render time anyway, so on their own they are not conflicts. The Sunday rows and 1154
were decided by the user today; the tip's version stands for each of them.

| nid  | Title                                   | Tip (`mcc-admin`, 09-05)                              | D7 (`pat`)                                         | Done                         |
| ---- | --------------------------------------- | ----------------------------------------------------- | -------------------------------------------------- | ---------------------------- |
| 526  | Finance Ministry Meeting                | span removed                                          | last Monday, 100 dates to 2035-02-26 (10-23)       | `--update`                   |
| 1177 | Ministry Heads Servant Leaders Meetings | span removed; the hour was **not** changed            | 6 PM, first Monday, to 2030-11-04 (09-16)          | `--update`                   |
| 1325 | Adult … Church Services                 | "Adult (on Facebook Live) & Youth Church Services"    | "Adult and Youth Church Services" (10-06)          | tip kept                     |
| 1553 | Adult … Sunday School                   | "Adult & Youth Sunday School"                         | "Adult and Youth Sunday School" (10-06)            | tip kept                     |
| 1523 | FaceBookLive Church Service             | 33 Sundays removed, 08-30 → 2027-04-11                | not edited since 2025                              | tip kept                     |
| 1500 | Youth Church Services                   | 4 Sundays removed, 51 still to come                   | deleted                                            | unpublished, 301 → 1325      |
| 1554 | Youth Sunday School                     | series ended 08-23                                    | deleted                                            | unpublished, 301 → 1553      |
| 1154 | Highway 52 Youth Groups - All Ages      | series ended 2026-08-09                               | 2nd Sunday of Feb–Apr and Jun–Aug, to 2032 (09-16) | tip kept — still a conflict  |

So the Sundays here read "Adult & Youth Sunday School" and "Adult (on Facebook Live) & Youth
Church Services"; the live site says "and", and lists FaceBookLive Church Service as its own
10:30 entry every Sunday. The 10-01 note that 1177's hour was a tip choice was wrong: 7 PM is
the imported value, and the 6 PM came from D7.

**Import.** `migrate:import --group=mcc` (no `--update`), then
`migrate:import mcc_calendar_event --update --idlist=526,1177,1549,1600,1625,1626`. Zero error
lines (30 `File.php:105` warnings), zero messages.

| Migration            | Created | Updated | Ignored |
| -------------------- | ------- | ------- | ------- |
| mcc_files            | 5       | 0       | 0       |
| mcc_media_image      | 5       | 0       | 0       |
| mcc_media_document   | 5       | 0       | 0       |
| mcc_announcement     | 2       | 0       | 0       |
| mcc_calendar_event   | 2       | 6       | 0       |
| mcc_redirect         | 2       | 0       | 2       |
| all others           | 0       | 0       | 0       |

New: 1681 Congregational Meeting [D7 1632] and 1682 Congregational Meal [1633], both Sunday
2026-11-01, 12:30 and 1:00 PM; announcements 1679 Ministry Fair [1634] and 1680 Light the Night
[1635], published. Updated, every occurrence now identical to D7: 526 moved to the last Monday;
1177 to 6 PM on the first Monday; 1549 Light The Night got a new picture; 1600 Young Adults
Bible Study a new body (its old one was D7's own earlier text, not an edit here); 1625 Women's
Bible Study is now 25 dates from 2026-10-06 to 2027-03-24 (it was twelve Wednesdays 09-09 →
11-25); 1626 Missions Ministry Meeting moved from 10-08 to 10-15.

**For the office — in D7's own data, so the live site shows the same:**

- 526 Finance Ministry Meeting has **no date on Monday 10-26**. After a one-off 2025-09-08 the
  series starts 11-30, though its description says "the last Monday of each month".
- 1625 Women's Bible Study opens with a single **Tuesday**, 10-06, then 24 Wednesdays. It also
  lost its September dates, and 1621 — the tip's copy of September — was retired on 10-03 in
  1625's favour, so September 2026 shows the study on neither site.
- The two new teasers are 1275×1650 Word-page flyers with no body or link, unreadable at card
  size — the same as the five rebuilt on 10-01. Not rebuilt; Ministry Fair is the first card.

**Retired** by `scripts/retire-d7-deleted.php` (new): 1500 unpublished, redirect 2846
`/calendar/youth/youth-church-services` → `/node/1325`; 1554, redirect 2847
`/calendar/worship/youth-sunday-school` → `/node/1553`; 1673, redirect 2848
`/announcements/highway-52-youth-group` → `/node/8` (`/ministries/youth`). Revisions 5034–5036
carry the reason; republishing is the undo.

**Side effects**, not edits: Manual Crop → Focal Point ran over the five new images and
`mcc_media_document` minted a `document` media for each new file, as before. 346 was not
re-saved this time.

**Duplicates.** None new; Christmas Day 1330/1331 is the only pair still visible.

**Calendar check.** Months that gained an occurrence (node × month): 61 — 526 through
2033-03 → 2035-02, 1177 through 2028-04 → 2030-11, 1625 2026-12 → 2027-03, 1681/1682 2026-11.
Lost: 1500 (2026-02 → 2027-10), 1554 (2026-02 → 2026-08), 1625 (2026-09), and the history D7
itself dropped when the office rewrote 526 (2024-08 → 2026-10) and 1177 (2024-02 → 2026-09).
`scripts/calendar-compare.mjs` over all 61 plus 2026-09 and 2026-10, after a cache rebuild:
exit 0, all 63 print sheets "1pp fit ok", `PASS: print sheet is one Letter page with nothing
clipped`. `scripts/homepage-review.mjs` passes in both sessions at both widths with six
cards; the first anonymous 390 pass reported one collapsed image while the two new pictures'
AVIF derivatives were still being generated on first request, and passed on the rerun.

**Seen, not from this sync:** Canvas throws `RuntimeException: It is impossible for an item to
exist in multiple Folders.` during cron, three times since 10-03.

**What a re-import does to this.** A plain `--group=mcc` import changes nothing. `--update` of
1325, 1553, 1523 or 1154 reverts the tip edits kept above. 1500, 1554 and D7's 1156 no longer
exist in D7, so no import can reach them.

## 2026-10-03 — Women's Bible Study duplicate: 1621 unpublished, 1625 kept

**Retired in D11.** Node 1621 Women's Bible Study — created on the tip on 2026-08-28, four
Wednesdays 09-09 → 09-30, 6:45–7:45 PM, no D7 row — is unpublished, by
`scripts/calendar-dedupe-womens-bible-study.php`. Node 1625, the same series imported from D7
on 10-01 (D7 nid 1625: twelve Wednesdays 09-09 → 11-25, the "Song of Songs" picture, Worship
category), stays. This is the pair the 10-01 entry flagged; every September Wednesday had shown
the study twice. 1621's alias `/calendar/womens-bible-study` is retired into redirect 2843, a
301 to `/node/1625`; the node keeps revision 5029 with the reason in its log, and republishing
it is the undo. After the run `/calendar?year=2026&month=9` lists the study once per Wednesday
and `scripts/calendar-compare.mjs --month 2026-09` passes. The only double entry left on the
calendar is D7's own Christmas Day pair, 1330/1331.

**What a re-import does to this.** Nothing. 1621 has no D7 row, so no `migrate:import` can reach
it; a `--update` of 1625 rewrites it from D7, which is what is wanted.

**The tip has not had this yet, and the script will refuse to do it there until the 10-01 dump
lands.** mcc2026.dev's database still predates that sync: it holds 1621 as the series' only copy
and no 1625, and the script aborts on a missing survivor rather than remove the series. Run it
right after the dump push in the 10-01 hand-off, with the other post-dump scripts.

Checked first, the same day: October 2026 against the live D7 site. 41 of 42 local occurrences
identical; every difference is one of the 09-05 tip edits recorded in the entry below (the
1553/1554 and 1325/1523 merges, 1500's removed Sundays, 1177's hour). Recipe in `AGENTS.md`.

## 2026-10-01 — Announcements: the D7 homepage teasers migrated; the five with a flyer rebuilt

**Migrated.** The new `mcc_announcement` migration imported all 47 D7 `homepage_teaser` nodes into
the new `announcement` type: 47 created, 0 failed; 14 published; 5 published with an image, which
is what the front page shows — Adult Sunday School Class (node 1678, D7 1624), Women's Bible
Study (1677 / 1621), Young Adult Bible Study (1676 / 1611), Shalom Meals (1674 / 1208), Highway
52 Youth Group (1673 / 1156). Aliases are `/announcements/<title>`. The front page (Canvas page 9)
gained the `home-announcements` band directly after the hero, declared in
`scripts/homepage-structure.php`, listing them through the `mcc_announcements` view. Its heading
("Announcements / Coming up at MCC") is a `section-intro` the script created once; edit it in
Canvas, the script never rewrites a stored component. `mcc_announcement`'s last-imported time is
2026-10-01 ~15:30 UTC (read the exact value from `key_value`); the group cutoff recorded in the
entry below stands for every other migration.

**Edited in D11 — the five with a flyer** (`scripts/announcements-content.php`, run once at the
user's request). D7's images were 1275×1650 Word-page flyers: a picture in one corner, a block of
text, white space below, unreadable at card size. Each of the five now has the picture cropped out
as its own media ("Announcement — <title>", files under `public://announcements/`, the crops
shipped in `mcc_theme/images/announcements/`) and the flyer's words as its body
(`content_format`). Sentence case where a flyer was all caps, "@" written as "at", the two longer
texts split into paragraphs; wording otherwise verbatim, including the members' names the flyers
already published. The five nodes got a new revision, so their `changed` moved today. The original
flyer media (2670, 2883, 2941, 3933, 3934) are still in the media library, now unreferenced.
*A re-import with `--update` puts the flyers and the empty bodies back*; re-run the script after one.

**Decisions left to the church** (defaults applied, nothing lost):

- **Shalom Meals' link is the old site's calendar.** D7's `field_link` was migrated verbatim:
  `https://mechanicsburgchristian.com/events/month`. Eighteen teasers carry a link in D7, every one
  an absolute URL on the old domain; Shalom Meals is the only one on a card today. Repoint it to
  `/calendar` on the node when ready, or leave it until the domain moves.
- **Alt text.** The migrated flyer media carry their filename as alt text (`mcc_media_image` does
  that for every D7 image); the five rebuilt pictures have real alt text.
- **Unpublished teasers** (33) came in unpublished, as in D7, and are reachable at
  `/admin/content?type=announcement`.

**Favicon.** `mcc_theme.settings` (new) points at `themes/custom/mcc_theme/favicon.ico`, the logo
mark on the brand green. Until today the site showed caresphere's `favicon.png`, inherited through
the base theme's settings. Content-wise this is config, so it travels with the code *and* the dump.

**Hand-off.** `.ddev/.downloads/db-post-announcements-2026-10-01.sql.gz` is the local `db` after
all of the above, taken after the last config change (dump completed 2026-10-01 16:01:33 UTC, so its active config matches `main`'s `config/sync` and a `config:import` after loading it is a no-op). The tip was answering 504 all day and was not touched; the
steps it needs are in AGENTS.md under "Announcements".

---

## 2026-10-01 — D7 content re-synced into `db` (new rows plus per-id updates); tip edits kept

**Cutoff.** The plan named the last import as 2026-09-21 22:24:24 UTC. The destination database
disagreed: `db` is mcc2026.dev's database (pulled 14:33 UTC today), every `migrate_last_imported`
value in it is 2026-08-21 (14:06:46–14:36:54 UTC), and the eight D7 events created between 08-21
and 09-21 had no map rows. The 09-21 import ran locally and never reached the tip, and
`scripts/sync-config-from-tip.sh` replaced the local `db` with the tip's on 10-01. The lists below
therefore use the database's own cutoff, **2026-08-21 14:06:46 UTC**; the plan's cutoff is shown
alongside. **Next sync's cutoff: 2026-10-01 14:43:50 UTC** — this import's first migration start,
shown as `10:43:50` in `migrate:status`.

**Refresh.** Snapshot `pre-sync-2026-10-01`. `ddev pull pantheon` of mcc2026.dev into `db`
succeeded. `mcc-church.live` dumped (1.9 MB, "Dump completed on 2026-10-01 14:36:47") into
`legacy`: 1,022 D7 nodes, newest edit 2026-09-26 16:25:49 UTC. Files rsynced `-rltz`, no
`--delete`, skipping css/ js/ php/ styles/: source site 18 files (1 new — the Ministry Fair
image), then mcc2026.dev (nothing new). `config:status` listed seven items, all from the
2026-10-01 dependency update that `main` carries and the tip has not imported yet — left alone
during the sync itself: `ai.html_to_markdown.settings`,
`canvas.component.block.project_browser_block.eca_guide_library`,
`canvas.component.marker.page_content`, `canvas.settings` (only in sync dir);
`canvas.folder.0a6fed28-…`, `canvas.folder.eefc23e1-…`, `package_manager.settings` (different).
Afterwards, at the user's request, `drush deploy -y` was run locally against this `db` — the 27
pending updates the tip never got (ai 15001–15003 and three post-updates, eca 8012 and two
post-updates, trash 11301–11303 and two post-updates, ui_icons 11201, mcc_core 11101, Canvas
post-updates 0023–0030), then `config:import` and a cache rebuild — after which `updatedb:status`
and `config:status` were both clean and `config:export` reported the active configuration
identical to `config/sync`. Nothing config-side to commit; the dump below carries the upgraded
schema and config, so the tip's own `drush deploy` becomes a no-op once this database is pushed.

**Edited on the tip since its last import** (read from `db` before importing). After the plan's
09-21 cutoff: nothing. After 08-21 14:06:46: the eleven calendar edits `AGENTS.md` already
records — created 1621 Women's Bible Study (08-28), 1622 Snacks before Sunday School for everyone
and 1623 MCC Serves at Shalom (09-05); edited 526, 1154, 1177, 1325, 1500, 1523, 1553, 1554
(09-05) — plus the 08-21 14:47 re-saves by the post-import scripts (16 bios, 9 ministries,
9 pages, 11 terms) and media 3932 `mcc-map.jpg` (08-28).

**Edited in D7 since that import** (`legacy.node`). After the plan's cutoff: 1629 Pastor
Appreciation Sunday, 1630 Set up for Ministry Fair, 1631 Ministry Fair — all new rows. After
08-21: eight new `calendar_item`s (1623, 1625–1631), six edited ones already in the map, and two
`homepage_teaser`s (1621, 1624 — not migrated, by design). No bio, page, ministry, missions,
term or user changed in D7.

**Conflicts — edited on both sides, NOT updated, for the church to decide.** The tip's version
stands in `db`; D7's is in `legacy` for a side-by-side.

| nid  | Title                                   | Tip edit (UTC)   | D7 edit (UTC)    |
| ---- | --------------------------------------- | ---------------- | ---------------- |
| 1154 | Highway 52 Youth Groups - All Ages      | 2026-09-05 14:16 | 2026-09-16 17:30 |
| 1177 | Ministry Heads Servant Leaders Meetings | 2026-09-05 14:09 | 2026-09-16 16:10 |
| 1500 | Youth Church Services                   | 2026-09-05 14:35 | 2026-09-16 17:34 |

**Import.** `migrate:import --group=mcc` (no `--update`), then
`migrate:import mcc_calendar_event --update --idlist=1297,1318,1549` — the D7-edited events minus
the three conflicts. Zero error lines (the group log's 36 `File.php:105` warnings are the known
harmless ones), zero unprocessed, no messages.

| Migration            | Created | Updated | Ignored |
| -------------------- | ------- | ------- | ------- |
| mcc_files            | 6       | 0       | 0       |
| mcc_media_image      | 6       | 0       | 0       |
| mcc_media_document   | 6       | 0       | 0       |
| mcc_calendar_event   | 8       | 3       | 0       |
| mcc_redirect         | 8       | 0       | 2       |
| all others           | 0       | 0       | 0       |

New events 1624–1631 (D7 nid in brackets): 1624 Youth Sunday School [1623], one occurrence
2026-10-04; 1625 Women's Bible Study [1625], 12 Wednesdays 09-09 → 11-25; 1626 Missions Ministry
Meeting (10-08); 1627 Senior Health & Wellness Expo (10-03); 1628 Trunk or Treat (10-24); 1629
Pastor Appreciation Sunday, yearly 2026-10-11 → 2035; 1630 Set up for Ministry Fair (10-17);
1631 Ministry Fair, 10-18 → 11-01. Updated: 1297 September 11/Patriot Day went from one
occurrence to fifty yearly ones (2026 → 2075); 1318 retitled "Happy 185th Birthday MCC!" →
"Happy Birthday MCC!" (alias regenerated, redirect 2842 minted from the old one); 1549 Light The
Night, body and image. `mcc_media_document` also minted a `document` media for each of the six
JPEGs (3939–3944), as it has for every file before — observed, not changed.

**Side effects of the post-import subscribers**, not edits: `BioDuplicateMerger` re-saved Jon
Culbertson (346) — `field_role` reads "Finance" again (the 08-21 split script had emptied it)
and 1604's stray alias `/about/leadership/jon-culbertson-0` was retired into redirect 2833; one
redirect was repointed from 1607 to 1214 (Gary Allen); Manual Crop → Focal Point converted the
six new images. See the new notes in `AGENTS.md`.

**Duplicates** (`GROUP BY TRIM(title), field_event_date_value HAVING COUNT(DISTINCT nid) > 1`).
Nothing deleted or unpublished. One pair is new from this sync: **Women's Bible Study 1621 (tip,
created 08-28, 4 Wednesdays 09-09 → 09-30) and 1625 (D7, created 09-16, 12 Wednesdays 09-09 →
11-25, same 6:45 PM, with the "Song of Songs" image)** — recommendation: unpublish 1621 and keep
1625, the longer and illustrated series. 1624 Youth Sunday School (one-off, 10-04) and 1554
(series ended 08-23) share a title but no date. Thirteen other pairs are old duplicates inside D7
itself (Christmas Day 1330/1331 recurring to 2032, Valentine's Day 1237/1342, Summer Begins
1357/1359, Ministry Fair 1132/1134, and nine from 2013–2022); the Christmas Day pair is the only
one still producing visible double entries.

**Calendar check.** Months that gained an occurrence (node × month, after minus before): 61 —
2026-09, 2026-10 and 2026-11 carry the real new content; the other 58 are one annual all-day
entry each, from 1297 and 1629. The first `scripts/calendar-compare.mjs` run over all 61 failed every month with "no sheet element
matching .mcc-print-sheet": it ran before the cache rebuild the refresh recipe ends with, and the
pulled database still carried Pantheon's discovery caches, so every SDC path resolved to
`/code/web/…` (428 `file_get_contents` warnings in the watchdog, 14:53–14:58 UTC; see the new
note in `AGENTS.md`). After `drush deploy`'s cache rebuild the run was repeated: exit 0 after ten minutes, all 61 print sheets
"1pp fit ok" and `PASS: print sheet is one Letter page with nothing clipped`; output in the
gitignored `.calendar-compare/`.

**Hand-off.** Snapshots `post-sync-2026-10-01` (content state right after the import) and
`post-deploy-2026-10-01` (after the `drush deploy` above). Dump
`.ddev/.downloads/db-post-sync-2026-10-01.sql.gz`, re-taken after the deploy (3.7 MB, 247 tables,
"Dump completed on 2026-10-01 15:00:31", sha256 `f92b5bfa…010d400`, gitignored), ready to push to
the tip. The push itself was not done.

**What a re-import does to this.** A plain `--group=mcc` import changes nothing. `--update` of
1154, 1177 or 1500 reverts the tip's 09-05 edits. 1621–1623 have no D7 row, so no `--update` can
touch them. Any `mcc_bio` import re-saves 346 as above.

## 2026-08-21 — content re-synced from mcc-church.live; `no_stub` added to four lookups

Fresh pull of both sites: `mcc-church.live`'s database into the local `legacy` source DB
(1006 → 1012 D7 nodes), `mcc2026.dev`'s database into `db`, and both sites' public files
rsynced into `web/sites/default/files`. Then `migrate:import --group=mcc --update`.

`track_changes` is not set on any migration, so a plain import would only pick up rows never
seen before and would silently skip *edits* to D7 nodes. `--update` is the only way to carry
the latest source across, which is why the helper scripts below have to be re-run after it.

**What arrived:** five new bios — Larry Metzler, Kipper Freeman and Doug Ladika (Deacons),
Joe Durham and Tom Dull (Elders), all correctly grouped and rendering on `/about/leadership`
— plus one calendar event and six redirects.

**What went wrong, and the fix.** Eighteen D7 bio nodes had been *deleted* upstream since the
last pull, but 248 calendar-event speaker references still pointed at them. `migration_lookup`
answers a miss by fabricating a stub, so the import minted eighteen lorem-ipsum bio nodes
(`Random::sentences()` titles, uid 0) and a ministry stub at nid 1099 — the node
`mcc_page` explicitly drops. `mcc_redirect.yml` already carried a comment warning about
exactly this hazard; the bio and ministry lookups just never got the same guard:

| File | Lookup | Change |
| ---- | ------ | ------ |
| `mcc_calendar_event.yml` | `mcc_bio`, `mcc_ministry` | `no_stub: true` |
| `mcc_ministry.yml` | `mcc_bio` | `no_stub: true` |
| `mcc_ministry_page.yml` | `mcc_bio` | `no_stub: true` |

A dangling reference now drops rather than inventing a person. The stubs were purged and the
calendar events re-imported; 893 processed, 0 failed, no stub errors.

**The trash module makes `$storage->delete()` a soft delete.** Deleted nodes keep their rows
with a `deleted` timestamp and vanish from `entityQuery` while raw SQL still counts them —
which reads exactly like "the stubs came back". Purging for real needs:

```php
\Drupal::service('trash.manager')->executeInTrashContext('ignore', fn() => $storage->delete($nodes));
```

**Re-import safe** — this *is* the migration, and re-running it now reproduces this state
rather than the stubs. Thirteen post-import scripts were re-run (the bio, ministries, IA-slug,
landing, homepage and footer sets). One skip worth knowing about:
`mcc_split_bio_name_role` left node **1215** alone because its title is now
"John Weidman Deacons & Buildings & Grounds", which does not match the title the split table
expects — if that title is correct, add the row; if not, fix the title.


## 2026-07-29 — footer menus reshaped into four columns

The homepage design handoff's footer is a brand cell plus four link columns — **Visit ·
Ministries · Connect · About** — and `mcc_theme_preprocess_page()` reads one menu per column.
Only three footer menus existed, and one of them ("Footer Contact": an email address and a
phone number) was contact detail rather than a column. `scripts/footer-menus.php` declares all
four menus in full and is idempotent:

| Column     | Menu                  | Change                                                                    |
| ---------- | --------------------- | ------------------------------------------------------------------------- |
| Visit      | `footer-organization` | Renamed "Footer Visit" → "Visit"; gained `(765) 325-2772` (`tel:`), moved from Footer Contact |
| Ministries | `footer-ministries`   | **New menu** — the six published ministry nodes                            |
| Connect    | `footer-connect`      | Renamed "Footer Connect" → "Connect"; lost "Ministries" (now its own column); gained "Email us", moved from Footer Contact |
| About      | `footer-about`        | **New menu** — Who we are, Our beliefs, Our history, Our leadership        |

**The menu label is the column heading**, which is why the "Footer " prefix came off — renaming
a menu now renames the column. The script writes labels only on create, or on a menu still
carrying its pre-design name, so re-running it will not undo a heading someone renamed.

**`footer-support` ("Footer Contact") is deleted.** Both of its links live in other columns
now. Canvas had auto-registered it as a `system_menu_block` component; that config falls back
to disabled rather than disappearing, and is exported that way.

Every URL in the script points at a page that already exists — no destination is invented. The
street address and the service times stay `<nolink>` text, not anchors: they are facts, not
somewhere to click.

**Re-import safe** — menus are content, not touched by the migration. Re-run the script on any
environment that needs it (`ddev drush php:script scripts/footer-menus.php`), since a push to
`main` deploys code only.

---

## 2026-07-29 — new "I'm New" page for first-time visitors

Folding the old /im-new into Get Involved (below) left the nav with no entry for someone who
has never visited. **Canvas page 13, `/im-new`, "I'm New"** is that page, built by
`scripts/ia-im-new-page.php` — five bands: hero, "When we gather" (Sunday School 9:30 /
Worship 10:30 / children and youth), "Come as you are", a four-item FAQ, and address + contact.
Added back to the `main` menu at weight −10, ahead of About. The script also **deletes the
`/im-new` → Get Involved 301** that the merge created, since a live redirect fires before path
processing would ever resolve the new alias.

**Every claim on the page traces to something already on the site**, because inventing details
about a real congregation is not acceptable:

| Claim | Source |
|---|---|
| Sunday School 9:30, worship 10:30 | `footer-organization` menu |
| 650 W. Horton Road; (765) 325-2772 | `footer-organization` / `footer-support` menus |
| nursery, Kids Worship, Sunday School, youth | ministry nodes 12, 10, 13, 8 |
| streamed on Facebook Live | recurring "FaceBookLive Church Service 10:30a" calendar event |
| "welcome exactly as you are", "without much fuss" | `/about` copy |

**Not on the page, and deliberately:** where to park, which door to use, how long the service
runs, communion practice. None of it is recorded anywhere. `ia-im-new-page.php` carries a
commented-out `PARKING` constant — fill it in and re-run to add a fifth FAQ item.

**On a re-import:** canvas pages are not migrated, so page 13 survives. The script is
idempotent — it finds the page by its alias and rebuilds the component tree in full.

---

## 2026-07-29 — "I'm New" folded into Get Involved

Canvas pages **3** (`Get involved`, `/get-involved`) and **11** (`I'm New`, `/im-new`) held the
same content: same five bands, same three serve cards, same four FAQ items, differing only in
button label casing. Page 11's `h1` was already "Get Involved at MCC", so there was never any
first-time-visitor content — it was Get Involved content under the wrong name.

Page 11 is the copy that received the structural repair below, so it is the one that survives.

| What | Before | After |
|---|---|---|
| Canvas page 11 | "I'm New", `/im-new` | "Get Involved", `/get-involved` |
| Canvas page 3 | published at `/get-involved` | **unpublished**, alias dropped |
| `main` menu | I'm New · About · Ministries · Sermons · Calendar | About · Ministries · Sermons · Calendar |
| `footer-organization` | Visit column had an "I'm New" link | link removed |
| `/im-new` | page 11 | **301 → `/page/11`** |

`header-cta` and `footer-connect` already pointed at `/get-involved`, so both now resolve to
page 11 with no edit. The `/about` CTA that said "I'm new" was repointed to `/get-involved` but
**kept its label** — `/about` now has three CTAs to the same page, which is an editorial call
to make, not a mechanical one.

Run `scripts/ia-get-involved-merge.php`; it is idempotent. It deletes the old alias *before*
writing the 301, because a live alias shadows a redirect — same reasoning as
`canvas-realias.php`. The redirect points at `/page/11`, not at the alias.

**On a re-import:** canvas pages are not migrated, so pages 3 and 11 survive as they are. The
menu links are `menu_link_content` entities and also survive. Re-running
`scripts/ia-landing-links.php` is safe — it merges `href`/`label` only and preserves component
nesting. Re-running `scripts/ia-page-slugs.php` is unaffected.

### Structural repair of page 11 (same day)

All 25 of the page's components were stored with `components_parent_uuid` and `components_slot`
NULL, so Canvas rendered eight empty padded `<section>`s with their intended children emitted
as siblings after them. The `section` / `section-grid` templates were never at fault — both
print their slots. `scripts/get-involved-structure.php` rebuilds the tree by uuid (idempotent)
into five nested bands, 22 components; three sections that existed only as pseudo-containers
were dropped. Card CTAs were repointed off `/node/35` and off `/our-missions`, which was a 404.

Pages 3 and 11 were the only two Canvas pages with flat component trees; every other page
nests correctly. Page 11 is repaired and page 3 is retired, so none remain. Verify with:

```sql
SELECT entity_id, COUNT(*), SUM(components_parent_uuid IS NOT NULL)
FROM canvas_page__components GROUP BY entity_id;
```

---

## 2026-07-28 — IA rebuild

### Redirects — all of it is the `redirect` module

Everything below creates ordinary **redirect-module entities**, visible and editable by an
admin at `/admin/config/search/redirect` exactly like a hand-made one. Nothing uses a bespoke
redirect mechanism. Two things do the work:

- **`redirect.auto_redirect: true`** (already on, `default_status_code: 301`) mints a 301
  automatically whenever a node's alias is *updated in place* — which is what pathauto does.
  25 redirects appeared on their own when bio/ministry/missions aliases were regenerated.
- **Explicit `Redirect::create()`** for the cases auto_redirect cannot see. There are two, and
  both are the same root cause: **setting a `path` field inserts a second `path_alias` row
  rather than updating the existing one.** No update means `redirect_path_alias_update()` never
  fires, and worse, the stale alias stays live and *shadows* any redirect you add by hand,
  because redirects are matched only after inbound path processing has resolved the alias.

  So the old alias must be deleted first, then the 301 written. Both helper scripts do this and
  point the redirect at `/node/N` or `/page/N` rather than the new alias, so they survive future
  slug changes.

Redirect count: **20 → 977**.

### Legacy D7 URLs — `mcc_redirect` migration

The live D7 site publishes 1,055 aliases, 979 of them node aliases under `content/`. Those are
what Google has indexed. `auto_redirect` cannot help: nothing was renamed on *this* site, so
there is no alias update to hook — they have to be created outright.

`mcc_redirect.yml` + `src/Plugin/migrate/source/D7UrlAlias.php` do this with
`destination: entity:redirect`, so the output is **ordinary redirect-module entities**, editable
at `/admin/config/search/redirect` like any hand-made one. A migration rather than a script
because it is re-runnable, rolls back with `migrate:rollback mcc_redirect`, and resolves each
D7 nid through the existing `mcc_*` migrate maps — so it stays correct if a node lands on a
different nid in a future re-import.

Redirects point at `/node/N`, never at an alias, so they survive every future slug change.

**979 processed → 915 created, 0 failed, 64 ignored.** The 64 are the retired pages and their
descendants: `skip_on_empty` drops any row whose nid has no destination on this site, so those
old URLs 404 rather than pointing somewhere misleading.

Taxonomy (`itunes-category/*`, from a D7 podcast vocabulary that no longer exists) and `users/*`
aliases are excluded at the source query.

**Two bugs worth remembering if this is ever edited:**

1. **Plugin ID collision.** The source plugin was originally `d7_url_alias`, which is core's
   own path-module plugin — core's won silently, and the migration happily read
   `taxonomy/term` rows. It is `mcc_d7_url_alias` now.
2. **`constants:` must live inside `source:`,** not at the top level of the migration. At the
   top level it parses without error and resolves to nothing, which produced 904 redirects whose
   destination URI was a bare nid like `494`, throwing `InvalidArgumentException: The URI '494'
   is invalid` and 500ing every legacy URL.

### D7 utility pages — IA slugs and retirements

`scripts/ia-page-slugs.php` (idempotent, safe to re-run after any migration re-import — which
is the point, since `mcc_page` re-applies the flat `/[node:title]` pathauto pattern).

Aliases are pinned with `PathautoState::SKIP` so an ordinary editor save doesn't revert them.

| D7 nid | Page                        | New slug                                     |
| ------ | --------------------------- | -------------------------------------------- |
| 3      | Who We Are                  | `/about/who-we-are`                          |
| 17     | Our Foundational Beliefs    | `/about/beliefs`                             |
| 18     | About Salvation             | `/about/beliefs/salvation`                   |
| 19     | About Baptism               | `/about/beliefs/baptism`                     |
| 20     | About the Church            | `/about/beliefs/the-church`                  |
| 21     | About Christ                | `/about/beliefs/christ`                      |
| 22     | About the Bible             | `/about/beliefs/the-bible`                   |
| 101    | Our History                 | `/about/history`                             |
| 13     | Sunday School               | `/ministries/worship-service/sunday-school`  |
| 12     | Nursery                     | `/ministries/worship-service/nursery`        |
| 10     | Kids Worship                | `/ministries/worship-service/kids-worship`   |
| 1098   | Prayer & Outreach           | `/ministries/prayer-outreach`                |
| 1100   | Emergency Response (ERT)    | `/ministries/emergency-response`             |

Sunday School, Nursery and Kids Worship sit under the Worship Service ministry because they are
Sunday-morning provision, not standalone ministries — which is how D7's own sidebar had them.

**Retired** (unpublished, alias removed, **and skipped in `mcc_page.yml`**):

| D7 nid | Page              | Why                                                            |
| ------ | ----------------- | -------------------------------------------------------------- |
| 1      | Home              | D7 body was "Hello World."; the front page is Canvas page 9     |
| 2      | I am New Here     | content belongs to the `/im-new` Canvas page                    |
| 14     | Adult Classes     | NULL body in D7 — a placeholder never filled in                 |
| 15     | Childrens Classes | NULL body in D7 — ditto                                         |
| 16     | Teens Classes     | NULL body in D7 — ditto                                         |
| 29     | Ministries        | superseded by the `/ministries` Canvas landing page             |
| 41     | Our Missions      | superseded by ministry node 40 at `/ministries/missions`        |
| 189    | Ruth Sinn         | a page node duplicating bio content                             |
| 344    | Test Secure Page  | test fixture                                                    |

They are **skipped in the migration, not imported-then-unpublished**. Status comes from the D7
source, so an imported page would be republished on every re-run. Their content remains in the
`legacy` database if it is ever wanted.

`migrate:import mcc_page --update` → **0 created, 13 updated, 0 failed, 12 ignored.**

### Missions sits under Ministries

Missions is a ministry, so ministry node 40 keeps `/ministries/missions` and stays in the
ministries listing. The two individual missions are listed on it by the `mcc_missions` Views
block, placed in the `content` region with a `request_path` visibility condition rather than
being given a route.

The CareSphere "Impact" page (canvas_page 7) was **deleted** — invented stats and three
testimonials attributed to people who do not exist.

### Leadership page moved, deliberately not converted to Canvas

`mcc_leadership_groups` keeps its Views **page** display; only its path changed, from
`/who-we-are/our-leadership` to `/about/leadership`, with a 301 from the old path.

Every other landing page became a Canvas page with a Views block, but this one is a two-view
construction with a custom template (`views-view--mcc-leadership-groups.html.twig`) and
per-term render cache keys that AGENTS.md explicitly warns against disturbing. Moving the slug
achieves the IA goal at near-zero risk. Converting it to Canvas remains possible later.

### Landing page copy and links

`scripts/ia-landing-copy.php` and `scripts/ia-landing-links.php` — both idempotent, both match
components by uuid. The copy lives in version-controlled scripts rather than only in the
database so it is reviewable. Source material is the migrated D7 text: node 3 "Who We Are" for
`/about`, node 29 "Ministries" for `/ministries`.

**Two things found that mattered more than the copy:**

1. **Four "Donate" buttons pointed at `https://easebuzz.in/demo/`** — a third-party payment
   demo site — across `/about`, `/ministries`, `/give`, `/news` and `/news-story`. Nobody's
   giving should ever have gone there. All swept.
2. **The `/give` page carried fabricated donation tiers** — $19/$29/$49 per month with
   "Supports one family", "Donor recognition", "Event invitations". Deleted outright rather than
   repointed; that is not how a country church receives giving.

Also repointed `/impact` links (the page is deleted), `/canvas_page/2` (an entity path, not a
URL), and `/who-we-are/our-leadership`.

**⚠ Outstanding — MCC's real online giving provider is unknown**, so the Give buttons currently
point at `/contact` with the label "Ask about giving". Change `GIVING_URL` at the top of
`scripts/ia-landing-links.php` once the real arrangement is known.

Verified clean across all 11 live pages: no "Community Impact Network", no "CareSphere" in
visible copy, no easebuzz, no invented statistics or testimonials. (The string `caresphere`
still appears in page source as `data-component-id="caresphere_theme:…"` — that is the base
theme's name, not content.)

**Still demo copy, lower priority:** `/news` and `/news-story` (nothing links to them but a
footer entry) and `/im-new`, which still carries the `/get-involved` copy it was cloned from and
needs D7 node 2's text written into it properly.

### Sermons section (new)

Built for Alex Jones's archive. **The content model only — no mp3s are loaded yet.**

- **`audio` media type** — created with core's `audio_file` source, which had no media type on
  this site (only document, image, remote_video, svg_image, video). Accepts
  `mp3 m4a wav ogg aac`, max 64 MB. The eight mp3s in the D7 `file_managed` table average about
  10 MB, so the real archive will be well within that.
- **`sermon` content type** — `field_sermon_date`, `field_sermon_speaker` (→ `bio`),
  `field_sermon_scripture`, `field_sermon_series` (→ new `mcc_sermon_series` vocabulary),
  `field_sermon_audio` (→ `audio` media), and `field_content` for notes, reusing the shared
  `field_content` storage like every other bundle.
- **`mcc_sermons` view**, block display only, newest first, 20 per page, with an empty-state
  message so the page reads properly before any sermons exist.
- **`/sermons`** is Canvas page 12, purpose-built (heading + listing) rather than cloned from a
  demo page. The empty `page` node 1601 that was squatting on the slug is unpublished and its
  alias removed.
- Slug pattern: `/sermons/[node:field_sermon_date:date:custom:Y-m-d]-[node:title]`, verified as
  `/sermons/2026-07-19-vine-and-branches`.

**Outstanding:** bulk-loading the back catalogue. `media_library_bulk_upload` is already enabled
and handles the file side; the metadata pass (date, speaker, scripture, series) depends on how
the files are named, which we haven't seen.

**A re-import will not touch any of this** — sermons are not produced by any migration.

### Menus rebuilt for the new IA

Primary nav is five flat items plus a Get Involved CTA. Missions is deliberately **not** in the
top bar — missions is a ministry, so it lives under `/ministries`.

```
[logo]  I'm New  About  Ministries  Sermons  Calendar        [ Get Involved ]
```

- **`main`** — the five nav items. `mcc_theme.theme` now reads `main` instead of `header-nav`.
  There were two competing primary menus: `main` was what `/admin/structure/menu` put in front
  of an editor, but the theme rendered `header-nav`, so editing the obvious one did nothing.
- **`header-cta`** — `Give → /donate` became `Get Involved → /get-involved`.
- **`footer-connect`** — the Events link pointed at `/calendar/print-monthly`, **a 404**
  (the real routes are `/calendar` and `/calendar/print`). Now `/calendar`, plus Sermons,
  Ministries, Get Involved, Give and News.
- **`footer-organization`** — address and service times as `<nolink>` text, plus I'm New and
  Contact.
- **`footer-support`** — email and phone. Dropped the `mechanicsburgchristian.com` self-link.
- **Deleted `header-nav`, `footer`, `footer-programs`, `footer-resources`** — nothing rendered
  any of them. `footer` held Privacy policy, Terms of service and two duplicate Cookie settings
  links, all pointing at `/`.

Verified: all nine menu targets return 200, and both header and footer render the new links.

**Not migration-related** — menu links are content (`menu_link_content`), unaffected by a
re-import.

### Canvas page aliases — `/donate` → `/give`

**Gotcha worth knowing:** setting `path` on a `canvas_page` *inserts* a second `path_alias` row
instead of updating the existing one. `/page/1` briefly had **both** `/donate` and `/give` live.
`redirect.auto_redirect` hooks `redirect_path_alias_update()`, which never fires on an insert,
so no 301 was created — and a live alias shadows a redirect anyway, since redirects are matched
only after inbound path processing has resolved the alias. Nodes do not behave this way;
pathauto updates their alias in place and the 301 appears on its own.

`scripts/canvas-realias.php` handles this: delete the stale alias, then write the 301 by hand,
pointing at `/page/N` rather than the new alias so it survives future slug changes.

Verified: `/donate` → 301 → `/give`.

### New Canvas page — `/im-new` (id 11)

Created as a duplicate of `/get-involved` (id 3), which already carries real MCC copy, so the
new page starts from MCC structure rather than CareSphere demo content. **Its copy is still
get-involved's and needs rewriting** — see the outstanding work below.

**A re-import will not touch this.** Canvas pages are not produced by any migration; the D7
source for the intended copy is node 2 ("I am New Here", 639 chars).

### Migration: `mcc_page` re-imported with `--update`

Commit `cd4c1d3` fixed `mcc_page.yml` to map D7 `body` into `field_content` (the `page` bundle
has no `body` field, so the old `body: body` mapping resolved to NULL and was skipped silently).
That fix had never been applied to the existing rows — `migrate_map_mcc_page` showed every row
except nid 3 last imported 2026-07-25, *before* the fix.

```
ddev drush migrate:import mcc_page --update
→ Processed 25 items (0 created, 22 updated, 3 failed, 0 ignored)
```

`node__field_content` for bundle `page`: **2 rows → 16 rows.** Recovered content includes
About Christ (15k chars), Our History (11k), About Baptism (4.7k), About Salvation (3.5k).

**Re-import safe.** This *is* the migration; re-running it reproduces this state.

### FIXED — D7 nid collision between `mcc_page` and `mcc_ministry`

The 3 failures above are D7 nids **8 (Youth), 11 (Worship Service), 1099 (Youth)**. These are
type `page` in D7, but they already exist in D11 as `ministry` nodes, so the page insert hits a
duplicate-primary-key error.

Cause: `mcc_calendar_event.yml:76` does a `migration_lookup` against `mcc_ministry` for event
→ ministry references. D7 events referenced nodes 8, 11 and 1099 as ministries even though
those nodes are type `page`. Migrate therefore created **stub** ministry nodes at those nids —
visible in `migrate_map_mcc_ministry` as `source_row_status = 1` (NEEDS_UPDATE) rows for 8, 11
and 1099 that the migration's own source (`node_type: ministry`, 5 rows) never produced.

D7 content at those nids:

| nid  | D7 type | Title           | D7 body | Verdict                                        |
| ---- | ------- | --------------- | ------- | ---------------------------------------------- |
| 8    | page    | Youth           | 2,881 c | Real Youth ministry content — keep as ministry |
| 11   | page    | Worship Service | 419 c   | Sunday-morning content — keep as ministry      |
| 1099 | page    | Youth           | NULL    | Empty duplicate — retire                       |
| 1223 | ministry| Youth           | 0 c     | Empty duplicate — retire                       |

D7 modelled these as pages, but they functioned as ministries (D7's main menu had node/8
"Youth" as a top-level item; the sidebar had node/11 "Worship Service" as a section head).
Keeping them as `ministry` is the correct call and matches the new IA.

**Why the nids were unreclaimable:** the stub nodes had been deleted, but **`trash` soft-deletes** —
the rows stay in `node` / `node_field_data` with a `deleted` timestamp set (1785024865). They
were invisible to `Node::load()` and `entityQuery` but still occupied nids 8, 11 and 1099, so
every `mcc_page` insert hit a duplicate-primary-key error. This is the same Trash gotcha that
has bitten this project before.

**Fixed:**

- `mcc_page.yml` — `skip_on_value` on nids 8, 11, 1099.
- `mcc_ministry.yml` — `skip_on_value` on nid 1223 (a third, empty "Youth" that duplicated
  node 8 and was stealing the `/ministries/youth` slug).
- **New `mcc_ministry_page.yml`** — imports D7 pages 8 and 11 into the `ministry` bundle.
- Purged the three soft-deleted stubs and their stale `migrate_map_*` rows.
- Deleted node 1223 and its alias, then regenerated node 8's alias to reclaim
  `/ministries/youth`.

**Re-import safe.** `migrate:import mcc_page --update` now reports **0 failed, 3 ignored**
(down from 3 failed), and the whole `mcc` group reproduces this state from scratch.

Six ministries with clean slugs: `/ministries/youth`, `/worship-service`, `/building-grounds`,
`/care-christians-are-reaching-everyone-ministry`, `/womens`, `/missions`.

### FIXED — `ministry` and `missions` bundles dropped all D7 body text

`mcc_ministry.yml` maps `body: body`, but the `ministry` bundle has **no `body` field and no
`field_content` field** — only `field_verse`, `field_verse_link`, and four entity references.
Same failure mode as the `page` bug in `cd4c1d3`: the mapping resolves to NULL and
`EntityContentBase::updateEntity()` skips it without an error.

Silently dropped D7 content:

| nid  | Title                | Chars |
| ---- | -------------------- | ----- |
| 40   | Missions             | 6,480 |
| 31   | Building & Grounds   | 5,684 |
| 35   | C.A.R.E.             | 3,687 |
| 38   | Women's              | 3,191 |

This is why `/ministries` rendered titles and theme scripture but no descriptive text.
`missions` had the identical problem (289 + 172 chars).

**Fixed:**

- Added `field.field.node.ministry.field_content` and `field.field.node.missions.field_content`
  (reusing the existing `field.storage.node.field_content`, so no new storage).
- `mcc_ministry.yml` and `mcc_missions.yml` now use the same
  `field_content/value: body/0/value` + `static_map` format mapping as `mcc_page.yml`.

Recovered on re-import:

| Bundle   | field_content rows | Characters |
| -------- | ------------------ | ---------- |
| page     | 16                 | 42,478     |
| ministry | 6                  | 22,342     |
| missions | 2                  | 461        |

**Re-import safe.**

### Alias structure — `pathauto.pattern.menu_path` deleted

`menu_path` (`/[node:menu-link:parents:join-path]/[node:title]`) had **empty selection
criteria**, so it applied to every bundle and tied each node's URL to its menu placement.
Any menu work would have silently rewritten bio, ministry, missions and event aliases. Deleted
and replaced with explicit per-bundle patterns:

| Pattern               | Bundle           | Pattern                                                            |
| --------------------- | ---------------- | ------------------------------------------------------------------ |
| `bio_path`            | `bio`            | `/about/leadership/[node:title]`                                     |
| `ministry_path`       | `ministry`       | `/ministries/[node:title]`                                           |
| `missions_path`       | `missions`       | `/ministries/missions/[node:title]`                                  |
| `calendar_event_path` | `calendar_event` | `/calendar/[node:field_mission_category:entity:name]/[node:title]`   |
| `page_content`        | `page`           | `/[node:title]` (unchanged; utility pages get manual IA slugs)       |

Aliases regenerated for bio (20), ministry (6) and missions (2) — **25 301 redirects minted
automatically** by `redirect.auto_redirect`, which is on with `default_status_code: 301`.

**The 892 calendar events were deliberately NOT regenerated.** The new pattern applies to any
event saved from now on; existing events keep their flat aliases, and the legacy redirect
migration will cover the old URLs. Regenerating them would churn 892 aliases and mint 892
redirects for cosmetic gain. Smart Date's `[node:field_event_date:value]` token returns a raw
timestamp rather than a formatted date, which is why the pattern uses the mission category
rather than the event date. 864 of 892 events have a category; the 28 without collapse cleanly
to `/calendar/[title]`.
