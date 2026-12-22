<?php

/**
 * @file
 * The announcements that came over from D7 with a flyer — five on 2026-10-01,
 * two more on 2026-10-24, one on 2026-11-28, one on 2026-12-22: each one's
 * picture cropped out of the flyer, and the flyer's text typed into the body.
 *
 * Run with:
 *   ddev drush php:script scripts/announcements-content.php
 * and on the Pantheon sandbox, once it is reachable:
 *   ddev exec terminus remote:drush mcc2026.dev -- php:script scripts/announcements-content.php
 *
 * Why this exists
 * ---------------
 * D7's "Homepage Teaser" image field held 1275x1650 flyers that are really a
 * page of Word text with a picture in one corner — a book cover, a road sign,
 * a photo of the Shalom House sign — and lots of white space. On the front
 * page card the picture was a thumbnail and the text was unreadable. The
 * church asked, once, for each announcement to be rebuilt the obvious way:
 * the picture as the announcement's image and the flyer's words as its body.
 *
 * This is a one-time content fix, not a migration rule. It is a script rather
 * than a hand edit for the same reason every other content change here is:
 * content lives in the database and does not deploy with code, and a
 * mcc_announcement --update would hand the flyers and the empty bodies
 * straight back. Re-running this after that restores them.
 *
 * The crops ship in the theme (images/announcements/) so they travel with the
 * code; this copies them into the files directory and mints one media entity
 * each, keyed by name, so a re-run reuses them. The original flyer media are
 * left in the media library untouched. Nodes are found through the migrate
 * map by their D7 id, with the title as a guard — the same guard
 * BioDuplicateMerger uses — so a record someone has since repurposed is left
 * alone rather than overwritten.
 *
 * Wording is the flyers' own. Capitalisation is sentence case where a flyer
 * shouted, "@" is "at", and the longer texts are split into paragraphs.
 */

use Drupal\Core\File\FileSystemInterface;
use Drupal\file\Entity\File;
use Drupal\media\Entity\Media;
use Drupal\node\Entity\Node;

