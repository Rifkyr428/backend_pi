<?php
include 'koneksi.php';
izin_tulis(['admin']); // aktif bila PROTEKSI_MODUL = true atau token dikirim

$data = json_decode(file_get_contents("php://input"));
$id   = (int)($data->id ?? 0);
$nama = trim($data->nama_kategori ?? "");

if ($nama == "" || $id == 0) {
    echo json_encode(["status" => "error"]);
    exit;
}

$stmt = mysqli_prepare($conn, "UPDATE kategori SET nama_kategori=? WHERE id=?");
mysqli_stmt_bind_param($stmt, "si", $nama, $id);
mysqli_stmt_execute($stmt);

echo json_encode(["status" => "updated"]);
?>
