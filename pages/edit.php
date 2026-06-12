<?php
// pages/edit.php
define('ROOT', __DIR__ . '/..');
require ROOT . '/config/database.php';
require ROOT . '/core/DB.php';
require ROOT . '/core/Auth.php';
require ROOT . '/core/helpers.php';

if (session_status() === PHP_SESSION_NONE) session_start();

Auth::requireLogin();

$sessionUser = Auth::user();
$editUserId  = isset($_GET['user_id']) ? (int)$_GET['user_id'] : (int)$sessionUser['user_id'];

$pageTitle  = 'Edit Profile';
$activePage = 'edit';
$breadcrumb = ['Edit Profile'];

ob_start();
?>

<div id="editAlert" class="app-alert mb-4" style="display:none;"></div>

<form id="editProfileForm" method="POST"
      action="<?= APP_URL ?>/api/saveEditUser.php"
      enctype="multipart/form-data"
      novalidate>

  <input type="hidden" name="user_id" id="user_id" value="<?= (int)$editUserId ?>">

  <div class="row g-4">

    <!-- ── Left: Avatar ── -->
    <div class="col-lg-3">
      <div class="app-card text-center" style="padding:1.5rem 1rem;">

        <div style="margin-bottom:.75rem;">
          <div id="avatarPreview"
               class="avatar-circle avatar-lg mx-auto"
               style="width:110px;height:110px;font-size:2.2rem;display:flex;align-items:center;justify-content:center;">
            <span id="avatarInitials"></span>
          </div>
          <label for="profileImageInput"
                 style="display:block;margin-top:.6rem;cursor:pointer;font-size:.78rem;color:var(--primary);">
            <i class="bi bi-camera-fill"></i> Change photo
          </label>
          <input type="file" id="profileImageInput" name="profile_image"
                 accept="image/*" class="d-none">
        </div>

        <div id="profileFullName" style="font-weight:700;font-size:.9rem;"></div>
        <div id="profileEmail" style="font-size:.78rem;color:var(--text-3);margin-top:.2rem;"></div>
        <div style="margin-top:.5rem;">
          <span id="verifiedBadge" class="badge-status badge-verified" style="display:none;">
            <i class="bi bi-patch-check-fill me-1"></i>Verified
          </span>
          <span id="unverifiedBadge" class="badge-status badge-unverified" style="display:none;">
            Unverified
          </span>
        </div>

        <div id="err_profile_image" class="field-error mt-2"></div>
        <div style="font-size:.72rem;color:var(--text-3);margin-top:.7rem;">
          JPG, PNG, WEBP · max 2 MB
        </div>

      </div>
    </div>

    <!-- ── Right: Fields ── -->
    <div class="col-lg-9">
      <div class="app-card">
        <div class="app-card-header">
          <span class="app-card-title">
            <i class="bi bi-person-fill me-2" style="color:var(--primary)"></i>
            Personal Details
          </span>
        </div>
        <div class="app-card-body">
          <div class="row g-3">

            <!-- Title -->
            <div class="col-md-2">
              <label class="form-label-custom">Title *</label>
              <select name="title" id="title" class="form-control-custom">
                <option value="">—</option>
                <?php foreach (['Mr','Mrs','Miss','Ms','Dr','Prof'] as $t): ?>
                  <option value="<?= $t ?>"><?= $t ?></option>
                <?php endforeach; ?>
              </select>
              <div class="field-error" id="err_title"></div>
            </div>

            <!-- First name -->
            <div class="col-md-4">
              <label class="form-label-custom">First Name *</label>
              <input type="text" name="first_name" id="first_name" class="form-control-custom">
              <div class="field-error" id="err_first_name"></div>
            </div>

            <!-- Middle name -->
            <div class="col-md-3">
              <label class="form-label-custom">Middle Name</label>
              <input type="text" name="middle_name" id="middle_name" class="form-control-custom">
              <div class="field-error" id="err_middle_name"></div>
            </div>

            <!-- Last name -->
            <div class="col-md-3">
              <label class="form-label-custom">Last Name *</label>
              <input type="text" name="last_name" id="last_name" class="form-control-custom">
              <div class="field-error" id="err_last_name"></div>
            </div>

            <!-- DOB -->
            <div class="col-md-4">
              <label class="form-label-custom">Date of Birth *</label>
              <input type="date" name="date_of_birth" id="date_of_birth" class="form-control-custom">
              <div class="field-error" id="err_date_of_birth"></div>
            </div>

            <!-- Mobile -->
            <div class="col-md-4">
              <label class="form-label-custom">Mobile *</label>
              <input type="tel" name="mobile_no" id="mobile_no" class="form-control-custom" readonly>
              <div class="field-error" id="err_mobile_no"></div>
            </div>

            <!-- Email (read-only) -->
            <div class="col-md-4">
              <label class="form-label-custom">Email</label>
              <input type="email" id="email" class="form-control-custom" readonly>
              <div style="font-size:.72rem;color:var(--text-3);margin-top:.25rem;">
                Email cannot be changed here.
              </div>
            </div>

          </div>
        </div>
      </div>

      <!-- Save / Cancel -->
      <div class="d-flex gap-3 justify-content-end mt-3">
        <a href="<?= APP_URL ?>/pages/dashboard.php" class="btn-app btn-outline-app">
          Cancel
        </a>
        <button type="submit" class="btn-app btn-primary-app" id="saveBtn">
          <i class="bi bi-floppy-fill"></i> Save Changes
        </button>
      </div>

    </div><!-- /col-lg-9 -->
  </div><!-- /row -->

