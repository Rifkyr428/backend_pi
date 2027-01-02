<?php
// GET (publik) ?id=<id mahasiswa> → profil mahasiswa penyedia jasa: data diri, statistik, jasa, portofolio, ulasan.
// Yang ditampilkan hanya kontak publik pilihan mahasiswa (WhatsApp / email publik), bukan email login atau nomor akun.
include 'koneksi.php';
wajib(['id']);
$id = (int)input('id');

$m = db_one("SELECT u.id, u.nama, u.foto, u.created_at, m.universitas, m.jurusan_semester, m.bio, m.status_verifikasi, m.whatsapp, m.email_publik
             FROM users u JOIN mahasiswa m ON m.id_user = u.id
             WHERE u.id = ? AND u.role = 'mahasiswa' AND u.status = 'aktif'", "i", [$id]);
if (!$m) gagal("Profil mahasiswa tidak ditemukan", 404);

$ring = db_one("SELECT COALESCE(ROUND(AVG(rating),1),0) AS rating, COUNT(*) AS ulasan FROM ulasan WHERE id_mahasiswa = ?", "i", [$id]);
$selesai = db_one("SELECT COUNT(*) AS n FROM pesanan WHERE id_mahasiswa = ? AND status = 'completed'", "i", [$id]);

$jasa = db_all("SELECT p.id, p.id_mahasiswa, p.nama_produk, p.harga, p.deskripsi, p.foto, p.waktu_pengerjaan, p.maks_revisi,
                       p.is_prioritas, k.nama_kategori
                FROM produk p LEFT JOIN kategori k ON k.id = p.id_kategori
                WHERE p.id_mahasiswa = ? AND p.status = 'aktif'
                ORDER BY p.is_prioritas DESC, p.id DESC", "i", [$id]);
$porto = db_all("SELECT id, judul, gambar, created_at FROM portofolio WHERE id_mahasiswa = ? ORDER BY id DESC", "i", [$id]);
$ulasan = db_all("SELECT ul.rating, ul.komentar, ul.created_at, un.nama AS pemberi, un.foto AS foto_pemberi, ps.judul_jasa AS untuk
                  FROM ulasan ul JOIN users un ON un.id = ul.id_umkm JOIN pesanan ps ON ps.id = ul.id_pesanan
                  WHERE ul.id_mahasiswa = ? ORDER BY ul.id DESC LIMIT 50", "i", [$id]);

// Lengkapi tiap jasa dengan data yang dibutuhkan pop-up pemesanan
$cover = $porto[0]['gambar'] ?? null;
$keahlian = [];
foreach ($jasa as &$j) {
    $j['penjual'] = $m['nama']; $j['kampus'] = $m['universitas']; $j['foto_penjual'] = $m['foto'];
    $j['rating'] = $ring['rating']; $j['ulasan'] = $ring['ulasan']; $j['foto_portofolio'] = $cover;
    if ($j['nama_kategori']) $keahlian[$j['nama_kategori']] = true;
}

respon([
    "profil" => $m,
    "statistik" => ["rating" => $ring['rating'], "ulasan" => (int)$ring['ulasan'], "pesanan_selesai" => (int)$selesai['n'], "jumlah_jasa" => count($jasa)],
    "keahlian" => array_keys($keahlian),
    "jasa" => $jasa, "portofolio" => $porto, "ulasan" => $ulasan,
]);
?>