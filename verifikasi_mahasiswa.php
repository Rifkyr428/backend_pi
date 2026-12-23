<?php
// Admin: POST {id_user, status: terverifikasi|ditolak|menunggu}
include 'koneksi.php';
user_login(['admin']);
wajib(['id_user', 'status']);
if (!in_array(input('status'), ['terverifikasi', 'ditolak', 'menunggu'])) gagal("Status tidak valid");

db_exec("UPDATE mahasiswa SET status_verifikasi = ? WHERE id_user = ?", "si", [input('status'), (int)input('id_user')]);
buat_notifikasi((int)input('id_user'), 'sistem', 'Status verifikasi akun', 'Status akun Anda: ' . input('status'));
respon(["status" => "updated"]);
?>
