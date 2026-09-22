<?php

/**
 * GBViEMS page (/gbviems, node 1265): YouTube embeds showed "Try watching this
 * video on www.youtube.com, or enable JavaScript" because every iframe carried
 * an empty sandbox attribute, which blocks the player's scripts. The video
 * URLs themselves are valid. Strips the sandbox attribute and saves a new
 * revision (previous revision kept for rollback).
 * Run: drush php:script scripts/site-changes-2026-09/11-gbviems-videos-remove-iframe-sandbox.php
 */

$node = \Drupal::entityTypeManager()->getStorage('node')->load(1265);
$value = $node->get('field_custom_page')->value;
$fixed = preg_replace('/(<iframe\b[^>]*?)\s+sandbox(="[^"]*")?(?=[\s>])/i', '$1', $value, -1, $count);

if ($count) {
  $node->set('field_custom_page', ['value' => $fixed, 'format' => $node->get('field_custom_page')->format]);
  $node->setNewRevision(TRUE);
  $node->setRevisionLogMessage('Remove sandbox attribute from video iframes so YouTube embeds play.');
  $node->setRevisionCreationTime(\Drupal::time()->getRequestTime());
  $node->save();
}

echo "11 done ($count iframes fixed)\n";
