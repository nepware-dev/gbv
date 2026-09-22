<?php

/**
 * New Reports & Events page: remove the Events calendar and the New Reports
 * sections (blocks and their main-menu anchor links).
 * Run: drush php:script scripts/site-changes-2026-09/08-reports-events-remove-events-and-new-reports.php
 */

\Drupal::configFactory()
  ->getEditable('page_manager.page_variant.report_event-panels_variant-0')
  ->clear('variant_settings.blocks.695b45c2-c4df-419e-97c5-6bea54279f90') // Events (event_calendar_block)
  ->clear('variant_settings.blocks.55f43704-fcc8-4348-8617-386839127ffa') // views_block:new_reports-block_1
  ->save();

$repository = \Drupal::service('entity.repository');
foreach (['885cc9e4-ab75-4e06-817b-d8f084dc43db', '6c14afbe-9f24-4b45-a13a-b0c491514484'] as $uuid) { // Events, New Reports
  $repository->loadEntityByUuid('menu_link_content', $uuid)->set('enabled', FALSE)->save();
}

echo "08 done\n";
