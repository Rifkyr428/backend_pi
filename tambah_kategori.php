<?php
include 'koneksi.php';
izin_tulis(['admin']); // aktif bila PROTEKSI_MODUL = true atau token dikirim

// Data JSON dari React / Postman
$data = json_decode(file_get_contents("php://input"));
$nama = trim($data->nama_kategori ?? "");

if ($nama == "") {
    echo json_encode(["status" => "error", "message" => "Nama kosong"]);
    exit;
}

// Prepared statement agar aman dari SQL injection
$stmt = mysqli_prepare($conn, "INSERT INTO kategori (nama_kategori) VALUES (?)");
mysqli_stmt_bind_param($stmt, "s", $nama);
mysqli_stmt_execute($stmt);

echo json_encode(["status" => "success"]);
?>
