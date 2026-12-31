<?php
// GET (token) ?id= → detail 1 pesanan + file + riwayat pembayaran.
// Hanya UMKM pemesan, mahasiswa penyedia, atau admin yang boleh melihat.
include 'koneksi.php';
$u = user_login();
wajib(['id']);

$ps = db_one("
  SELECT ps.*, un.nama AS nama_pemesan, um.nama_umkm, mh.nama AS nama_mahasiswa, mh.foto AS foto_mahasiswa,
         m.universitas, k.nama_kategori, p.foto AS foto_jasa, p.nama_produk,
         DATEDIFF(ps.deadline, CURDATE()) AS sisa_hari
  FROM pesanan ps
  JOIN users un ON un.id = ps.id_umkm
  LEFT JOIN umkm um ON um.id_user = ps.id_umkm
  JOIN users mh ON mh.id = ps.id_mahasiswa
  LEFT JOIN mahasiswa m ON m.id_user = ps.id_mahasiswa
  LEFT JOIN produk p ON p.id = ps.id_produk
  LEFT JOIN kategori k ON k.id = p.id_kategori
  WHERE ps.id = ?", "i", [(int)input('id')]);

if (!$ps) gagal("Pesanan tidak ditemukan", 404);
if ($u['role'] === 'umkm' && (int)$ps['id_umkm'] !== (int)$u['id']) gagal("Bukan pesanan Anda", 403);
if ($u['role'] === 'mahasiswa' && (int)$ps['id_mahasiswa'] !== (int)$u['id']) gagal("Bukan pesanan Anda", 403);

$ps['kode'] = kode_pesanan($ps['id']);
$file  = db_all("SELECT id, jenis, nama_asli, ukuran, created_at FROM pesanan_file WHERE id_pesanan = ? ORDER BY id", "i", [$ps['id']]);
$bayar = db_all("SELECT order_id, status, payment_type, gross_amount, dibayar_at, created_at
                 FROM pembayaran WHERE id_pesanan = ? ORDER BY id DESC", "i", [$ps['id']]);

$ulasan = db_one("SELECT rating, komentar FROM ulasan WHERE id_pesanan = ?", "i", [$ps['id']]);
respon(["ulasan" => $ulasan, "pesanan" => $ps, "file" => $file, "pembayaran" => $bayar]);
?>