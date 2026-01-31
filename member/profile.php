<?php
require __DIR__.'/../config.php'; require_login();
$pdo = db_connect(); $uid = current_user()['id'];
if ($_SERVER['REQUEST_METHOD']==='POST'){
    if (!empty($_POST['password'])){
        $hash = hash_password($_POST['password']);
        $pdo->prepare('UPDATE users SET password=? WHERE id=?')->execute([$hash,$uid]);
        echo '<div style="color:green">Password diubah</div>';
        // update session copy
        $stmt=$pdo->prepare('SELECT * FROM users WHERE id=?'); $stmt->execute([$uid]); $u=$stmt->fetch(); unset($u['password']); $_SESSION['user']=$u;
    }
}
require __DIR__.'/../_header.php';
$stmt=$pdo->prepare('SELECT id,name,email,role,active,created_at FROM users WHERE id=?'); $stmt->execute([$uid]); $me=$stmt->fetch();
?>
<h2>Profil Saya</h2>
<table>
  <tr><th>Nama</th><td><?=htmlspecialchars($me['name'])?></td></tr>
  <tr><th>Email</th><td><?=htmlspecialchars($me['email'])?></td></tr>
  <tr><th>Role</th><td><?=htmlspecialchars($me['role'])?></td></tr>
  <tr><th>Status</th><td><?= $me['active'] ? 'Aktif':'Nonaktif' ?></td></tr>
</table>
<h3>Ubah Password</h3>
<form method="post">
  <div class="form-row"><label>Password baru</label><input type="password" name="password" required></div>
  <div class="form-row"><button class="btn" type="submit">Ubah</button></div>
</form>

<?php require __DIR__.'/../_footer.php';
