<?php
declare(strict_types=1);

$pageTitle  = 'LUMOS | Unified Modular Operating System';
$activeNav  = 'home';
$breadcrumb = [];
$subTabs    = [];
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div>
    <div class="kicker">Open-Source Mobile OS</div>
    <h1>A clean, open-source mobile OS built around you.</h1>
    <p class="lead">
      LUMOS is a fast, independent operating system for smartphones. Every app is modular, themes switch live without restarting, and your phone stays completely under your control.
    </p>
    <div class="btn-row">
      <a class="btn" href="experience.php">Explore Experience</a>
      <a class="btn btn-secondary" href="apps.php">Built-In Apps</a>
      <a class="btn btn-secondary" href="oems.php">For Companies</a>
    </div>
  </div>
  <div class="media-box">
    <img src="assets/media/lumos-hero.png" alt="LUMOS smartphone screens showing home layouts and quick settings">
    <div class="media-cap">Home screens and quick settings on a LUMOS smartphone.</div>
  </div>
</section>

<section class="highlight-strip" aria-label="Platform highlights">
  <div>
    <div class="highlight-val">Unified Modular OS</div>
    <div class="highlight-lbl">Every core app is independent; keep only what you want.</div>
  </div>
  <div>
    <div class="highlight-val">Swappable Designs</div>
    <div class="highlight-lbl">Change your entire home screen look in seconds, no reboot needed.</div>
  </div>
  <div>
    <div class="highlight-val">Desktop Mode</div>
    <div class="highlight-lbl">Plug into a monitor or PC for a full workspace.</div>
  </div>
  <div>
    <div class="highlight-val">Private by Default</div>
    <div class="highlight-lbl">No tracking, no forced cloud account, verified app installs.</div>
  </div>
</section>

<h2 class="section-heading">Made for everyday use</h2>
<p class="lead">Everything in LUMOS is kept clean, fast, and easy to customize without getting in your way.</p>

<section class="grid-4">
  <article class="card">
    <div class="card-tag">Experience</div>
    <h3>Smooth Navigation</h3>
    <p>Fluid touch gestures, quick settings from the top, and an optional desktop workspace whenever you need a bigger screen.</p>
    <a class="action-link" href="experience.php"><?= $circleArrow ?><span>See the experience</span></a>
  </article>

  <article class="card">
    <div class="card-tag">Designs</div>
    <h3>Your Phone, Your Style</h3>
    <p>Switch between different home screen styles, choose your accent color, or customize individual parts of the interface.</p>
    <a class="action-link" href="designs.php"><?= $circleArrow ?><span>Explore designs</span></a>
  </article>

  <article class="card">
    <div class="card-tag">Applications</div>
    <h3>22 Modular Apps</h3>
    <p>Essential apps for browsing, photos, maps, weather, media, notes, and more. Every app except Marketplace can be removed.</p>
    <a class="action-link" href="apps.php"><?= $circleArrow ?><span>View all apps</span></a>
  </article>

  <article class="card">
    <div class="card-tag">Companies</div>
    <h3>Ready for Device Makers</h3>
    <p>Ship branded phones with custom colors, default apps, and a private Marketplace without forking the OS.</p>
    <a class="action-link" href="oems.php"><?= $circleArrow ?><span>Read the company guide</span></a>
  </article>
</section>

<section class="split">
  <div>
    <div class="kicker">Desktop Mode</div>
    <h2 class="section-heading" style="margin-top:0;">Use your phone on a bigger screen.</h2>
    <p style="color:var(--ink-2); line-height:1.65;">
      Connect an external display or open <strong>LUMOS Companion</strong> on Windows, Linux, or macOS to work side by side with a keyboard, mouse, and shared clipboard.
    </p>
    <div style="margin-top:18px;">
      <a class="action-link" href="experience.php#desktop"><?= $circleArrow ?><span>Learn about Desktop Mode</span></a>
    </div>
  </div>
  <div class="media-box">
    <img src="assets/media/desktop-start.png" alt="LUMOS desktop workspace via Companion">
    <div class="media-cap">LUMOS desktop workspace via Companion.</div>
  </div>
</section>

<section class="grid-2">
  <article class="panel" style="margin-bottom:0;">
    <div class="kicker">Security</div>
    <h2 style="margin:0 0 8px; font-weight:400;">Built for privacy</h2>
    <p style="color:var(--ink-2);">
      Hardware lock protection, signed app packages, clear per-app permissions, and zero background telemetry keep your personal data strictly yours.
    </p>
    <a class="action-link" href="security.php"><?= $circleArrow ?><span>How security works</span></a>
  </article>

  <article class="panel" style="margin-bottom:0;">
    <div class="kicker">Developers</div>
    <h2 style="margin:0 0 8px; font-weight:400;">Open to build on</h2>
    <p style="color:var(--ink-2);">
      Build native apps, create custom themes without touching system code, and test directly on a phone over USB.
    </p>
    <a class="action-link" href="developers.php"><?= $circleArrow ?><span>Developer docs</span></a>
  </article>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
