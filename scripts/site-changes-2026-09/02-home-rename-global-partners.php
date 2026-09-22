<?php

/**
 * Home: rename "Our Core Members, Observers and Donors" to "Global Partners"
 * (view title and its main-menu anchor link).
 * Run: drush php:script scripts/site-changes-2026-09/02-home-rename-global-partners.php
 */

\Drupal::configFactory()
  ->getEditable('views.view.core_members_donors')
  ->set('display.default.display_options.title', 'GLOBAL PARTNERS')
  ->save();

$link = \Drupal::service('entity.repository')
  ->loadEntityByUuid('menu_link_content', '098b98cc-82e4-4245-8fe3-8d1e95b63c81');
$link->set('title', 'Global Partners')->save();

echo "02 done\n";