// Keyed by D7 nid.
$announcements = [
  1624 => [
    'slug' => 'adult-sunday-school',
    'title' => 'Adult Sunday School Class',
    'media_name' => 'Announcement — Adult Sunday School Class',
    'alt' => 'Join us for Bible Study: All the Books of the Bible. One story, one message, one God.',
    'body' => '<p><strong>New Adult Sunday School class: All the Books of the Bible</strong> begins September 13. Who wrote each book? Why? What is the basic content? We\'ll answer these and other questions as we explore the key themes and people, and important ideas.</p>'
      . '<p>Bring your Bible and a notebook with at least 66 pages for taking notes. As people of the Bible it is important that we have a firm understanding of what it is and what is in it.</p>',
  ],
  1621 => [
    'slug' => 'womens-bible-study',
    'title' => "Women's Bible Study",
    'media_name' => "Announcement — Women's Bible Study",
    'alt' => 'Song of Songs: The Love We Long For, a Bible study guide by Lisa Harper.',
    'body' => '<p>Discover the divine love story written for us. What if the greatest love story ever told was about the beautifully intimate bond we can enjoy with God? In this Bible study of the Song of Songs, Bible teacher Lisa Harper unveils an eye-opening truth: this ancient, often-misunderstood book that sometimes reads like a racy romance novel is actually a passionate declaration of our Creator Redeemer\'s relentless love for His people. With her signature blend of humor, deep biblical insight, and raw vulnerability, Lisa peels back the layers of history and allegory to reveal Jesus as the Divine Bridegroom who didn\'t just come to deliver us — He delights in us! You are the object of God\'s affection!</p>'
      . '<p>Join us Wednesdays at 6:45 PM for prayers, joys and concerns. The lesson begins at 7. Come in through the brown office door; we meet in the back office.</p>',
  ],
  1611 => [
    'slug' => 'young-adult-bible-study',
    'title' => 'Young Adult Bible Study',
    'media_name' => 'Announcement — Young Adult Bible Study',
    'alt' => 'Young Adult Bible Study: an open Bible beneath a cross.',
    'body' => '<p>Young Adult Bible Study meets on Wednesdays at 7 PM at the home of Josh &amp; Elizabeth Miller. This is an open group, so anyone is welcome! See Rod Nielson if you have questions.</p>',
  ],
  1208 => [
    'slug' => 'shalom-meals',
    'title' => 'Shalom Meals',
    'media_name' => 'Announcement — Shalom Meals',
    'alt' => 'The carved wooden Shalom House sign, established 2005.',
    'body' => '<p>MCC serves a meal at Shalom House on the Tuesdays we are scheduled, from 3:30 to 7 PM. If you would like to be involved, contact Jon and Paula Culbertson for details and to sign up.</p>',
  ],
  1156 => [
    'slug' => 'highway-52-youth-group',
    'title' => 'Highway 52 Youth Group',
    'media_name' => 'Announcement — Highway 52 Youth Group',
    'alt' => 'A US Highway 52 route shield.',
    'body' => '<p>Highway 52 Youth Group meets on the second Sunday of each month, immediately following church. Lunch will be provided. Contact Maria Weidman if you have any questions.</p>',
  ],
  // The two below arrived with the 2026-10-24 sync, flyers of the same shape.
  1634 => [
    'slug' => 'ministry-fair',
    'title' => 'Ministry Fair',
    'media_name' => 'Announcement — Ministry Fair',
    'alt' => 'Planted to Serve: "That person is like a tree planted by streams of water, which yields its fruit in season and whose leaf does not wither — whatever they do prospers." Psalm 1:3. Sign-up for the Ministry Fair will be Oct 12 thru Oct 26th.',
    'body' => '<p><strong>Come Discover Your Place to Serve!</strong> God has given each of us unique gifts and talents to build His church and serve others. Join us at our Ministry Fair to learn about the many opportunities to get involved and make a difference.</p>'
      . '<p>Whether you enjoy welcoming guests, working with children, serving behind the scenes, helping those in need, or sharing your creative talents, there is a place for you! Visit the ministry booths, meet ministry leaders, and sign up to serve. We look forward to helping you find where God is calling you to minister.</p>'
      . '<p><em>"Now you are the body of Christ, and each one of you is a part of it."</em> — 1 Corinthians 12:27</p>'
      . '<p>Ministry Fair will begin on Sunday, October 18. Please visit the displays in the Sanctuary through November 1 and sign up to be a part of God\'s Church. We will have information at the ministry sites describing the duties of each ministry.</p>'
      . '<p><strong>October 18 – November 1</strong></p>',
  ],
  1635 => [
    'slug' => 'light-the-night',
    'title' => 'Light the Night',
    'media_name' => 'Announcement — Light the Night',
    'alt' => 'Light the Night: food, fun, fellowship, all for His glory. October 24th, 5:30–8:00, at Mechanicsburg Christian Church, 650 W. Horton Rd, Kirklin, IN. Trunk or treating, games, costume contests, pumpkin decorating, music and prizes.',
    'body' => '<p>Light the Night on Saturday, October 24. Trunk or Treat is from 5:30 to 6 PM in front of the Gathering Place. Join us in the Gathering Place shelter house for all of the fun activities.</p>'
      . '<p>Everyone is welcome to the community-wide event!</p>',
  ],
  // 2026-11-28 sync: the office's replacement for 1621, the same flyer shape.
  1640 => [
    'slug' => 'womens-bible-study-christmas',
    'title' => "Women's Bible Study",
    'media_name' => "Announcement — Women's Bible Study: The Case for Christmas",
    'alt' => 'The Case for Christmas: Evidence for the Identity of Jesus, a four-session Bible study guide by Lee Strobel.',
    'body' => '<p>In <em>The Case for Christmas Bible Study</em>, participants will dig into the true Christmas story to sort out the fact from the fiction and the hype from the holiness. This Bible study will help reflect on the gospel story of the birth of Jesus in a focused and group-oriented way that will change the way that the season is viewed.</p>'
      . '<p><strong>Women\'s Bible Study meets Wednesdays at 6:45 for prayer and concerns. The lesson starts at 7 PM.</strong> Led by Kerry Dull.</p>',
  ],
  // 2026-12-22 sync.
  1643 => [
    'slug' => 'christmas-eve-candlelight',
    'title' => 'Christmas Eve Candlelight Service',
    'media_name' => 'Announcement — Christmas Eve Candlelight Service',
    'alt' => 'Communion and Candlelight, Christmas Eve: a Christmas tree, a communion cup and a candle.',
    'body' => '<p>Join us for our Christmas Eve candlelight &amp; communion service on Thursday, December 24 at 7 PM to celebrate the birth of Jesus Christ.</p>',
  ],
];

