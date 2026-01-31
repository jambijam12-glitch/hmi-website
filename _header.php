<?php
if (!defined('APP_INIT')) define('APP_INIT',true);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>HMI Adiwangsa</title>
  <link rel="stylesheet" href="<?= htmlspecialchars(BASE_PATH) ?>/style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
</head>
<?php
// Allow pages to set a $bodyClass before including header
$bodyClass = $bodyClass ?? '';
?>
<body<?= $bodyClass ? ' class="'.htmlspecialchars($bodyClass).'"' : '' ?>>
  <header class="top">
    <?php
    // detect header logo in img/ (common extensions)
    $headerLogo = null;
    foreach (['png','jpg','jpeg','gif'] as $ext) {
      if (file_exists(__DIR__ . "/img/logo_hmi.$ext")) {
        $headerLogo = BASE_PATH . '/img/logo_hmi.' . $ext;
        break;
      }
    }
    ?>
    <div class="container">
      <div class="site-brand">
        <?php if ($headerLogo): ?>
          <img src="<?=htmlspecialchars($headerLogo)?>" alt="HMI logo" class="site-brand-logo">
        <?php endif; ?>
        <h1>HMI Komisariat Adiwangsa Jambi</h1>
      </div>
      <button class="nav-toggle" aria-expanded="false" aria-controls="main-nav" aria-label="Toggle navigation">☰</button>
      <nav id="main-nav">
        <?php if (is_logged_in()): ?>
          <?php if (current_user()['role']==='admin'): ?>
            <a href="<?= htmlspecialchars(BASE_PATH) ?>/admin/">Dashboard</a>
            <a href="<?= htmlspecialchars(BASE_PATH) ?>/admin/anggota.php">Anggota</a>
            <a href="<?= htmlspecialchars(BASE_PATH) ?>/admin/kegiatan.php">Kegiatan</a>
            <a href="<?= htmlspecialchars(BASE_PATH) ?>/admin/absensi.php">Absensi</a>
            <a href="<?= htmlspecialchars(BASE_PATH) ?>/admin/dokumentasi.php">Dokumentasi</a>
            <a href="<?= htmlspecialchars(BASE_PATH) ?>/admin/pengumuman.php">Pengumuman</a>
          <?php else: ?>
            <a href="<?= htmlspecialchars(BASE_PATH) ?>/member/">Dashboard</a>
            <a href="<?= htmlspecialchars(BASE_PATH) ?>/member/index.php">Anggota</a>
            <a href="<?= htmlspecialchars(BASE_PATH) ?>/member/kegiatan.php">Kegiatan</a>
            <a href="<?= htmlspecialchars(BASE_PATH) ?>/member/absensi.php">Absensi</a>
            <a href="<?= htmlspecialchars(BASE_PATH) ?>/member/profile.php">Profil</a>
          <?php endif; ?>
          <a href="<?= htmlspecialchars(BASE_PATH) ?>/logout.php" title="Logout" aria-label="Logout" class="nav-logout">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-log-out" style="vertical-align:middle;">
              <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
              <polyline points="16 17 21 12 16 7"></polyline>
              <line x1="21" y1="12" x2="9" y2="12"></line>
            </svg>
          </a>
        <?php else: ?>
          
        <?php endif; ?>
      </nav>
    </div>
  </header>
  <script>
  // small nav toggle for mobile
  (function(){
    const btn = document.querySelector('.nav-toggle');
    const nav = document.getElementById('main-nav');
    if (!btn || !nav) return;
    btn.addEventListener('click', ()=>{
      const open = nav.classList.toggle('open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  })();
  </script>
  <main class="container">
