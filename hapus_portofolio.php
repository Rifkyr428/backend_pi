<?php
// Mahasiswa: POST {id}
include 'koneksi.php';
$u = user_login(['mahasiswa']);
$d = db_one("SELECT gambar FROM portofolio WHERE id = ? AND id_mahasiswa = ?", "ii", [(int)input('id'), $u['id']]);
if (!$d) gagal("Portofolio tidak ditemukan", 404);
hapus_file($d['gambar']);
db_exec("DELETE FROM portofolio WHERE id = ?", "i", [(int)input('id')]);
respon(["status" => "deleted"]);
?>
