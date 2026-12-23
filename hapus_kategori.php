<?php
include 'koneksi.php';
izin_tulis(['admin']); // aktif bila PROTEKSI_MODUL = true atau token dikirim

$data = json_decode(file_get_contents("php://input"));
$id   = (int)($data->id ?? 0);

$stmt = mysqli_prepare($conn, "DELETE FROM kategori WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

echo json_encode(["status" => "deleted"]);
?>
