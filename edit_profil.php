<?php
// POST multipart (token). Field yang dikirim saja yang diubah.
// Umum: nama, username, email, telepon, foto(file)
// UMKM: nama_umkm  |  Mahasiswa: universitas, jurusan_semester, whatsapp, bio, foto_kartu(file),
//        metode_terima + nama_bank/no_rekening/atas_nama atau nama_ewallet/no_ewallet
include 'koneksi.php';
$u = user_login();

// Validasi (dipakai juga oleh pop-up edit profil UMKM)
if (input('nama') !== null && trim((string)input('nama')) === '') gagal("Nama tidak boleh kosong");
if (input('email') !== null && input('email') !== '') {
    $em = strtolower(trim(input('email')));
    if (!filter_var($em, FILTER_VALIDATE_EMAIL)) gagal("Format email tidak valid");
    if (db_one("SELECT id FROM users WHERE email = ? AND id <> ?", "si", [$em, $u['id']])) gagal("Email sudah dipakai akun lain", 409);
}
if (input('username') !== null && input('username') !== '') {
    if (!preg_match('/^[A-Za-z0-9_.]{3,30}$/', trim(input('username')))) gagal("Username 3–30 karakter (huruf, angka, titik, garis bawah)");
    if (db_one("SELECT id FROM users WHERE username = ? AND id <> ?", "si", [trim(input('username')), $u['id']])) gagal("Username sudah dipakai", 409);
}
if (input('telepon') !== null && input('telepon') !== '' && !preg_match('/^\+?[0-9\s-]{9,20}$/', trim(input('telepon')))) gagal("Nomor telepon tidak valid (9–20 digit)");

$set = []; $types = ""; $par = [];
foreach (['nama', 'username', 'email', 'telepon'] as $f) {
    if (input($f) !== null && input($f) !== '') { $set[] = "$f = ?"; $types .= "s"; $par[] = trim(input($f)); }
}
if ($foto = simpan_upload('foto', 'upload/profil/')) {
    hapus_file($u['foto']);
    $set[] = "foto = ?"; $types .= "s"; $par[] = $foto;
}
if ($set) {
    $types .= "i"; $par[] = $u['id'];
    db_exec("UPDATE users SET " . implode(", ", $set) . " WHERE id = ?", $types, $par);
}

if ($u['role'] === 'umkm' && input('nama_umkm') !== null) {
    db_exec("UPDATE umkm SET nama_umkm = ? WHERE id_user = ?", "si", [trim(input('nama_umkm')), $u['id']]);
}

if ($u['role'] === 'mahasiswa') {
    $set = []; $types = ""; $par = [];
    foreach (['universitas', 'jurusan_semester', 'whatsapp', 'bio'] as $f) {
        if (input($f) !== null) { $set[] = "$f = ?"; $types .= "s"; $par[] = input($f); }
    }
    if (input('metode_terima') !== null) {
        $pay = metode_terima_dari_input(true);
        foreach ($pay as $k => $v) { $set[] = "$k = ?"; $types .= "s"; $par[] = $v; }
    }
    if ($kartu = simpan_upload('foto_kartu', 'upload/kartu/')) {
        $lama = db_one("SELECT foto_kartu FROM mahasiswa WHERE id_user = ?", "i", [$u['id']]);
        hapus_file($lama['foto_kartu'] ?? null);
        $set[] = "foto_kartu = ?"; $types .= "s"; $par[] = $kartu;
    }
    if ($set) {
        $types .= "i"; $par[] = $u['id'];
        db_exec("UPDATE mahasiswa SET " . implode(", ", $set) . " WHERE id_user = ?", $types, $par);
    }
}

// Foto toko (khusus UMKM)
if ($u['role'] === 'umkm' && ($toko = simpan_upload('foto_toko', 'upload/toko/', ['jpg', 'jpeg', 'png', 'webp']))) {
    $lama = db_one("SELECT foto_toko FROM umkm WHERE id_user = ?", "i", [$u['id']]);
    hapus_file($lama['foto_toko'] ?? null);
    db_exec("UPDATE umkm SET foto_toko = ? WHERE id_user = ?", "si", [$toko, $u['id']]);
}

respon(["status" => "updated", "user" => profil_lengkap($u['id'])]);
?>