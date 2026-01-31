<?php
require __DIR__.'/../config.php';
require_login(); if (current_user()['role'] !== 'admin') { echo 'Access denied'; exit; }
$pdo = db_connect();
$action = $_GET['action'] ?? '';
if ($action === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $pdo->prepare('DELETE FROM users WHERE id=?')->execute([$id]);
    header('Location: /hmi.adiwangsaa/admin/anggota.php'); exit;
}
if ($action === 'toggle' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $u = $pdo->prepare('SELECT active FROM users WHERE id=?')->execute([$id]);
    $row = $pdo->prepare('SELECT active FROM users WHERE id=?')->execute([$id]);
    $stmt = $pdo->prepare('SELECT active FROM users WHERE id=?'); $stmt->execute([$id]); $r = $stmt->fetch();
    $new = $r && $r['active'] ? 0 : 1;
    $pdo->prepare('UPDATE users SET active=? WHERE id=?')->execute([$new,$id]);
    header('Location: /hmi.adiwangsaa/admin/anggota.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $address = $_POST['address'] ?? '';
    $faculty = $_POST['faculty'] ?? '';
    $level = $_POST['level'] ?? '';
    $year = !empty($_POST['year']) ? (int)$_POST['year'] : null;
    $password = $_POST['password'] ?: null;
    if (!empty($_POST['id'])) {
        $id = (int)$_POST['id'];
        if ($password) {
            $hash = hash_password($password);
            $pdo->prepare('UPDATE users SET name=?,email=?,role=?,address=?,faculty=?,level=?,year=?,password=? WHERE id=?')->execute([$name,$email,$role,$address,$faculty,$level,$year,$hash,$id]);
        } else {
            $pdo->prepare('UPDATE users SET name=?,email=?,role=?,address=?,faculty=?,level=?,year=? WHERE id=?')->execute([$name,$email,$role,$address,$faculty,$level,$year,$id]);
        }
    } else {
        $hash = hash_password($password ?: 'password');
        $pdo->prepare('INSERT INTO users (name,email,password,role,address,faculty,level,year,active) VALUES (?,?,?,?,?,?,?,?,1)')->execute([$name,$email,$hash,$role,$address,$faculty,$level,$year]);
    }
    header('Location: /hmi.adiwangsaa/admin/anggota.php'); exit;
}

require __DIR__.'/../_header.php';

// list
$members = $pdo->query('SELECT id,name,email,role,address,faculty,level,year,active,created_at FROM users ORDER BY created_at DESC')->fetchAll();
?>
<h2>Kelola Data Anggota</h2>
<p>
  <a class="btn" href="/hmi.adiwangsaa/admin/">Kembali ke Dashboard</a>
  <a class="btn" href="/hmi.adiwangsaa/admin/anggota.php?action=add">Tambah Anggota</a>
</p>
<?php if(isset($_GET['action']) && $_GET['action']==='add' || isset($_GET['action']) && $_GET['action']==='edit'): 
    $edit = null;
    if ($_GET['action']==='edit' && isset($_GET['id'])) { $stmt=$pdo->prepare('SELECT * FROM users WHERE id=?'); $stmt->execute([(int)$_GET['id']]); $edit=$stmt->fetch(); }
?>
<h3><?= $_GET['action']==='edit' ? 'Ubah' : 'Tambah' ?> Anggota</h3>
<form method="post">
  <input type="hidden" name="id" value="<?= $edit['id'] ?? ''?>">
  <div class="form-row"><label>Nama</label><input type="text" name="name" value="<?=htmlspecialchars($edit['name'] ?? '')?>" required></div>
  <div class="form-row"><label>Email</label><input type="text" name="email" value="<?=htmlspecialchars($edit['email'] ?? '')?>" required></div>  <div class="form-row"><label>Alamat</label><input type="text" name="address" value="<?=htmlspecialchars($edit['address'] ?? '')?>"></div>
  <div class="form-row"><label>Fakultas</label><input type="text" name="faculty" value="<?=htmlspecialchars($edit['faculty'] ?? '')?>"></div>
  <div class="form-row"><label>Jenjang</label><input type="text" name="level" value="<?=htmlspecialchars($edit['level'] ?? '')?>"></div>
  <div class="form-row"><label>Tahun</label><input type="number" name="year" min="1900" max="2100" value="<?=htmlspecialchars($edit['year'] ?? '')?>"></div>  <div class="form-row"><label>Role</label><select name="role"><option value="member">Member</option><option value="admin" <?=isset($edit['role']) && $edit['role']=='admin' ? 'selected' : ''?>>Admin</option></select></div>
  <div class="form-row"><label>Password (kosongkan jika tidak diubah)</label><input type="password" name="password"></div>
  <div class="form-row">
    <button class="btn" type="submit">Simpan</button>
    <a class="btn" href="/hmi.adiwangsaa/admin/" style="background:#6c6c6c;margin-left:10px">Kembali ke Dashboard</a>
  </div>
</form>
<p><a href="/hmi.adiwangsaa/admin/anggota.php">Kembali ke daftar</a></p>
<?php else: ?>
<table>
  <thead><tr><th>Nama</th><th>Email</th><th>Alamat</th><th>Fakultas</th><th>Jenjang</th><th>Tahun</th><th>Role</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach($members as $m): ?>
    <tr>
      <td><?=htmlspecialchars($m['name'])?></td>
      <td><?=htmlspecialchars($m['email'])?></td>
      <td><?=htmlspecialchars($m['address'] ?? '-')?></td>
      <td><?=htmlspecialchars($m['faculty'] ?? '-')?></td>
      <td><?=htmlspecialchars($m['level'] ?? '-')?></td>
      <td><?=htmlspecialchars($m['year'] ?? '-')?></td>
      <td><?=htmlspecialchars($m['role'])?></td>
      <td><?= $m['active'] ? 'Aktif' : 'Nonaktif'?></td>
      <td>
        <a href="/hmi.adiwangsaa/admin/anggota.php?action=edit&id=<?=$m['id']?>">Edit</a> |
        <a href="/hmi.adiwangsaa/admin/anggota.php?action=toggle&id=<?=$m['id']?>">Toggle</a> |
        <a href="/hmi.adiwangsaa/admin/anggota.php?action=delete&id=<?=$m['id']?>" onclick="return confirm('Hapus?')">Hapus</a>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>

<?php require __DIR__.'/../_footer.php';
