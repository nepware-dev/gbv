# Site restructure, September 2026 (UNFPA request)

Straightforward items from the UNFPA change list, applied on dev on 2026-09-21
and to be replayed on prod exactly the same way. Each item is one idempotent
drush script under `scripts/site-changes-2026-09/`. Block, view, and menu-link
UUIDs are identical on dev and prod because dev runs a copy of the prod DB.

Items needing content from UNFPA (revised texts, new partner logos, GBViEMS
video URLs) are not included here.

## Prod procedure

```sh
cd /home/gbv/production
git pull                                         # brings the scripts and the template change
sudo docker exec gbv_app sh -c 'cd /var/www && \
  for s in scripts/site-changes-2026-09/*.php; do ./vendor/bin/drush php:script "$s"; done && \
  ./vendor/bin/drush cr'
```

Then run the verification checks below against https://gbvaor.net. To roll
back, restore the DB dump taken before the deploy and revert the template
commit.

## Staging instance (gbv-aor-p01, user `staging`)

Deployed 2026-09-22 with all 12 items applied, for UNFPA review before prod.

- Path `/home/staging/gbv`, run as user `staging` (`sudo -i`, then `su - staging`).
- Own compose project `staging` (`docker-compose.yml` in that dir, not tracked):
  `app` (php-fpm), `nginx` on host port 8080, `db` (MySQL 8, volume
  `staging-mysql-data`, database `gbv_staging`). No Solr, so search errors.
  Production containers, network and `/home/gbv` are untouched.
- Data: production DB dump and media copied on 2026-09-22.
- Access: https://gbv-staging.nepware.io through a Cloudflare Tunnel. The VM
  accepts inbound 80/443 only from Google's load balancer ranges, so no DNS
  A record can reach it; `cloudflared` runs as a service in the staging
  compose (profile `tunnel`, token in `.env` as `TUNNEL_TOKEN`) and connects
  outbound to Cloudflare, which serves HTTPS with the `*.nepware.io` cert.
  Tunnel public hostname: `gbv-staging.nepware.io` -> `http://nginx:80`.
  Start/stop: `docker compose --profile tunnel up -d cloudflared`.
  Note `gbv.staging.nepware.io` (two levels deep) cannot get a free
  Cloudflare certificate; use the single-level name.
  The staging nginx uses `/home/staging/nginx-internal.conf` (copy of
  `docker/nginx/default.conf` plus `fastcgi_param HTTPS` from
  `X-Forwarded-Proto`, which cloudflared sets). Fallback without the tunnel:
  `ssh -L 8080:127.0.0.1:8080` and http://localhost:8080.
  Production nginx was left untouched (a temporary vhost tried on
  2026-09-22 was removed the same day).
- `MAPBOX_ACCESS_TOKEN` in `/home/staging/gbv/.env` is empty; copy it from
  the production `.env` if the map is needed on staging.
- Re-deploy: update the code in `/home/staging/gbv`, then
  `docker compose run --rm --no-deps --entrypoint sh app -c "composer install --no-interaction --no-dev"`
  (the image entrypoint only starts php-fpm, so plain `run app composer ...` hangs),
  `docker compose up -d --build`, run any new scripts, `drush cr`.

## Items

### 01. Home: remove "Reports & Events" section
Script: `01-home-remove-reports-events.php`
- Removes block `Events & Report block` (`reports_events_block`) from the Home panel variant.
- Disables main-menu link "New Reports & Events" that pointed to `/#new-report-event`.

Verify: home page has no `id="new-report-event"` and no "UPCOMING EVENTS"
heading; Key Documents and Global Partners still render; the top-level
"New Reports & Events" menu item (to `/reports-events`) is still present.

### 02. Home: rename "Core Members, Observers & Donors" to "Global Partners"
Script: `02-home-rename-global-partners.php`
- View `core_members_donors`, default display title: `GLOBAL PARTNERS`.
- Main-menu link title (`/#partner-block`): `Global Partners`.

Verify: home page shows `<h2>GLOBAL PARTNERS</h2>`; the old heading is gone;
the home sub-menu reads "Global Partners".

### 03. Home: hide Donors subsection
Script: `03-home-hide-donors.php` plus a theme template change.
- Adds a filter on view `core_members_donors` (default display):
  `field_donor_type = core` (Core Members & Observers only).
- Template `web/themes/custom/gbv/templates/views/home/views-view-unformatted--core-members-donors.html.twig`:
  removed the hardcoded "Core Members | Donors" tab and its toggle script.
  Comes with `git pull`.

Verify: home page has 26 `partner-single type-core` items and 0 `type-donor`;
no `donor-tab` markup. If the partner list later changes, the core count
changes accordingly.

### 04. Hide newsletter subscription
Script: `04-hide-newsletter.php`
- Disables block placements `headermailinglist` (top header) and
  `mailinglist` (footer). Block content is kept, only unplaced.

Verify: no "Subscribe to our newsletter" text or `block-headermailinglist`
markup on any page.

### 05. About Us: move Global Protection Cluster after "Who We Are"
Script: `05-about-move-gpc-after-who-we-are.php`
- Reorders blocks in the About Us panel variant and the matching main-menu
  links. New order: Who We Are, Global Protection Cluster Architecture,
  Coordination Team, Regional Emergency GBV Advisors, About TOR,
  Core Members & Associate Members.

Verify: on `/about-us`, section anchors appear in the order
`who-we-are, gpc-architecture, coordination-team, rega-team, members`, and
the About Us dropdown lists them in the same order.

