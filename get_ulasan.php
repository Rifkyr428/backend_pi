<?php
// GET ?id_mahasiswa= (publik) · tanpa parameter + token mahasiswa → ulasan sendiri
// Mengembalikan daftar ulasan + ringkasan (rata-rata, jumlah, distribusi bintang).
include 'koneksi.php';

$id = (int)input('id_mahasiswa');
if (!$id) { $u = user_login(['mahasiswa']); $id = $u['id']; }

$data = db_all("
  SELECT ul.*, un.nama AS nama_umkm_user, un.foto AS foto_pemberi, ps.judul_jasa AS untuk
  FROM ulasan ul JOIN users un ON un.id = ul.id_umkm JOIN pesanan ps ON ps.id = ul.id_pesanan
  WHERE ul.id_mahasiswa = ? ORDER BY ul.id DESC", "i", [$id]);

$ring = db_one("SELECT COALESCE(ROUND(AVG(rating),1),0) AS rata, COUNT(*) AS jumlah FROM ulasan WHERE id_mahasiswa = ?", "i", [$id]);
$dist = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
foreach ($data as $d) $dist[(int)$d['rating']]++;
$ring['distribusi'] = $dist;

echo json_encode(["ringkasan" => $ring, "data" => $data], JSON_UNESCAPED_UNICODE);
?>
