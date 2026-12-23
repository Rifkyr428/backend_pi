<?php
// Admin: GET ?status_verifikasi= &q=   (+ jumlah jasa, rating, jumlah pesanan)
include 'koneksi.php';
user_login(['admin']);

$w = ["u.role = 'mahasiswa'"]; $types = ""; $par = [];
if (input('status_verifikasi')) { $w[] = "m.status_verifikasi = ?"; $types .= "s"; $par[] = input('status_verifikasi'); }
if (input('q')) { $w[] = "(u.nama LIKE ? OR m.universitas LIKE ?)"; $types .= "ss"; $l = "%" . input('q') . "%"; array_push($par, $l, $l); }

echo json_encode(db_all("
  SELECT u.id, u.nama, u.email, u.telepon, m.universitas, m.jurusan_semester, m.whatsapp, m.foto_kartu, m.status_verifikasi,
         (SELECT COUNT(*) FROM produk WHERE id_mahasiswa = u.id) AS jumlah_jasa,
         (SELECT COUNT(*) FROM pesanan WHERE id_mahasiswa = u.id) AS jumlah_pesanan,
         (SELECT ROUND(AVG(rating), 1) FROM ulasan WHERE id_mahasiswa = u.id) AS rating
  FROM users u JOIN mahasiswa m ON m.id_user = u.id
  WHERE " . implode(" AND ", $w) . " ORDER BY u.id DESC", $types, $par), JSON_UNESCAPED_UNICODE);
?>
