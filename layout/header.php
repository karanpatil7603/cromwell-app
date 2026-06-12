<?php
// layout/header.php
$_displayName = htmlspecialchars($authUser['first_name'] ?? '');
$_fullName    = htmlspecialchars(trim(
    ($authUser['title']      ?? '') . ' ' .
    ($authUser['first_name'] ?? '') . ' ' .
    ($authUser['last_name']  ?? '')
));
$_initials = strtoupper(
    substr($authUser['first_name'] ?? 'U', 0, 1) .
    substr($authUser['last_name']  ?? '',  0, 1)
);
?>
<header class="app-topbar" id="appTopbar">

  <div class="topbar-left">
    <button class="topbar-toggle" id="sidebarToggle" aria-label="Toggle menu">
      <i class="bi bi-list"></i>
    </button>
    <a href="<?= APP_URL ?>/pages/dashboard.php" class="topbar-brand">
      <span class="brand-icon"><i class="bi bi-hexagon-fill"></i></span>
      <span class="brand-name"><?= APP_NAME ?></span>
    </a>
  </div>

  <div class="topbar-right">

    <div class="topbar-search d-none d-md-flex">
      <i class="bi bi-search"></i>
      <input type="search" placeholder="Search…">
    </div>

    <button class="topbar-icon-btn" aria-label="Notifications">
      <i class="bi bi-bell"></i>
      <span class="notif-dot"></span>
    </button>

    <div class="dropdown">
      <button class="user-pill" data-bs-toggle="dropdown" aria-expanded="false">
        <div class="avatar-circle avatar-sm"><?= $_initials ?></div>
        <span class="user-pill-name d-none d-md-inline"><?= $_displayName ?></span>
        <i class="bi bi-chevron-down user-pill-caret d-none d-md-inline"></i>
      </button>

      <ul class="dropdown-menu dropdown-menu-end app-dropdown">

        <!-- Profile header -->
        <li class="dd-profile-head">
          <div class="avatar-circle avatar-md"><?= $_initials ?></div>
          <div>
            <div class="dd-name"><?= $_fullName ?></div>
            <div class="dd-email"><?= htmlspecialchars($authUser['email'] ?? '') ?></div>
            <?php if (intval($authUser['email_verified'] ?? 0) === 1): ?>
              <span class="dd-role-badge">✓ Verified</span>
            <?php else: ?>
              <span class="dd-role-badge unverified">Unverified</span>
            <?php endif; ?>
          </div>
        </li>

        <li><hr class="dropdown-divider my-1"></li>
        <li>
          <a class="dropdown-item app-dd-item" href="<?= APP_URL ?>/pages/dashboard.php">
            <i class="bi bi-grid-fill"></i> Dashboard
          </a>
        </li>
        <li>
          <a class="dropdown-item app-dd-item"
             href="<?= APP_URL ?>/pages/edit.php?user_id=<?= $authUser['user_id'] ?>">
            <i class="bi bi-pencil-square"></i> Edit Profile
          </a>
        </li>
        <li><hr class="dropdown-divider my-1"></li>
        <li>
          <a class="dropdown-item app-dd-item danger" href="<?= APP_URL ?>/pages/logout.php">
            <i class="bi bi-box-arrow-right"></i> Sign Out
          </a>
        </li>

      </ul>
    </div>

  </div>
</header>