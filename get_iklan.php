<?php
// GET → iklan aktif (publik). Admin + token + ?semua=1 → semua iklan.
include 'koneksi.php';
if (input('semua') && bearer()) {
    user_login(['admin']);
    $rows = db_all("SELECT * FROM iklan ORDER BY id DESC");
} else {
    $rows = db_all("SELECT * FROM iklan WHERE aktif = 1
                    AND (tanggal_mulai IS NULL OR tanggal_mulai <= CURDATE())
                    AND (tanggal_selesai IS NULL OR tanggal_selesai >= CURDATE()) ORDER BY id");
}
echo json_encode($rows, JSON_UNESCAPED_UNICODE);
?>
