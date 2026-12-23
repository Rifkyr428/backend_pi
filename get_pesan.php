<?php
// GET (token) ?id_percakapan= → isi percakapan; pesan lawan otomatis ditandai terbaca
include 'koneksi.php';
$u = user_login(['umkm', 'mahasiswa']);
wajib(['id_percakapan']);

$c = db_one("SELECT * FROM percakapan WHERE id = ? AND (id_umkm = ? OR id_mahasiswa = ?)",
    "iii", [(int)input('id_percakapan'), $u['id'], $u['id']]);
if (!$c) gagal("Percakapan tidak ditemukan", 404);

db_exec("UPDATE pesan_chat SET dibaca = 1 WHERE id_percakapan = ? AND id_pengirim <> ?", "ii", [$c['id'], $u['id']]);

$rows = db_all("SELECT id, id_pengirim, isi, lampiran, dibaca, waktu FROM pesan_chat WHERE id_percakapan = ? ORDER BY id ASC", "i", [$c['id']]);
foreach ($rows as &$r) $r['dari'] = ((int)$r['id_pengirim'] === (int)$u['id']) ? 'saya' : 'dia';
echo json_encode($rows, JSON_UNESCAPED_UNICODE);
?>