$database = \Drupal::database();
$file_system = \Drupal::service('file_system');
$theme_path = \Drupal::service('extension.list.theme')->getPath('mcc_theme');
$media_storage = \Drupal::entityTypeManager()->getStorage('media');

if (!$database->schema()->tableExists('migrate_map_mcc_announcement')) {
  print "no migrate_map_mcc_announcement table — run migrate:import mcc_announcement first\n";
  return;
}

foreach ($announcements as $source_nid => $a) {
  $nid = $database->select('migrate_map_mcc_announcement', 'm')
    ->fields('m', ['destid1'])
    ->condition('sourceid1', $source_nid)
    ->execute()
    ->fetchField();
  $node = $nid ? Node::load($nid) : NULL;
  if (!$node) {
    printf("  ! D7 node %d (%s) has not been imported — skipping\n", $source_nid, $a['title']);
    continue;
  }
  if ($node->bundle() !== 'announcement' || $node->label() !== $a['title']) {
    printf("  ! node %d is not the announcement '%s' (it is '%s' %s) — skipping\n", $node->id(), $a['title'], $node->label(), $node->bundle());
    continue;
  }

  // The picture: look the media up by name so a re-run reuses it.
  $existing = $media_storage->loadByProperties(['bundle' => 'image', 'name' => $a['media_name']]);
  $source = sprintf('%s/images/announcements/%s.jpg', $theme_path, $a['slug']);
  if (!file_exists($source)) {
    printf("  ! missing %s — skipping %s\n", $source, $a['title']);
    continue;
  }
  $directory = 'public://announcements';
  if ($existing) {
    $media = reset($existing);
    // A database dump carries the media entity to another environment but
    // not the file on disk. Put the picture back from the theme if it is
    // missing, so the dump plus this script is a complete hand-off.
    $file = $media->get('field_media_image')->entity;
    if ($file && !file_exists($file->getFileUri())) {
      $file_system->prepareDirectory($directory, FileSystemInterface::CREATE_DIRECTORY);
      $file_system->copy($source, $file->getFileUri(), FileSystemInterface::EXISTS_REPLACE);
      printf("  restored %s from the theme\n", $file->getFileUri());
    }
  }
  else {
    $file_system->prepareDirectory($directory, FileSystemInterface::CREATE_DIRECTORY);
    $uri = $file_system->copy($source, sprintf('%s/%s.jpg', $directory, $a['slug']), FileSystemInterface::EXISTS_REPLACE);

    $file = File::create(['uri' => $uri]);
    $file->setPermanent();
    $file->save();

    $media = Media::create([
      'bundle' => 'image',
      'name' => $a['media_name'],
      'field_media_image' => [
        'target_id' => $file->id(),
        'alt' => $a['alt'],
      ],
      'status' => 1,
    ]);
    $media->save();
    printf("  created media '%s' (id %d)\n", $a['media_name'], $media->id());
  }

  $changed = [];
  if ((int) $node->get('field_featured_image')->target_id !== (int) $media->id()) {
    $node->set('field_featured_image', ['target_id' => $media->id()]);
    $changed[] = 'picture';
  }
  $body = $node->get('body');
  if ($body->value !== $a['body'] || $body->format !== 'content_format') {
    $node->set('body', ['value' => $a['body'], 'format' => 'content_format']);
    $changed[] = 'body';
  }

  if ($changed) {
    $node->setNewRevision(TRUE);
    $node->setRevisionLogMessage('Picture cropped out of the D7 flyer and its text moved into the body (scripts/announcements-content.php).');
    $node->save();
    printf("  %s (node %d): updated %s\n", $node->label(), $node->id(), implode(' and ', $changed));
  }
  else {
    printf("  %s (node %d): unchanged\n", $node->label(), $node->id());
  }
}
