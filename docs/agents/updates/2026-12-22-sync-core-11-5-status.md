# 2026-12-22 — D7 sync, core 11.5.1, and a status report with no errors

_A session update, indexed in [AGENTS.md](../../../AGENTS.md#updates)._

## What was done

- **D7 re-synced** (`CONTENT_LOG.md`, 2026-12-22). The user kept this site's Sunday entries and
  had them extended through 2027, and made Candle Light Service yearly;
  `scripts/calendar-service-dates.php` holds both.
- **Core 11.4.11 → 11.5.1 and every contrib update** inside the existing constraints. `composer
  audit` went from 136 advisories to none. The twig/html-extra patch is gone; a one-line
  caresphere_theme patch is new.
- **Status report on dev: 3 errors and 9 warnings down to 0 and 5.** Automatic Updates, Package
  Manager and UI Icons Picker uninstalled, Canvas data repaired, Webform's CDN notice off.

## Learned

- Rehearse `drush deploy`, compare rendered pages, relock when dropping a patch:
  [dependency-updates.md](../dependency-updates.md).
- The Quicksilver hook had been failing on a wrong path while reporting success, and a large
  deploy can run out of memory: [deploys.md](../deploys.md).

## Left open

- **The five warnings that remain are not faults.** Two name optional Color Field widgets this
  site does not use. Deprecated modules (Migrate Drupal, Telephone, Text With Summary), the
  Claro theme (Gin's base) and the HTML5 validation setting are Drupal 12 preparation. Migrate
  Drupal has to stay until the D7 sync ends.
- **Drupal 12.0.1 is out.** Not attempted; it is a project of its own.
- The Christmas Eve and Shalom cards' "Learn more" links go to `/events/month` on the D7 site.
  They are the office's links in D7, and will need changing at launch.
