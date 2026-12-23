<?php
// POST (token) {isi, id_percakapan} ATAU {isi, id_penerima, id_pesanan?} (percakapan dibuat otomatis)
include 'koneksi.php';
$u = user_login(['umkm', 'mahasiswa']);
wajib(['isi']);

if (input('id_percakapan')) {
    $c = db_one("SELECT * FROM percakapan WHERE id = ? AND (id_umkm = ? OR id_mahasiswa = ?)",
        "iii", [(int)input('id_percakapan'), $u['id'], $u['id']]);
    if (!$c) gagal("Percakapan tidak ditemukan", 404);
} else {
    wajib(['id_penerima']);
    $lawan = db_one("SELECT id, role FROM users WHERE id = ?", "i", [(int)input('id_penerima')]);
    if (!$lawan || $lawan['role'] === 'admin' || $lawan['role'] === $u['role']) gagal("Penerima tidak valid");
    $umkm = $u['role'] === 'umkm' ? $u['id'] : $lawan['id'];
    $mhs  = $u['role'] === 'mahasiswa' ? $u['id'] : $lawan['id'];
    $c = db_one("SELECT * FROM percakapan WHERE id_umkm = ? AND id_mahasiswa = ?", "ii", [$umkm, $mhs]);
    if (!$c) {
        $r = db_exec("INSERT INTO percakapan (id_umkm, id_mahasiswa, id_pesanan) VALUES (?, ?, ?)",
            "iii", [$umkm, $mhs, input('id_pesanan') ? (int)input('id_pesanan') : null]);
        $c = ["id" => $r['id'], "id_umkm" => $umkm, "id_mahasiswa" => $mhs];
    }
}

$lampiran = simpan_upload('lampiran', 'upload/hasil/', ['jpg','jpeg','png','gif','webp','pdf','zip']);
$r = db_exec("INSERT INTO pesan_chat (id_percakapan, id_pengirim, isi, lampiran) VALUES (?, ?, ?, ?)",
    "iiss", [$c['id'], $u['id'], trim(input('isi')), $lampiran]);

$tujuan = $u['id'] == $c['id_umkm'] ? $c['id_mahasiswa'] : $c['id_umkm'];
buat_notifikasi($tujuan, 'chat', 'Pesan baru dari ' . $u['nama'], mb_substr(trim(input('isi')), 0, 80));
respon(["status" => "success", "id" => $r['id'], "id_percakapan" => $c['id']]);
?>
