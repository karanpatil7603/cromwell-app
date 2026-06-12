<?php
// pages/register.php
define('ROOT', __DIR__ . '/..');
require ROOT . '/config/database.php';
require ROOT . '/core/DB.php';
require ROOT . '/core/Auth.php';
require ROOT . '/core/helpers.php';

if (Auth::isLoggedIn()) redirect(APP_URL . '/pages/dashboard.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register · <?= APP_NAME ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= APP_URL ?>/assets/css/style.css" rel="stylesheet">
  <style>
    /* Registration-specific: wider card, two-column form */
    .reg-wrap { min-height:100vh; display:flex; align-items:center; justify-content:center; background:var(--bg); padding:2rem 1rem; }
    .reg-card  { background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); box-shadow:var(--shadow-md); padding:2.25rem 2rem; width:100%; max-width:780px; }
    .reg-header{ text-align:center; margin-bottom:1.75rem; }
  </style>
</head>
<body>

<!-- Simple top nav for auth pages -->
<nav style="background:#1a1040;padding:.75rem 1.5rem;display:flex;align-items:center;justify-content:space-between;">
  <a href="<?= APP_URL ?>/pages/login.php" style="display:flex;align-items:center;gap:.5rem;color:#fff;text-decoration:none;font-weight:700;font-size:.9rem;">
    <span class="brand-icon"><i class="bi bi-hexagon-fill"></i></span> <?= APP_NAME ?>
  </a>
  <a href="<?= APP_URL ?>/pages/login.php" class="btn-app btn-outline-app btn-sm-app" style="color:#fff;border-color:rgba(255,255,255,.35);">
    <i class="bi bi-box-arrow-in-right"></i> Sign In
  </a>
</nav>

