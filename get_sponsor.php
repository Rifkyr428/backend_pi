<?php
// GET → sponsor aktif (publik). Admin + token + ?semua=1 → semua
include 'koneksi.php';
if (input('semua') && bearer()) { user_login(['admin']); $rows = db_all("SELECT * FROM sponsor ORDER BY urutan, id"); }
else $rows = db_all("SELECT * FROM sponsor WHERE aktif = 1 ORDER BY urutan, id");
echo json_encode($rows, JSON_UNESCAPED_UNICODE);
?>
