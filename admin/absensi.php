<?php
require __DIR__.'/../config.php'; require_login(); if (current_user()['role']!=='admin'){echo 'Access denied'; exit;}
$pdo = db_connect();
if ($_SERVER['REQUEST_METHOD']==='POST'){
    $activity_id = (int)$_POST['activity_id'];
    $user_id = (int)$_POST['user_id'];
    $status = $_POST['status']; $note = $_POST['note'];
    // insert or update
    $stmt=$pdo->prepare('SELECT id FROM attendance WHERE activity_id=? AND user_id=?'); $stmt->execute([$activity_id,$user_id]);
    $r=$stmt->fetch();
    if ($r) { 
        $pdo->prepare('UPDATE attendance SET status=?,note=?,timestamp=NOW() WHERE id=?')->execute([$status,$note,$r['id']]); 
    } else { 
        $pdo->prepare('INSERT INTO attendance (activity_id,user_id,status,note) VALUES (?,?,?,?)')->execute([$activity_id,$user_id,$status,$note]); 
    }
    header('Location: /hmi.adiwangsaa/admin/absensi.php?activity_id='.$activity_id); exit;
}

require __DIR__.'/../_header.php';
$activities = $pdo->query('SELECT * FROM activities ORDER BY date DESC')->fetchAll();
$stmtUsers = $pdo->prepare('SELECT id,name FROM users WHERE role!=?');
$stmtUsers->execute(['admin']);
$users = $stmtUsers->fetchAll();

$aid = isset($_GET['activity_id']) ? (int)$_GET['activity_id'] : null;
?>
<h2>Kelola Absensi</h2>
<p><a class="btn" href="/hmi.adiwangsaa/admin/" style="background:#6c6c6c">Kembali ke Dashboard</a></p>
<form method="get"><label>Pilih kegiatan</label><select name="activity_id" onchange="this.form.submit()">
  <option value="">-- pilih --</option>
  <?php foreach($activities as $a): ?><option value="<?=$a['id']?>" <?= $aid===$a['id']? 'selected':''?>><?=$a['title']?> (<?=$a['date']?>)</option><?php endforeach; ?>
</select></form>

<?php if ($aid):
  $stmt=$pdo->prepare('SELECT a.*,u.name,att.status,att.note FROM users u LEFT JOIN attendance att ON att.user_id=u.id AND att.activity_id=? LEFT JOIN users au ON au.id=att.user_id LEFT JOIN users au2 ON au2.id=att.user_id LEFT JOIN (SELECT id FROM users) x ON 1=1 WHERE u.role!=?');
  $stmt=$pdo->prepare('SELECT u.id,u.name,att.status,att.note FROM users u LEFT JOIN attendance att ON att.user_id=u.id AND att.activity_id=? WHERE u.role!=?');
  $stmt->execute([$aid,'admin']);
  $rows=$stmt->fetchAll();
?>
<h3>Input Absensi</h3>
<table>
  <thead><tr><th>Nama</th><th>Status</th><th>Note</th><th>Aksi</th></tr></thead>
  <tbody>
  <?php foreach($rows as $r): ?>
    <tr>
      <td><?=htmlspecialchars($r['name'])?></td>
      <td><?=htmlspecialchars($r['status'] ?? '')?></td>
      <td><?=htmlspecialchars($r['note'] ?? '')?></td>
      <td>
        <form method="post" style="display:inline-block">
          <input type="hidden" name="activity_id" value="<?=$aid?>">
          <input type="hidden" name="user_id" value="<?=$r['id']?>">
          <select name="status"><option value="present">Hadir</option><option value="absent">Tidak</option><option value="excused">Izin</option></select>
          <input type="text" name="note" placeholder="Catatan">
          <button class="btn" type="submit" name="set">Simpan</button>
          <a class="btn" href="/hmi.adiwangsaa/admin/" style="background:#6c6c6c;margin-left:10px">Kembali ke Dashboard</a>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>

<h3>Rekap Absensi</h3>
<?php
  $rec=$pdo->prepare('SELECT status,COUNT(*) as c FROM attendance WHERE activity_id=? GROUP BY status'); $rec->execute([$aid]); $rec=$rec->fetchAll();
  foreach($rec as $r) echo '<div>'.htmlspecialchars($r['status']).': '.$r['c'].'</div>';
endif;
?>

<?php require __DIR__.'/../_footer.php'; ?>
