<?php
// GET ?id_mahasiswa= (publik) · tanpa parameter + token mahasiswa → milik sendiri
include 'koneksi.php';
$id = (int)input('id_mahasiswa');
if (!$id) { $u = user_login(['mahasiswa']); $id = $u['id']; }
echo json_encode(db_all("SELECT * FROM portofolio WHERE id_mahasiswa = ? ORDER BY id DESC", "i", [$id]), JSON_UNESCAPED_UNICODE);
?>
