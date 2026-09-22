<?php

/**
 * Logo update: use the new logo shipped with the theme
 * (web/themes/custom/gbv/images/gbv-logo.png, comes with git pull)
 * instead of the uploaded public://GBV-AOR_logo.png.
 * Run: drush php:script scripts/site-changes-2026-09/09-logo-update.php
 */

\Drupal::configFactory()
  ->getEditable('gbv.settings')
  ->set('logo.use_default', FALSE)
  ->set('logo.path', 'themes/custom/gbv/images/gbv-logo.png')
  ->save();

echo "09 done\n";
