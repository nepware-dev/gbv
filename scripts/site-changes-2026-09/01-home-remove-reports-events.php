<?php

/**
 * Home: remove the "Events & Report" block and its main-menu anchor link.
 * Run: drush php:script scripts/site-changes-2026-09/01-home-remove-reports-events.php
 */

\Drupal::configFactory()
  ->getEditable('page_manager.page_variant.home-panels_variant-0')
  ->clear('variant_settings.blocks.fc120da4-84a7-4208-ba74-ea45131a3195')
  ->save();

$link = \Drupal::service('entity.repository')
  ->loadEntityByUuid('menu_link_content', '8791e664-7a76-4d99-b878-813e82364fd5');
$link->set('enabled', FALSE)->save();

echo "01 done\n";
