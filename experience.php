<?php
declare(strict_types=1);

$pageTitle = 'Experience | LUMOS';
$activeNav = 'experience';
$breadcrumb = [['label' => 'Experience']];
$subTabs = [
    ['label' => 'Phone', 'href' => '#phone', 'active' => true],
    ['label' => 'Desktop Mode', 'href' => '#desktop'],
    ['label' => 'Languages', 'href' => '#languages'],
];
require __DIR__ . '/includes/header.php';
?>
<h1 class="page-title">Experience</h1>
<p class="lead">
  Designed from the ground up to feel quick, clear, and effortless in one hand, with desktop mode ready whenever you want more room.
</p>

<section class="split" id="phone">
  <div class="media-box phone-frame">
    <img src="assets/media/phone-tour.gif" alt="LUMOS smartphone walkthrough">
    <div class="media-cap">Everyday flow across Start, Quick Settings, All Apps, and built-in apps.</div>
  </div>
  <div>
    <div class="kicker">Smartphone</div>
    <h2 class="section-heading" style="margin-top:0;">Fast, calm, responsive</h2>
    <p style="color:var(--ink-2); line-height:1.65;">
      Menus respond the moment you touch the screen, keeping swipes smooth, buttons easy to reach with your thumb, and notifications out of your way until you need them.
    </p>
    <ul style="color:var(--ink-2); line-height:1.85; padding-left:18px;">
      <li><strong>Live Home Updates:</strong> Weather, calendar events, and unread messages appear right on your home screen without opening each app.</li>
      <li><strong>Personal Wallpapers:</strong> Set any photo or built-in background and watch it move gently behind your apps as you scroll.</li>
      <li><strong>Quick Settings:</strong> Swipe down from the top bar for Wi-Fi, Bluetooth, brightness, flashlight, and screen lock, or swipe up from the bottom to switch open apps.</li>
      <li><strong>Instant Screenshots:</strong> Press <strong>Power + Volume Down</strong> at any time to save a screenshot straight to Photos.</li>
    </ul>
  </div>
</section>

<section class="split" id="desktop">
  <div>
    <div class="kicker">Companion</div>
    <h2 class="section-heading" style="margin-top:0;">A workspace when you need one</h2>
    <p style="color:var(--ink-2); line-height:1.65;">
      Connect an external monitor or launch <strong>LUMOS Companion</strong> on Windows, Linux, or macOS to open your phone in a clean desktop window over USB or Wi-Fi.
    </p>
    <ul style="color:var(--ink-2); line-height:1.85; padding-left:18px;">
      <li>Work with two apps side by side in split screen</li>
      <li>Copy and paste text, images, or files between your phone and PC (<code>Ctrl+C</code>, <code>Ctrl+X</code>, <code>Ctrl+V</code>)</li>
      <li>Navigate comfortably with a mouse, trackpad, or keyboard shortcuts</li>
      <li>Uses the exact theme and accent color you already picked on your phone</li>
    </ul>
  </div>
  <div class="media-box">
    <img src="assets/media/desktop-tour.gif" alt="LUMOS desktop workspace">
    <div class="media-cap">LUMOS Desktop Mode running inside LUMOS Companion.</div>
  </div>
</section>

<section class="panel" id="languages">
  <div class="grid-2" style="margin:0;">
    <div>
      <h2 style="margin-top:0; font-weight:400;">Companion Shortcuts</h2>
      <table class="data-table">
        <thead>
          <tr><th>Input</th><th>Action</th></tr>
        </thead>
        <tbody>
          <tr><td>Top edge</td><td>Open quick settings and status info</td></tr>
          <tr><td>Bottom edge</td><td>Switch between open apps</td></tr>
          <tr><td>Tap Super / <code>Ctrl+Space</code></td><td>Open or close the home screen</td></tr>
          <tr><td>Hold Super</td><td>Split apps side by side</td></tr>
          <tr><td><code>F11</code></td><td>Enter or exit fullscreen mode</td></tr>
        </tbody>
      </table>
    </div>
    <div>
      <h2 style="margin-top:0; font-weight:400;">Built-In Languages</h2>
      <p style="color:var(--ink-2); line-height:1.65; margin-top:0;">
        Switch your system language anytime in Settings without restarting your phone or apps.
      </p>
      <table class="data-table">
        <thead>
          <tr><th>Language</th><th>Native Name</th></tr>
        </thead>
        <tbody>
          <tr><td>English</td><td>English</td></tr>
          <tr><td>Dutch</td><td>Nederlands</td></tr>
          <tr><td>German</td><td>Deutsch</td></tr>
          <tr><td>French</td><td>Fran&ccedil;ais</td></tr>
          <tr><td>Spanish</td><td>Espa&ntilde;ol</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
