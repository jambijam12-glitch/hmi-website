<?php
require __DIR__.'/../config.php'; require_login(); if (current_user()['role']!=='member' && current_user()['role']!=='admin'){echo 'Access denied'; exit;}
require __DIR__.'/../_header.php';
?>
<h2>Member Dashboard</h2>
<p><a class="btn" href="/hmi.adiwangsaa/" style="background:#6c6c6c">Kembali ke Dashboard</a></p>
<?php
$pdo = db_connect();
$activities = $pdo->query('SELECT * FROM activities WHERE date >= CURDATE() ORDER BY date ASC LIMIT 10')->fetchAll();
?>

<ul>
<?php foreach($activities as $a): ?><li><a href="/hmi.adiwangsaa/member/kegiatan.php?id=<?=$a['id']?>"><?=htmlspecialchars($a['title'])?></a> — <?=$a['date']?> <?=$a['time']?></li><?php endforeach; ?>
</ul>

<h3>Daftar Anggota</h3>
<?php
$members = $pdo->query('SELECT id,name,email,address,faculty,level,year FROM users WHERE role=\'member\' ORDER BY name ASC')->fetchAll();
?>
<table>
  <thead><tr><th>Nama</th><th>Email</th><th>Alamat</th><th>Fakultas</th><th>Jenjang</th><th>Tahun</th></tr></thead>
  <tbody>
  <?php foreach($members as $m): ?>
    <tr>
      <td><?=htmlspecialchars($m['name'])?></td>
      <td><?=htmlspecialchars($m['email'])?></td>
      <td><?=htmlspecialchars($m['address'] ?? '-')?></td>
      <td><?=htmlspecialchars($m['faculty'] ?? '-')?></td>
      <td><?=htmlspecialchars($m['level'] ?? '-')?></td>
      <td><?=htmlspecialchars($m['year'] ?? '-')?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>

<?php require __DIR__.'/../_footer.php';
