<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/helper.php';

// Hanya mahasiswa yang sudah login
$u = user_login(['mahasiswa']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metode tidak diizinkan']);
    exit;
}

$pesanan_id = intval($_POST['pesanan_id'] ?? 0);
$catatan = trim($_POST['catatan'] ?? '');
$status_baru = 'review'; // status ditentukan server, bukan dikirim dari browser

if ($pesanan_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID pesanan tidak valid']);
    exit;
}

// Hanya pemilik pesanan, dan hanya saat pesanan sedang dikerjakan / revisi
$ps = db_one("SELECT id_mahasiswa, status FROM pesanan WHERE id = ?", "i", [$pesanan_id]);
if (!$ps || (int)$ps['id_mahasiswa'] !== (int)$u['id']) gagal("Bukan pesanan Anda", 403);
if (!in_array($ps['status'], ['in_progress', 'revision'])) gagal("Pesanan ini belum bisa dikirimi hasil", 403);

if (!isset($_FILES['file_hasil']) || $_FILES['file_hasil']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => 'File hasil pekerjaan wajib dipilih']);
    exit;
}

$max_bytes = defined('MAX_FILE_SIZE') ? MAX_FILE_SIZE : (20 * 1024 * 1024);
if ($_FILES['file_hasil']['size'] > $max_bytes) {
    echo json_encode(['success' => false, 'message' => 'Ukuran file melebihi batas maksimal 20 MB']);
    exit;
}

$allowed_ext = ['zip', 'rar', 'pdf', 'png', 'jpg', 'jpeg', 'webp', 'psd', 'ai', 'fig', 'mp4', 'docx'];
$orig_name = basename($_FILES['file_hasil']['name']);
$ext = strtolower(pathinfo($orig_name, PATHINFO_EXTENSION));
if (!in_array($ext, $allowed_ext, true)) {
    echo json_encode(['success' => false, 'message' => 'Format file tidak didukung']);
    exit;
}

$target_dir = __DIR__ . '/upload/hasil/';
if (!is_dir($target_dir)) {
    @mkdir($target_dir, 0777, true);
}

$safe_name = 'hasil_' . $pesanan_id . '_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $orig_name);
$dest_path = $target_dir . $safe_name;

if (!move_uploaded_file($_FILES['file_hasil']['tmp_name'], $dest_path)) {
    echo json_encode(['success' => false, 'message' => 'Gagal menyimpan file hasil di server']);
    exit;
}

$rel_path = 'upload/hasil/' . $safe_name;

if (isset($conn) && $conn instanceof mysqli && !$conn->connect_error) {
    $stmt = @$conn->prepare("UPDATE pesanan SET file_hasil = ?, catatan_hasil = ?, status = ? WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param('sssi', $rel_path, $catatan, $status_baru, $pesanan_id);
        @$stmt->execute();
        $stmt->close();
    }
}

echo json_encode([
    'success' => true,
    'message' => 'File hasil pekerjaan berhasil dikirim ke customer',
    'data' => [
        'pesanan_id' => $pesanan_id,
        'file_hasil' => $rel_path,
        'nama_file' => $orig_name,
        'catatan' => $catatan,
        'status' => $status_baru,
        'download_url' => 'unduh_file.php?tipe=hasil&id=' . $pesanan_id,
    ],
]);