<?php
// POST (token) {password_lama, password_baru}
include 'koneksi.php';
$u = user_login();
wajib(['password_lama', 'password_baru']);
if (strlen(input('password_baru')) < 6) gagal("Password baru minimal 6 karakter");

$row = db_one("SELECT password FROM users WHERE id = ?", "i", [$u['id']]);
if (!password_verify(input('password_lama'), $row['password'])) gagal("Password lama salah", 403);

db_exec("UPDATE users SET password = ? WHERE id = ?", "si", [password_hash(input('password_baru'), PASSWORD_DEFAULT), $u['id']]);
respon(["status" => "updated"]);
?>
