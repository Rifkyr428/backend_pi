<?php
// Admin: POST multipart {nama, logo(file), urutan?}
include 'koneksi.php';
user_login(['admin']);
wajib(['nama']);
$logo = simpan_upload('logo', 'upload/sponsor/');
$r = db_exec("INSERT INTO sponsor (nama, logo, urutan) VALUES (?, ?, ?)", "ssi", [trim(input('nama')), $logo, (int)input('urutan', 0)]);
respon(["status" => "success", "id" => $r['id']]);
?>
