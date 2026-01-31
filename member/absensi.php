<?php
require __DIR__.'/../config.php'; require_login();
require __DIR__.'/../_header.php';
$pdo = db_connect(); $uid = current_user()['id'];
$rows = $pdo->prepare('SELECT at.*,a.title FROM attendance at JOIN activities a ON a.id=at.activity_id WHERE at.user_id=? ORDER BY at.timestamp DESC'); $rows->execute([$uid]); $rows=$rows->fetchAll();
?>
<h2>Riwayat Absensi</h2>
<table>
  <thead><tr><th>Kegiatan</th><th>Status</th><th>Waktu</th><th>Catatan</th></tr></thead>
  <tbody>
  <?php foreach($rows as $r): ?><tr><td><?=htmlspecialchars($r['title'])?></td><td><?=htmlspecialchars($r['status'])?></td><td><?=htmlspecialchars($r['timestamp'])?></td><td><?=htmlspecialchars($r['note'])?></td></tr><?php endforeach; ?>
  </tbody>
</table>

<?php require __DIR__.'/../_footer.php';
