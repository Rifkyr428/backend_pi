<?php
// =====================================================================
//  FUNGSI BANTU  (di-include otomatis oleh koneksi.php)
// =====================================================================

// ---------- PENGATURAN ----------
// false = endpoint kategori & produk tetap terbuka seperti di modul (tanpa token). JANGAN dipakai di server.
// true  = wajib login: kategori → admin, produk → admin / mahasiswa pemilik.
define('PROTEKSI_MODUL', true);
define('KOMISI_PERSEN', 10);
define('HARGA_PRIORITAS', 35000);
define('MIN_RATING_PRIORITAS', 4.0);
define('MASA_SESI_JAM', 24 * 7);
define('BIAYA_LAYANAN', 5000);      // "Biaya Layanan Rp 5.000" pada desain Figma (per pesanan)
define('MAKS_JUMLAH_PESANAN', 10);  // jumlah paket jasa per pesanan

// ---------- RESPON JSON ----------
function respon($data, $kode = 200) {
    if (ob_get_length()) ob_clean();   // buang output liar sebelum JSON
    http_response_code($kode);
    // JSON_INVALID_UTF8_SUBSTITUTE: karakter rusak diganti, bukan membuat seluruh respon kosong
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_PARTIAL_OUTPUT_ON_ERROR);
    exit;
}

function gagal($pesan, $kode = 400) {
    respon(["status" => "error", "message" => $pesan], $kode);
}

// ---------- INPUT (POST form / JSON body / query string) ----------
function input($key, $default = null) {
    static $json = null;
    if ($json === null) {
        $d = json_decode(file_get_contents("php://input"), true);
        $json = is_array($d) ? $d : [];
    }
    return $_POST[$key] ?? $json[$key] ?? $_GET[$key] ?? $default;
}

function wajib($keys) {
    foreach ($keys as $k) {
        $v = input($k);
        if ($v === null || $v === '') gagal("Field '$k' wajib diisi");
    }
}

// ---------- DATABASE (prepared statement) ----------
function db_stmt($sql, $types, $params) {
    global $conn;
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) gagal("SQL error: " . mysqli_error($conn), 500);
    if ($types !== "") mysqli_stmt_bind_param($stmt, $types, ...$params);
    if (!mysqli_stmt_execute($stmt)) {
        $err = mysqli_stmt_errno($stmt);
        $msg = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
        gagal($err == 1062 ? "Data sudah ada" : "SQL error: $msg", $err == 1062 ? 409 : 500);
    }
    return $stmt;
}

function db_all($sql, $types = "", $params = []) {
    $stmt = db_stmt($sql, $types, $params);
    $res = mysqli_stmt_get_result($stmt);
    $rows = [];
    if ($res) while ($r = mysqli_fetch_assoc($res)) $rows[] = $r;
    mysqli_stmt_close($stmt);
    return $rows;
}

function db_one($sql, $types = "", $params = []) {
    $rows = db_all($sql, $types, $params);
    return $rows[0] ?? null;
}

// INSERT / UPDATE / DELETE → ["id" => insert_id, "rows" => baris terpengaruh]
function db_exec($sql, $types = "", $params = []) {
    $stmt = db_stmt($sql, $types, $params);
    $hasil = ["id" => mysqli_stmt_insert_id($stmt), "rows" => mysqli_stmt_affected_rows($stmt)];
    mysqli_stmt_close($stmt);
    return $hasil;
}

// ---------- AUTENTIKASI (token Bearer) ----------
function bearer() {
    $h = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if (!$h && function_exists('getallheaders')) {
        foreach (getallheaders() as $k => $v) {
            if (strtolower($k) === 'authorization') $h = $v;
        }
    }
    return preg_match('/Bearer\s+(\S+)/i', $h, $m) ? $m[1] : null;
}

// Wajib login. $roles = daftar peran yang boleh (kosong = semua peran).
function user_login($roles = []) {
    $t = bearer();
    if (!$t) gagal("Belum login", 401);
    $u = db_one("SELECT u.* FROM sesi s JOIN users u ON u.id = s.id_user
                 WHERE s.token = ? AND s.expired_at > NOW() AND u.status = 'aktif'", "s", [$t]);
    if (!$u) gagal("Sesi tidak valid / kedaluwarsa", 401);
    if ($roles && !in_array($u['role'], $roles)) gagal("Akses ditolak", 403);
    unset($u['password']);
    return $u;
}

// Login opsional: null jika tidak ada token
function user_opsional() {
    return bearer() ? user_login() : null;
}

// Untuk endpoint modul (kategori/produk). Jika PROTEKSI_MODUL=false dan tanpa token → lolos (null).
function izin_tulis($roles) {
    if (!PROTEKSI_MODUL && !bearer()) return null;
    return user_login($roles);
}

function buat_sesi($id_user) {
    $token = bin2hex(random_bytes(32));
    db_exec("INSERT INTO sesi (token, id_user, expired_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL ? HOUR))",
        "sii", [$token, $id_user, MASA_SESI_JAM]);
    return $token;
}

// Data user lengkap (tanpa password) + detail UMKM / Mahasiswa
function profil_lengkap($id) {
    $u = db_one("SELECT id, role, nama, username, email, telepon, foto, created_at FROM users WHERE id = ?", "i", [$id]);
    if (!$u) return null;
    if ($u['role'] === 'umkm') {
        $x = db_one("SELECT nama_umkm, foto_toko FROM umkm WHERE id_user = ?", "i", [$id]);
        $u = array_merge($u, $x ?: ["nama_umkm" => null]);
    } elseif ($u['role'] === 'mahasiswa') {
        $x = db_one("SELECT universitas, jurusan_semester, whatsapp, foto_kartu, bio, status_verifikasi,
                            metode_terima, nama_bank, no_rekening, atas_nama, nama_ewallet, no_ewallet
                     FROM mahasiswa WHERE id_user = ?", "i", [$id]);
        $u = array_merge($u, $x ?: []);
    }
    return $u;
}

// ---------- FILE UPLOAD ----------
function simpan_upload($field, $folder = "upload/", $boleh = ['jpg', 'jpeg', 'png', 'gif', 'webp']) {
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return null;
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK) gagal("Upload file gagal");
    if ($f['size'] > 5 * 1024 * 1024) gagal("Ukuran file maksimal 5 MB");
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $boleh)) gagal("Format file tidak didukung");
    $nama = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($f['name']));
    $path = $folder . time() . "_" . bin2hex(random_bytes(3)) . "_" . $nama;
    if (!is_dir(__DIR__ . "/" . $folder)) mkdir(__DIR__ . "/" . $folder, 0777, true);
    move_uploaded_file($f['tmp_name'], __DIR__ . "/" . $path);
    return $path;
}

