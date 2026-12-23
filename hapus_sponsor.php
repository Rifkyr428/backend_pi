<?php
include 'koneksi.php';
user_login(['admin']);
$d = db_one("SELECT logo FROM sponsor WHERE id = ?", "i", [(int)input('id')]);
if (!$d) gagal("Sponsor tidak ditemukan", 404);
hapus_file($d['logo']);
db_exec("DELETE FROM sponsor WHERE id = ?", "i", [(int)input('id')]);
respon(["status" => "deleted"]);
?>
