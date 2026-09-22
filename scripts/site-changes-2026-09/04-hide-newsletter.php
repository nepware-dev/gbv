<?php

/**
 * Hide newsletter subscription: disable the header and footer
 * "Mailing List" block placements (no more newsletter).
 * Run: drush php:script scripts/site-changes-2026-09/04-hide-newsletter.php
 */

foreach (['headermailinglist', 'mailinglist'] as $id) {
  \Drupal::entityTypeManager()->getStorage('block')->load($id)->disable()->save();
}

echo "04 done\n";
