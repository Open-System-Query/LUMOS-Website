<?php
declare(strict_types=1);

$pageTitle  = $pageTitle ?? 'LUMOS | Unified Modular Operating System';
$activeNav  = $activeNav ?? 'home';
$breadcrumb = $breadcrumb ?? [];
$subTabs    = $subTabs ?? [];
$marketplaceUrl = 'https://marketplace.lumosopensource.com';
$e = static fn (string $v): string => htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$circleArrow = '<span class="circle-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="6" y1="12" x2="18" y2="12"/><polyline points="13 7 18 12 13 17"/></svg></span>';
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $e($pageTitle) ?></title>
  <meta name="description" content="LUMOS Unified Modular Operating System is a fast, open-source mobile operating system built around clean design, modular apps, and user privacy.">
  <link rel="icon" type="image/png" href="assets/media/favicon.png">
  <link rel="apple-touch-icon" href="assets/media/favicon.png">
  <link rel="stylesheet" href="assets/css/lumos.css">
  <script src="assets/js/lumos.js"></script>
</head>
<body>
  <header class="site-header">
    <div class="container">
      <div class="header-top">
        <a class="brand-lockup" href="index.php">
          <img src="assets/media/favicon.png" alt="LUMOS">
          <span class="brand-name">LUMOS</span>
          <span class="brand-tag">Unified Modular Operating System</span>
        </a>
        <div>
          <a class="btn" style="padding:7px 14px; font-size:13px;" href="<?= $e($marketplaceUrl) ?>">Marketplace</a>
        </div>
      </div>

      <div class="header-nav-row">
        <nav class="primary-nav" aria-label="Primary">
          <a href="index.php" class="<?= $activeNav === 'home' ? 'active' : '' ?>">Overview</a>
          <a href="experience.php" class="<?= $activeNav === 'experience' ? 'active' : '' ?>">Experience</a>
          <a href="designs.php" class="<?= $activeNav === 'designs' ? 'active' : '' ?>">Designs</a>
          <a href="apps.php" class="<?= $activeNav === 'apps' ? 'active' : '' ?>">Apps</a>
          <a href="security.php" class="<?= $activeNav === 'security' ? 'active' : '' ?>">Security</a>
          <a href="oems.php" class="<?= $activeNav === 'oems' ? 'active' : '' ?>">For Companies</a>
          <a href="developers.php" class="<?= $activeNav === 'developers' ? 'active' : '' ?>">Developers</a>
        </nav>
      </div>
    </div>
  </header>

  <?php if (!empty($breadcrumb) || !empty($subTabs)): ?>
    <div class="sub-nav-bar">
      <div class="container sub-nav-inner">
        <div class="breadcrumb" aria-label="Breadcrumb">
          <a href="index.php">LUMOS</a>
          <?php foreach ($breadcrumb as $idx => $crumb): ?>
            <span>/</span>
            <?php if (!empty($crumb['href']) && $idx < count($breadcrumb) - 1): ?>
              <a href="<?= $e($crumb['href']) ?>"><?= $e($crumb['label']) ?></a>
            <?php else: ?>
              <strong><?= $e($crumb['label']) ?></strong>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>

        <?php if (!empty($subTabs)): ?>
          <nav class="sub-tabs" aria-label="Section navigation">
            <?php foreach ($subTabs as $tab): ?>
              <a href="<?= $e($tab['href']) ?>" class="<?= !empty($tab['active']) ? 'active' : '' ?>"><?= $e($tab['label']) ?></a>
            <?php endforeach; ?>
          </nav>
        <?php endif; ?>
      </div>
    </div>
  <?php endif; ?>

  <main class="container">
