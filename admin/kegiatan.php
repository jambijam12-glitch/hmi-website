<?php
require __DIR__.'/../config.php'; require_login(); if (current_user()['role']!=='admin'){echo 'Access denied'; exit;}
$pdo = db_connect();
$action = $_GET['action'] ?? '';
if ($action==='delete' && isset($_GET['id'])) { $pdo->prepare('DELETE FROM activities WHERE id=?')->execute([(int)$_GET['id']]); header('Location: /hmi.adiwangsaa/admin/kegiatan.php'); exit; }
if ($action==='announce' && isset($_GET['id'])) { $id=(int)$_GET['id']; $pdo->prepare('UPDATE activities SET announced=1 WHERE id=?')->execute([$id]); header('Location: /hmi.adiwangsaa/admin/kegiatan.php'); exit; }
if ($_SERVER['REQUEST_METHOD']==='POST'){
    $title=$_POST['title']; $desc=$_POST['description']; $type=$_POST['type']; $date=$_POST['date']; $time=$_POST['time']; $loc=$_POST['location'];
    if (!empty($_POST['id'])){
        $pdo->prepare('UPDATE activities SET title=?,description=?,type=?,date=?,time=?,location=? WHERE id=?')->execute([$title,$desc,$type,$date,$time,$loc,(int)$_POST['id']]);
    } else {
        $pdo->prepare('INSERT INTO activities (title,description,type,date,time,location,created_by) VALUES (?,?,?,?,?,?,?)')->execute([$title,$desc,$type,$date,$time,$loc,current_user()['id']]);
    }
    header('Location: /hmi.adiwangsaa/admin/kegiatan.php'); exit;
}
require __DIR__.'/../_header.php';
$items = $pdo->query('SELECT * FROM activities ORDER BY date DESC, time DESC')->fetchAll();
?>
<h2>Kelola Kegiatan / Agenda</h2>
<p>
  <a class="btn" href="/hmi.adiwangsaa/admin/kegiatan.php?action=add">Buat Kegiatan</a>
  <a class="btn" href="/hmi.adiwangsaa/admin/" style="background:#6c6c6c;margin-left:10px">Kembali ke Dashboard</a>
</p>
<?php if(isset($_GET['action']) && ($_GET['action']==='add' || $_GET['action']==='edit')):
    $edit=null; if($_GET['action']==='edit'&&isset($_GET['id'])){ $stmt=$pdo->prepare('SELECT * FROM activities WHERE id=?'); $stmt->execute([(int)$_GET['id']]); $edit=$stmt->fetch(); }
?>
<form method="post">
  <input type="hidden" name="id" value="<?= $edit['id'] ?? ''?>">
  <div class="form-row"><label>Judul</label><input type="text" name="title" value="<?=htmlspecialchars($edit['title'] ?? '')?>" required></div>
  <div class="form-row"><label>Deskripsi</label><textarea name="description"><?=htmlspecialchars($edit['description'] ?? '')?></textarea></div>
  <div class="form-row"><label>Tipe</label><input type="text" name="type" value="<?=htmlspecialchars($edit['type'] ?? '')?>"></div>
  <div class="form-row"><label>Tanggal</label><input type="date" name="date" value="<?=htmlspecialchars($edit['date'] ?? '')?>"></div>
  <div class="form-row"><label>Waktu</label><input type="time" name="time" value="<?=htmlspecialchars($edit['time'] ?? '')?>"></div>
  <div class="form-row"><label>Lokasi</label><input type="text" name="location" value="<?=htmlspecialchars($edit['location'] ?? '')?>"></div>
  <div class="form-row">
    <button class="btn" type="submit">Simpan</button>
    <a class="btn" href="/hmi.adiwangsaa/admin/" style="background:#6c6c6c;margin-left:10px">Kembali ke Dashboard</a>
  </div>
</form>
<?php else: ?>
<table>
  <thead><tr><th>Judul</th><th>Tanggal</th><th>Waktu</th><th>Lokasi</th><th>Announced</th><th>Aksi</th></tr></thead>
  <tbody>
  <?php foreach($items as $it): ?>
    <tr>
      <td><?=htmlspecialchars($it['title'])?></td>
      <td><?=htmlspecialchars($it['date'])?></td>
      <td><?=htmlspecialchars($it['time'])?></td>
      <td><?=htmlspecialchars($it['location'])?></td>
      <td><?= $it['announced'] ? 'Yes' : 'No' ?></td>
      <td>
        <a href="/hmi.adiwangsaa/admin/kegiatan.php?action=edit&id=<?=$it['id']?>">Edit</a> |
        <a href="/hmi.adiwangsaa/admin/kegiatan.php?action=delete&id=<?=$it['id']?>" onclick="return confirm('Hapus?')">Hapus</a> |
        <?php if(!$it['announced']): ?><a href="/hmi.adiwangsaa/admin/kegiatan.php?action=announce&id=<?=$it['id']?>">Umumkan</a><?php else: ?>-<?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>

<?php require __DIR__.'/../_footer.php';
