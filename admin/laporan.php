<?php
require __DIR__.'/../config.php'; require_login(); if (current_user()['role']!=='admin'){echo 'Access denied'; exit;}
$pdo = db_connect();
require __DIR__.'/../_header.php';
?>
<h2>Laporan</h2>
<p><a class="btn" href="/hmi.adiwangsaa/admin/" style="background:#6c6c6c">Kembali ke Dashboard</a></p>
<h3>Laporan Keaktifan Anggota</h3>
<?php
$act = $pdo->query("SELECT u.id,u.name,COUNT(a.id) as activities FROM users u LEFT JOIN attendance a ON a.user_id=u.id GROUP BY u.id ORDER BY activities DESC")->fetchAll();
?>
<table>
  <thead><tr><th>Nama</th><th>Jumlah Kehadiran</th></tr></thead>
  <tbody>
  <?php foreach($act as $r): ?><tr><td><?=htmlspecialchars($r['name'])?></td><td><?=htmlspecialchars($r['activities'])?></td></tr><?php endforeach; ?>
  </tbody>
</table>

<h3>Laporan Absensi per Kegiatan</h3>
<?php
$acts = $pdo->query('SELECT * FROM activities ORDER BY date DESC')->fetchAll();
foreach($acts as $a){
  echo '<h4>'.htmlspecialchars($a['title']).' ('.htmlspecialchars($a['date']).')</h4>';
  $stats = $pdo->prepare('SELECT status,COUNT(*) as c FROM attendance WHERE activity_id=? GROUP BY status'); $stats->execute([$a['id']]);
  echo '<ul>'; foreach($stats->fetchAll() as $s) echo '<li>'.htmlspecialchars($s['status']).': '.$s['c'].'</li>'; echo '</ul>';
}
?>

<p><a class="btn" href="javascript:window.print()">Cetak Laporan</a></p>

<?php require __DIR__.'/../_footer.php';
