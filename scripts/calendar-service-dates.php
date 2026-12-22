<?php

/**
 * @file
 * The Sunday services through 2027, and the yearly Christmas Eve service.
 *
 * Run with: ddev drush php:script scripts/calendar-service-dates.php
 *
 * Decided by the user on 2026-12-22, after the office rearranged both in D7:
 *
 * - Sundays keep this site's entries (1325 church, 1553 Sunday School), and both
 *   run through the end of 2027. D7's replacement church entry (D7 nid 1644) is
 *   held unpublished, because next to 1325 it would list church twice.
 * - D7's "Candle Light Service" (D7 nid 1645) repeats on the 24th of every
 *   month. Here it repeats every Christmas Eve, 2026 through 2030.
 *
 * Only missing Sundays are added; nothing already there is moved or removed.
 * Idempotent, and it aborts without changing anything unless every node is the
 * import of the D7 nid named here with the title it expects.
 *
 * A `migrate:import mcc_calendar_event --update` of any of these four undoes
 * this. Re-run it after one.
 */

use Drupal\smart_date_recur\Entity\SmartDateRule;

const TZ = 'America/New_York';
// D7 nid => title here.
const EXPECTED = [
  1325 => 'Adult (on Facebook Live) & Youth Church Services',
  1553 => 'Adult & Youth Sunday School',
  1644 => 'Adult & Youth Church Services',
  1645 => 'Candle Light Service',
];
// D7 nid => local start time, extended to every Sunday of 2027.
const SUNDAYS = [1325 => '10:30', 1553 => '09:30'];
const HOLD = 1644;
const CHRISTMAS_EVE = 1645;
const CHRISTMAS_EVE_YEARS = [2026, 2027, 2028, 2029, 2030];

$storage = \Drupal::entityTypeManager()->getStorage('node');
$database = \Drupal::database();

// Check everything before touching anything.
$nodes = [];
foreach (EXPECTED as $d7_nid => $title) {
  $nid = $database->select('migrate_map_mcc_calendar_event', 'm')
    ->fields('m', ['destid1'])->condition('sourceid1', $d7_nid)->execute()->fetchField();
  $node = $nid ? $storage->load($nid) : NULL;
  if (!$node || $node->bundle() !== 'calendar_event' || trim($node->label()) !== $title) {
    printf("Aborting: D7 nid %d is not here as \"%s\" (found: %s).\n", $d7_nid, $title, $node ? $node->label() : 'nothing');
    exit(1);
  }
  $nodes[$d7_nid] = $node;
}

$save = function ($node, string $why): void {
  $node->setNewRevision(TRUE);
  $node->setRevisionCreationTime(\Drupal::time()->getRequestTime());
  $node->setRevisionLogMessage($why . ' (scripts/calendar-service-dates.php).');
  $node->save();
};
$start = fn(string $local): int => (new \DateTimeImmutable($local, new \DateTimeZone(TZ)))->getTimestamp();

foreach (SUNDAYS as $d7_nid => $time) {
  $node = $nodes[$d7_nid];
  $have = array_flip(array_map('intval', array_column($node->get('field_event_date')->getValue(), 'value')));
  $added = 0;
  for ($day = new \DateTimeImmutable('2027-01-03'); $day->format('Y') === '2027'; $day = $day->modify('+7 days')) {
    $value = $start($day->format('Y-m-d') . ' ' . $time);
    if (!isset($have[$value])) {
      $node->get('field_event_date')->appendItem([
        'value' => $value,
        'end_value' => $value,
        'duration' => 0,
        'timezone' => TZ,
      ]);
      $added++;
    }
  }
  if ($added) {
    $save($node, 'Extended to every Sunday of 2027');
  }
  printf("  %d \"%s\": %d Sundays added.\n", $node->id(), $node->label(), $added);
}

$held = $nodes[HOLD];
if ($held->isPublished()) {
  $held->setUnpublished();
  $save($held, 'Held unpublished: node 1325 already lists the 10:30 service');
  printf("  %d \"%s\" unpublished.\n", $held->id(), $held->label());
}
else {
  printf("  %d already unpublished.\n", $held->id());
}

$candle = $nodes[CHRISTMAS_EVE];
$wanted = array_map(fn(int $year): int => $start("$year-12-24 19:00"), CHRISTMAS_EVE_YEARS);
$items = $candle->get('field_event_date')->getValue();
if (array_map('intval', array_column($items, 'value')) !== $wanted) {
  $rid = (int) $items[0]['rrule'];
  $rule = $rid ? SmartDateRule::load($rid) : NULL;
  if (!$rule) {
    print "Aborting: the Candle Light Service has no recurrence rule to correct.\n";
    exit(1);
  }
  $count = count($wanted);
  $instances = [];
  $values = [];
  foreach ($wanted as $i => $value) {
    $instances[$i + 1] = ['value' => $value, 'end_value' => $value];
    $values[] = [
      'value' => $value,
      'end_value' => $value,
      'duration' => 0,
      'rrule' => $rid,
      'rrule_index' => $i + 1,
      'timezone' => TZ,
    ];
  }
  // The rule D7 wrote had no BYMONTH, which is what made it monthly.
  $rule->set('rule', "RRULE:FREQ=YEARLY;INTERVAL=1;BYMONTH=12;BYMONTHDAY=24;COUNT=$count;WKST=SU");
  $rule->set('limit', "COUNT=$count");
  $rule->set('instances', ['data' => $instances]);
  $rule->save();
  $candle->set('field_event_date', $values);
  $save($candle, 'Repeats every Christmas Eve through 2030, not monthly');
  printf("  %d \"%s\": now %d Christmas Eves.\n", $candle->id(), $candle->label(), $count);
}
else {
  printf("  %d already on Christmas Eve only.\n", $candle->id());
}
