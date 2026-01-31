<?php
require __DIR__.'/config.php';
if (is_logged_in()) { header('Location: ' . base_url()); exit; }
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $pwd = $_POST['password'] ?? '';
    $pdo = db_connect();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email=? AND active=1 LIMIT 1');
    $stmt->execute([$email]);
    $u = $stmt->fetch();
    if ($u && verify_password($pwd, $u['password'])) {
        unset($u['password']);
        $_SESSION['user'] = $u;
        // Redirect admins straight to the admin dashboard
        if (!empty($u['role']) && $u['role'] === 'admin') {
            header('Location: ' . base_url('admin/')); exit;
        }
        header('Location: ' . base_url()); exit;
    } else {
        $error = 'Email atau password salah, atau akun tidak aktif.';
    }
}
require __DIR__.'/_header.php';
?>
<div class="login-wrap">
    <div class="login-card">
                    <div class="login-logo">
                        <?php
                        // try common extensions so we use whichever exists (png/jpg/jpeg/gif)
                        $logoUrl = null;
                        foreach (['png','jpg','jpeg','gif'] as $ext) {
                            if (file_exists(__DIR__."/img/logo_hmi.$ext")) {
                                $logoUrl = BASE_PATH . '/img/logo_hmi.' . $ext;
                                break;
                            }
                        }
                        if ($logoUrl): ?>
                            <div class="login-badge"><img src="<?=htmlspecialchars($logoUrl)?>" alt="logo"></div>
                        <?php else: ?>
                            <h2>HMI Adiwangsa Jambi</h2>
                        <?php endif; ?>
                        <div class="login-sub"><strong>WEBSITE HMI ADIWANGSA JAMBI</strong></div>
                        <div class="login-top">Selamat datang — silakan masuk menggunakan akun Anda</div>
                    </div>
        <?php if ($error): ?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif; ?>
        <form method="post" novalidate>
            <div class="input-group">
                <label for="email">Email</label>
                <input id="email" type="text" name="email" required placeholder="you@domain.com">
            </div>
            <div class="input-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required placeholder="Masukkan password">
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between;margin-top:8px">
                <button class="btn" type="submit">Masuk</button>
                <a class="btn-ghost" href="#">Bantuan</a>
            </div>
        </form>
        <p class="help">Gunakan akun yang diberikan oleh pengurus. Hubungi admin jika lupa password.</p>
    </div>
</div>

<?php require __DIR__.'/_footer.php'; ?>

<!-- background slideshow elements -->
    <div class="bg-slideshow" id="bgSlideshow">
        <div class="bg-slide" data-src="<?= htmlspecialchars(BASE_PATH) ?>/img/gmbr_1.jpeg" style="background-image:url('<?= htmlspecialchars(BASE_PATH) ?>/img/gmbr_1.jpeg')"></div>
        <div class="bg-slide" data-src="<?= htmlspecialchars(BASE_PATH) ?>/img/gmbr_2.jpeg" style="background-image:url('<?= htmlspecialchars(BASE_PATH) ?>/img/gmbr_2.jpeg')"></div>
        <div class="bg-slide" data-src="<?= htmlspecialchars(BASE_PATH) ?>/img/gmbr_3.jpeg" style="background-image:url('<?= htmlspecialchars(BASE_PATH) ?>/img/gmbr_3.jpeg')"></div>
    </div>
    <div class="bg-overlay"></div>

    <script>
    // simple slideshow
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
