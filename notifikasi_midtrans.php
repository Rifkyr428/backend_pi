<?php
// WEBHOOK dari Midtrans (HTTP Notification). Isi URL ini di dashboard Midtrans:
//   Settings → Configuration → Payment Notification URL
// URL harus bisa diakses dari internet (di komputer lokal pakai ngrok/tunnel).
include 'koneksi.php';
require_once 'midtrans.php';

$n = json_decode(file_get_contents("php://input"), true);
if (!is_array($n)) gagal("Body tidak valid");

$order_id = $n['order_id'] ?? '';
$sc       = $n['status_code'] ?? '';
$ga       = $n['gross_amount'] ?? '';
$sig      = $n['signature_key'] ?? '';

// 1) Verifikasi tanda tangan: SHA512(order_id + status_code + gross_amount + ServerKey)
$hitung = hash('sha512', $order_id . $sc . $ga . MIDTRANS_SERVER_KEY);
if (!midtrans_siap() || !hash_equals($hitung, (string)$sig)) gagal("Signature tidak valid", 403);

$p = db_one("SELECT * FROM pembayaran WHERE order_id = ?", "s", [$order_id]);
if (!$p) gagal("Order tidak dikenal", 404);

// 2) Jangan percaya isi notifikasi begitu saja: tanyakan status final langsung ke Midtrans
[$kode, $d] = midtrans_http('GET', midtrans_url_api() . '/v2/' . rawurlencode($order_id) . '/status');
if ($kode !== 200 || !isset($d['transaction_status'])) gagal("Gagal memverifikasi ke Midtrans", 502);

midtrans_terapkan_status($p, $d);
respon(["status" => "ok"]);
?>