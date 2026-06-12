<?php
// layout/sidebar.php
$_initials = strtoupper(substr($authUser['first_name'] ?? 'U', 0, 1) . substr($authUser['last_name'] ?? '', 0, 1));
$_sideName = htmlspecialchars(trim(($authUser['first_name'] ?? '') . ' ' . ($authUser['last_name'] ?? '')));

$nav = [
    ['dashboard', 'bi-grid-fill',       'Dashboard',  '/pages/dashboard.php'],
];
?>
<aside class="app-sidebar" id="appSidebar">

  <div class="sidebar-brand-row">
    <a href="<?= APP_URL ?>/pages/dashboard.php" class="sidebar-brand-link">
      <span class="brand-icon"><i class="bi bi-hexagon-fill"></i></span>
      <span><?= APP_NAME ?></span>
    </a>
    <button class="sidebar-close-btn d-lg-none" id="sidebarClose"><i class="bi bi-x-lg"></i></button>
  </div>

  <div class="sidebar-user-card">
    <div class="avatar-circle avatar-md"><?= $_initials ?></div>
    <div class="suc-info">
      <div class="suc-name"><?= $_sideName ?></div>
      <!-- <div class="suc-role"><?= $authUser['email_verified'] ? '✓ Verified' : 'Unverified' ?></div> -->
    </div>
  </div>

  <nav class="sidebar-nav">
    <span class="nav-group-label">Main Menu</span>
    <?php foreach ($nav as [$key, $icon, $label, $href]): ?>
    <a href="<?= APP_URL . $href ?>"
       class="sidebar-nav-link <?= ($activePage ?? '') === $key ? 'active' : '' ?>">
      <i class="bi <?= $icon ?> nav-icon"></i>
      <span><?= $label ?></span>
    </a>
    <?php endforeach; ?>

    <span class="nav-group-label mt-3">Account</span>
    <a href="<?= APP_URL ?>/pages/logout.php" class="sidebar-nav-link danger-link">
      <i class="bi bi-box-arrow-right nav-icon"></i>
      <span>Sign Out</span>
    </a>
  </nav>

  <div class="sidebar-footer">
    <i class="bi bi-code-slash me-1"></i> Built with Core PHP &amp; PostgreSQL
  </div>
</aside>

<div class="sidebar-overlay" id="sidebarOverlay"></div>