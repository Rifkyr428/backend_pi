<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/laporan_data.php';

// Data keuangan hanya untuk admin
user_login(['admin']);

$laporan = mahakarya_laporan_data();
$bulan_aktif = $_GET['bulan'] ?? 'Nov';
$selected = null;
foreach ($laporan['proyeksi_bulanan'] as $row) {
    if (strcasecmp($row['bulan'], $bulan_aktif) === 0) {
        $selected = $row;
        break;
    }
}
if (!$selected) {
    $selected = $laporan['proyeksi_bulanan'][10]; // Nov
}

$total_pendapatan = (int)$selected['total_pendapatan'];
$total_pengeluaran = (int)$laporan['ringkasan_rab']['operasional_bulanan'];
$laba_bersih = $total_pendapatan - $total_pengeluaran;
$margin_keuntungan = $total_pendapatan > 0 ? round(($laba_bersih / $total_pendapatan) * 100, 2) : 0;

$db_stats = [
    'total_mahasiswa' => 156,
    'total_umkm' => 84,
    'total_jasa' => 42,
    'pesanan_aktif' => 28,
];

if (isset($conn) && $conn instanceof mysqli && !$conn->connect_error) {
    $qMhs = @$conn->query("SELECT COUNT(*) AS c FROM users WHERE role = 'mahasiswa'");
    if ($qMhs && ($r = $qMhs->fetch_assoc()) && (int)$r['c'] > 0) $db_stats['total_mahasiswa'] = (int)$r['c'];
    $qUmkm = @$conn->query("SELECT COUNT(*) AS c FROM users WHERE role = 'umkm'");
    if ($qUmkm && ($r = $qUmkm->fetch_assoc()) && (int)$r['c'] > 0) $db_stats['total_umkm'] = (int)$r['c'];
    $qJasa = @$conn->query("SELECT COUNT(*) AS c FROM produk");
    if ($qJasa && ($r = $qJasa->fetch_assoc()) && (int)$r['c'] > 0) $db_stats['total_jasa'] = (int)$r['c'];
    $qOrd = @$conn->query("SELECT COUNT(*) AS c FROM pesanan WHERE status IN ('menunggu','sedang_dikerjakan','revisi','in_progress','revision')");
    if ($qOrd && ($r = $qOrd->fetch_assoc()) && (int)$r['c'] > 0) $db_stats['pesanan_aktif'] = (int)$r['c'];
}

echo json_encode([
    'success' => true,
    'bulan_aktif' => $selected['bulan'],
    'kpi' => [
        'total_pendapatan' => $total_pendapatan,
        'total_pengeluaran' => $total_pengeluaran,
        'modal_awal' => (int)$laporan['ringkasan_rab']['modal_awal'],
        'laba_bersih' => $laba_bersih,
        'margin_keuntungan' => $margin_keuntungan,
        'komisi_platform' => (int)$selected['komisi'],
        'biaya_layanan' => (int)$selected['biaya_layanan'],
        'prioritas_jasa' => (int)$selected['prioritas'],
        'iklan_homepage' => (int)$selected['iklan'],
        'sponsor' => (int)$selected['sponsor'],
        'pesanan_aktif' => $db_stats['pesanan_aktif'],
        'total_mahasiswa' => $db_stats['total_mahasiswa'],
        'total_umkm' => $db_stats['total_umkm'],
        'jasa_tersedia' => $db_stats['total_jasa'],
        'payback_period' => $laporan['ringkasan_rab']['payback_period_teks'],
        'bep_bulan_ke' => $laporan['ringkasan_rab']['bep_bulan_ke'],
    ],
    'laporan' => $laporan,
]);