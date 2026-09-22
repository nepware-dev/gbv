<?php

/**
 * Get Support: hide "Child and Adolescent Survivor Initiative"
 * (remove block from the page and disable its main-menu anchor link).
 * Run: drush php:script scripts/site-changes-2026-09/06-support-hide-casi.php
 */

\Drupal::configFactory()
  ->getEditable('page_manager.page_variant.get_support-panels_variant-0')
  ->clear('variant_settings.blocks.9e50cbb3-a194-4923-8550-13c91c5887ae')
  ->save();

\Drupal::service('entity.repository')
  ->loadEntityByUuid('menu_link_content', '1a4f430f-1621-439f-b266-46f295a03dec')
  ->set('enabled', FALSE)->save();

echo "06 done\n";
