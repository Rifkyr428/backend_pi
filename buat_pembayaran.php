<?php
// UMKM: POST {id_pesanan, metode?: bank|ewallet} → membuat transaksi Snap Midtrans, mengembalikan snap_token.
include 'koneksi.php';
require_once 'midtrans.php';

$u = user_login(['umkm']);
wajib(['id_pesanan']);

$ps = db_one("SELECT * FROM pesanan WHERE id = ? AND id_umkm = ?", "ii", [(int)input('id_pesanan'), $u['id']]);
if (!$ps) gagal("Pesanan tidak ditemukan", 404);
if ($ps['status'] !== 'pending') gagal("Pesanan ini tidak sedang menunggu pembayaran");

if (!midtrans_siap()) {
    gagal("Pembayaran Midtrans belum dikonfigurasi di server.", 503);
}

// Metode pilihan UMKM (dari pop-up pesanan) atau yang tersimpan di pesanan
$metode = input('metode') ?: $ps['metode_pembayaran'];
if (!in_array($metode, ['bank', 'ewallet'])) $metode = null;

// Pakai ulang token yang masih berlaku (< 23 jam) agar tidak membuat transaksi ganda
// (tidak dipakai ulang jika UMKM baru saja memilih metode yang berbeda)
$lama = input('metode') ? null : db_one("SELECT * FROM pembayaran
                WHERE id_pesanan = ? AND status = 'pending' AND snap_token IS NOT NULL
                  AND created_at > DATE_SUB(NOW(), INTERVAL 23 HOUR)
                ORDER BY id DESC LIMIT 1", "i", [$ps['id']]);
if ($lama) {
    respon(["status" => "success", "snap_token" => $lama['snap_token'], "redirect_url" => $lama['redirect_url'],
            "order_id" => $lama['order_id'], "client_key" => MIDTRANS_CLIENT_KEY, "is_production" => MIDTRANS_PRODUCTION]);
}

$order_id = "MHK-" . $ps['id'] . "-" . time();
// Rincian item: jasa × jumlah + biaya layanan (jumlah semua item HARUS sama dengan gross_amount)
$biaya  = (int)$ps['biaya_layanan'];
$jumlah = max(1, (int)$ps['jumlah']);
$satuan = (int)(((int)$ps['total'] - $biaya) / $jumlah);
$items  = [["id" => "JASA-" . $ps['id_produk'], "price" => $satuan, "quantity" => $jumlah,
            "name" => mb_substr($ps['judul_jasa'], 0, 50)]];
if ($biaya > 0) $items[] = ["id" => "BIAYA-LAYANAN", "price" => $biaya, "quantity" => 1, "name" => "Biaya Layanan"];

$body = [
    "transaction_details" => ["order_id" => $order_id, "gross_amount" => (int)$ps['total']],
    "customer_details"    => ["first_name" => $u['nama'], "email" => $u['email'], "phone" => (string)$u['telepon']],
    "item_details"        => $items,
];

if ($metode && midtrans_channel($metode)) $body['enabled_payments'] = midtrans_channel($metode);

[$kode, $d] = midtrans_http('POST', midtrans_url_snap(), $body);
if (($kode !== 201 || empty($d['token'])) && isset($body['enabled_payments'])) {
    unset($body['enabled_payments']);            // channel belum aktif di akun → coba tanpa pembatasan
    [$kode, $d] = midtrans_http('POST', midtrans_url_snap(), $body);
}
if ($kode !== 201 || empty($d['token'])) {
    $alasan = $d['error_messages'][0] ?? ($d['status_message'] ?? "HTTP $kode");
    gagal("Midtrans menolak permintaan: $alasan", 502);
}

db_exec("INSERT INTO pembayaran (id_pesanan, order_id, gross_amount, snap_token, redirect_url) VALUES (?, ?, ?, ?, ?)",
    "isiss", [$ps['id'], $order_id, (int)$ps['total'], $d['token'], $d['redirect_url'] ?? null]);

respon(["status" => "success", "snap_token" => $d['token'], "redirect_url" => $d['redirect_url'] ?? null,
        "order_id" => $order_id, "client_key" => MIDTRANS_CLIENT_KEY, "is_production" => MIDTRANS_PRODUCTION]);
?>
