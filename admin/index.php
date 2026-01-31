<?php
require __DIR__.'/../config.php';
require __DIR__.'/../_header.php';
require_login();
if (current_user()['role'] !== 'admin') { echo '<p>Access denied</p>'; exit; }
?>
<div class="admin-hero" role="banner" aria-hidden="false">
  <div class="admin-hero-overlay"></div>
  <div class="admin-hero-inner">
    <div class="admin-hero-left">
      <span class="admin-hero-badge">DASHBOARD</span>
      <h1 class="admin-hero-title">Admin Dashboard</h1>
      <p class="admin-hero-sub">Kelola anggota, kegiatan, absensi, pengumuman, laporan, dan dokumentasi</p>
    </div>
  </div>
</div>
<nav class="dashboard-grid" aria-label="Admin tools">
  <a class="dashboard-tile" href="<?= htmlspecialchars(BASE_PATH) ?>/admin/anggota.php">
    <span class="tile-icon" aria-hidden="true">
      <svg width="48" height="48" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="8" r="3" stroke="#14522e" stroke-width="1.6"/><path d="M4 20c1.8-4 8.2-4 16 0" stroke="#14522e" stroke-width="1.6" stroke-linecap="round"/></svg>
    </span>
    <span class="tile-label">Kelola Data Anggota</span>
  </a>
  <a class="dashboard-tile" href="<?= htmlspecialchars(BASE_PATH) ?>/admin/kegiatan.php">
    <span class="tile-icon" aria-hidden="true">
      <svg width="48" height="48" viewBox="0 0 24 24" fill="none"><rect x="3" y="4" width="18" height="14" rx="2" stroke="#14522e" stroke-width="1.6"/></svg>
    </span>
    <span class="tile-label">Kelola Kegiatan</span>
  </a>
  <a class="dashboard-tile" href="<?= htmlspecialchars(BASE_PATH) ?>/admin/absensi.php">
    <span class="tile-icon" aria-hidden="true">
      <svg width="48" height="48" viewBox="0 0 24 24" fill="none"><path d="M3 7h18M7 3v4" stroke="#14522e" stroke-width="1.6" stroke-linecap="round"/></svg>
    </span>
    <span class="tile-label">Kelola Absensi</span>
  </a>
  <a class="dashboard-tile" href="<?= htmlspecialchars(BASE_PATH) ?>/admin/pengumuman.php">
    <span class="tile-icon" aria-hidden="true">
      <svg width="48" height="48" viewBox="0 0 24 24" fill="none"><path d="M4 6h16v10H4z" stroke="#14522e" stroke-width="1.6"/><path d="M8 10h8" stroke="#14522e" stroke-width="1.6"/></svg>
    </span>
    <span class="tile-label">Kelola Pengumuman</span>
  </a>
  <a class="dashboard-tile" href="<?= htmlspecialchars(BASE_PATH) ?>/admin/laporan.php">
    <span class="tile-icon" aria-hidden="true">
      <svg width="48" height="48" viewBox="0 0 24 24" fill="none"><path d="M4 6h16v12H4z" stroke="#14522e" stroke-width="1.6"/><path d="M8 10h8" stroke="#14522e" stroke-width="1.6"/></svg>
    </span>
    <span class="tile-label">Laporan</span>
  </a>
  <a class="dashboard-tile" href="<?= htmlspecialchars(BASE_PATH) ?>/admin/dokumentasi.php">
    <span class="tile-icon" aria-hidden="true">
      <svg width="48" height="48" viewBox="0 0 24 24" fill="none"><path d="M4 3h16v18H4z" stroke="#14522e" stroke-width="1.6"/><path d="M8 7h8M8 11h8M8 15h6" stroke="#14522e" stroke-width="1.6" stroke-linecap="round"/></svg>
    </span>
    <span class="tile-label">Kelola Dokumentasi</span>
  </a>
</nav>

<?php require __DIR__.'/../_footer.php'; ?>

<script>
// Slideshow untuk background image di .admin-hero
(function(){
  const heroEl = document.querySelector('.admin-hero');
  if (!heroEl) return;
  
  const images = [
    '<?= htmlspecialchars(BASE_PATH) ?>/img/gmbr_1.jpeg',
    '<?= htmlspecialchars(BASE_PATH) ?>/img/gmbr_2.jpeg',
    '<?= htmlspecialchars(BASE_PATH) ?>/img/gmbr_3.jpeg'
  ];
  
  let idx = 0;
  heroEl.style.backgroundImage = 'url(' + images[idx] + ')';
  
  setInterval(()=>{
    idx = (idx + 1) % images.length;
    heroEl.style.backgroundImage = 'url(' + images[idx] + ')';
  }, 4500);
})();
</script>
