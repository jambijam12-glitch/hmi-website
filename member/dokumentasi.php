<?php
require __DIR__.'/../config.php'; require_login(); if (current_user()['role']!=='member' && current_user()['role']!=='admin'){echo 'Access denied'; exit;}
$pdo = db_connect();

require __DIR__.'/../_header.php';
$docs = $pdo->query('SELECT d.*,u.name as author FROM documents d LEFT JOIN users u ON u.id=d.created_by ORDER BY d.created_at DESC')->fetchAll();
?>
<h2>Dokumentasi</h2>
<p><a class="btn" href="/hmi.adiwangsaa/" style="background:#6c6c6c">Kembali ke Dashboard</a></p>

<?php if (count($docs) > 0): ?>
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-top: 20px;">
        <?php foreach($docs as $d): ?>
            <div style="border: 1px solid #ddd; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <?php if ($d['image_path']): ?>
                    <div style="width: 100%; height: 200px; overflow: hidden; background: #f5f5f5;">
                        <img src="/hmi.adiwangsaa/<?=htmlspecialchars($d['image_path'])?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                <?php else: ?>
                    <div style="width: 100%; height: 200px; background: #f5f5f5; display: flex; align-items: center; justify-content: center; color: #999;">
                        <div style="text-align: center;">
                            <div style="font-size: 48px;">📄</div>
                        </div>
                    </div>
                <?php endif; ?>
                <div style="padding: 15px;">
                    <h4 style="margin-top: 0; margin-bottom: 10px;"><?=htmlspecialchars($d['title'])?></h4>
                    <p style="margin-top: 0; margin-bottom: 10px; color: #666; font-size: 14px;"><?=htmlspecialchars(substr($d['description'] ?? '', 0, 100))?><?= strlen($d['description'] ?? '') > 100 ? '...' : '' ?></p>
                    <div style="margin-top: 15px; padding-top: 10px; border-top: 1px solid #eee; font-size: 12px; color: #999;">
                        <div style="margin-bottom: 5px;"><strong>File:</strong> <?=htmlspecialchars($d['filename'])?></div>
                        <div style="margin-bottom: 5px;"><strong>Ukuran:</strong> <?= number_format($d['file_size']/1024, 2) ?> KB</div>
                        <div style="margin-bottom: 5px;"><strong>Oleh:</strong> <?=htmlspecialchars($d['author'] ?? 'Unknown')?></div>
                        <div style="margin-bottom: 10px;"><strong>Tanggal:</strong> <?=htmlspecialchars($d['created_at'])?></div>
                    </div>
                    <a href="/hmi.adiwangsaa/<?=htmlspecialchars($d['file_path'])?>" class="btn" style="display: block; text-align: center; margin-top: 10px;" download>📥 Download</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <p>Tidak ada dokumentasi tersedia.</p>
<?php endif; ?>

<?php require __DIR__.'/../_footer.php';
