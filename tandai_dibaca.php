<?php
// POST (token) {id?}  — tanpa id = tandai semua sudah dibaca ("Tandai telah dibaca")
include 'koneksi.php';
$u = user_login();

if (input('id')) db_exec("UPDATE notifikasi SET sudah_dibaca = 1 WHERE id = ? AND id_user = ?", "ii", [(int)input('id'), $u['id']]);
else             db_exec("UPDATE notifikasi SET sudah_dibaca = 1 WHERE id_user = ?", "i", [$u['id']]);
respon(["status" => "updated"]);
?>
