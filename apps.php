<?php
declare(strict_types=1);

$pageTitle = 'Apps | LUMOS';
$activeNav = 'apps';
$breadcrumb = [['label' => 'Apps']];
$subTabs = [];
require __DIR__ . '/includes/header.php';

$apps = [
    ['marketplace', 'Marketplace', 'System', 'Discover, verify, install, and remove apps or themes built for LUMOS.', true],
    ['browser', 'Browser', 'Internet', 'Fast mobile web browser with tabs, bookmarks, reading view, and easy file downloads.', false],
    ['camera', 'Camera', 'Photography', 'Clean camera app with manual focus, brightness, white balance, level guide, and flash.', false],
    ['maps', 'Maps', 'Navigation', 'Interactive street maps with live GPS tracking, compass direction, and saved places.', false],
    ['weather', 'Weather', 'Weather', 'Hourly and weekly forecasts with Celsius, Fahrenheit, and Kelvin temperature options.', false],
    ['messenger', 'Messenger', 'Communication', 'Clean conversation threads for quick everyday messages with unread badges and drafts.', false],
    ['mail', 'Mail', 'Communication', 'Focused inbox and composer with multi-account support and tidy folders.', false],
    ['people', 'People', 'Communication', 'Clear contacts book with fast A-Z navigation, favorites, and quick message buttons.', false],
    ['photos', 'Photos', 'Photography', 'Browse photos, screenshots, and built-in wallpapers with one-tap background switching.', false],
    ['music', 'Music', 'Media', 'Play your local music library with playlists, shuffle, and background playback.', false],
    ['video', 'Video', 'Media', 'Smooth full-screen video playback with simple touch scrub and volume controls.', false],
    ['radio', 'FM Radio', 'Media', 'Listen to local offline FM radio stations with presets when headphones are plugged in.', false],
    ['recorder', 'Recorder', 'Media', 'Clear voice memos and recordings with a live sound level meter and instant playback.', false],
    ['calendar', 'Calendar', 'Productivity', 'Monthly and daily schedule view with reminders and live home screen previews.', false],
    ['notes', 'Notes', 'Productivity', 'Open and jot things down in seconds with instant search and automatic saving.', false],
    ['tasks', 'Tasks', 'Productivity', 'Simple to-do checklists with priorities and categories to keep track of daily work.', false],
    ['files', 'Files', 'Utilities', 'Browse folders, view photos or text files, and tap downloaded packages to install them.', false],
    ['clock', 'Clock', 'Utilities', 'Set alarms, check world time zones, run countdown timers, and track laps.', false],
    ['calculator', 'Calculator', 'Utilities', 'Everyday math, scientific functions, unit conversions, and recent calculation history.', false],
    ['compass', 'Compass', 'Utilities', 'Live directional compass dial with a built-in surface spirit level.', false],
    ['battery', 'Battery', 'System', 'Track battery health, live power usage, temperature, and Battery Saver controls.', false],
    ['terminal', 'Terminal', 'Developer', 'Built-in Linux command terminal with quick touch keys for developers.', false],
];
?>
<h1 class="page-title">Built-In Apps</h1>

<div class="filter-bar">
  <input id="app-search" type="search" placeholder="Search" aria-label="Search apps">
  <select id="app-category" aria-label="Filter by category">
    <option value="all">All categories (22)</option>
    <option value="Communication">Communication</option>
    <option value="Internet">Internet</option>
    <option value="Navigation">Navigation</option>
    <option value="Photography">Photography</option>
    <option value="Media">Media</option>
    <option value="Productivity">Productivity</option>
    <option value="Utilities">Utilities</option>
    <option value="Weather">Weather</option>
    <option value="System">System</option>
    <option value="Developer">Developer</option>
  </select>
</div>

<section class="app-showcase-grid">
  <?php foreach ($apps as [$slug, $name, $cat, $desc, $isCore]): ?>
    <article class="app-showcase-card" data-app-card data-cat="<?= $e($cat) ?>" data-search="<?= $e(strtolower($name . ' ' . $cat . ' ' . $desc)) ?>">
      <div class="app-shot">
        <img src="assets/media/apps/<?= $e($slug) ?>.png" alt="<?= $e($name) ?> on LUMOS" loading="lazy">
      </div>
      <div class="app-body">
        <div class="app-header-row">
          <h3><?= $e($name) ?></h3>
          <span class="app-cat"><?= $e($cat) ?></span>
        </div>
        <p><?= $e($desc) ?></p>
        <?php if ($isCore): ?>
          <a class="action-link" href="<?= $e($marketplaceUrl) ?>"><?= $circleArrow ?><span>Open Marketplace</span></a>
        <?php else: ?>
          <a class="action-link" href="<?= $e($marketplaceUrl) ?>/app/<?= $e($slug) ?>"><?= $circleArrow ?><span>View on Marketplace</span></a>
        <?php endif; ?>
      </div>
    </article>
  <?php endforeach; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
