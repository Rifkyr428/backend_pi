<?php
// Kontak & Dukungan.
// GET  (token)  → admin: semua keluhan · UMKM/mahasiswa: keluhan miliknya
// POST UMKM/mahasiswa {kategori, subjek, pesan} → kirim keluhan
// POST admin {id, status: baru|diproses|selesai, balasan?} → tanggapi
include 'koneksi.php';
$u = user_login(['umkm', 'mahasiswa', 'admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($u['role'] === 'admin') {
        wajib(['id', 'status']);
        if (!in_array(input('status'), ['baru', 'diproses', 'selesai'])) gagal("Status tidak valid");
        $k = db_one("SELECT * FROM keluhan WHERE id = ?", "i", [(int)input('id')]);
        if (!$k) gagal("Keluhan tidak ditemukan", 404);
        $balasan = trim((string)input('balasan', ''));
        if (strlen($balasan) > 2000) gagal("Balasan maksimal 2000 karakter");
        if ($balasan !== '' && $balasan !== (string)$k['balasan']) {
            db_exec("UPDATE keluhan SET status = ?, balasan = ?, dibalas_at = NOW() WHERE id = ?", "ssi", [input('status'), $balasan, $k['id']]);
            buat_notifikasi($k['id_user'], 'sistem', 'Keluhan Anda dibalas', $k['subjek']);
        } else {
            db_exec("UPDATE keluhan SET status = ? WHERE id = ?", "si", [input('status'), $k['id']]);
        }
        respon(["status" => "updated"]);
    }

    wajib(['kategori', 'subjek', 'pesan']);
    $kategori = trim((string)input('kategori')); $subjek = trim((string)input('subjek')); $pesan = trim((string)input('pesan'));
    if (!in_array($kategori, ['Pesanan', 'Pembayaran', 'Akun', 'Teknis', 'Lainnya'])) gagal("Kategori tidak valid");
    if ($subjek === '' || strlen($subjek) > 120) gagal("Subjek wajib diisi, maksimal 120 karakter");
    if (strlen($pesan) < 10 || strlen($pesan) > 2000) gagal("Pesan harus 10 sampai 2000 karakter");
    db_exec("INSERT INTO keluhan (id_user, kategori, subjek, pesan) VALUES (?, ?, ?, ?)", "isss", [$u['id'], $kategori, $subjek, $pesan]);
    respon(["status" => "success"]);
}

$sql = "SELECT k.*, u.nama, u.email, u.role FROM keluhan k JOIN users u ON u.id = k.id_user";
respon($u['role'] === 'admin'
    ? db_all("$sql ORDER BY k.status = 'selesai', k.id DESC")
    : db_all("$sql WHERE k.id_user = ? ORDER BY k.id DESC", "i", [$u['id']]));
?>