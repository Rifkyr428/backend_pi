<?php
// =====================================================================
//  MEMBUAT / MERESET AKUN ADMIN — hanya bisa dijalankan dari TERMINAL.
//
//  Windows (XAMPP):
//    C:\xampp\php\php.exe buat_admin.php "Nama Admin" admin@contoh.com "PasswordKuat123"
//
//  Skrip menolak dijalankan lewat browser, sehingga tidak ada orang lain
//  yang bisa membuat akun admin dari internet.
// =====================================================================
if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit("Skrip ini hanya boleh dijalankan lewat terminal.");
}
if ($argc < 4) {
    exit("Cara pakai: php buat_admin.php \"Nama\" email password\n");
}

require __DIR__ . '/koneksi.php';

[, $nama, $email, $password] = $argv;
$email = strtolower(trim($email));

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) exit("Format email tidak valid.\n");
if (strlen($password) < 8) exit("Password minimal 8 karakter.\n");

$ada = db_one("SELECT id, role FROM users WHERE email = ?", "s", [$email]);
$hash = password_hash($password, PASSWORD_DEFAULT);

if ($ada) {
    if ($ada['role'] !== 'admin') exit("Email ini sudah dipakai akun non-admin. Gunakan email lain.\n");
    db_exec("UPDATE users SET password = ?, nama = ?, status = 'aktif' WHERE id = ?", "ssi", [$hash, $nama, $ada['id']]);
    db_exec("DELETE FROM sesi WHERE id_user = ?", "i", [$ada['id']]);
    exit("Password admin $email berhasil direset.\n");
}

$username = preg_replace('/[^a-z0-9]/', '', strtolower(explode('@', $email)[0])) ?: 'admin';
if (db_one("SELECT id FROM users WHERE username = ?", "s", [$username])) $username .= rand(100, 999);

db_exec("INSERT INTO users (role, nama, username, email, password) VALUES ('admin', ?, ?, ?, ?)",
    "ssss", [$nama, $username, $email, $hash]);
echo "Akun admin dibuat. Login di /admin/login dengan email: $email\n";
?>