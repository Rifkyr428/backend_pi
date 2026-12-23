<?php
// POST {masuk: email/username, password, role?: umkm|mahasiswa|admin} → {token, user}
// Peran akun ditentukan database (kolom users.role). Jika "role" dikirim, harus cocok dengan peran akun.
include 'koneksi.php';
wajib(['masuk', 'password']);

$masuk = trim(input('masuk'));
$u = db_one("SELECT * FROM users WHERE email = ? OR username = ?", "ss", [$masuk, $masuk]);

if (!$u || !password_verify(input('password'), $u['password'])) {
    gagal("Email/username atau password salah", 401);
}
if (($u['status'] ?? 'aktif') !== 'aktif') {
    gagal("Akun Anda diblokir. Silakan hubungi admin.", 403);
}

// Pemisahan login:
//  - Halaman login admin (/admin/login) mengirim role "admin": hanya akun admin yang boleh lolos.
//  - Halaman login pengguna mengirim "umkm" / "mahasiswa": akun admin DITOLAK di sini dengan pesan umum
//    (tanpa memberi tahu bahwa akun itu admin).
$role = input('role');
if ($role === 'admin') {
    if ($u['role'] !== 'admin') gagal("Email/username atau password salah", 401);
} elseif ($u['role'] === 'admin') {
    gagal("Email/username atau password salah", 401);
} elseif ($role && in_array($role, ['umkm', 'mahasiswa']) && $role !== $u['role']) {
    $nama = ['umkm' => 'UMKM', 'mahasiswa' => 'Mahasiswa'][$u['role']];
    gagal("Akun ini terdaftar sebagai $nama. Pilih tab \"$nama\" untuk masuk.", 403);
}

$profil = profil_lengkap($u['id']);
if (!$profil) gagal("Data profil tidak ditemukan", 500);

$token = buat_sesi($u['id']);
respon(["status" => "success", "token" => $token, "user" => $profil]);
?>
