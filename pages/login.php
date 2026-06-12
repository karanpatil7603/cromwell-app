<?php
define('ROOT', __DIR__ . '/..');
require ROOT . '/config/database.php';
require ROOT . '/core/Auth.php';
require ROOT . '/core/helpers.php';
if (Auth::isLoggedIn()) redirect(APP_URL . '/pages/dashboard.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login · <?= APP_NAME ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= APP_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>

<div class="auth-page">

  <!-- ── Left panel ── -->
  <div class="auth-panel-left">
    <div class="apl-logo"><i class="bi bi-hexagon-fill"></i></div>
    <h1 class="apl-title"><?= APP_NAME ?></h1>
    <p class="apl-sub">A clean, secure user authentication system built with Core PHP &amp; PostgreSQL.</p>
    <div class="apl-features">
      <div class="apl-feat"><i class="bi bi-shield-lock-fill"></i> Bcrypt password hashing</div>
      <div class="apl-feat"><i class="bi bi-database-fill"></i> PostgreSQL backend</div>
      <div class="apl-feat"><i class="bi bi-person-badge-fill"></i> Role-based accounts</div>
      <div class="apl-feat"><i class="bi bi-phone-fill"></i> Fully responsive UI</div>
    </div>
  </div>

  <!-- ── Right form panel ── -->
  <div class="auth-panel-right">
    <div class="auth-card">

      <div class="auth-head">
        <div class="auth-icon"><i class="bi bi-shield-lock-fill"></i></div>
        <h2>Welcome back</h2>
        <p>Sign in to your account to continue</p>
      </div>

      <!-- Alert (shown/hidden by JS) -->
      <div id="alertBox" class="app-alert mb-3" style="display:none;">
        <i id="alertIcon"></i>
        <span id="alertMsg"></span>
      </div>

      <form id="loginForm" novalidate>

        <!-- Email -->
        <div class="mb-3">
          <label class="form-label-custom" for="email">Email Address</label>
          <input
            class="form-control-custom"
            type="email" id="email" name="email"
            placeholder="you@example.com"
            autocomplete="email" required autofocus>
          <div class="field-error" id="emailError"></div>
        </div>

        <!-- Password -->
        <div class="mb-4">
          <label class="form-label-custom" for="password">Password</label>
          <div class="pw-wrap">
            <input
              class="form-control-custom"
              type="password" id="password" name="password"
              placeholder="Your password"
              autocomplete="current-password" required>
            <button type="button" class="pw-toggle" id="pwToggleBtn" aria-label="Show password">
              <i class="bi bi-eye" id="pwToggleIcon"></i>
            </button>
          </div>
          <div class="field-error" id="passwordError"></div>
        </div>

        <!-- Submit -->
        <button type="submit" class="btn-app btn-primary-app btn-block" id="submitBtn">
          <span class="spinner-border spinner-border-sm me-2" id="submitSpinner"
                role="status" aria-hidden="true" style="display:none;"></span>
          <i class="bi bi-box-arrow-in-right me-1"></i>
          <span id="submitText">Sign In</span>
        </button>

      </form>

      <div class="auth-divider">Don't have an account?</div>
      <div class="text-center">
        <a href="<?= APP_URL ?>/pages/register.php" class="text-link">Create an account</a>
      </div>

    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Make APP_URL available to login.js
  const APP_URL = '<?= APP_URL ?>';
</script>
<script src="<?= APP_URL ?>/assets/js/login.js"></script>
</body>
</html>