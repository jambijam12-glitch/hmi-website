<?php
require __DIR__.'/../config.php'; require_login(); if (current_user()['role']!=='admin'){echo 'Access denied'; exit;}
$pdo = db_connect(); $action = $_GET['action'] ?? '';
if ($action==='delete' && isset($_GET['id'])) { $pdo->prepare('DELETE FROM announcements WHERE id=?')->execute([(int)$_GET['id']]); header('Location: /hmi.adiwangsaa/admin/pengumuman.php'); exit; }
if ($_SERVER['REQUEST_METHOD']==='POST'){
    $title=$_POST['title']; $content=$_POST['content'];
    if (!empty($_POST['id'])){ $pdo->prepare('UPDATE announcements SET title=?,content=? WHERE id=?')->execute([$title,$content,(int)$_POST['id']]); }
    else { $pdo->prepare('INSERT INTO announcements (title,content,created_by) VALUES (?,?,?)')->execute([$title,$content,current_user()['id']]); }
    header('Location: /hmi.adiwangsaa/admin/pengumuman.php'); exit;
}
require __DIR__.'/../_header.php';
$items = $pdo->query('SELECT a.*,u.name as author FROM announcements a LEFT JOIN users u ON u.id=a.created_by ORDER BY created_at DESC')->fetchAll();
?>
<h2>Kelola Pengumuman</h2>
<p><a class="btn" href="/hmi.adiwangsaa/admin/" style="background:#6c6c6c">Kembali ke Dashboard</a></p>
<?php if(isset($_GET['action']) && ($_GET['action']==='add' || $_GET['action']==='edit')):
    $edit=null; if($_GET['action']==='edit'&&isset($_GET['id'])){ $stmt=$pdo->prepare('SELECT * FROM announcements WHERE id=?'); $stmt->execute([(int)$_GET['id']]); $edit=$stmt->fetch(); }
?>
<form method="post">
  <input type="hidden" name="id" value="<?= $edit['id'] ?? ''?>">
  <div class="form-row"><label>Judul</label><input type="text" name="title" value="<?=htmlspecialchars($edit['title'] ?? '')?>" required></div>
  <div class="form-row"><label>Isi</label><textarea name="content" required><?=htmlspecialchars($edit['content'] ?? '')?></textarea></div>
  <div class="form-row">
    <button class="btn" type="submit">Simpan</button>
    <a class="btn" href="/hmi.adiwangsaa/admin/" style="background:#6c6c6c;margin-left:10px">Kembali ke Dashboard</a>
  </div>
</form>
<p><a href="/hmi.adiwangsaa/admin/pengumuman.php">Kembali</a></p>
<?php else: ?>
<p><a class="btn" href="/hmi.adiwangsaa/admin/pengumuman.php?action=add">Buat Pengumuman</a></p>
<table>
  <thead><tr><th>Judul</th><th>Author</th><th>Tanggal</th><th>Aksi</th></tr></thead>
  <tbody>
  <?php foreach($items as $it): ?>
    <tr>
      <td><?=htmlspecialchars($it['title'])?></td>
      <td><?=htmlspecialchars($it['author'])?></td>
      <td><?=htmlspecialchars($it['created_at'])?></td>
      <td><a href="/hmi.adiwangsaa/admin/pengumuman.php?action=edit&id=<?=$it['id']?>">Edit</a> | <a href="/hmi.adiwangsaa/admin/pengumuman.php?action=delete&id=<?=$it['id']?>" onclick="return confirm('Hapus?')">Hapus</a></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>

<?php require __DIR__.'/../_footer.php';
