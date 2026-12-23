<?php
// UMKM/Admin: GET ?id_pesanan= → sinkronkan status pembayaran langsung ke Midtrans lalu kembalikan hasilnya.
// Dipakai setelah popup Snap ditutup, dan sebagai cadangan jika webhook tidak bisa menjangkau localhost.
include 'koneksi.php';
require_once 'midtrans.php';

$u = user_login(['umkm', 'admin']);
wajib(['id_pesanan']);
$id = (int)input('id_pesanan');

$ps = db_one("SELECT * FROM pesanan WHERE id = ?", "i", [$id]);
if (!$ps) gagal("Pesanan tidak ditemukan", 404);
if ($u['role'] === 'umkm' && (int)$ps['id_umkm'] !== (int)$u['id']) gagal("Bukan pesanan Anda", 403);

if (midtrans_siap()) {
    $rows = db_all("SELECT * FROM pembayaran WHERE id_pesanan = ? AND status IN ('pending','challenge') ORDER BY id DESC", "i", [$id]);
    foreach ($rows as $p) {
        [$kode, $d] = midtrans_http('GET', midtrans_url_api() . '/v2/' . rawurlencode($p['order_id']) . '/status');
        if ($kode === 200 && isset($d['transaction_status'])) {
            $hasil = midtrans_terapkan_status($p, $d);
            if ($hasil['lunas']) break;
        }
    }
}

$bayar = db_one("SELECT status, payment_type, dibayar_at FROM pembayaran WHERE id_pesanan = ?
                 ORDER BY (status IN ('settlement','capture')) DESC, id DESC LIMIT 1", "i", [$id]);
$ps = db_one("SELECT status FROM pesanan WHERE id = ?", "i", [$id]);

respon([
    "status"            => "success",
    "status_pesanan"    => $ps['status'],
    "status_pembayaran" => $bayar['status'] ?? null,
    "metode"            => $bayar['payment_type'] ?? null,
    "dibayar_at"        => $bayar['dibayar_at'] ?? null,
]);
?>