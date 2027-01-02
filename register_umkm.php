<?php
// POST {nama, nama_umkm, email, telepon, password, konfirmasi_password}
include 'koneksi.php';
wajib(['nama', 'nama_umkm', 'email', 'telepon', 'password']);

$email = strtolower(trim(input('email')));
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) gagal("Format email tidak valid");
if (!preg_match('/^\+?[0-9\s-]{9,20}$/', trim(input('telepon')))) gagal("Nomor telepon tidak valid");
if (strlen(input('password')) < 8) gagal("Password minimal 8 karakter");
if (input('konfirmasi_password') !== null && input('konfirmasi_password') !== input('password')) gagal("Konfirmasi password tidak cocok");
if (db_one("SELECT id FROM users WHERE email = ?", "s", [$email])) gagal("Email sudah terdaftar", 409);

$foto_toko = simpan_upload('foto_toko', 'upload/toko/', ['jpg', 'jpeg', 'png', 'webp']);   // opsional
$username = preg_replace('/[^a-z0-9]/', '', strtolower(explode('@', $email)[0]));
if (db_one("SELECT id FROM users WHERE username = ?", "s", [$username])) $username .= rand(100, 999);

$r = db_exec("INSERT INTO users (role, nama, username, email, password, telepon, setuju_syarat_at)
              VALUES ('umkm', ?, ?, ?, ?, ?, NOW())", "sssss",
    [trim(input('nama')), $username, $email, password_hash(input('password'), PASSWORD_DEFAULT), trim(input('telepon'))]);
db_exec("INSERT INTO umkm (id_user, nama_umkm, foto_toko) VALUES (?, ?, ?)", "iss", [$r['id'], trim(input('nama_umkm')), $foto_toko]);

respon(["status" => "success", "message" => "Akun UMKM berhasil dibuat. Silakan login."]);
?>