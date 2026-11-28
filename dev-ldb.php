<?php
declare(strict_types=1);

$pageTitle = 'LDB Reference | Developers | LUMOS';
$activeNav = 'developers';
$breadcrumb = [
    ['label' => 'Developers', 'href' => 'developers.php'],
    ['label' => 'LDB Reference'],
];
$subTabs = [
    ['label' => 'SDK Overview', 'href' => 'developers.php'],
    ['label' => 'Theme Guide', 'href' => 'dev-themes.php'],
    ['label' => 'LDB Reference', 'href' => 'dev-ldb.php', 'active' => true],
];
require __DIR__ . '/includes/header.php';
?>
<h1 class="page-title">LUMOS Debug Bridge (<code>ldb</code>)</h1>
<p class="lead">
  Standalone .NET&nbsp;11 packaging, cryptographic signing, verification, and USB device management bridge (<code>LUMOS.Ldb</code>). Exposes a public <code>LdbClient</code> class for building custom desktop GUIs.
</p>

<section class="panel">
  <h2 style="margin-top:0; font-weight:400;">Command Reference</h2>
  <table class="data-table">
    <thead>
      <tr><th>Command</th><th>Description</th></tr>
    </thead>
    <tbody>
      <tr><td><code>ldb keygen &lt;out-dir&gt; &lt;key-id&gt;</code></td><td>Generates an ECDSA P-256 publisher keypair (<code>.private.pem</code> and <code>.public.pem</code>).</td></tr>
      <tr><td><code>ldb pack &lt;src-dir&gt; &lt;out.lumos&gt; [--key &lt;pem&gt;] [--key-id &lt;id&gt;]</code></td><td>Hashes all payload files (SHA-256), writes canonical <code>manifest.json</code>, and signs with ECDSA P-256.</td></tr>
      <tr><td><code>ldb verify &lt;file.lumos&gt; [--keys &lt;dir&gt;]</code></td><td>Checks ZIP structure, path safety, per-file SHA-256 hashes, and publisher signature trust.</td></tr>
      <tr><td><code>ldb devices</code> / <code>ldb status</code></td><td>Detects a connected LUMOS device over USB (<code>169.254.42.1:2324</code>) and reports lock state.</td></tr>
      <tr><td><code>ldb apps</code></td><td>Lists all installed apps and design packs along with uninstallable/protected status.</td></tr>
      <tr><td><code>ldb install &lt;file.lumos&gt;</code></td><td>Transfers and installs a <code>.lumos</code> package over USB respecting the device's sideload policy.</td></tr>
      <tr><td><code>ldb uninstall &lt;id&gt;</code></td><td>Uninstalls an app or design pack (protected system packages such as <code>marketplace</code> are preserved).</td></tr>
      <tr><td><code>ldb launch &lt;app-id&gt;</code> (alias: <code>open</code>)</td><td>Launches an installed application directly on the connected device.</td></tr>
    </tbody>
  </table>
</section>

<section class="panel">
  <h2 style="margin-top:0; font-weight:400;">Example Session</h2>
  <pre class="code-block">ldb keygen ./keys studio-root-2026
ldb pack ./my-app ./my-app.lumos --key ./keys/studio-root-2026.private.pem
ldb verify ./my-app.lumos --keys ./keys

ldb devices
ldb apps
ldb install ./my-app.lumos
ldb launch weather
ldb uninstall weather</pre>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
