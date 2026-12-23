<?php
// GET (token) → notifikasi milik user + jumlah yang belum dibaca
include 'koneksi.php';
$u = user_login();

$data = db_all("SELECT * FROM notifikasi WHERE id_user = ? ORDER BY id DESC LIMIT 100", "i", [$u['id']]);
$belum = 0; foreach ($data as $d) if (!$d['sudah_dibaca']) $belum++;
echo json_encode(["belum_dibaca" => $belum, "data" => $data], JSON_UNESCAPED_UNICODE);
?>
