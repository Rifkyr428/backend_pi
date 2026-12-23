<?php
// UMKM: POST multipart/JSON
//   id_produk, catatan (= brief, min. 10 karakter), catatan_tambahan?, jumlah? (1–10), metode? (bank|ewallet),
//   referensi[] (file opsional, maks. 5 file @ 20 MB: jpg, png, webp, gif, pdf, zip)
// Total = harga × jumlah + biaya layanan. Status awal "pending" (menunggu pembayaran);
// berubah menjadi "waiting" HANYA setelah Midtrans memastikan pembayaran lunas.
include 'koneksi.php';
$u = user_login(['umkm']);
wajib(['id_produk', 'catatan']);

if (mb_strlen(trim(input('catatan'))) < 10) gagal("Brief kebutuhan minimal 10 karakter");

$jumlah = (int)input('jumlah', 1);
if ($jumlah < 1 || $jumlah > MAKS_JUMLAH_PESANAN) gagal("Jumlah harus 1 sampai " . MAKS_JUMLAH_PESANAN);

$p = db_one("SELECT p.*, m.status_verifikasi FROM produk p
             LEFT JOIN mahasiswa m ON m.id_user = p.id_mahasiswa
             WHERE p.id = ? AND p.status = 'aktif'", "i", [(int)input('id_produk')]);
if (!$p) gagal("Jasa tidak ditemukan / tidak aktif", 404);
if (!$p['id_mahasiswa']) gagal("Jasa ini belum memiliki penyedia");
if ($p['status_verifikasi'] !== 'terverifikasi') gagal("Penyedia jasa ini belum diverifikasi admin");

$metode = in_array(input('metode'), ['bank', 'ewallet']) ? input('metode') : null;
$total  = (int)$p['harga'] * $jumlah + BIAYA_LAYANAN;     // harga dihitung di server, bukan dari browser

// File referensi divalidasi & disimpan DULU, sehingga pesanan tidak terbuat jika file bermasalah
$file = simpan_upload_banyak('referensi', 'upload/pesanan/', ['jpg', 'jpeg', 'png', 'webp', 'gif', 'pdf', 'zip'], 5, 20 * 1024 * 1024);

$r = db_exec("INSERT INTO pesanan
  (id_umkm, id_produk, id_mahasiswa, judul_jasa, catatan, catatan_tambahan, jumlah, biaya_layanan, total,
   status, deadline, maks_revisi, metode_pembayaran)
  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', DATE_ADD(CURDATE(), INTERVAL ? DAY), ?, ?)",
  "iiisssiiiiis",
  [$u['id'], $p['id'], $p['id_mahasiswa'], $p['nama_produk'], trim(input('catatan')), trim((string)input('catatan_tambahan')),
   $jumlah, BIAYA_LAYANAN, $total, $p['waktu_pengerjaan'], $p['maks_revisi'], $metode]);

foreach ($file as $f) {
    db_exec("INSERT INTO pesanan_file (id_pesanan, id_pengunggah, jenis, nama_asli, path, ukuran) VALUES (?, ?, 'referensi', ?, ?, ?)",
        "iissi", [$r['id'], $u['id'], $f['nama'], $f['path'], $f['ukuran']]);
}

buat_notifikasi($u['id'], 'pesanan', 'Pesanan dibuat', kode_pesanan($r['id']) . ' menunggu pembayaran.', $r['id']);
respon(["status" => "success", "id" => $r['id'], "kode" => kode_pesanan($r['id']), "total" => $total, "jumlah_file" => count($file)]);
?>
