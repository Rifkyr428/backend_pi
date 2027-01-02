<?php
// POST multipart: nama, email, telepon, password, konfirmasi_password, universitas, jurusan_semester,
//   whatsapp?, foto_kartu (file), metode_terima (bank|ewallet) + detailnya:
//     bank    → nama_bank, no_rekening, atas_nama
//     ewallet → nama_ewallet, no_ewallet
// Akun baru berstatus "menunggu" sampai diverifikasi admin.
include 'koneksi.php';
wajib(['nama', 'email', 'telepon', 'password', 'universitas', 'jurusan_semester']);

$email = strtolower(trim(input('email')));
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) gagal("Format email tidak valid");
if (!preg_match('/^\+?[0-9\s-]{9,20}$/', trim(input('telepon')))) gagal("Nomor telepon tidak valid");
if (strlen(input('password')) < 8) gagal("Password minimal 8 karakter");
if (input('konfirmasi_password') !== null && input('konfirmasi_password') !== input('password')) gagal("Konfirmasi password tidak cocok");
if (db_one("SELECT id FROM users WHERE email = ?", "s", [$email])) gagal("Email sudah terdaftar", 409);
if (!isset($_FILES['foto_kartu']) || $_FILES['foto_kartu']['error'] === UPLOAD_ERR_NO_FILE) gagal("Foto kartu mahasiswa wajib diunggah");

$pay = metode_terima_dari_input(true);   // memvalidasi Bank / E-Wallet
$kontak = trim((string)input('kontak_publik', ''));
$email_publik = filter_var($kontak, FILTER_VALIDATE_EMAIL) ? $kontak : null;

$username = preg_replace('/[^a-z0-9]/', '', strtolower(explode('@', $email)[0]));
if (db_one("SELECT id FROM users WHERE username = ?", "s", [$username])) $username .= rand(100, 999);

$kartu = simpan_upload('foto_kartu', 'upload/kartu/');

$r = db_exec("INSERT INTO users (role, nama, username, email, password, telepon, setuju_syarat_at)
              VALUES ('mahasiswa', ?, ?, ?, ?, ?, NOW())", "sssss",
    [trim(input('nama')), $username, $email, password_hash(input('password'), PASSWORD_DEFAULT), trim(input('telepon'))]);

db_exec("INSERT INTO mahasiswa
  (id_user, universitas, jurusan_semester, whatsapp, email_publik, foto_kartu,
   metode_terima, nama_bank, no_rekening, atas_nama, nama_ewallet, no_ewallet)
  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", "isssssssssss",
  [$r['id'], trim(input('universitas')), trim(input('jurusan_semester')), input('whatsapp'), $email_publik, $kartu,
   $pay['metode_terima'], $pay['nama_bank'], $pay['no_rekening'], $pay['atas_nama'], $pay['nama_ewallet'], $pay['no_ewallet']]);

respon(["status" => "success", "message" => "Pendaftaran berhasil. Akun Anda menunggu verifikasi admin."]);
?>