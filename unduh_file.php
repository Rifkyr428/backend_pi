<?php
// GET (token) ?id=  → mengirim 1 file pesanan (tabel pesanan_file).
// File disimpan di upload/pesanan/ yang DILARANG diakses langsung dari URL (lihat .htaccess di folder itu),
// jadi hanya UMKM pemesan, mahasiswa penyedia, atau admin yang bisa membukanya lewat skrip ini.
include 'koneksi.php';
$u = user_login();
wajib(['id']);

$f = db_one("SELECT f.*, ps.id_umkm, ps.id_mahasiswa FROM pesanan_file f
             JOIN pesanan ps ON ps.id = f.id_pesanan WHERE f.id = ?", "i", [(int)input('id')]);
if (!$f) gagal("File tidak ditemukan", 404);
if ($u['role'] !== 'admin' && (int)$u['id'] !== (int)$f['id_umkm'] && (int)$u['id'] !== (int)$f['id_mahasiswa']) {
    gagal("Anda tidak berhak membuka file ini", 403);
}

$path = __DIR__ . "/" . $f['path'];
if (strpos($f['path'], '..') !== false || !is_file($path)) gagal("File tidak tersedia di server", 404);

$ext  = strtolower(pathinfo($f['nama_asli'], PATHINFO_EXTENSION));
$tipe = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp',
         'gif' => 'image/gif', 'pdf' => 'application/pdf', 'zip' => 'application/zip'][$ext] ?? 'application/octet-stream';

header("Content-Type: $tipe");
header('Content-Disposition: attachment; filename="' . rawurlencode($f['nama_asli']) . '"');
header("Content-Length: " . filesize($path));
header("X-Content-Type-Options: nosniff");
readfile($path);
exit;
?>