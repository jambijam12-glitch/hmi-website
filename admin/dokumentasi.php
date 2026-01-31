<?php
require __DIR__.'/../config.php'; require_login(); if (current_user()['role']!=='admin'){echo 'Access denied'; exit;}
$pdo = db_connect();

$action = $_GET['action'] ?? '';

// Delete document
if ($action==='delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare('SELECT file_path, image_path FROM documents WHERE id=?');
    $stmt->execute([$id]);
    $doc = $stmt->fetch();
    if ($doc && file_exists(__DIR__.'/../'.$doc['file_path'])) {
        unlink(__DIR__.'/../'.$doc['file_path']);
    }
    if ($doc && $doc['image_path'] && file_exists(__DIR__.'/../'.$doc['image_path'])) {
        unlink(__DIR__.'/../'.$doc['image_path']);
    }
    $pdo->prepare('DELETE FROM documents WHERE id=?')->execute([$id]);
    header('Location: /hmi.adiwangsaa/admin/dokumentasi.php'); exit;
}

// Upload/Add document
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $id = $_POST['id'] ?? '';
    $imagePath = null;
    
    // Handle photo upload
    if (!empty($_FILES['photo']['name'])) {
        $photo = $_FILES['photo'];
        $photoAllowed = ['jpg', 'jpeg', 'png', 'gif'];
        $photoExt = strtolower(pathinfo($photo['name'], PATHINFO_EXTENSION));
        
        if (!in_array($photoExt, $photoAllowed)) {
            $error = "Tipe foto tidak diizinkan. Hanya: ".implode(', ', $photoAllowed);
        } elseif ($photo['size'] > 5 * 1024 * 1024) {
            $error = "Ukuran foto terlalu besar (max 5MB)";
        } else {
            $photoDir = __DIR__.'/../uploads/dokumentasi/';
            if (!is_dir($photoDir)) mkdir($photoDir, 0755, true);
            $photoFilename = time().'_doc_'.$photo['name'];
            $imagePath = 'uploads/dokumentasi/'.$photoFilename;
            if (!move_uploaded_file($photo['tmp_name'], $photoDir.$photoFilename)) {
                $error = "Gagal upload foto";
            }
        }
    }
    
    if (!isset($error) && !empty($_FILES['file']['name'])) {
        $file = $_FILES['file'];
        $allowed = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'zip'];
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($fileExt, $allowed)) {
            $error = "Tipe file tidak diizinkan. Hanya: ".implode(', ', $allowed);
        } elseif ($file['size'] > 50 * 1024 * 1024) { // 50MB limit
            $error = "Ukuran file terlalu besar (max 50MB)";
        } else {
            $uploadDir = __DIR__.'/../uploads/documents/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            
            $filename = time().'_'.$file['name'];
            $filePath = 'uploads/documents/'.$filename;
            
            if (move_uploaded_file($file['tmp_name'], $uploadDir.$filename)) {
                if (!empty($id)) {
                    // Update existing
                    $stmt = $pdo->prepare('SELECT file_path, image_path FROM documents WHERE id=?');
                    $stmt->execute([(int)$id]);
                    $old = $stmt->fetch();
                    if ($old && file_exists(__DIR__.'/../'.$old['file_path'])) {
                        unlink(__DIR__.'/../'.$old['file_path']);
                    }
                    if ($old && $old['image_path'] && file_exists(__DIR__.'/../'.$old['image_path'])) {
                        unlink(__DIR__.'/../'.$old['image_path']);
                    }
                    if (empty($imagePath)) {
                        $imagePath = $old['image_path'];
                    }
                    $pdo->prepare('UPDATE documents SET title=?,description=?,filename=?,file_path=?,file_size=?,image_path=? WHERE id=?')
                        ->execute([$title,$description,$filename,$filePath,$file['size'],$imagePath,(int)$id]);
                } else {
                    // Insert new
                    $pdo->prepare('INSERT INTO documents (title,description,filename,file_path,file_size,image_path,created_by) VALUES (?,?,?,?,?,?,?)')
                        ->execute([$title,$description,$filename,$filePath,$file['size'],$imagePath,current_user()['id']]);
                }
                header('Location: /hmi.adiwangsaa/admin/dokumentasi.php'); exit;
            } else {
                $error = "Gagal upload file";
            }
        }
    } elseif (!isset($error)) {
        $error = "Pilih file terlebih dahulu";
    }
}

