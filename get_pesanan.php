<?php
// GET (token) ?status= &id= . UMKM → pesanan sendiri · Mahasiswa → pesanan masuk · Admin → semua
include 'koneksi.php';
$u = user_login();

$w = []; $types = ""; $par = [];
if ($u['role'] === 'umkm')      { $w[] = "ps.id_umkm = ?";      $types .= "i"; $par[] = $u['id']; }
if ($u['role'] === 'mahasiswa') { $w[] = "ps.id_mahasiswa = ?"; $types .= "i"; $par[] = $u['id']; }
if (input('status')) { $w[] = "ps.status = ?"; $types .= "s"; $par[] = input('status'); }
if (input('id'))     { $w[] = "ps.id = ?";     $types .= "i"; $par[] = (int)input('id'); }

$rows = db_all("
  SELECT ps.*, un.nama AS nama_pemesan, um.nama_umkm, mh.nama AS nama_mahasiswa, m.universitas,
         k.nama_kategori, p.foto AS foto_jasa, DATEDIFF(ps.deadline, CURDATE()) AS sisa_hari,
         (SELECT status FROM pembayaran WHERE id_pesanan = ps.id
          ORDER BY (status IN ('settlement','capture')) DESC, id DESC LIMIT 1) AS status_pembayaran
  FROM pesanan ps
  JOIN users un ON un.id = ps.id_umkm
  LEFT JOIN umkm um ON um.id_user = ps.id_umkm
  JOIN users mh ON mh.id = ps.id_mahasiswa
  LEFT JOIN mahasiswa m ON m.id_user = ps.id_mahasiswa
  LEFT JOIN produk p ON p.id = ps.id_produk
  LEFT JOIN kategori k ON k.id = p.id_kategori"
  . ($w ? " WHERE " . implode(" AND ", $w) : "") . " ORDER BY ps.id DESC", $types, $par);

foreach ($rows as &$r) $r['kode'] = kode_pesanan($r['id']);
echo json_encode($rows, JSON_UNESCAPED_UNICODE);
?>
