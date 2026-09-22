<?php

/**
 * What We Do: hide "Global Initiatives" (Call to Action, CASI)
 * (remove view block from the page and disable its main-menu anchor link).
 * Run: drush php:script scripts/site-changes-2026-09/07-what-we-do-hide-global-initiatives.php
 */

\Drupal::configFactory()
  ->getEditable('page_manager.page_variant.what_we_do-panels_variant-0')
  ->clear('variant_settings.blocks.74d1fec9-d59a-47f0-8094-afe9b217c0a0')
  ->save();

\Drupal::service('entity.repository')
  ->loadEntityByUuid('menu_link_content', 'e1214281-9d55-4c81-a8b5-29ec7e5814c7')
  ->set('enabled', FALSE)->save();

echo "07 done\n";
