<?php

/**
 * Home: show only "Core Members & Observers" in the Global Partners view
 * (hides Donors). Pairs with the template change that removed the
 * Core/Donors tab in views-view-unformatted--core-members-donors.html.twig.
 * Run: drush php:script scripts/site-changes-2026-09/03-home-hide-donors.php
 */

use Drupal\views\Views;

$view = Views::getView('core_members_donors');
$view->setDisplay('default');
$existing = array_filter($view->getHandlers('filter'), fn($f) => $f['field'] === 'field_donor_type_value');
if (!$existing) {
  $view->addHandler('default', 'filter', 'node__field_donor_type', 'field_donor_type_value', [
    'operator' => 'or',
    'value' => ['core' => 'core'],
  ]);
  $view->save();
}

echo "03 done\n";
