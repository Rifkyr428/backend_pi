<?php
// Peringatan/notice PHP dicatat ke log (xampp/apache/logs/error.log), TIDAK ditampilkan ke browser,
// karena teks peringatan yang ikut terkirim akan merusak format JSON dan membuat login gagal.
ini_set('display_errors', '0');
error_reporting(E_ALL);
ob_start(); // menampung output liar (spasi, peringatan) agar bisa dibuang sebelum JSON dikirim

// Mengizinkan akses dari semua domain (CORS) agar React bisa memanggil API ini
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

// Request "preflight" dari browser cukup dijawab OK
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// Error mysqli ditangani manual (lihat helper.php)
mysqli_report(MYSQLI_REPORT_OFF);

// Koneksi ke database MySQL: host, username, password, nama database
$conn = @mysqli_connect("localhost", "root", "", "db_mahakarya");

if (!$conn) {
    http_response_code(500);
    die(json_encode(["status" => "error", "message" => "Koneksi gagal: " . mysqli_connect_error()]));
}
mysqli_set_charset($conn, "utf8mb4");
date_default_timezone_set("Asia/Jakarta");

// Fungsi bantu (login, validasi, upload, dll)
require_once __DIR__ . '/helper.php';

// Buang output liar yang mungkin muncul saat file-file di atas dimuat
if (ob_get_length()) ob_clean();
?>