<div class="reg-wrap">
  <div class="reg-card">

    <div class="reg-header">
      <div class="auth-icon mx-auto"><i class="bi bi-person-plus-fill"></i></div>
      <h2 style="font-size:1.4rem;font-weight:800;margin:.5rem 0 .25rem;">Create Your Account</h2>
      <p style="color:var(--text-2);font-size:.85rem;margin:0;">Fill in the form below. Fields marked <span style="color:var(--danger)">*</span> are required.</p>
    </div>

    <!-- General (server) error / success banners -->
    <div id="formAlertError" class="app-alert alert-danger mb-3" style="display:none;">
      <i class="bi bi-exclamation-triangle-fill"></i>
      <span id="formAlertErrorText">Please fix the errors highlighted below.</span>
    </div>
    <div id="formAlertSuccess" class="app-alert alert-success mb-3" style="display:none;">
      <i class="bi bi-check-circle-fill"></i>
      <span id="formAlertSuccessText"></span>
    </div>

    <form id="registerForm" method="POST" action="<?= APP_URL ?>/action/saveRegisterUser.php" enctype="multipart/form-data" novalidate>
      <div class="text-center mb-4">
        <div class="avatar-upload-ring d-inline-block">
          <div id="avatarInitials" class="ua-initials" style="width:90px;height:90px;font-size:2rem;margin:0 auto;">U</div>
          <img id="avatarPreview" src="" alt="Preview"
               style="display:none;width:90px;height:90px;border-radius:50%;object-fit:cover;border:3px solid var(--border);">
          <label for="avatarInput" class="avatar-upload-btn" title="Upload photo">
            <i class="bi bi-camera-fill"></i>
          </label>
          <input type="file" id="avatarInput" name="profile_image" accept="image/jpeg,image/png,image/webp,image/gif" class="d-none">
        </div>
        <div style="font-size:.75rem;color:var(--text-3);margin-top:.4rem;">Profile photo (optional, max 2 MB)</div>
        <div class="field-error" id="err-profile_image"></div>
      </div>

      <!-- ── Personal Details ── -->
      <div class="form-section"><i class="bi bi-person-fill"></i> Personal Details</div>
      <div class="row g-3 mb-1">

        <div class="col-md-2">
          <label class="form-label-custom" for="title">Title <span style="color:var(--danger)">*</span></label>
          <select class="form-control-custom select-custom" id="title" name="title">
            <option value="">—</option>
            <?php foreach (['Mr','Mrs','Miss','Ms','Dr','Prof'] as $t): ?>
            <option value="<?= $t ?>"><?= $t ?></option>
            <?php endforeach; ?>
          </select>
          <div class="field-error" id="err-title"></div>
        </div>

        <div class="col-md-4">
          <label class="form-label-custom" for="first_name">First Name <span style="color:var(--danger)">*</span></label>

          <input class="form-control-custom" type="text" id="first_name" name="first_name"
          maxlength="50" placeholder="e.g. Karan" pattern="[A-Za-z]+">

          <div class="field-error" id="err-first_name"></div>
        </div>

        <div class="col-md-3">
          <label class="form-label-custom" for="middle_name">Middle Name</label>
          <input class="form-control-custom" type="text" id="middle_name" name="middle_name"
                 maxlength="50" placeholder="Optional"  pattern="[A-Za-z]+">
          <div class="field-error" id="err-middle_name"></div>
        </div>

        <div class="col-md-3">
          <label class="form-label-custom" for="last_name">Last Name <span style="color:var(--danger)">*</span></label>
          <input class="form-control-custom" type="text" id="last_name" name="last_name"
                maxlength="50" placeholder="e.g. " pattern="[A-Za-z]+">

          <div class="field-error" id="err-last_name"></div>
        </div>

        <div class="col-md-4">
          <label class="form-label-custom" for="date_of_birth">Date of Birth <span style="color:var(--danger)">*</span></label>
          <input class="form-control-custom" type="date" id="date_of_birth" name="date_of_birth">
          <div class="field-error" id="err-date_of_birth"></div>
        </div>

        <div class="col-md-4">
          <label class="form-label-custom" for="mobile_no">Mobile <span style="color:var(--danger)">*</span></label>
          <input class="form-control-custom" type="tel" id="mobile_no" name="mobile_no"
                      maxlength="10" placeholder="9876543210" pattern="[6-9][0-9]{9}">
          <div class="field-error" id="err-mobile_no"></div>
        </div>

    

      </div>

      <!-- ── Account Credentials ── -->
      <div class="form-section mt-3"><i class="bi bi-lock-fill"></i> Account Credentials</div>
      <div class="row g-3 mb-4">
        <div class="col-12">
          <label class="form-label-custom" for="email">Email Address <span style="color:var(--danger)">*</span></label>
          <input class="form-control-custom" type="email" id="email" name="email"
                 maxlength="255" placeholder="you@example.com">
          <div class="field-error" id="err-email"></div>
        </div>
        <div class="col-md-6">
          <label class="form-label-custom" for="password">Password <span style="color:var(--danger)">*</span></label>
          <div class="pw-wrap">
            <input class="form-control-custom" type="password" id="password" name="password" placeholder="Min. 8 characters">
            <button type="button" class="pw-toggle" data-target="password"><i class="bi bi-eye"></i></button>
          </div>
          <div class="field-error" id="err-password"></div>
        </div>
        <div class="col-md-6">
          <label class="form-label-custom" for="password_confirm">Confirm Password <span style="color:var(--danger)">*</span></label>
          <div class="pw-wrap">
            <input class="form-control-custom" type="password" id="password_confirm" name="password_confirm" placeholder="Repeat password">
            <button type="button" class="pw-toggle" data-target="password_confirm"><i class="bi bi-eye"></i></button>
          </div>
          <div class="field-error" id="err-password_confirm"></div>
        </div>
      </div>

      <button type="submit" class="btn-app btn-primary-app btn-block" id="registerSubmitBtn">
        <i class="bi bi-person-check-fill"></i> <span class="btn-label">Create Account</span>
      </button>

    </form>

    <div class="divider-text mt-4">Already have an account?</div>
    <div class="text-center">
      <a href="<?= APP_URL ?>/pages/login.php" class="text-link">Sign in instead</a>
    </div>

  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= APP_URL ?>/assets/js/app.js"></script>
<script src="<?= APP_URL ?>/assets/js/register.js"></script>
</body>
</html>