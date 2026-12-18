<?php

/**
 * Uninstall modules that have no Drupal 11 release and are no longer needed
 * once the text formats are on CKEditor 5, and drop schema entries left
 * behind by modules removed from the codebase long ago. Must run on Drupal 10,
 * after 01, before composer installs Drupal 11.
 * Run: drush php:script scripts/drupal-11-upgrade/02-uninstall-d10-only-modules.php
 */

$modules = [
  // CKEditor 4 and its plugins (anchor_link 2.x depends on it; 3.x is
  // enabled again by 03).
  'ckeditor_font', 'ckeditor_iframe', 'ckeditor_smiley', 'ckeditor_videodetector',
  'ckeditor_youtube', 'colorbutton', 'panelbutton', 'fakeobjects', 'anchor_link', 'ckeditor',
  // Removed from Drupal 11 core, unused here.
  'tour',
  // No Drupal 11 release, unused (no color config, no theme color/ dir).
  'color',
  // Only needed by Better Exposed Filters 6; BEF 7 does not use them.
  'jquery_ui_datepicker', 'jquery_ui_slider', 'jquery_ui_touch_punch',
];
$installed = array_keys(\Drupal::moduleHandler()->getModuleList());
$toUninstall = array_values(array_intersect($modules, $installed));
if ($toUninstall) {
  \Drupal::service('module_installer')->uninstall($toUninstall);
}
echo 'uninstalled: ' . (implode(', ', $toUninstall) ?: 'none') . "\n";

$schema = \Drupal::keyValue('system.schema');
foreach (['ckeditor_balloonpanel', 'ckeditor_inserthtml', 'ckeditor_uploadimage', 'form_placeholder'] as $orphan) {
  if ($schema->has($orphan) && !in_array($orphan, $installed, TRUE)) {
    $schema->delete($orphan);
    echo "removed orphan schema entry: $orphan\n";
  }
}
