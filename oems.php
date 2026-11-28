<?php
declare(strict_types=1);

$pageTitle = 'For Companies | LUMOS';
$activeNav = 'oems';
$breadcrumb = [['label' => 'For Companies']];
$subTabs = [];
require __DIR__ . '/includes/header.php';
?>
<h1 class="page-title">For Companies</h1>
<p class="lead">
  Ship custom branded smartphones or dedicated Linux devices on LUMOS without maintaining your own OS fork.
</p>

<section class="grid-3">
  <article class="card">
    <div class="card-tag">Branding</div>
    <h3>Zero-Fork Customization</h3>
    <p>Stage a single JSON customization file to define device identity, custom brand accent colors, default theme, locale, FM region, and starter apps.</p>
  </article>

  <article class="card">
    <div class="card-tag">Distribution</div>
    <h3>Private Marketplace</h3>
    <p>Run your own PHP/SQLite Marketplace instance with REST API v1, pin your organization's ECDSA P-256 signing key, and manage sideload policies.</p>
  </article>

  <article class="card">
    <div class="card-tag">Provisioning</div>
    <h3>USB Fleet Setup</h3>
    <p>Automate factory QA and fleet provisioning over USB using <strong>LDB</strong> (<code>ldb devices</code>, <code>apps</code>, <code>install</code>, <code>uninstall</code>, <code>launch</code>).</p>
  </article>
</section>

<section class="panel">
  <h2 style="margin-top:0; font-weight:400;">Standard Linux Compatibility</h2>
  <p style="color:var(--ink-2);">
    LUMOS contains no device-specific hardware lock-in. Any ARM or x86_64 Linux kernel exposing standard subsystems boots LUMOS directly:
  </p>
  <table class="data-table">
    <thead>
      <tr><th>Subsystem</th><th>Standard Linux Interface</th><th>LUMOS Usage</th></tr>
    </thead>
    <tbody>
      <tr><td>Display</td><td><code>DRM/KMS</code> (<code>/dev/dri/card*</code>, <code>renderD128</code>) or <code>/dev/fb0</code></td><td>Hardware-composited UI, GPU acceleration, automatic fallback</td></tr>
      <tr><td>Touch</td><td><code>/dev/input/event*</code> (evdev)</td><td>Multi-touch gestures, power/volume keys, screenshot shortcut</td></tr>
      <tr><td>Audio</td><td>ALSA PCM, Mixer</td><td>System audio routing, 48 kHz multi-mic capture</td></tr>
      <tr><td>Camera</td><td>V4L2 Media Controller + LED sysfs</td><td>Native camera pipeline, manual exposure/ISO/WB, LED flash</td></tr>
      <tr><td>Sensors</td><td>Linux IIO (<code>/sys/bus/iio</code>), GNSS, <code>cfg80211</code>, BlueZ</td><td>Compass, level guide, Maps location, Wi-Fi, Bluetooth, FM Radio</td></tr>
    </tbody>
  </table>
</section>

<section class="panel">
  <h2 style="margin-top:0; font-weight:400;">Configuration Example</h2>
  <p style="color:var(--ink-2); margin-top:0;">Stage at <code>/data/lumos/oem_customization.json</code>:</p>
  <pre class="code-block">{
  "deviceDisplayName": "Contoso Field Handheld H1",
  "customAccents": [
    { "id": "contoso-blue", "name": "Contoso Blue", "hex": "#0066CC" }
  ],
  "defaultDarkMode": false,
  "defaultAccentId": "contoso-blue",
  "defaultLocale": "en",
  "defaultStartTiles": ["marketplace", "browser", "camera", "maps", "files", "settings"]
}</pre>
  <div style="margin-top:16px;">
    <a class="action-link" href="developers.php"><?= $circleArrow ?><span>Developer documentation</span></a>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
