<?php
declare(strict_types=1);

$pageTitle = 'Security | LUMOS';
$activeNav = 'security';
$breadcrumb = [['label' => 'Security']];
$subTabs = [];
require __DIR__ . '/includes/header.php';
?>
<h1 class="page-title">Security</h1>
<p class="lead">
  Private by default, open to inspect, and built so your data stays on your device.
</p>

<section class="grid-3">
  <article class="card">
    <div class="card-tag">Lock Screen</div>
    <h3>PIN Lockout</h3>
    <p>Choose a numeric PIN of any length with progressive delay after wrong guesses, shared seamlessly between your phone lock screen and Companion sessions.</p>
  </article>

  <article class="card">
    <div class="card-tag">Physical Safety</div>
    <h3>USB Protection</h3>
    <p>When your phone starts up or stays locked, USB storage and developer access stay blocked until you unlock the screen.</p>
  </article>

  <article class="card">
    <div class="card-tag">Privacy</div>
    <h3>Local First</h3>
    <p>No required cloud account, no analytics SDKs, and full GPL-3.0 open-source transparency across the operating system and built-in apps.</p>
  </article>
</section>

<section class="panel">
  <h2 style="margin-top:0; font-weight:400;">App Verification</h2>
  <table class="data-table">
    <thead>
      <tr><th>Protection</th><th>Mechanism</th><th>How It Works</th></tr>
    </thead>
    <tbody>
      <tr>
        <td><strong>Official Marketplace Apps</strong></td>
        <td>Digital signature verification</td>
        <td>Packages are signed cryptographically and verified against trusted keys before installation begins.</td>
      </tr>
      <tr>
        <td><strong>Sideload Controls</strong></td>
        <td><em>Settings / Privacy / Install unknown apps</em></td>
        <td>Separate switches for <strong>Browser</strong>, <strong>Files</strong>, and <strong>USB installs</strong> let you decide which sources may install third-party packages.</td>
      </tr>
      <tr>
        <td><strong>Runtime Permissions</strong></td>
        <td>Per-app permission toggles</td>
        <td>You control camera, microphone, location, network, storage, and FM radio access for every app individually.</td>
      </tr>
      <tr>
        <td><strong>Package Safety</strong></td>
        <td>Installer integrity check</td>
        <td>Every file inside an app package is checked and verified before it is written to storage.</td>
      </tr>
    </tbody>
  </table>
</section>

<section class="panel" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:18px;">
  <div>
    <h2 style="margin:0 0 6px; font-weight:400;">Deploying across a company fleet?</h2>
    <p style="margin:0; color:var(--ink-2);">Configure your own company signing keys, brand colors, and private Marketplace catalog.</p>
  </div>
  <a class="action-link" href="oems.php"><?= $circleArrow ?><span>For Companies</span></a>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