function hapus_file($path) {
    if ($path && strpos($path, '..') === false && is_file(__DIR__ . "/" . $path)) {
        @unlink(__DIR__ . "/" . $path);
    }
}

// ---------- LAIN-LAIN ----------
function buat_notifikasi($id_user, $tipe, $judul, $isi = null, $id_pesanan = null) {
    db_exec("INSERT INTO notifikasi (id_user, tipe, judul, isi, id_pesanan) VALUES (?, ?, ?, ?, ?)",
        "isssi", [$id_user, $tipe, $judul, $isi, $id_pesanan]);
}

function kode_pesanan($id) {
    return "ORD-" . str_pad($id, 3, "0", STR_PAD_LEFT);
}

// Validasi metode penerimaan pembayaran mahasiswa (Bank / E-Wallet) dari input.
// Mengembalikan array kolom siap simpan, atau menghentikan request dengan pesan error.
function metode_terima_dari_input($wajib = true) {
    $m = input('metode_terima');
    if (!$m) {
        if ($wajib) gagal("Pilih metode penerimaan pembayaran (Bank atau E-Wallet)");
        return null;
    }
    if (!in_array($m, ['bank', 'ewallet'])) gagal("Metode penerimaan pembayaran tidak valid");

    $d = ['metode_terima' => $m, 'nama_bank' => null, 'no_rekening' => null, 'atas_nama' => null,
          'nama_ewallet' => null, 'no_ewallet' => null];
    if ($m === 'bank') {
        $d['nama_bank']   = trim((string)input('nama_bank'));
        $d['no_rekening'] = preg_replace('/\s+/', '', (string)input('no_rekening'));
        $d['atas_nama']   = trim((string)input('atas_nama'));
        if ($d['nama_bank'] === '') gagal("Nama bank wajib diisi");
        if (!preg_match('/^[0-9]{6,20}$/', $d['no_rekening'])) gagal("Nomor rekening harus 6–20 digit angka");
        if ($d['atas_nama'] === '') gagal("Nama pemilik rekening wajib diisi");
    } else {
        $d['nama_ewallet'] = trim((string)input('nama_ewallet'));
        $d['no_ewallet']   = preg_replace('/[\s-]/', '', (string)input('no_ewallet'));
        if ($d['nama_ewallet'] === '') gagal("Pilih e-wallet");
        if (!preg_match('/^\+?[0-9]{9,15}$/', $d['no_ewallet'])) gagal("Nomor e-wallet tidak valid (9–15 digit)");
    }
    return $d;
}

// Upload beberapa file sekaligus (field dikirim sebagai nama[]). Mengembalikan [["path","nama","ukuran"], ...]
function simpan_upload_banyak($field, $folder, $boleh, $maks = 5, $maks_byte = 5242880) {
    if (!isset($_FILES[$field]) || !is_array($_FILES[$field]['name'])) return [];
    $n = count($_FILES[$field]['name']);
    if ($n > $maks) gagal("Maksimal $maks file");
    $hasil = [];
    for ($i = 0; $i < $n; $i++) {
        $err = $_FILES[$field]['error'][$i];
        if ($err === UPLOAD_ERR_NO_FILE) continue;
        if ($err !== UPLOAD_ERR_OK) gagal("Upload file gagal");
        if ($_FILES[$field]['size'][$i] > $maks_byte) gagal("Ukuran tiap file maksimal " . round($maks_byte / 1048576) . " MB");
        $asli = basename($_FILES[$field]['name'][$i]);
        $ext = strtolower(pathinfo($asli, PATHINFO_EXTENSION));
        if (!in_array($ext, $boleh)) gagal("Format file '$asli' tidak didukung");
        $aman = preg_replace('/[^A-Za-z0-9._-]/', '_', $asli);
        $path = $folder . time() . "_" . bin2hex(random_bytes(4)) . "_" . $aman;
        if (!is_dir(__DIR__ . "/" . $folder)) mkdir(__DIR__ . "/" . $folder, 0777, true);
        move_uploaded_file($_FILES[$field]['tmp_name'][$i], __DIR__ . "/" . $path);
        $hasil[] = ["path" => $path, "nama" => $asli, "ukuran" => (int)$_FILES[$field]['size'][$i]];
    }
    return $hasil;
}
?>