Note: the request says "after Who We Are and before Global GBV Working
Group". GPC is placed directly after Who We Are. When Core Members becomes
the Global GBV Working Group section it will still come after GPC.

### 06. Get Support: hide Child and Adolescent Survivors Initiative
Script: `06-support-hide-casi.php`
- Removes the CASI block from the Get Support panel variant.
- Disables main-menu link "Child and Adolescent Survivor Initiative".

Verify: `/support` has `field-support, help-desk, community-of-practice`
anchors only; no "Adolescent Survivor" text; no `#child-survivor` menu link.

### 07. What We Do: hide Global Initiatives (Call to Action, CASI)
Script: `07-what-we-do-hide-global-initiatives.php`
- Removes view block `global_initiatives-block_1` from the What We Do panel variant.
- Disables main-menu link "Global Initiatives".

Verify: `/what-we-do` has `coordination-level, coordination-field` anchors
only; no `#global-initiative` menu link.

### 08. New Reports & Events page: remove Events and New Reports sections
Script: `08-reports-events-remove-events-and-new-reports.php`
- Removes blocks `Events` (`event_calendar_block`) and
  `views_block:new_reports-block_1` from the Report/Event panel variant.
- Disables main-menu links "Events" and "New Reports".

Verify: `/reports-events` has `featured-item, latest-news, vacancies` anchors
only, and the dropdown lists Featured News, Latest News, Vacancies.

Hiding the whole Featured News section is pending UNFPA confirmation and is
not done.

### Call to Action link at the bottom of the site
No change. The footer "Key Links" block already links to
https://www.calltoactiongbv.com/ on every page.

### 09. Logo update
Script: `09-logo-update.php` plus the new logo file in the theme.
- New logo `web/themes/custom/gbv/images/gbv-logo.png` (tracked in git, comes
  with `git pull`). Source: UNFPA prototype `GBV-AOR_logo-prototype.png`
  (1462x894, "AoR" removed from the wordmark). The prototype had an opaque
  light-grey background; it was made transparent before adding it to the theme.
- Theme setting `gbv.settings`: `logo.path = themes/custom/gbv/images/gbv-logo.png`,
  `logo.use_default = false`. The previously uploaded `public://GBV-AOR_logo.png`
  is left in place for rollback.
- "Resize the header title": the site name is not rendered in the header
  (branding block shows the logo only), the title is the wordmark inside the
  logo image, which the prototype already enlarges. No CSS change needed.
  Logo width stays 130px (110px on small screens).

Verify: header `<img>` src is `/themes/custom/gbv/images/gbv-logo.png`, it
returns 200, and no grey box appears around the logo on the white header.

### 10. Move Regional Emergency GBV Advisors (REGA) to Get Support
Script: `10-move-rega-to-get-support.php`
- Moves the `views_block:rega_team-block_1` block from the About Us panel
  variant to the Get Support panel variant, placed right after Field Support.
  New Get Support order: Field Support, REGA, Help Desk, Help Desk Footer,
  Community of Practice.
- Re-parents the main-menu link "Regional Emergency GBV Advisors" under
  GET SUPPORT, pointing to `/support#rega-team`, directly after Field Support.
- No template change: the REGA block carries its own container, columns and
  `id="rega-team"` anchor, and its SCSS is not scoped to the About Us page.
- Text revision for "what they do" is pending UNFPA copy.

Verify: `/support` anchors in order `field-support, rega-team, help-desk,
community-of-practice`, GET SUPPORT dropdown lists Field Support, Regional
Emergency GBV Advisors, Help Desk, Community of Practice. `/about-us` no
longer has `rega-team` and its dropdown no longer lists it.

### 11. GBViEMS videos: remove `sandbox` from the embeds
Script: `11-gbviems-videos-remove-iframe-sandbox.php`
- Page `/gbviems` (node 1265, "16 Interagency Minimum Standards..."). All 8
  iframes (7 YouTube, 1 SoundCloud) had an empty `sandbox=""` attribute,
  stored in the content since the revision of 2025-02-05. An empty sandbox
  blocks scripts inside the frame, so YouTube showed "Try watching this video
  on www.youtube.com, or enable JavaScript". The video URLs are all valid and
  public (checked against YouTube oEmbed), so no URL changes are needed.
- The script strips the attribute and saves a new node revision with a log
  message. The previous revision stays available for rollback.
- Likely origin: the CKEditor 4 iframe plugin (`ckeditor_iframe`, still
  enabled) has a "sandbox" checkbox. Editors should leave it unticked, or the
  plugin should be uninstalled once the Full HTML format is on CKEditor 5.

Verify: on `/gbviems` no `<iframe>` has `sandbox`, and the videos play. Also
`drush php:eval` shows the latest revision of node 1265 has 0 "sandbox".

### 12. GBViEMS page: remove dead www.gbviems.org link
Script: `12-gbviems-remove-dead-gbviems-org-link.php`
- Node 1265 linked to http://www.gbviems.org/ (via a YouTube redirect URL)
  at the end of the French "Principes directeurs" paragraph as
  "Suivez: http://www.gbviems.org/". The domain does not respond. The link
  and its "Suivez:" lead-in are removed; new revision saved.

Verify: `/gbviems` contains no "gbviems.org"; the paragraph now ends with
"(norme n°2)."; still 8 iframes.

## Not done (needs input or is not trivial)

- All text revisions (needs copy from UNFPA).
- Global Partners logo updates (needs images).
- GPC visual/intro; Core Members to Global GBV WG section (template work).
- Search result landing pages; broken download buttons (investigation).
