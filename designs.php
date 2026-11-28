<?php
declare(strict_types=1);

$pageTitle = 'Designs | LUMOS';
$activeNav = 'designs';
$breadcrumb = [['label' => 'Designs']];
$subTabs = [
    ['label' => 'Mosaic', 'href' => '#mosaic', 'active' => true],
    ['label' => 'Aura', 'href' => '#aura'],
    ['label' => 'Modular Styling', 'href' => '#modular'],
    ['label' => 'Create a Theme', 'href' => 'dev-themes.php'],
];
require __DIR__ . '/includes/header.php';
?>
<h1 class="page-title">Designs</h1>
<p class="lead">
  Switch the entire look and feel of your phone whenever you want. Themes install like regular apps and apply immediately without restarting.
</p>

<section class="panel" id="mosaic">
  <div class="kicker">Included Theme</div>
  <h2 style="margin:0 0 8px; font-weight:400;">Mosaic</h2>
  <p style="color:var(--ink-2); max-width:68ch;">
    Bold typography, clean edges, and a live tile home screen that keeps useful information at a glance. Your wallpaper shines smoothly through standard tiles while Weather, Calendar, and Messenger stay live. Personalize it with 20 fruit-inspired accent colors including Apple, Mango, Blueberry, Peach, and Plum.
  </p>
  <div class="grid-2" style="margin:18px 0 14px;">
    <div class="media-box">
      <img src="assets/media/mosaic-hero.png" alt="Mosaic mobile screens">
      <div class="media-cap">Mosaic home screen, app list, and quick settings.</div>
    </div>
    <div class="media-box">
      <img src="assets/media/mosaic-desktop.png" alt="Mosaic desktop workspace">
      <div class="media-cap">Mosaic on a larger display through Desktop Mode.</div>
    </div>
  </div>
  <a class="action-link" href="https://marketplace.lumosopensource.com/app/mosaic"><?= $circleArrow ?><span>View Mosaic on Marketplace</span></a>
</section>

<section class="panel" id="aura">
  <div class="kicker">Installable Theme</div>
  <h2 style="margin:0 0 8px; font-weight:400;">Aura</h2>
  <p style="color:var(--ink-2); max-width:68ch;">
    A relaxed, wallpaper-first layout with clean app pages, translucent home widgets, subtle notification banners, and an open bottom dock where you can pin your favorite apps. Everything stays light and uncluttered so your background and apps take center stage.
  </p>
  <div class="grid-2" style="margin:18px 0 14px;">
    <div class="media-box">
      <img src="assets/media/aura-hero.png" alt="Aura mobile screens">
      <div class="media-cap">Aura home screen, app drawer, and quick controls.</div>
    </div>
    <div class="media-box">
      <img src="assets/media/aura-desktop.png" alt="Aura desktop workspace">
      <div class="media-cap">Aura desktop workspace through Desktop Mode.</div>
    </div>
  </div>
  <a class="action-link" href="https://marketplace.lumosopensource.com/app/aura"><?= $circleArrow ?><span>View Aura on Marketplace</span></a>
</section>

<section class="panel" id="modular">
  <h2 style="margin-top:0; font-weight:400;">Mix parts of any theme</h2>
  <p style="color:var(--ink-2);">
    In <em>Settings / Theme / Presentation</em>, you do not have to accept an all-or-nothing look. Keep the home screen you like from one theme and pair it with the dock, lock screen, or notification style from another:
  </p>
  <table class="data-table">
    <thead>
      <tr><th>Interface Area</th><th>Interface Area</th></tr>
    </thead>
    <tbody>
      <tr><td>Home screen</td><td>Status bar</td></tr>
      <tr><td>App drawer</td><td>Quick settings shade</td></tr>
      <tr><td>Bottom dock</td><td>Timeline</td></tr>
      <tr><td>Home widgets</td><td>Lock screen</td></tr>
      <tr><td>App headers</td><td>Recent apps switcher</td></tr>
      <tr><td>App icons</td><td>On-screen keyboard</td></tr>
      <tr><td>Desktop layout</td><td>Notification banners</td></tr>
    </tbody>
  </table>
  <div style="margin-top:18px;">
    <a class="action-link" href="dev-themes.php"><?= $circleArrow ?><span>Learn how to build a custom theme</span></a>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
