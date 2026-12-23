<?php
// POST multipart (token) {id, status, file_hasil(file, opsional)}
// Alur status:
//   mahasiswa: waiting → in_progress | cancelled · in_progress → review · revision → review
//   umkm     : pending → cancelled · review → completed | revision   (pending → waiting hanya lewat pembayaran Midtrans)
//   admin    : bebas
include 'koneksi.php';
$u = user_login();
wajib(['id', 'status']);

$id = (int)input('id'); $baru = input('status');
$ps = db_one("SELECT * FROM pesanan WHERE id = ?", "i", [$id]);
if (!$ps) gagal("Pesanan tidak ditemukan", 404);

$semua = ['pending', 'waiting', 'in_progress', 'review', 'revision', 'completed', 'cancelled'];
if (!in_array($baru, $semua)) gagal("Status tidak valid");

$alur = [
  'mahasiswa' => ['waiting' => ['in_progress', 'cancelled'], 'in_progress' => ['review'], 'revision' => ['review']],
  'umkm'      => ['pending' => ['cancelled'], 'review' => ['completed', 'revision']],
];

if ($u['role'] === 'mahasiswa' && (int)$ps['id_mahasiswa'] !== (int)$u['id']) gagal("Bukan pesanan Anda", 403);
if ($u['role'] === 'umkm' && (int)$ps['id_umkm'] !== (int)$u['id']) gagal("Bukan pesanan Anda", 403);
if ($u['role'] !== 'admin' && !in_array($baru, $alur[$u['role']][$ps['status']] ?? [])) {
    gagal("Perubahan status {$ps['status']} → $baru tidak diizinkan", 403);
}

$tambahan = ""; $types = "s"; $par = [$baru];
if ($baru === 'revision') {
    if ($ps['revisi_terpakai'] >= $ps['maks_revisi']) gagal("Batas revisi sudah habis");
    $tambahan .= ", revisi_terpakai = revisi_terpakai + 1";
}
if ($baru === 'review' && ($f = simpan_upload('file_hasil', 'upload/hasil/', ['jpg','jpeg','png','gif','webp','pdf','zip']))) {
    hapus_file($ps['file_hasil']);
    $tambahan .= ", file_hasil = ?"; $types .= "s"; $par[] = $f;
}
$types .= "i"; $par[] = $id;
db_exec("UPDATE pesanan SET status = ? $tambahan WHERE id = ?", $types, $par);

// Pesanan selesai → buat transaksi (komisi 10%) + ingatkan UMKM memberi ulasan
if ($baru === 'completed') {
    $bruto  = (int)$ps['total'] - (int)$ps['biaya_layanan'];     // biaya layanan = pendapatan platform
    $komisi = (int)round($bruto * KOMISI_PERSEN / 100);
    db_exec("INSERT IGNORE INTO transaksi (id_pesanan, bruto, komisi, bersih, status, tanggal)
             VALUES (?, ?, ?, ?, 'menunggu', CURDATE())", "iiii", [$id, $bruto, $komisi, $bruto - $komisi]);
    $m = db_one("SELECT nama FROM users WHERE id = ?", "i", [$ps['id_mahasiswa']]);
    buat_notifikasi($ps['id_umkm'], 'ulasan', 'Jangan Lupa beri Ulasan!',
        "Bagaimana pengalaman anda dengan {$m['nama']}? Ulasan anda sangat membantu pelanggan lain.", $id);
}

// Beri tahu pihak lawan
$label = ['waiting' => 'menunggu konfirmasi', 'in_progress' => 'sedang dikerjakan', 'review' => 'terkirim, menunggu review',
          'revision' => 'diminta revisi', 'completed' => 'selesai', 'cancelled' => 'dibatalkan', 'pending' => 'menunggu pembayaran'];
$tujuan = $u['id'] == $ps['id_umkm'] ? $ps['id_mahasiswa'] : $ps['id_umkm'];
buat_notifikasi($tujuan, 'pesanan', kode_pesanan($id) . ' ' . $label[$baru], $ps['judul_jasa'], $id);

respon(["status" => "updated"]);
?>
