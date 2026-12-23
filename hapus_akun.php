<?php
// POST (token) {password} → menghapus akun sendiri beserta datanya
include 'koneksi.php';
$u = user_login(['umkm', 'mahasiswa']);
wajib(['password']);

$row = db_one("SELECT password FROM users WHERE id = ?", "i", [$u['id']]);
if (!password_verify(input('password'), $row['password'])) gagal("Password salah", 403);

hapus_file($u['foto']);
db_exec("DELETE FROM users WHERE id = ?", "i", [$u['id']]);
respon(["status" => "deleted"]);
?>
