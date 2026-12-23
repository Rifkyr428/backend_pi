<?php
// Mahasiswa: POST {id_produk} — syarat: rating rata-rata >= 4.0. Aktif 30 hari, Rp 35.000.
include 'koneksi.php';
$u = user_login(['mahasiswa']);
wajib(['id_produk']);

$p = db_one("SELECT id FROM produk WHERE id = ? AND id_mahasiswa = ?", "ii", [(int)input('id_produk'), $u['id']]);
if (!$p) gagal("Jasa tidak ditemukan", 404);

$r = db_one("SELECT COALESCE(AVG(rating), 0) AS rata, COUNT(*) AS jml FROM ulasan WHERE id_mahasiswa = ?", "i", [$u['id']]);
if ($r['jml'] < 1 || $r['rata'] < MIN_RATING_PRIORITAS) gagal("Rating minimal " . MIN_RATING_PRIORITAS . " untuk Jasa Prioritas");

db_exec("INSERT INTO langganan_prioritas (id_produk, harga, tanggal_mulai, tanggal_selesai)
         VALUES (?, ?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY))", "ii", [$p['id'], HARGA_PRIORITAS]);
db_exec("UPDATE produk SET is_prioritas = 1 WHERE id = ?", "i", [$p['id']]);
respon(["status" => "success", "harga" => HARGA_PRIORITAS]);
?>
