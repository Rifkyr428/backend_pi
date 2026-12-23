<?php
// POST multipart: id_kategori, nama_produk, harga, stok, deskripsi, foto(file, opsional),
//                 id_mahasiswa (admin) · waktu_pengerjaan, maks_revisi, status
include 'koneksi.php';
$u = izin_tulis(['admin', 'mahasiswa']);

wajib(['id_kategori', 'nama_produk', 'harga']);

// Mahasiswa yang login otomatis menjadi pemilik jasa
$id_mahasiswa = ($u && $u['role'] === 'mahasiswa') ? $u['id'] : (input('id_mahasiswa') ? (int)input('id_mahasiswa') : null);

$path = simpan_upload('foto');   // foto cover (opsional)

$r = db_exec("INSERT INTO produk
  (id_kategori, nama_produk, harga, stok, foto, deskripsi, id_mahasiswa, waktu_pengerjaan, maks_revisi, status)
  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
  "isiissiiis",
  [(int)input('id_kategori'), trim(input('nama_produk')), (int)input('harga'), (int)input('stok', 0),
   $path, input('deskripsi', ''), $id_mahasiswa,
   (int)input('waktu_pengerjaan', 7), (int)input('maks_revisi', 3),
   input('status') === 'nonaktif' ? 'nonaktif' : 'aktif']);

respon(["status" => "success", "id" => $r['id']]);
?>
