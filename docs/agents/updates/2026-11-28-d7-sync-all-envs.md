# 2026-11-28 — D7 sync to all three environments; the lock is gone; DNS at Cloudflare

## What was done

- **D7 re-synced** (`CONTENT_LOG.md`, 2026-11-28): four new calendar events and one new teaser
  imported with a plain `migrate:import --group=mcc`; D7 edited nothing already here. Three
  teasers D7 deleted were retired by `scripts/retire-d7-deleted.php`. The new Women's Bible
  Study teaser (Case for Christmas) was rebuilt from its flyer by
  `scripts/announcements-content.php`.
- **Pushed to dev** the 10-24 way: dump (`db-post-sync-2026-11-28.sql.gz`), files rsynced up,
  backup, `drush sql-cli` over SSH, `drush deploy`. Dev, test and live had all read 1012 / 1682 /
  2026-10-24 beforehand, so nothing was lost.
- **Test and live** backed up, promoted (`env:deploy`), and cloned from dev
  (`env:clone-content`). All three now read 1017 nodes, newest 1687, and serve the new card and
  the 301s.

## Learned

- **The trial lock is gone.** Dev, test and live all answer 200.
- **DNS moved from eNom to Cloudflare** (see [domains.md](../domains.md)). `new.` is NXDOMAIN
  there.
- The first rsync up to dev died with `connection unexpectedly closed … code 12`; an immediate
  retry went through. Most of the 1,791 "transferred" files were mtime-only (speedup 197).

## Left open

- `new.mechanicsburgchristian.com`'s records in Cloudflare: needs access to `cloudflare-ops`.
