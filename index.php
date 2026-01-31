<?php
require __DIR__.'/config.php';
$bodyClass = 'has-bg-slideshow';
require __DIR__.'/_header.php';

if (!is_logged_in()) {
    header('Location: /hmi.adiwangsaa/login.php'); exit;
}

$user = current_user();
?>
<div class="hero-hero">
  <div class="hero-inner" role="banner" aria-labelledby="hero-title">
    <h1 id="hero-title">SELAMAT DATANG DI WEBSITE</h1>
    <h2>HMI KOMISARIAT ADIWANGSA JAMBI</h2>
    <p class="hero-sub"><span class="hero-icon" aria-hidden="true">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
          <rect x="3" y="4" width="18" height="16" rx="2" stroke="#14522e" stroke-width="1.4" fill="#fff" />
          <path d="M16 2v4M8 2v4" stroke="#14522e" stroke-width="1.4" stroke-linecap="round" />
        </svg>
      </span> Selamat datang, <?=htmlspecialchars($user['name'])?> — kelola dan pantau kegiatan dengan mudah.</p>
  </div>
</div>

<?php
// show latest announcements
$pdo = db_connect();
$ann = $pdo->query('SELECT * FROM announcements ORDER BY created_at DESC LIMIT 5')->fetchAll();
if ($ann):
?>
<section>
  <h3>Pengumuman terbaru</h3>
  <ul>
  <?php foreach($ann as $a): ?>
    <li><strong><?=htmlspecialchars($a['title'])?></strong> — <?=htmlspecialchars(substr($a['content'],0,120))?></li>
  <?php endforeach; ?>
  </ul>
</section>
<?php endif; ?>

<?php require __DIR__.'/_footer.php'; ?>

<!-- background slideshow elements (same as login page) -->
  <div class="bg-slideshow" id="bgSlideshow">
      <div class="bg-slide" data-src="<?= htmlspecialchars(BASE_PATH) ?>/img/gmbr_1.jpeg" style="background-image:url('<?= htmlspecialchars(BASE_PATH) ?>/img/gmbr_1.jpeg')"></div>
      <div class="bg-slide" data-src="<?= htmlspecialchars(BASE_PATH) ?>/img/gmbr_2.jpeg" style="background-image:url('<?= htmlspecialchars(BASE_PATH) ?>/img/gmbr_2.jpeg')"></div>
      <div class="bg-slide" data-src="<?= htmlspecialchars(BASE_PATH) ?>/img/gmbr_3.jpeg" style="background-image:url('<?= htmlspecialchars(BASE_PATH) ?>/img/gmbr_3.jpeg')"></div>
  </div>
  <div class="bg-overlay"></div>

  <script>
  // simple slideshow (copied from login.php)
  (function(){
    const slides = Array.from(document.querySelectorAll('.bg-slide'));
    if (!slides.length) return;
    let idx = 0; slides[idx].classList.add('visible');
    setInterval(()=>{
      slides[idx].classList.remove('visible');
      idx = (idx+1) % slides.length;
      slides[idx].classList.add('visible');
    }, 4500);
  })();
  </script>
