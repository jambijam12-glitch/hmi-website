# HMI Komisariat Adiwangsa Jambi — Aplikasi Manajemen (PHP + MySQL)

Ringkasan singkat dan langkah cepat untuk menjalankan aplikasi ini pada XAMPP.

Persyaratan
- XAMPP (PHP 7.4+ dan MySQL)
- phpMyAdmin (untuk impor database)

Langkah cepat instalasi
1. Salin folder ini ke `c:/xampp/htdocs/hmi.adiwangsaa`
2. Jalankan XAMPP dan hidupkan Apache + MySQL
3. Buka `http://localhost/phpmyadmin` dan buat database baru mis. `hmi_adiwangsa`
4. Impor file `init.sql` dari root project ke database tersebut
5. Buka `c:/xampp/htdocs/hmi.adiwangsaa/config.php` dan atur kredensial DB
6. Akses aplikasi di `http://localhost/hmi.adiwangsaa/`

Akun awal
- Admin default: email `admin@hmi.local` / password `admin123` (ubah setelah login)

Catatan XMPP (opsional)
Jika ingin mengintegrasikan XMPP (mis. ejabberd/openfire) untuk notifikasi, implementasi client PHP bisa ditambahkan di `lib/xmpp.php` dan dipanggil ketika membuat pengumuman atau agenda. Saat ini skeleton hanya menggunakan pengumuman berbasis database.

Struktur singkat
- `config.php` — konfigurasi DB dan fungsi util
- `init.sql` — skrip pembuatan tabel & data awal
- `index.php`, `login.php`, `logout.php`
- `admin/` — semua halaman manajemen (anggota, kegiatan, absensi, pengumuman, laporan)
- `member/` — halaman untuk anggota

Jika Anda ingin saya menambahkan integrasi XMPP atau fitur lain (upload foto, LDAP, OTP), beri tahu.
