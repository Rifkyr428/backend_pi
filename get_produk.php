<?php
// GET ?id_kategori= &id_mahasiswa= &q= &status=aktif|nonaktif &id=
// Mengembalikan produk + nama kategori + data penjual, rating, jumlah ulasan.
include 'koneksi.php';

$w = []; $types = ""; $par = [];
if (input('id'))           { $w[] = "p.id = ?";           $types .= "i"; $par[] = (int)input('id'); }
if (input('id_kategori'))  { $w[] = "p.id_kategori = ?";  $types .= "i"; $par[] = (int)input('id_kategori'); }
if (input('id_mahasiswa')) { $w[] = "p.id_mahasiswa = ?"; $types .= "i"; $par[] = (int)input('id_mahasiswa'); }
if (input('status'))       { $w[] = "p.status = ?";       $types .= "s"; $par[] = input('status'); }
if (input('q')) {
    $w[] = "(p.nama_produk LIKE ? OR p.deskripsi LIKE ? OR u.nama LIKE ?)";
    $types .= "sss"; $like = "%" . input('q') . "%"; array_push($par, $like, $like, $like);
}

$sql = "
  SELECT p.*, k.nama_kategori,
         u.nama AS penjual, u.foto AS foto_penjual, m.universitas AS kampus,
         COALESCE(r.rata, 0) AS rating, COALESCE(r.jml, 0) AS ulasan,
         (SELECT gambar FROM portofolio WHERE id_mahasiswa = p.id_mahasiswa AND gambar IS NOT NULL
          ORDER BY id DESC LIMIT 1) AS foto_portofolio
  FROM produk p
  LEFT JOIN kategori k ON p.id_kategori = k.id
  LEFT JOIN users u ON u.id = p.id_mahasiswa
  LEFT JOIN mahasiswa m ON m.id_user = p.id_mahasiswa
  LEFT JOIN (SELECT id_mahasiswa, ROUND(AVG(rating), 1) AS rata, COUNT(*) AS jml
             FROM ulasan GROUP BY id_mahasiswa) r ON r.id_mahasiswa = p.id_mahasiswa"
  . ($w ? " WHERE " . implode(" AND ", $w) : "") .
  " ORDER BY p.is_prioritas DESC, p.id DESC";

echo json_encode(db_all($sql, $types, $par), JSON_UNESCAPED_UNICODE);
?>