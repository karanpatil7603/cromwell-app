<?php // layout/master.php ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle ?? 'Page') ?> · <?= APP_NAME ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= APP_URL ?>/assets/css/style.css" rel="stylesheet">

  <!-- jQuery first — must be in <head> so page scripts can depend on it -->
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
  <?php if (!empty($extraHead)) echo $extraHead; ?>
</head>
<body>

<?php require __DIR__ . '/header.php'; ?>

<div class="app-wrapper">
  <?php require __DIR__ . '/sidebar.php'; ?>
  <div class="main-panel" id="mainPanel">

    <div class="page-titlebar">
      <div>
        <h1 class="page-title"><?= htmlspecialchars($pageTitle ?? '') ?></h1>
        <?php if (!empty($breadcrumb)): ?>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb app-breadcrumb">
            <li class="breadcrumb-item">
              <a href="<?= APP_URL ?>/pages/dashboard.php">Home</a>
            </li>
            <?php foreach ($breadcrumb as $bc): ?>
            <li class="breadcrumb-item active"><?= htmlspecialchars($bc) ?></li>
            <?php endforeach; ?>
          </ol>
        </nav>
        <?php endif; ?>
      </div>
      <?php if (!empty($titleAction)): ?>
        <div><?= $titleAction ?></div>
      <?php endif; ?>
    </div>

    <div class="content-area">
      <?= $content ?? '' ?>
    </div>

    <?php require __DIR__ . '/footer.php'; ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>const APP_URL = '<?= APP_URL ?>';</script>
<script src="<?= APP_URL ?>/assets/js/app.js"></script>
</body>
</html>