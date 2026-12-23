<?php
// Admin: GET → angka ringkasan, tren 6 bulan, jasa populer, 5 pesanan terbaru
include 'koneksi.php';
user_login(['admin']);

$ring = db_one("
  SELECT
   (SELECT COALESCE(SUM(total),0) FROM pesanan WHERE status = 'completed') AS total_pendapatan,
   (SELECT COUNT(*) FROM pesanan WHERE status IN ('waiting','in_progress','review','revision')) AS pesanan_aktif,
   (SELECT COUNT(*) FROM users WHERE role = 'mahasiswa') AS total_mahasiswa,
   (SELECT COUNT(*) FROM produk WHERE status = 'aktif') AS jasa_tersedia,
   (SELECT COUNT(*) FROM kategori) AS jumlah_kategori");

$tren = db_all("
  SELECT DATE_FORMAT(tanggal_pesan, '%Y-%m') AS bulan, SUM(total) AS total
  FROM pesanan WHERE status = 'completed' AND tanggal_pesan >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
  GROUP BY bulan ORDER BY bulan");

$populer = db_all("
  SELECT COALESCE(k.nama_kategori, 'Lainnya') AS kategori, COUNT(*) AS jumlah
  FROM pesanan ps LEFT JOIN produk p ON p.id = ps.id_produk LEFT JOIN kategori k ON k.id = p.id_kategori
  GROUP BY kategori ORDER BY jumlah DESC LIMIT 5");

$terbaru = db_all("
  SELECT ps.id, ps.judul_jasa AS jasa, ps.status, ps.total, ps.metode_pembayaran AS transfer,
         um.nama_umkm AS klien, mh.nama AS mahasiswa
  FROM pesanan ps LEFT JOIN umkm um ON um.id_user = ps.id_umkm JOIN users mh ON mh.id = ps.id_mahasiswa
  ORDER BY ps.id DESC LIMIT 5");
foreach ($terbaru as &$t) $t['kode'] = kode_pesanan($t['id']);

respon(["ringkasan" => $ring, "tren_bulanan" => $tren, "jasa_populer" => $populer, "pesanan_terbaru" => $terbaru]);
?>
