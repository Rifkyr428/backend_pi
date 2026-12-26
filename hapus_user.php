<?php
// Admin: POST {id_user} → hapus akun mahasiswa/UMKM yang belum punya riwayat pesanan
include 'koneksi.php';
user_login(['admin']);
wajib(['id_user']);

$id = (int)input('id_user');
$u = db_one("SELECT u.role, u.foto, m.foto_kartu FROM users u LEFT JOIN mahasiswa m ON m.id_user = u.id WHERE u.id = ?", "i", [$id]);
if (!$u) gagal("Akun tidak ditemukan", 404);
if ($u['role'] === 'admin') gagal("Akun admin tidak bisa dihapus", 403);

// Menghapus user ikut menghapus pesanan & transaksinya (ON DELETE CASCADE), jadi ditolak
$p = db_one("SELECT COUNT(*) AS n FROM pesanan WHERE id_umkm = ? OR id_mahasiswa = ?", "ii", [$id, $id]);
if ($p['n'] > 0) gagal("Akun ini punya {$p['n']} pesanan, jadi tidak bisa dihapus agar riwayat transaksi tidak hilang.", 409);

db_exec("DELETE FROM users WHERE id = ?", "i", [$id]);
hapus_file($u['foto']);
hapus_file($u['foto_kartu']);
respon(["status" => "deleted"]);
?>