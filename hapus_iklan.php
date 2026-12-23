<?php
include 'koneksi.php';
user_login(['admin']);
$d = db_one("SELECT gambar FROM iklan WHERE id = ?", "i", [(int)input('id')]);
if (!$d) gagal("Iklan tidak ditemukan", 404);
hapus_file($d['gambar']);
db_exec("DELETE FROM iklan WHERE id = ?", "i", [(int)input('id')]);
respon(["status" => "deleted"]);
?>
