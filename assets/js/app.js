// assets/js/app.js

/* ── Sidebar toggle ─────────────────────────────────────── */
const sidebar  = document.getElementById('appSidebar');
const overlay  = document.getElementById('sidebarOverlay');
const toggleBtn = document.getElementById('sidebarToggle');
const closeBtn  = document.getElementById('sidebarClose');

function openSidebar() {
  sidebar?.classList.add('open');
  overlay?.classList.add('active');
  document.body.style.overflow = 'hidden';
}
function closeSidebar() {
  sidebar?.classList.remove('open');
  overlay?.classList.remove('active');
  document.body.style.overflow = '';
}

toggleBtn?.addEventListener('click', () => {
  sidebar?.classList.contains('open') ? closeSidebar() : openSidebar();
});
closeBtn?.addEventListener('click', closeSidebar);
overlay?.addEventListener('click', closeSidebar);

/* ── Password visibility toggle ─────────────────────────── */
document.querySelectorAll('.pw-toggle').forEach(btn => {
  btn.addEventListener('click', () => {
    const input = btn.closest('.pw-wrap').querySelector('input');
    const isText = input.type === 'text';
    input.type = isText ? 'password' : 'text';
    btn.querySelector('i').className = isText ? 'bi bi-eye' : 'bi bi-eye-slash';
  });
});

/* ── Avatar preview on file pick ────────────────────────── */
const avatarInput = document.getElementById('avatarInput');
avatarInput?.addEventListener('change', () => {
  const file = avatarInput.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = e => {
    const preview = document.getElementById('avatarPreview');
    if (preview) {
      preview.src = e.target.result;
      preview.style.display = 'block';
    }
    const initDiv = document.getElementById('avatarInitials');
    if (initDiv) initDiv.style.display = 'none';
  };
  reader.readAsDataURL(file);
});

/* ── Field error clear on input ─────────────────────────── */
document.querySelectorAll('.form-control-custom').forEach(el => {
  el.addEventListener('input', () => {
    el.classList.remove('is-invalid');
    const err = el.closest('.mb-3, .field-wrap')?.querySelector('.field-error');
    if (err) err.classList.remove('show');
  });
});

/* ── Auto-dismiss flash alerts ──────────────────────────── */
document.querySelectorAll('.app-alert.show').forEach(el => {
  setTimeout(() => el.classList.remove('show'), 5000);
});

/* ── Live clock in welcome banner ───────────────────────── */
const clockEl = document.getElementById('liveClock');
if (clockEl) {
  const tick = () => {
    const now = new Date();
    clockEl.textContent = now.toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' });
  };
  tick(); setInterval(tick, 1000);
}
