<?php
// GET (token) → daftar percakapan user (UMKM atau Mahasiswa)
include 'koneksi.php';
$u = user_login(['umkm', 'mahasiswa']);

echo json_encode(db_all("
  SELECT c.id, c.id_pesanan, lw.id AS id_lawan, lw.nama AS nama_lawan, lw.foto AS foto_lawan,
    (SELECT judul_jasa FROM pesanan WHERE id = c.id_pesanan) AS judul_jasa,
    (SELECT isi FROM pesan_chat WHERE id_percakapan = c.id ORDER BY id DESC LIMIT 1) AS pesan_terakhir,
    (SELECT waktu FROM pesan_chat WHERE id_percakapan = c.id ORDER BY id DESC LIMIT 1) AS waktu_terakhir,
    (SELECT COUNT(*) FROM pesan_chat WHERE id_percakapan = c.id AND dibaca = 0 AND id_pengirim <> ?) AS belum_dibaca
  FROM percakapan c
  JOIN users lw ON lw.id = IF(c.id_umkm = ?, c.id_mahasiswa, c.id_umkm)
  WHERE c.id_umkm = ? OR c.id_mahasiswa = ?
  ORDER BY waktu_terakhir DESC", "iiii", [$u['id'], $u['id'], $u['id'], $u['id']]), JSON_UNESCAPED_UNICODE);
?>
