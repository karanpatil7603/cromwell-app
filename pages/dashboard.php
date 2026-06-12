<?php
define('ROOT', __DIR__ . '/..');
require ROOT . '/config/database.php';
require ROOT . '/core/DB.php';
require ROOT . '/core/Auth.php';
require ROOT . '/core/helpers.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$authUser = Auth::requireLogin();
$stats = DB::row("
    SELECT
        COUNT(*)                                                          AS total,
        COUNT(*) FILTER (WHERE is_active      = 1)                      AS active,
        COUNT(*) FILTER (WHERE is_active      = 0)                      AS inactive,
        COUNT(*) FILTER (WHERE email_verified = '1')                    AS verified,
        COUNT(*) FILTER (WHERE added_date > NOW() - INTERVAL '30 days') AS new_this_month
    FROM user_master
");
$hour     = (int) date('G');
$greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
$fullName = trim(($authUser['title'] ?? '') . ' ' . ($authUser['first_name'] ?? '') . ' ' . ($authUser['last_name'] ?? ''));
$initials = strtoupper(substr($authUser['first_name'] ?? 'U', 0, 1) . substr($authUser['last_name'] ?? '', 0, 1));
$pageTitle  = 'Dashboard';
$activePage = 'dashboard';
$breadcrumb = ['Dashboard'];
$extraHead = '
  <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
';
ob_start();
?>
<div class="welcome-banner mb-4">
  <div class="d-flex align-items-center gap-3">
    <div class="avatar-circle avatar-lg"><?= htmlspecialchars($initials) ?></div>
    <div>
      <div class="wb-greeting"><?= $greeting ?>, <?= htmlspecialchars($authUser['first_name']) ?> 👋</div>
      <div class="wb-name"><?= htmlspecialchars($fullName) ?></div>
      <div class="wb-pills mt-2">
        <span class="wb-pill pill-online">
          <i class="bi bi-circle-fill" style="font-size:.4rem"></i> Online
        </span>
        <span class="wb-pill">
          <i class="bi bi-calendar3"></i> <?= date('D, d M Y') ?>
        </span>
        <span class="wb-pill">
          <i class="bi bi-clock"></i> <span id="liveClock">--:--</span>
        </span>
      </div>
    </div>
  </div>
</div>

<!-- ═══ STAT CARDS ════════════════════════════════════════════════ -->
<div class="stat-grid mb-4">
  <div class="stat-card">
    <div class="stat-icon violet"><i class="bi bi-people-fill"></i></div>
    <div>
      <div class="stat-value"><?= number_format($stats['total']) ?></div>
      <div class="stat-label">Total Users</div>
      <div class="stat-sub">All accounts</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon green"><i class="bi bi-person-check-fill"></i></div>
    <div>
      <div class="stat-value"><?= number_format($stats['active']) ?></div>
      <div class="stat-label">Active</div>
      <div class="stat-sub">Enabled accounts</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon amber"><i class="bi bi-patch-check-fill"></i></div>
    <div>
      <div class="stat-value"><?= number_format($stats['verified']) ?></div>
      <div class="stat-label">Verified</div>
      <div class="stat-sub">Email confirmed</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon blue"><i class="bi bi-person-plus-fill"></i></div>
    <div>
      <div class="stat-value"><?= number_format($stats['new_this_month']) ?></div>
      <div class="stat-label">New This Month</div>
      <div class="stat-sub">Last 30 days</div>
    </div>
  </div>
</div>

<!-- ═══ USER DATA TABLE ═══════════════════════════════════════════ -->
<div class="app-card mb-4">
  <div class="app-card-header">
    <span class="app-card-title">
      <i class="bi bi-people-fill me-2 text-primary"></i>All Users
    </span>
    <a href="<?= APP_URL ?>/pages/register.php" class="btn-app btn-primary-app btn-sm-app">
      <i class="bi bi-person-plus"></i> Add User
    </a>
  </div>
  <div class="app-card-body p-0">
    <div class="table-responsive">
      <table id="usersTable" class="app-table" style="width:100%">
        <thead>
          <tr>
            <th>#</th>
            <th>User</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>Date of Birth</th>
            <th>Status</th>
            <th>Verified</th>
            <th>Added</th>
            <th>Action</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</div>

<!-- DataTables JS (jQuery already loaded in <head> by master.php) -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script>
// ── Helpers ───────────────────────────────────────────────────────
function escHtml(str) {
  return $('<div>').text(str || '').html();
}

function formatDate(val) {
  if (!val) return '—';
  return String(val).split('T')[0].split(' ')[0];
}

// ── Live clock ────────────────────────────────────────────────────
function updateClock() {
  $('#liveClock').text(
    new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
  );
}
updateClock();
setInterval(updateClock, 1000);

// ── DataTable ─────────────────────────────────────────────────────
$(document).ready(function () {

  $('#usersTable').DataTable({

    ajax: {
      url:     APP_URL + '/action/getUser.php',
      type:    'GET',
      dataSrc: 'data',
      error: function () {
        $('#usersTable_wrapper').prepend(
          '<div class="alert alert-danger m-3">' +
            '<i class="bi bi-exclamation-triangle me-2"></i>' +
            'Failed to load users. Please refresh.' +
          '</div>'
        );
      }
    },

    columns: [
      {
        data: null, orderable: false, searchable: false, width: '40px',
        render: function (data, type, row, meta) {
          return '<span class="text-muted" style="font-size:.8rem;">' + (meta.row + 1) + '</span>';
        }
      },
      {
        data: null,
        render: function (data, type, row) {
          const initials = (
            (row.first_name || 'U').charAt(0) +
            (row.last_name  || '').charAt(0)
          ).toUpperCase();
          const name = escHtml(
            [row.title, row.first_name, row.middle_name || '', row.last_name]
              .map(s => (s || '').trim()).filter(Boolean).join(' ')
          );
          return `<div class="d-flex align-items-center gap-2">
                    <div class="avatar-circle avatar-xs">${initials}</div>
                    <div>
                      <div style="font-weight:600;font-size:.85rem;">${name}</div>
                      <div style="font-size:.72rem;color:var(--text-3);">#${row.user_id}</div>
                    </div>
                  </div>`;
        }
      },
      {
        data: 'email',
        render: val => `<span style="font-size:.83rem;">${escHtml(val)}</span>`
      },
      {
        data: 'mobile_no',
        render: val => `<span style="font-size:.83rem;">${escHtml(val || '—')}</span>`
      },
      {
        data: 'date_of_birth',
        render: val => `<span style="font-size:.83rem;">${formatDate(val)}</span>`
      },
      {
        data: 'is_active', searchable: false,
        render: val => parseInt(val) === 1
          ? '<span class="badge-status badge-active">Active</span>'
          : '<span class="badge-status badge-inactive">Inactive</span>'
      },
      {
        data: 'email_verified', searchable: false,
        render: val => parseInt(val) === 1
          ? '<span class="badge-status badge-verified"><i class="bi bi-patch-check-fill me-1"></i>Yes</span>'
          : '<span class="badge-status badge-unverified">No</span>'
      },
      {
        data: 'added_date',
        render: val => `<span style="font-size:.8rem;color:var(--text-3);">${formatDate(val)}</span>`
      },
      {
        // Edit button — passes user_id to edit.php
        data: 'user_id', orderable: false, searchable: false, width: '80px',
        render: function (val) {
          return `<a href="${APP_URL}/pages/edit.php?user_id=${val}"
                     class="btn-app btn-outline-app btn-sm-app">
                    <i class="bi bi-pencil"></i> Edit
                  </a>`;
        }
      }
    ],

    order:      [[7, 'desc']],
    pageLength: 10,
    lengthMenu: [5, 10, 25, 50],
    responsive: true,

    language: {
      search:            '',
      searchPlaceholder: 'Search users…',
      lengthMenu:        'Show _MENU_ entries',
      info:              'Showing _START_–_END_ of _TOTAL_ users',
      infoEmpty:         'No users found',
      emptyTable:        'No users in the system yet.',
      paginate: {
        previous: '<i class="bi bi-chevron-left"></i>',
        next:     '<i class="bi bi-chevron-right"></i>'
      }
    }

  });

});
</script>

<?php
$content = ob_get_clean();
require ROOT . '/layout/master.php';
?>