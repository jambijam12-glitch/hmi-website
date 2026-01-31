# Panduan Setup di InfinityFree

## Checklist Sebelum Upload:

1. **Update config.php dengan credentials InfinityFree:**
   - Ubah `db_host` dengan host database dari InfinityFree
   - Ubah `db_name` dengan nama database InfinityFree
   - Ubah `db_user` dengan username database InfinityFree
   - Ubah `db_pass` dengan password database InfinityFree

2. **Pastikan File Permissions:**
   - Set folder `uploads/` ke 755
   - Set semua PHP files ke 644

3. **Case Sensitivity:**
   - InfinityFree menggunakan Linux (case-sensitive)
   - Windows case-insensitive, jadi pastikan semua file names match dengan require statement
   - File names harus PERSIS sama: `_header.php`, `_footer.php` (huruf kecil)

4. **Upload ke Folder Root:**
   - Jangan di dalam subfolder, upload langsung ke public_html

5. **Setup Database:**
   - Import file `init.sql` ke database Anda
   - Pastikan semua tabel sudah dibuat

## Struktur File Penting:
```
public_html/
├── config.php ✓
├── index.php ✓
├── login.php ✓
├── _header.php ✓ (harus lowercase!)
├── _footer.php ✓ (harus lowercase!)
├── style.css ✓
├── admin/
├── member/
├── uploads/
└── img/
```

## Troubleshooting:

**Error 404 saat login:**
- Cek BASE_PATH di config.php harus sesuai dengan folder Anda di InfinityFree
- Jika di root, gunakan: `define('BASE_PATH', '');` 
- Jika dalam subfolder, gunakan: `define('BASE_PATH', '/folder-name');`

**Cannot connect to database:**
- Pastikan database sudah ada di InfinityFree
- Cek username & password database
- Cek nama database

**File underscore tidak ditemukan:**
- Pastikan file `_header.php` dan `_footer.php` terupload
- Periksa permissions (harus 644)

**Permission denied untuk uploads:**
- Ubah permission folder uploads menjadi 777

