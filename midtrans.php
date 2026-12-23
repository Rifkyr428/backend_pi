<?php
// =====================================================================
//  MIDTRANS — konfigurasi & fungsi bantu (dipakai buat_pembayaran.php,
//  cek_pembayaran.php, notifikasi_midtrans.php)
//
//  JANGAN taruh Server Key di React / frontend, dan jangan upload file kunci ke GitHub.
//  Cara mengisi kunci:
//    1. Salin  midtrans.local.php.contoh  menjadi  midtrans.local.php
//    2. Isi Server Key & Client Key SANDBOX dari dashboard Midtrans
//       (Settings → Access Keys, environment Sandbox).
// =====================================================================
if (file_exists(__DIR__ . '/midtrans.local.php')) {
    require __DIR__ . '/midtrans.local.php';
}
if (!defined('MIDTRANS_PRODUCTION')) define('MIDTRANS_PRODUCTION', false);   // false = Sandbox
if (!defined('MIDTRANS_SERVER_KEY')) define('MIDTRANS_SERVER_KEY', 'ISI_SERVER_KEY_SANDBOX');
if (!defined('MIDTRANS_CLIENT_KEY')) define('MIDTRANS_CLIENT_KEY', 'ISI_CLIENT_KEY_SANDBOX');

// true jika kunci sudah diisi (bukan teks contoh)
function midtrans_siap() {
    return MIDTRANS_SERVER_KEY !== '' && MIDTRANS_CLIENT_KEY !== ''
        && strpos(MIDTRANS_SERVER_KEY, 'ISI_') !== 0 && strpos(MIDTRANS_CLIENT_KEY, 'ISI_') !== 0;
}

function midtrans_url_snap() {
    return MIDTRANS_PRODUCTION ? 'https://app.midtrans.com/snap/v1/transactions'
                               : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
}

function midtrans_url_api() {
    return MIDTRANS_PRODUCTION ? 'https://api.midtrans.com' : 'https://api.sandbox.midtrans.com';
}

// Panggil API Midtrans (Basic Auth: Server Key sebagai username, password kosong)
function midtrans_http($method, $url, $body = null) {
    $ch = curl_init($url);
    $opt = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 25,
        CURLOPT_USERPWD        => MIDTRANS_SERVER_KEY . ':',
        CURLOPT_HTTPHEADER     => ['Accept: application/json', 'Content-Type: application/json'],
        CURLOPT_CUSTOMREQUEST  => $method,
    ];
    if ($body !== null) $opt[CURLOPT_POSTFIELDS] = json_encode($body);
    curl_setopt_array($ch, $opt);

    $res = curl_exec($ch);
    if ($res === false) {
        $err = curl_error($ch);
        curl_close($ch);
        gagal("Tidak bisa menghubungi Midtrans: $err", 502);
    }
    $kode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    $data = json_decode($res, true);
    return [$kode, is_array($data) ? $data : []];
}

// Terapkan status dari Midtrans ke tabel pembayaran & pesanan (aman dipanggil berulang).
// $p = baris tabel pembayaran, $d = respon status Midtrans (notifikasi/GET status).
function midtrans_terapkan_status($p, $d) {
    $ts    = $d['transaction_status'] ?? '';
    $fraud = $d['fraud_status'] ?? null;
    $gross = (int) round((float) ($d['gross_amount'] ?? 0));

    // Pastikan nominal dari Midtrans sama dengan nominal yang kita buat
    if ($gross !== (int) $p['gross_amount']) gagal("Nominal pembayaran tidak sesuai", 409);

    $status = $ts;
    $lunas  = false;
    if ($ts === 'capture') {                       // kartu kredit
        if ($fraud === 'accept') $lunas = true; else $status = 'challenge';
    } elseif ($ts === 'settlement') {
        $lunas = true;
    }
    $valid = ['pending', 'challenge', 'settlement', 'capture', 'deny', 'cancel', 'expire', 'failure', 'refund', 'partial_refund'];
    if (!in_array($status, $valid)) $status = 'pending';

    db_exec("UPDATE pembayaran
             SET status = ?, payment_type = ?, transaction_id = ?, fraud_status = ?,
                 dibayar_at = IF(? = 1, COALESCE(dibayar_at, NOW()), dibayar_at)
             WHERE id = ?",
        "ssssii", [$status, $d['payment_type'] ?? null, $d['transaction_id'] ?? null, $fraud, $lunas ? 1 : 0, $p['id']]);

    if ($lunas) {
        // Pesanan "menunggu pembayaran" → "menunggu konfirmasi mahasiswa" (hanya sekali)
        $r = db_exec("UPDATE pesanan SET status = 'waiting', metode_pembayaran = ? WHERE id = ? AND status = 'pending'",
            "si", [$d['payment_type'] ?? 'midtrans', $p['id_pesanan']]);
        if ($r['rows'] > 0) {
            $ps = db_one("SELECT * FROM pesanan WHERE id = ?", "i", [$p['id_pesanan']]);
            buat_notifikasi($ps['id_umkm'], 'pesanan', 'Pembayaran berhasil',
                kode_pesanan($ps['id']) . ' sudah dibayar dan menunggu konfirmasi mahasiswa.', $ps['id']);
            buat_notifikasi($ps['id_mahasiswa'], 'pesanan', 'Pesanan baru (sudah dibayar)',
                $ps['judul_jasa'] . ' — ' . kode_pesanan($ps['id']) . '. Silakan konfirmasi pesanan.', $ps['id']);
        }
    }
    return ["pembayaran_status" => $status, "lunas" => $lunas];
}

// Pembatasan channel Snap sesuai pilihan UMKM ("Transfer Bank" / "E-Wallet").
// Nama channel mengikuti parameter "enabled_payments" pada dokumentasi Snap Midtrans.
// SESUAIKAN dengan channel yang aktif di akun Midtrans Anda. Jika Midtrans menolak salah satu nama,
// buat_pembayaran.php otomatis mencoba lagi tanpa pembatasan (semua metode tampil).
function midtrans_channel($metode) {
    $peta = [
        'bank'    => ['bca_va', 'bni_va', 'bri_va', 'permata_va', 'other_va'],
        'ewallet' => ['gopay', 'shopeepay'],
    ];
    return $peta[$metode] ?? null;
}
?>