</form>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>

function showAlert(type, message) {
    const $alert = $('#editAlert');
    $alert
        .removeClass('alert-success alert-danger')
        .addClass(type === 'success' ? 'alert-success' : 'alert-danger')
        .html(
            (type === 'success'
                ? '<i class="bi bi-check-circle-fill"></i> '
                : '<i class="bi bi-exclamation-triangle-fill"></i> ') + message
        )
        .show();
}

function clearFieldErrors() {
    $('.field-error').text('');
    $('.form-control-custom').removeClass('is-invalid');
}

function applyFieldErrors(errors) {
    clearFieldErrors();
    $.each(errors, function (field, msg) {
        $('#err_' + field).text(msg);
        $('#' + field).addClass('is-invalid');
    });
}

function setAvatar(user) {
    const $preview = $('#avatarPreview');
    if (user.profile_image_url) {
        $preview.html('<img src="' + user.profile_image_url +
            '" alt="Profile" style="width:110px;height:110px;border-radius:50%;object-fit:cover;border:3px solid var(--border);">');
    } else {
        $preview.html('<span id="avatarInitials">' + user.initials + '</span>');
    }
}

function populateForm(user) {
    $('#user_id').val(user.user_id);
    $('#title').val(user.title || '');
    $('#first_name').val(user.first_name || '');
    $('#middle_name').val(user.middle_name || '');
    $('#last_name').val(user.last_name || '');
    $('#date_of_birth').val(user.date_of_birth || '');
    $('#mobile_no').val(user.mobile_no || '');
    $('#email').val(user.email || '');

    $('#profileFullName').text(((user.first_name || '') + ' ' + (user.last_name || '')).trim());
    $('#profileEmail').text(user.email || '');

    if (parseInt(user.email_verified, 10) === 1) {
        $('#verifiedBadge').show();
        $('#unverifiedBadge').hide();
    } else {
        $('#verifiedBadge').hide();
        $('#unverifiedBadge').show();
    }

    setAvatar(user);
}

// ── Load user info ───────────────────────────────────────────────
function loadUserInfo() {
    const userId = $('#user_id').val();
    $.ajax({
        url: APP_URL + '/action/getUserInfo.php',
        method: 'GET',
        data: { user_id: userId },
        dataType: 'json'
    }).done(function (res) {
        if (res.success) {
            populateForm(res.data);
        } else {
            showAlert('danger', res.message || 'Unable to load profile.');
        }
    }).fail(function () {
        showAlert('danger', 'Unable to load profile. Please try again.');
    });
}

$(function () {
    loadUserInfo();

    // Image preview before upload
    $('#profileImageInput').on('change', function () {
        const file = this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function (e) {
            $('#avatarPreview').html(
                '<img src="' + e.target.result +
                '" style="width:110px;height:110px;border-radius:50%;object-fit:cover;border:3px solid var(--border);">'
            );
        };
        reader.readAsDataURL(file);
    });

    // Submit via AJAX
    $('#editProfileForm').on('submit', function (e) {
        e.preventDefault();

        $('#editAlert').hide();
        clearFieldErrors();

        const formData = new FormData(this);
        const $btn = $('#saveBtn');
        $btn.prop('disabled', true).html('<i class="bi bi-arrow-repeat spin"></i> Saving…');

        $.ajax({
            url: APP_URL + '/action/saveEditUser.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json'
        }).done(function (res) {
            if (res.statusCode == 200) {
                showAlert('success', res.message || 'Profile updated successfully!');
                if (res.data) {
                    populateForm(res.data);
                }
            } else if (res.errors) {
                applyFieldErrors(res.errors);
                showAlert('danger', 'Please fix the errors below before saving.');
            } else {
                showAlert('danger', res.message || 'Something went wrong.');
            }
        }).fail(function () {
            showAlert('danger', 'Something went wrong. Please try again.');
        }).always(function () {
            $btn.prop('disabled', false).html('<i class="bi bi-floppy-fill"></i> Save Changes');
        });
    });
});
</script>

<?php
$content = ob_get_clean();
require ROOT . '/layout/master.php';
?>