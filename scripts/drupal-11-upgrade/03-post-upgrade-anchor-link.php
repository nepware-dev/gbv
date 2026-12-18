<?php

/**
 * After Drupal 11 is installed: enable anchor_link 3.x (CKEditor 5) and put
 * its Anchor button back on Full HTML Page, which had the CKEditor 4 one.
 * Run: drush php:script scripts/drupal-11-upgrade/03-post-upgrade-anchor-link.php
 */

use Drupal\ckeditor5\Plugin\Editor\CKEditor5;
use Drupal\editor\Entity\Editor;

\Drupal::service('module_installer')->install(['anchor_link']);

$editor = Editor::load('full_html_page');
$settings = $editor->getSettings();
if (!in_array('anchor', $settings['toolbar']['items'], TRUE)) {
  $linkPosition = array_search('link', $settings['toolbar']['items'], TRUE);
  array_splice($settings['toolbar']['items'], $linkPosition + 1, 0, ['anchor']);
  $editor->setSettings($settings);
  $violations = CKEditor5::validatePair($editor, $editor->getFilterFormat(), FALSE);
  if (count($violations)) {
    throw new \RuntimeException((string) $violations);
  }
  $editor->save();
}

echo "03 done\n";
