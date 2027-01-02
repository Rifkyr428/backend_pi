<?php
// Mahasiswa: GET (token) → statistik, pesanan aktif, ulasan terbaru, kelayakan Jasa Prioritas
include 'koneksi.php';
$u = user_login(['mahasiswa']);

$ring = db_one("
  SELECT
   (SELECT COALESCE(SUM((total - biaya_layanan) - ROUND((total - biaya_layanan) * " . (int)KOMISI_PERSEN . " / 100)),0) FROM pesanan
      WHERE id_mahasiswa = ? AND status = 'completed') AS pendapatan_bersih,
   (SELECT COUNT(*) FROM pesanan WHERE id_mahasiswa = ? AND status IN ('waiting','in_progress','review','revision')) AS pesanan_aktif,
   (SELECT COUNT(*) FROM pesanan WHERE id_mahasiswa = ? AND status = 'in_progress') AS sedang_berjalan,
   (SELECT COUNT(*) FROM pesanan WHERE id_mahasiswa = ? AND status = 'completed') AS pesanan_selesai,
   (SELECT COALESCE(ROUND(AVG(rating),1),0) FROM ulasan WHERE id_mahasiswa = ?) AS rating_rata,
   (SELECT COUNT(*) FROM ulasan WHERE id_mahasiswa = ?) AS jumlah_ulasan", "iiiiii",
   [$u['id'], $u['id'], $u['id'], $u['id'], $u['id'], $u['id']]);

$aktif = db_all("
  SELECT ps.id, ps.judul_jasa, ps.status, ps.deadline, DATEDIFF(ps.deadline, CURDATE()) AS sisa_hari, um.nama_umkm AS klien
  FROM pesanan ps LEFT JOIN umkm um ON um.id_user = ps.id_umkm
  WHERE ps.id_mahasiswa = ? AND ps.status IN ('waiting','in_progress','review','revision')
  ORDER BY ps.deadline", "i", [$u['id']]);
foreach ($aktif as &$a) $a['kode'] = kode_pesanan($a['id']);

$ulasan = db_all("
  SELECT ul.rating, ul.komentar, ul.created_at, un.nama AS pemberi, ps.judul_jasa AS untuk
  FROM ulasan ul JOIN users un ON un.id = ul.id_umkm JOIN pesanan ps ON ps.id = ul.id_pesanan
  WHERE ul.id_mahasiswa = ? ORDER BY ul.id DESC LIMIT 5", "i", [$u['id']]);

respon([
  "ringkasan" => $ring,
  "pesanan_aktif" => $aktif,
  "ulasan_terbaru" => $ulasan,
  "memenuhi_syarat_prioritas" => ($ring['jumlah_ulasan'] > 0 && $ring['rating_rata'] >= MIN_RATING_PRIORITAS),
  "harga_prioritas" => HARGA_PRIORITAS,
]);
?>