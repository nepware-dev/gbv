<?php

/**
 * GBViEMS page (node 1265): remove the dead link to www.gbviems.org (the
 * domain no longer responds). It ended a French paragraph as
 * "Suivez: <a href="https://www.youtube.com/redirect?...gbviems.org">http://www.gbviems.org/</a>",
 * so the "Suivez:" lead-in is removed with it. Saves a new revision.
 * Run: drush php:script scripts/site-changes-2026-09/12-gbviems-remove-dead-gbviems-org-link.php
 */

$node = \Drupal::entityTypeManager()->getStorage('node')->load(1265);
$value = $node->get('field_custom_page')->value;
$fixed = preg_replace('~\s*(Suivez\s*:)?(&nbsp;|\s)*<a\b[^>]*gbviems\.org[^>]*>[^<]*</a>[\x{200B}\s]*~u', '', $value, -1, $count);

if ($count) {
  $node->set('field_custom_page', ['value' => $fixed, 'format' => $node->get('field_custom_page')->format]);
  $node->setNewRevision(TRUE);
  $node->setRevisionLogMessage('Remove dead link to www.gbviems.org.');
  $node->setRevisionCreationTime(\Drupal::time()->getRequestTime());
  $node->save();
}

echo "12 done ($count links removed)\n";
