<?php
require __DIR__.'/../config.php'; require_login(); if (current_user()['role']!=='member' && current_user()['role']!=='admin'){echo 'Access denied'; exit;}
require __DIR__.'/../_header.php';
$pdo = db_connect();

// If an ID is provided show detail view, otherwise show list
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
	$stmt = $pdo->prepare('SELECT * FROM activities WHERE id = ?');
	$stmt->execute([$id]);
	$act = $stmt->fetch();
	if (!$act) {
		echo '<p>Kegiatan tidak ditemukan</p>';
		require __DIR__.'/../_footer.php';
		exit;
	}
	?>
	<h2><?=htmlspecialchars($act['title'])?></h2>
	<p><a class="btn" href="/hmi.adiwangsaa/member/kegiatan.php" style="background:#6c6c6c">Kembali ke Daftar Kegiatan</a></p>
	<p><strong>Tipe:</strong> <?=htmlspecialchars($act['type'] ?? '-')?></p>
	<p><strong>Tanggal:</strong> <?=htmlspecialchars($act['date'])?> <?=htmlspecialchars($act['time'])?></p>
	<p><strong>Lokasi:</strong> <?=htmlspecialchars($act['location'] ?? '-')?></p>
	<div><?=nl2br(htmlspecialchars($act['description'] ?? ''))?></div>
	<?php
} else {
	// list all activities for members
	$activities = $pdo->query('SELECT * FROM activities ORDER BY date DESC, time DESC')->fetchAll();
	?>
	<h2>Kegiatan</h2>
	<p><a class="btn" href="/hmi.adiwangsaa/member/" style="background:#6c6c6c">Kembali ke Dashboard</a></p>
	<?php if (count($activities) > 0): ?>
		<table>
			<thead><tr><th>Judul</th><th>Tipe</th><th>Tanggal</th><th>Waktu</th><th>Lokasi</th><th>Aksi</th></tr></thead>
			<tbody>
			<?php foreach($activities as $a): ?>
				<tr>
					<td><?=htmlspecialchars($a['title'])?></td>
					<td><?=htmlspecialchars($a['type'] ?? '-')?></td>
					<td><?=htmlspecialchars($a['date'])?></td>
					<td><?=htmlspecialchars($a['time'])?></td>
					<td><?=htmlspecialchars($a['location'] ?? '-')?></td>
					<td><a href="/hmi.adiwangsaa/member/kegiatan.php?id=<?=$a['id']?>">Lihat Detail</a></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
	<?php else: ?>
		<p>Tidak ada kegiatan tersedia.</p>
	<?php endif; ?>
	<?php
}

require __DIR__.'/../_footer.php';

