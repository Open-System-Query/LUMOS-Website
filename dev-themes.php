<?php
declare(strict_types=1);

$pageTitle = 'Theme Guide | Developers | LUMOS';
$activeNav = 'developers';
$breadcrumb = [
    ['label' => 'Developers', 'href' => 'developers.php'],
    ['label' => 'Theme Guide'],
];
$subTabs = [
    ['label' => 'SDK Overview', 'href' => 'developers.php'],
    ['label' => 'Theme Guide', 'href' => 'dev-themes.php', 'active' => true],
    ['label' => 'LDB Reference', 'href' => 'dev-ldb.php'],
];
require __DIR__ . '/includes/header.php';
?>
<h1 class="page-title">Theme Guide</h1>
<p class="lead">
  Create custom LUMOS themes as plain JSON files packaged into standard <code>.lumos</code> bundles with zero OS recompilation.
</p>

<section class="panel">
  <h2 style="margin-top:0; font-weight:400;">1. Package Directory Structure</h2>
  <pre class="code-block">midnight-glass/
├── manifest.json
└── pack.json</pre>
  <p style="color:var(--ink-2); margin-top:14px;"><code>manifest.json</code> declares package metadata for Marketplace and the system installer:</p>
  <pre class="code-block">{
  "id": "midnight-glass",
  "name": "Midnight Glass",
  "kind": "design-pack",
  "version": "1.0.0",
  "publisher": "Your Studio",
  "description": "Deep indigo glass widgets with customizable dock shortcuts.",
  "category": "Design",
  "entry": "pack.json",
  "brandHex": "#22D3EE"
}</pre>
</section>

<section class="panel">
  <h2 style="margin-top:0; font-weight:400;">2. Theme Definition (<code>pack.json</code>)</h2>
  <p style="color:var(--ink-2);">Configure any of the 14 shell component slots, accent palettes, and dynamic Personalization settings (<code>accent_swatches</code>, <code>toggle</code>, <code>choice</code>, <code>app_picker</code>, <code>action_link</code>):</p>
  <pre class="code-block">{
  "id": "midnight-glass",
  "name": "Midnight Glass",
  "author": "Your Studio",
  "version": "1.0.0",
  "homeScreen": "aura",
  "appDrawer": "aura",
  "bottomDock": "aura",
  "liveWidgets": "aura",
  "appChrome": "aura",
  "appIcons": "aura",
  "desktopWorkspace": "mosaic",
  "statusBar": "aura",
  "notificationShade": "aura_power",
  "timeline": "aura",
  "lockScreen": "aura",
  "taskSwitcher": "aura_cards",
  "keyboard": "aura",
  "toasts": "aura_pill",
  "accentPalette": [
    { "id": "electric-cyan", "name": "Electric Cyan", "hex": "#22D3EE" },
    { "id": "violet-spark", "name": "Violet Spark", "hex": "#A78BFA" }
  ],
  "personalizationSettings": [
    {
      "id": "midnight-glass.dock_left",
      "kind": "app_picker",
      "section": "DOCK SHORTCUTS",
      "label": "Left dock shortcut",
      "defaultValue": "messenger"
    }
  ]
}</pre>
</section>

<section class="panel">
  <h2 style="margin-top:0; font-weight:400;">3. Pack, Sign, Install</h2>
  <pre class="code-block">ldb pack ./midnight-glass ./midnight-glass.lumos --key ./keys/my-studio.private.pem
ldb verify ./midnight-glass.lumos
ldb install ./midnight-glass.lumos</pre>
  <p style="color:var(--ink-2); margin-bottom:0; margin-top:12px;">
    Once installed to <code>/data/lumos/packs/midnight-glass/pack.json</code>, open <em>Settings / Theme / Presentation</em> to activate live without rebooting.
  </p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
