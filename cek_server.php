<?php
// ALAT BANTU: buka  http://localhost/backend_pi/cek_server.php  di browser.
// Menampilkan apakah koneksi database, kolom/tabel hasil migrasi, dan cURL sudah siap.
// Hanya bisa dibuka dari komputer ini (localhost).
include 'koneksi.php';
require_once 'midtrans.php';

if (!in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'])) {
    gagal("Halaman ini hanya bisa dibuka dari komputer server", 403);
}

// [tabel, kolom, file migrasi yang membuatnya]
$kolom = [
    ["users",     "status",           "migration_revisi.sql"],
    ["mahasiswa", "metode_terima",    "migration_tahap3a.sql"],
    ["pesanan",   "catatan_tambahan", "migration_tahap3a.sql"],
    ["pesanan",   "jumlah",           "migration_tahap3c.sql"],
    ["pesanan",   "biaya_layanan",    "migration_tahap3c.sql"],
];
$tabel = [
    ["pembayaran",  "migration_revisi.sql"],
    ["pesanan_file", "migration_tahap3a.sql"],
];

$kurang = [];
foreach ($kolom as [$t, $k, $m]) {
    $r = db_one("SELECT COUNT(*) AS n FROM information_schema.COLUMNS
                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?", "ss", [$t, $k]);
    if (!$r['n']) $kurang[] = ["item" => "kolom $t.$k", "jalankan" => $m];
}
foreach ($tabel as [$t, $m]) {
    $r = db_one("SELECT COUNT(*) AS n FROM information_schema.TABLES
                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?", "s", [$t]);
    if (!$r['n']) $kurang[] = ["item" => "tabel $t", "jalankan" => $m];
}

$admin = db_one("SELECT COUNT(*) AS n FROM users WHERE role = 'admin' AND password <> '!'");

respon([
    "status"          => $kurang ? "perlu_migrasi" : "ok",
    "database"        => db_one("SELECT DATABASE() AS d")['d'],
    "php"             => PHP_VERSION,
    "curl_aktif"      => function_exists('curl_init'),
    "midtrans_siap"   => midtrans_siap(),
    "jumlah_admin"    => (int)$admin['n'],
    "belum_dimigrasi" => $kurang,
    "petunjuk"        => $kurang
        ? "Jalankan file SQL yang disebut di 'belum_dimigrasi' lewat phpMyAdmin (tab SQL), sesuai urutan: migration_revisi → tahap3a → tahap3c."
        : "Struktur database sudah lengkap.",
]);
?>