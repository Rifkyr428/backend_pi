<?php
include 'koneksi.php';
$u = izin_tulis(['admin', 'mahasiswa']);

$id = (int)input('id');
$d = db_one("SELECT foto, id_mahasiswa FROM produk WHERE id = ?", "i", [$id]);
if (!$d) gagal("Produk tidak ditemukan", 404);
if ($u && $u['role'] === 'mahasiswa' && (int)$d['id_mahasiswa'] !== (int)$u['id']) gagal("Bukan jasa Anda", 403);

hapus_file($d['foto']);                       // hapus foto dari server
db_exec("DELETE FROM produk WHERE id = ?", "i", [$id]);
respon(["status" => "deleted"]);
?>