require __DIR__.'/../_header.php';
$docs = $pdo->query('SELECT d.*,u.name as author FROM documents d LEFT JOIN users u ON u.id=d.created_by ORDER BY d.created_at DESC')->fetchAll();
$edit = null;
if ($action==='edit' && isset($_GET['id'])) {
    $stmt = $pdo->prepare('SELECT * FROM documents WHERE id=?');
    $stmt->execute([(int)$_GET['id']]);
    $edit = $stmt->fetch();
}
?>
<h2>Kelola Dokumentasi</h2>
<p><a class="btn" href="/hmi.adiwangsaa/admin/" style="background:#6c6c6c">Kembali ke Dashboard</a></p>

<?php if (isset($error)): ?>
    <div style="color:red; background:#ffe0e0; padding:10px; border-radius:5px; margin-bottom:10px;">
        <?=htmlspecialchars($error)?>
    </div>
<?php endif; ?>

<?php if ($action==='add' || $action==='edit'): ?>
    <h3><?= $action==='edit' ? 'Edit' : 'Tambah' ?> Dokumentasi</h3>
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $edit['id'] ?? ''?>">
        <div class="form-row"><label>Judul</label><input type="text" name="title" value="<?=htmlspecialchars($edit['title'] ?? '')?>" required></div>
        <div class="form-row"><label>Deskripsi</label><textarea name="description"><?=htmlspecialchars($edit['description'] ?? '')?></textarea></div>
        <div class="form-row"><label>File (<?= $action==='edit' ? 'Kosongkan jika tidak ingin mengganti' : 'Wajib diisi' ?>)</label><input type="file" name="file" <?= $action==='add' ? 'required' : ''?>></div>
        <div class="form-row"><label>Foto/Gambar (JPG, PNG, GIF - max 5MB - opsional)</label><input type="file" name="photo" accept="image/jpeg,image/png,image/gif"></div>
        <div class="form-row">
            <button class="btn" type="submit">Simpan</button>
            <a class="btn" href="/hmi.adiwangsaa/admin/dokumentasi.php" style="background:#6c6c6c;margin-left:10px">Kembali</a>
        </div>
    </form>
<?php else: ?>
    <p><a class="btn" href="/hmi.adiwangsaa/admin/dokumentasi.php?action=add">Tambah Dokumentasi</a></p>
    <table>
        <thead><tr><th>Foto</th><th>Judul</th><th>Deskripsi</th><th>File</th><th>Ukuran</th><th>Author</th><th>Tanggal</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach($docs as $d): ?>
            <tr>
                <td style="text-align:center;"><?php if ($d['image_path']): ?><img src="/hmi.adiwangsaa/<?=htmlspecialchars($d['image_path'])?>" style="max-width:60px; max-height:60px; border-radius:3px;"><?php else: ?><span style="color:#ccc;">-</span><?php endif; ?></td>
                <td><?=htmlspecialchars($d['title'])?></td>
                <td><?=htmlspecialchars(substr($d['description'] ?? '', 0, 50))?></td>
                <td><a href="/hmi.adiwangsaa/<?=htmlspecialchars($d['file_path'])?>" target="_blank"><?=htmlspecialchars($d['filename'])?></a></td>
                <td><?= number_format($d['file_size']/1024, 2) ?> KB</td>
                <td><?=htmlspecialchars($d['author'] ?? 'Unknown')?></td>
                <td><?=htmlspecialchars($d['created_at'])?></td>
                <td>
                    <a href="/hmi.adiwangsaa/admin/dokumentasi.php?action=edit&id=<?=$d['id']?>">Edit</a> |
                    <a href="/hmi.adiwangsaa/admin/dokumentasi.php?action=delete&id=<?=$d['id']?>" onclick="return confirm('Hapus?')">Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__.'/../_footer.php';
