<?php
declare(strict_types=1);

$pageTitle = 'Developers | LUMOS';
$activeNav = 'developers';
$breadcrumb = [['label' => 'Developers']];
$subTabs = [
    ['label' => 'SDK Overview', 'href' => 'developers.php', 'active' => true],
    ['label' => 'Theme Guide', 'href' => 'dev-themes.php'],
    ['label' => 'LDB Reference', 'href' => 'dev-ldb.php'],
];
require __DIR__ . '/includes/header.php';
?>
<h1 class="page-title">Developers</h1>
<p class="lead">
  Build native .NET&nbsp;11 apps against <code>LUMOS.Sdk</code>, create standalone theme packages with zero OS changes, and deploy over USB using <strong>LDB (LUMOS Debug Bridge)</strong>.
</p>

<section class="grid-3">
  <article class="card">
    <div class="card-tag">Applications</div>
    <h3>LUMOS.Sdk</h3>
    <p>Apps implement <code>ILumosApp</code> and consume hardware and OS services cleanly through <code>ILumosAppContext</code> so they stay portable across hardware.</p>
    <a class="action-link" href="#sdk"><?= $circleArrow ?><span>SDK service interfaces</span></a>
  </article>

  <article class="card">
    <div class="card-tag">Designs</div>
    <h3>Theme Packages</h3>
    <p>Write <code>manifest.json</code> and <code>pack.json</code> to define custom themes, fruit or custom accent palettes, and personalization controls.</p>
    <a class="action-link" href="dev-themes.php"><?= $circleArrow ?><span>Theme guide</span></a>
  </article>

  <article class="card">
    <div class="card-tag">USB Tooling</div>
    <h3>LDB (Debug Bridge)</h3>
    <p>Generate ECDSA P-256 publisher keys, pack and sign <code>.lumos</code> bundles, verify integrity, and manage connected devices over USB.</p>
    <a class="action-link" href="dev-ldb.php"><?= $circleArrow ?><span>LDB command reference</span></a>
  </article>
</section>

<section class="panel" id="sdk">
  <h2 style="margin-top:0; font-weight:400;"><code>ILumosAppContext</code> Service Contract</h2>
  <p style="color:var(--ink-2);">Every LUMOS application receives a typed capability context instead of accessing Linux device nodes directly:</p>
  <table class="data-table">
    <thead>
      <tr><th>Service</th><th>Interface</th><th>Capabilities</th></tr>
    </thead>
    <tbody>
      <tr><td><code>Display</code></td><td><code>ILumosDisplayService</code></td><td>Canvas, render backend, theme tokens, keyboard state, system toasts</td></tr>
      <tr><td><code>System</code></td><td><code>ILumosSystemService</code></td><td>Runtime permission checks, app launch/close, deep-link arguments</td></tr>
      <tr><td><code>Storage</code></td><td><code>ILumosStorageService</code></td><td>Disk capacity, Start layout store, scoped app data directory, wallpaper</td></tr>
      <tr><td><code>Camera</code></td><td><code>ILumosCameraService</code></td><td>V4L2/CAMSS endpoints, exposure/ISO/WB controls, Bayer decode, LED flash</td></tr>
      <tr><td><code>Audio</code></td><td><code>ILumosAudioService</code></td><td>Speaker/headset routing, WAV playback, multi-mic 48 kHz PCM capture</td></tr>
      <tr><td><code>Network</code></td><td><code>ILumosNetworkService</code></td><td>Wi-Fi and Bluetooth live status snapshots</td></tr>
      <tr><td><code>Location</code>, <code>Sensors</code></td><td><code>ILumosLocationService</code>, <code>ILumosSensorService</code></td><td>Hardware GNSS fixes, accelerometer, gyroscope, magnetometer, ALS</td></tr>
      <tr><td><code>WebView</code>, <code>FmRadio</code>, <code>Battery</code>, <code>Gpu</code></td><td>Typed service interfaces</td><td>WPE WebKit engine, FM tuner, fuel gauge, GPU discovery</td></tr>
    </tbody>
  </table>
</section>

<section class="panel">
  <h2 style="margin-top:0; font-weight:400;">Build Commands</h2>
  <pre class="code-block"># Requires .NET 11 SDK (see global.json)
dotnet build LUMOS.slnx -c Release
dotnet run --project Source/LUMOS.SelfTest -c Release</pre>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
