<?php
// UMKM: POST {id_pesanan, rating 1-5, komentar?} — hanya untuk pesanan completed, satu kali
include 'koneksi.php';
$u = user_login(['umkm']);
wajib(['id_pesanan', 'rating']);

$rating = (int)input('rating');
if ($rating < 1 || $rating > 5) gagal("Rating harus 1 sampai 5");

$ps = db_one("SELECT * FROM pesanan WHERE id = ? AND id_umkm = ?", "ii", [(int)input('id_pesanan'), $u['id']]);
if (!$ps) gagal("Pesanan tidak ditemukan", 404);
if ($ps['status'] !== 'completed') gagal("Ulasan hanya untuk pesanan yang sudah selesai");
if (db_one("SELECT id FROM ulasan WHERE id_pesanan = ?", "i", [$ps['id']])) gagal("Pesanan ini sudah diulas", 409);

db_exec("INSERT INTO ulasan (id_pesanan, id_umkm, id_mahasiswa, id_produk, rating, komentar) VALUES (?, ?, ?, ?, ?, ?)",
    "iiiiis", [$ps['id'], $u['id'], $ps['id_mahasiswa'], $ps['id_produk'], $rating, input('komentar', '')]);
buat_notifikasi($ps['id_mahasiswa'], 'ulasan', 'Ulasan baru', $u['nama'] . ' memberi rating ' . $rating . ' bintang.', $ps['id']);
respon(["status" => "success"]);
?>
