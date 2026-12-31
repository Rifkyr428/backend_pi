<?php
// Data & aksi panel admin (khusus admin).
// GET  → {pesanan, mahasiswa, umkm}
// POST {aksi: verifikasi|tolak|hapus (id = id user) · bayar|cair (id = id pesanan)}
include 'koneksi.php';
$admin = user_login(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    wajib(['aksi', 'id']);
    $aksi = input('aksi'); $id = (int)input('id');

    if ($aksi === 'verifikasi' || $aksi === 'tolak') {
        if (!db_one("SELECT id_user FROM mahasiswa WHERE id_user = ?", "i", [$id])) gagal("Mahasiswa tidak ditemukan", 404);
        $st = $aksi === 'verifikasi' ? 'terverifikasi' : 'ditolak';
        db_exec("UPDATE mahasiswa SET status_verifikasi = ? WHERE id_user = ?", "si", [$st, $id]);
        buat_notifikasi($id, 'sistem', "Akun $st", "Status verifikasi akun Anda: $st.");
    } elseif ($aksi === 'hapus') {
        if (db_one("SELECT id FROM pesanan WHERE id_umkm = ? OR id_mahasiswa = ? LIMIT 1", "ii", [$id, $id]))
            gagal("Akun ini punya riwayat pesanan, jadi tidak boleh dihapus");
        db_exec("DELETE FROM users WHERE id = ? AND role <> 'admin'", "i", [$id]);
    } elseif ($aksi === 'bayar' || $aksi === 'cair') {
        $p = db_one("SELECT * FROM pesanan WHERE id = ?", "i", [$id]);
        if (!$p) gagal("Pesanan tidak ditemukan", 404);
        if ($aksi === 'bayar') {
            // Pembayaran dicek manual oleh admin (dipakai selama Midtrans belum aktif)
            if ($p['status'] !== 'pending') gagal("Pesanan ini tidak sedang menunggu pembayaran");
            db_exec("INSERT INTO pembayaran (id_pesanan, order_id, gross_amount, status, payment_type, dibayar_at)
                     VALUES (?, ?, ?, 'settlement', 'manual_admin', NOW())", "isi", [$id, "MANUAL-$id-" . time(), (int)$p['total']]);
            db_exec("UPDATE pesanan SET status = 'waiting' WHERE id = ?", "i", [$id]);
            buat_notifikasi($p['id_mahasiswa'], 'pesanan', kode_pesanan($id) . ' menunggu konfirmasi', $p['judul_jasa'], $id);
            buat_notifikasi($p['id_umkm'], 'pesanan', kode_pesanan($id) . ' pembayaran diterima', $p['judul_jasa'], $id);
        } else {
            if (!db_one("SELECT id FROM transaksi WHERE id_pesanan = ? AND status = 'menunggu'", "i", [$id]))
                gagal("Tidak ada dana yang menunggu dicairkan untuk pesanan ini");
            db_exec("UPDATE transaksi SET status = 'cair', tanggal_cair = CURDATE() WHERE id_pesanan = ?", "i", [$id]);
            buat_notifikasi($p['id_mahasiswa'], 'sistem', 'Dana dikirim', 'Dana ' . kode_pesanan($id) . ' sudah ditransfer.', $id);
        }
    } else {
        gagal("Aksi tidak dikenal");
    }
    respon(["status" => "ok"]);
}

respon([
    "pesanan" => db_all("SELECT p.id, p.status, p.total, p.biaya_layanan, p.judul_jasa, p.metode_pembayaran,
            u.nama AS klien, m.nama AS mahasiswa, d.no_rekening, d.no_ewallet, d.metode_terima, t.status AS dana
        FROM pesanan p JOIN users u ON u.id = p.id_umkm JOIN users m ON m.id = p.id_mahasiswa
        LEFT JOIN mahasiswa d ON d.id_user = p.id_mahasiswa LEFT JOIN transaksi t ON t.id_pesanan = p.id
        ORDER BY p.id DESC"),
    "mahasiswa" => db_all("SELECT u.id, u.nama, u.email, u.telepon, d.universitas, d.jurusan_semester, d.whatsapp, d.status_verifikasi,
            (SELECT COUNT(*) FROM pesanan p WHERE p.id_mahasiswa = u.id AND p.status = 'completed') AS selesai,
            (SELECT COUNT(*) FROM pesanan p WHERE p.id_mahasiswa = u.id AND p.status IN ('waiting','in_progress','review','revision')) AS aktif,
            (SELECT ROUND(AVG(rating),1) FROM ulasan x WHERE x.id_mahasiswa = u.id) AS rating
        FROM users u JOIN mahasiswa d ON d.id_user = u.id
        ORDER BY d.status_verifikasi = 'menunggu' DESC, u.id"),
    "umkm" => db_all("SELECT u.id, u.nama, u.email, u.telepon, k.nama_umkm, k.foto_toko,
            (SELECT COUNT(*) FROM pesanan p WHERE p.id_umkm = u.id) AS pesanan
        FROM users u LEFT JOIN umkm k ON k.id_user = u.id WHERE u.role = 'umkm' ORDER BY u.id"),
]);
?>