<?php

/**
 * @file
 * Post update functions for the MCC core module.
 */

/**
 * Remove the Canvas components whose menu or block no longer exists.
 *
 * The footer rebuild deleted four stock menus, and core 11.5 removed the
 * navigation shortcuts block. Their Canvas components stayed behind, four of
 * them still placed in the unused stock themes' footers, and the status report
 * warned about invalid Canvas data. Canvas refuses to delete an in-use
 * component through config import, so this has to run before the import.
 */
function mcc_core_post_update_remove_dead_canvas_components(): string {
  $dead = [
    'block.navigation_shortcuts',
    'block.system_menu_block.footer',
    'block.system_menu_block.footer-programs',
    'block.system_menu_block.footer-resources',
    'block.system_menu_block.footer-support',
  ];
  $entity_type_manager = \Drupal::entityTypeManager();

  $regions = $entity_type_manager->getStorage('page_region')
    ->loadMultiple(['caresphere_theme.footer', 'mercury.footer']);
  foreach ($regions as $region) {
    $tree = $region->getComponentTree()->getValue();
    $keep = array_filter($tree, fn(array $item): bool => !in_array($item['component_id'], $dead, TRUE));
    if (count($keep) < count($tree)) {
      $region->setComponentTree(array_values($keep))->save();
    }
  }

  // Out of their folders first, so that deleting a component leaves its folder.
  foreach ($entity_type_manager->getStorage('folder')->loadMultiple() as $folder) {
    $items = $folder->get('items') ?? [];
    if (array_intersect($items, $dead)) {
      $folder->set('items', array_values(array_diff($items, $dead)))->save();
    }
  }

  $storage = $entity_type_manager->getStorage('component');
  $components = $storage->loadMultiple($dead);
  $storage->delete($components);
  return sprintf('Removed %d Canvas components.', count($components));
}
