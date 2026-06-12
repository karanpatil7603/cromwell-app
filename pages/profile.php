<?php
define('ROOT', __DIR__ . '/..');
require ROOT . '/config/database.php';
require ROOT . '/core/DB.php';
require ROOT . '/core/Auth.php';
require ROOT . '/core/helpers.php';

$authUser = Auth::required();
$pageTitle  = 'My Profile';
$activePage = 'profile';
$breadcrumb = ['My Profile'];
$titleAction = '<a href="' . APP_URL . '/pages/edit.php" class="btn-app btn-primary-app btn-sm-app"><i class="bi bi-pencil"></i> Edit Profile</a>';
ob_start(); ?>
<div class="profile-hero mb-4">
  <?= avatarTag($authUser, 'xl') ?>
  <div style="position:relative;z-index:1;">
    <div class="ph-name"><?= h($authUser['title'] . ' ' . $authUser['forenames'] . ' ' . $authUser['surname']) ?></div>
    <div class="ph-email"><i class="bi bi-envelope-fill me-1"></i><?= h($authUser['email']) ?></div>
    <div class="d-flex gap-2 flex-wrap">
      <span class="ph-badge"><i class="bi bi-person-badge"></i> <?= h(ucfirst($authUser['role'])) ?></span>
      <span class="ph-badge"><i class="bi bi-bar-chart"></i> <?= $authUser['login_count'] ?> logins</span>
      <?php if ($authUser['city']): ?>
      <span class="ph-badge"><i class="bi bi-geo-alt"></i> <?= h($authUser['city']) ?></span>
      <?php endif; ?>
      <span class="ph-badge"><i class="bi bi-calendar3"></i> Joined <?= niceDate($authUser['created_at']) ?></span>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-md-6">
    <div class="app-card">
      <div class="app-card-header">
        <span class="app-card-title"><i class="bi bi-person-fill me-2" style="color:var(--primary)"></i>Personal Information</span>
      </div>
      <div class="app-card-body">
        <?php $personal = [
          ['Title',         $authUser['title']],
          ['Forenames',     $authUser['forenames']],
          ['Surname',       $authUser['surname']],
          ['Date of Birth', niceDate($authUser['dob'])],
          ['Gender',        ucfirst($authUser['gender'] ?? '—')],
        ]; foreach ($personal as [$l,$v]): ?>
        <div class="profile-field-row">
          <div class="pf-label"><?= $l ?></div>
          <div class="pf-value"><?= h($v ?: '—') ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="app-card">
      <div class="app-card-header">
        <span class="app-card-title"><i class="bi bi-telephone-fill me-2" style="color:var(--accent)"></i>Contact Details</span>
      </div>
      <div class="app-card-body">
        <?php $contact = [
          ['Email',       $authUser['email']],
          ['Mobile',      $authUser['mobile_phone']],
          ['Other Phone', $authUser['other_phone']],
          ['City',        $authUser['city']],
          ['Country',     $authUser['country_name']],
        ]; foreach ($contact as [$l,$v]): ?>
        <div class="profile-field-row">
          <div class="pf-label"><?= $l ?></div>
          <div class="pf-value"><?= h($v ?: '—') ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Address -->
  <div class="col-md-6">
    <div class="app-card">
      <div class="app-card-header">
        <span class="app-card-title"><i class="bi bi-geo-alt-fill me-2" style="color:var(--danger)"></i>Address</span>
      </div>
      <div class="app-card-body">
        <?php $addr = [
          ['Line 1',       $authUser['address_line1']],
          ['Line 2',       $authUser['address_line2']],
          ['City',         $authUser['city']],
          ['State/Region', $authUser['state_region']],
          ['Postcode',     $authUser['postcode']],
          ['Country',      $authUser['country_name']],
        ]; foreach ($addr as [$l,$v]): ?>
        <div class="profile-field-row">
          <div class="pf-label"><?= $l ?></div>
          <div class="pf-value"><?= h($v ?: '—') ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Account -->
  <div class="col-md-6">
    <div class="app-card">
      <div class="app-card-header">
        <span class="app-card-title"><i class="bi bi-shield-fill me-2" style="color:var(--warning)"></i>Account Info</span>
      </div>
      <div class="app-card-body">
        <?php $acct = [
          ['Role',        ucfirst($authUser['role'])],
          ['Status',      $authUser['is_active'] ? '✅ Active' : '❌ Inactive'],
          ['Last Login',  niceDatetime($authUser['last_login_at'])],
          ['Login Count', $authUser['login_count'] . ' times'],
          ['Member Since',niceDate($authUser['created_at'])],
          ['Last Updated',niceDatetime($authUser['updated_at'])],
        ]; foreach ($acct as [$l,$v]): ?>
        <div class="profile-field-row">
          <div class="pf-label"><?= $l ?></div>
          <div class="pf-value"><?= h($v ?: '—') ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Bio -->
  <?php if ($authUser['bio']): ?>
  <div class="col-12">
    <div class="app-card">
      <div class="app-card-header">
        <span class="app-card-title"><i class="bi bi-chat-quote-fill me-2" style="color:var(--info)"></i>About Me</span>
      </div>
      <div class="app-card-body">
        <p style="margin:0;line-height:1.8;color:var(--text-2);"><?= nl2br(h($authUser['bio'])) ?></p>
      </div>
    </div>
  </div>
  <?php endif; ?>

</div>

<?php
$content = ob_get_clean();
require ROOT . '/layout/master.php';
?>
