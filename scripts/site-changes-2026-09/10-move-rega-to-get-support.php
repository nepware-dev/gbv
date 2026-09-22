<?php

/**
 * Move "Regional Emergency GBV Advisors" (REGA) from About Us to Get Support,
 * as the first subsection right after Field Support. Moves the block between
 * the two panel variants and re-parents its main-menu link.
 * Run: drush php:script scripts/site-changes-2026-09/10-move-rega-to-get-support.php
 */

$regaUuid = '89dbb688-0107-401a-b409-3673aee616a5';
$factory = \Drupal::configFactory();

$about = $factory->getEditable('page_manager.page_variant.about_us-panels_variant-0');
$support = $factory->getEditable('page_manager.page_variant.get_support-panels_variant-0');

$block = $about->get("variant_settings.blocks.$regaUuid") ?? $support->get("variant_settings.blocks.$regaUuid");
$about->clear("variant_settings.blocks.$regaUuid")->save();

$supportWeights = [
  '6b5cb63a-43f8-49ef-b40e-4daaa5f8160a' => 1, // Field Support
  $regaUuid => 2,                               // Regional Emergency GBV Advisors
  '4a73cce1-7cd6-437b-859c-ba026e092da9' => 3, // views_block:help_desk-block_1
  'e993bb15-fe82-4903-a808-78986eaae735' => 4, // Help Desk Footer
  'd767d0a6-ff48-42c6-ae41-36b1f835a112' => 5, // Community of Practice
  '37f1ee2f-8c29-45a7-9b73-dbfbcc72bcd4' => 6, // Timeline block
];
$support->set("variant_settings.blocks.$regaUuid", $block);
foreach ($supportWeights as $uuid => $weight) {
  $support->set("variant_settings.blocks.$uuid.weight", $weight);
}
$support->save();

$repository = \Drupal::service('entity.repository');
$repository->loadEntityByUuid('menu_link_content', '4ed78bef-8686-4ab1-b7f0-a62ed04b394a') // Field Support
  ->set('weight', -49)->save();
$repository->loadEntityByUuid('menu_link_content', 'fc5c539c-32a7-4577-8ddb-9f9a33ae8e0c') // REGA
  ->set('parent', 'menu_link_content:015f69f6-5c6e-4220-9e05-b32d3ba592c5') // GET SUPPORT
  ->set('link', ['uri' => 'internal:/support#rega-team'])
  ->set('weight', -48)
  ->save();

echo "10 done\n";
