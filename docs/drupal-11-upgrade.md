# Drupal 10.4 to 11.5 upgrade (December 2026)

Drupal 10 reached end of life on 2026-12-11 and prod (10.4.7) had 180 open
composer security advisories. This branch moves the site to Drupal 11.5.1 on
PHP 8.3.38; `composer audit` reports no advisories afterwards.

Rehearsed locally on 2026-12-18 against a copy of the prod DB, in the exact
order below: all main-menu pages and one page of every content type and
vocabulary render with the same text as prod, no PHP errors, no pending DB
updates.

## What changes

- **CKEditor 4 to CKEditor 5.** CKEditor 4 has no Drupal 11 support. Basic
  HTML, Full HTML and Full HTML Page are switched with core's own upgrade path
  (the same settings the admin UI computes), plus the Link, Anchor and
  alignment buttons put back where the CKEditor 4 toolbar had them. Stored
  content is not touched; iframes, colours and fonts already in pages keep
  rendering. Buttons with no CKEditor 5 equivalent are gone from the toolbar:
  text/background colour, font and font size, iframe, YouTube, video detector,
  smiley, insert HTML. Editors can still add that markup in **Source** mode on
  the Full HTML formats.
- **Modules uninstalled** (no Drupal 11 release, or unused): ckeditor and its
  plugins (ckeditor_font, ckeditor_iframe, ckeditor_smiley,
  ckeditor_videodetector, ckeditor_youtube, colorbutton, panelbutton,
  fakeobjects), tour (removed from core, unused), color (unused),
  jquery_ui_datepicker / jquery_ui_slider / jquery_ui_touch_punch (only needed
  by Better Exposed Filters 6). anchor_link is uninstalled with CKEditor 4 and
  re-enabled at 3.x.
- **Composer:** core ^11.5; better_exposed_filters ^7, flags ^2.1,
  anchor_link ^3, honeypot ^2.2; image_resize_filter removed (not enabled);
  CKEditor 4 libraries and their package repositories removed; dev tools
  bumped for core-dev 11. `symfony/runtime` is an allowed plugin: Drupal 11.5's
  `index.php` boots through `vendor/autoload_runtime.php`, which it generates.
- **Custom code:** all custom modules and the gbv theme declare
  `^10 || ^11`; map and tools libraries declare their core JS dependencies.
- **Docker:** both Dockerfiles on `php:8.3.38-fpm-alpine3.24` and the Tika
  archive URL, matching what prod already runs.

## Procedure (staging first, then prod)

Scripts 01 and 02 must run on the **old** (Drupal 10) code, after `git pull`
but before `composer install`: they need the CKEditor 4 modules present to
switch away from them and uninstall them.

```sh
# 0. Backup
docker compose exec -T db sh -c 'exec mysqldump -uroot -p"$MYSQL_ROOT_PASSWORD" \
  --single-transaction --no-tablespaces "$MYSQL_DATABASE"' | gzip > ~/before-d11.sql.gz

# 1. New code, old vendor still in place
git pull

# 2. On Drupal 10
drush php:script scripts/drupal-11-upgrade/01-ckeditor5-migrate.php
drush php:script scripts/drupal-11-upgrade/02-uninstall-d10-only-modules.php

# 3. Drupal 11
composer install --no-dev --no-interaction
drush updb -y
drush php:script scripts/drupal-11-upgrade/03-post-upgrade-anchor-link.php
drush cr
```

Run drush as `./vendor/bin/drush` inside the app container (`gbv_app` on prod,
`app` in the staging compose). On staging, `composer install` must go through
`docker compose run --rm --no-deps --entrypoint sh app -c "composer install ..."`
(see the staging notes in `site-changes-2026-09.md`).

### Prod working tree

`/home/gbv/production` has uncommitted edits that conflict with this branch.
All of them are superseded, except the nginx config:

- `Dockerfile`, `composer.json`, `composer.lock` (CKEditor 4 `clipboard`
  library), `web/sites/default/default.settings.php` (scaffold): discard
  (`git checkout -- <file>`) before `git pull`.
- `docker/nginx/default.conf` holds the staging proxy block added on
  2026-12-01; this branch does not touch it, so keep it as is.

The PHP image does not change (prod is already on 8.3.38), so no rebuild.

## Verify

- `drush status`: Drupal 11.5.1, bootstrap successful; `drush updbst`: no
  updates; `composer audit`: no advisories.
- Home, About Us, What We Do, Get Support, New Reports & Events, the tools
  pages and `/gbviems` (8 videos) render as before.
- Edit a Full HTML Page node (e.g. `/node/1265/edit`): CKEditor 5 loads with
  Link and Anchor, Source shows the iframes, saving without changes keeps them.
- `/admin/reports/status` has no new errors.

## Rollback

Restore the DB backup, `git checkout` the previous commit and
`composer install --no-dev`. The scripts only change config and module state,
never content, so the backup fully restores the previous site.

## Known, unchanged by this upgrade

- `/tools-guidance` returns 404 on prod today (the Tools & Resources menu
  parent); same after the upgrade.
- Prod renders Twig debug comments in page HTML (theme debug is on).
- Color Field's optional jQuery Simple Color library is not installed.
