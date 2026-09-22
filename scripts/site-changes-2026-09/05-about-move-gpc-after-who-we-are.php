<?php

/**
 * About Us: move "Global Protection Cluster Architecture" to appear right
 * after "Who We Are" (block order on the page and in the main menu).
 * Resulting order: Who We Are, GPC, Coordination Team, REGA, About TOR,
 * Core Members & Associate Members.
 * Run: drush php:script scripts/site-changes-2026-09/05-about-move-gpc-after-who-we-are.php
 */

$blockWeights = [
  '8206ea65-5595-457a-91ee-bb5bfdd38ef9' => 1, // Timeline block
  '38a45a3a-ec9d-49cf-89c3-7ac8a6161ec4' => 2, // Who We Are
  '135e10be-5bb3-44e3-b867-c173d05af7d2' => 3, // Global Protection Cluster Architecture
  '5ed10c5d-6aac-4bbb-8c70-93874f498c3e' => 4, // GBV AoR Coordination Team
  '89dbb688-0107-401a-b409-3673aee616a5' => 5, // Regional Emergency GBV Advisors
  'a36fc0b9-5215-4bfc-8d45-d2657fc698d5' => 6, // About TOR
  '43c6e8fd-c395-472e-9ee6-93851c844418' => 7, // Core Members & Associate Members
];
$config = \Drupal::configFactory()->getEditable('page_manager.page_variant.about_us-panels_variant-0');
foreach ($blockWeights as $uuid => $weight) {
  $config->set("variant_settings.blocks.$uuid.weight", $weight);
}
$config->save();

$menuWeights = [
  'a1c800c0-ac35-4dbd-a8ba-68bf170a6261' => -49, // Who We Are
  '2dcdd06b-9714-4e44-8c36-46826d00db16' => -48, // Global Protection Cluster Architecture
  'c3ded4a0-609a-48af-a109-020a13965b11' => -47, // GBV AoR Coordination Team
  'fc5c539c-32a7-4577-8ddb-9f9a33ae8e0c' => -46, // Regional Emergency GBV Advisors
  '0f05f590-9403-48d1-ba95-13992b5e3d5a' => -45, // Core Members & Associate members
];
$repository = \Drupal::service('entity.repository');
foreach ($menuWeights as $uuid => $weight) {
  $repository->loadEntityByUuid('menu_link_content', $uuid)->set('weight', $weight)->save();
}

echo "05 done\n";
