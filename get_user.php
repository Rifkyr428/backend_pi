<?php
// Admin: GET ?role=umkm|mahasiswa|admin &q=
include 'koneksi.php';
user_login(['admin']);

$w = []; $types = ""; $par = [];
if (input('role')) { $w[] = "u.role = ?"; $types .= "s"; $par[] = input('role'); }
if (input('q'))    { $w[] = "(u.nama LIKE ? OR u.email LIKE ?)"; $types .= "ss"; $l = "%" . input('q') . "%"; array_push($par, $l, $l); }

echo json_encode(db_all("
  SELECT u.id, u.role, u.nama, u.username, u.email, u.telepon, u.created_at, um.nama_umkm
  FROM users u LEFT JOIN umkm um ON um.id_user = u.id"
  . ($w ? " WHERE " . implode(" AND ", $w) : "") . " ORDER BY u.id DESC", $types, $par), JSON_UNESCAPED_UNICODE);
?>
