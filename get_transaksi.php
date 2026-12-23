<?php
// GET (token) ?status=menunggu|cair
// Mahasiswa → transaksi sendiri · Admin → semua. Menyertakan ringkasan.
include 'koneksi.php';
$u = user_login(['mahasiswa', 'admin']);

$w = []; $types = ""; $par = [];
if ($u['role'] === 'mahasiswa') { $w[] = "ps.id_mahasiswa = ?"; $types .= "i"; $par[] = $u['id']; }
if (input('status')) { $w[] = "t.status = ?"; $types .= "s"; $par[] = input('status'); }
$where = $w ? " WHERE " . implode(" AND ", $w) : "";

$rows = db_all("
  SELECT t.*, ps.judul_jasa, ps.metode_pembayaran, mh.nama AS nama_mahasiswa, um.nama_umkm
  FROM transaksi t
  JOIN pesanan ps ON ps.id = t.id_pesanan
  JOIN users mh ON mh.id = ps.id_mahasiswa
  LEFT JOIN umkm um ON um.id_user = ps.id_umkm" . $where . " ORDER BY t.tanggal DESC, t.id DESC", $types, $par);
foreach ($rows as &$r) $r['kode'] = kode_pesanan($r['id_pesanan']);

$ring = db_one("
  SELECT COALESCE(SUM(CASE WHEN t.status='cair' THEN t.bersih END),0) AS pendapatan_bersih,
         COALESCE(SUM(CASE WHEN t.status='menunggu' THEN t.bersih END),0) AS menunggu_cair,
         COALESCE(SUM(t.komisi),0) AS biaya_platform,
         COALESCE(SUM(t.bruto),0) AS total_bruto
  FROM transaksi t JOIN pesanan ps ON ps.id = t.id_pesanan" . $where, $types, $par);

echo json_encode(["ringkasan" => $ring, "data" => $rows], JSON_UNESCAPED_UNICODE);
?>
