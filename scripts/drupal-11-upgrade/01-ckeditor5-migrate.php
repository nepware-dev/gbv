<?php

/**
 * Switch every CKEditor 4 text format to CKEditor 5, using the same smart
 * default settings the admin UI computes when the editor is switched there.
 * Must run on Drupal 10, before the CKEditor 4 modules are uninstalled.
 * Run: drush php:script scripts/drupal-11-upgrade/01-ckeditor5-migrate.php
 */

use Drupal\ckeditor5\Plugin\Editor\CKEditor5;
use Drupal\editor\Entity\Editor;
use Drupal\filter\Entity\FilterFormat;

$smartDefaults = \Drupal::service('ckeditor5.smart_default_settings');

foreach (Editor::loadMultiple() as $editor) {
  if ($editor->getEditor() !== 'ckeditor') {
    continue;
  }
  $format = FilterFormat::load($editor->id());
  $allowedBefore = $format->filters('filter_html')->settings['allowed_html'] ?? NULL;
  $oldButtons = array_merge(...array_map(
    fn($group) => $group['items'],
    array_merge(...$editor->getSettings()['toolbar']['rows'])
  ));

  [$editor, $messages] = $smartDefaults->computeSmartDefaultSettings($editor, $format);
  $format = $editor->getFilterFormat();

  // CKEditor 4's plain Link and Justify* buttons have no upgrade path, but
  // CKEditor 5 has direct equivalents.
  $settings = $editor->getSettings();
  $items = &$settings['toolbar']['items'];
  if (array_intersect(['Link', 'DrupalLink'], $oldButtons) && !in_array('link', $items, TRUE)) {
    array_unshift($items, 'link', '|');
  }
  if (preg_grep('/^Justify/', $oldButtons) && !in_array('alignment', $items, TRUE)) {
    $items[] = 'alignment';
  }
  unset($items);
  $editor->setSettings($settings);

  $violations = CKEditor5::validatePair($editor, $format, FALSE);
  if (count($violations)) {
    foreach ($violations as $violation) {
      echo "  INVALID {$editor->id()}: {$violation->getPropertyPath()} {$violation->getMessage()}\n";
    }
    throw new \RuntimeException("CKEditor 5 settings for {$editor->id()} do not validate; nothing saved for it.");
  }

  $format->save();
  $editor->save();

  echo "{$editor->id()}: switched to CKEditor 5\n";
  foreach ($messages as $type => $list) {
    foreach ($list as $message) {
      echo "  [$type] " . strip_tags((string) $message) . "\n";
    }
  }
  $allowedAfter = $format->filters('filter_html')->settings['allowed_html'] ?? NULL;
  if ($allowedBefore !== $allowedAfter) {
    echo "  allowed_html before: $allowedBefore\n  allowed_html after:  $allowedAfter\n";
  }
}
