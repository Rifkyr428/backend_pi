<?php
// Admin: POST {id} → tandai dana mahasiswa sudah dicairkan
include 'koneksi.php';
user_login(['admin']);
wajib(['id']);

$t = db_one("SELECT t.*, ps.id_mahasiswa FROM transaksi t JOIN pesanan ps ON ps.id = t.id_pesanan WHERE t.id = ?", "i", [(int)input('id')]);
if (!$t) gagal("Transaksi tidak ditemukan", 404);

db_exec("UPDATE transaksi SET status = 'cair', tanggal_cair = CURDATE() WHERE id = ?", "i", [$t['id']]);
buat_notifikasi($t['id_mahasiswa'], 'sistem', 'Dana dicairkan', 'Pendapatan bersih Rp ' . number_format($t['bersih'], 0, ',', '.') . ' telah dicairkan.', $t['id_pesanan']);
respon(["status" => "updated"]);
?>
