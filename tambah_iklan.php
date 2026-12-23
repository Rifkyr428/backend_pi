<?php
// Admin: POST multipart {judul, gambar(file), link?, posisi?, tanggal_mulai?, tanggal_selesai?}
include 'koneksi.php';
user_login(['admin']);
wajib(['judul']);

$posisi = in_array(input('posisi'), ['utama', 'kecil', 'samping_atas', 'samping_bawah']) ? input('posisi') : 'utama';
$gambar = simpan_upload('gambar', 'upload/iklan/');
$r = db_exec("INSERT INTO iklan (judul, gambar, link, posisi, tanggal_mulai, tanggal_selesai) VALUES (?, ?, ?, ?, ?, ?)",
    "ssssss", [trim(input('judul')), $gambar, input('link'), $posisi, input('tanggal_mulai') ?: null, input('tanggal_selesai') ?: null]);
respon(["status" => "success", "id" => $r['id']]);
?>
