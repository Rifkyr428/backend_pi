<?php
// Mahasiswa: POST multipart {judul, gambar(file)}
include 'koneksi.php';
$u = user_login(['mahasiswa']);
wajib(['judul']);

$gambar = simpan_upload('gambar', 'upload/portofolio/');
$r = db_exec("INSERT INTO portofolio (id_mahasiswa, judul, gambar) VALUES (?, ?, ?)", "iss", [$u['id'], trim(input('judul')), $gambar]);
respon(["status" => "success", "id" => $r['id']]);
?>
