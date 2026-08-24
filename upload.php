<?php
/**
 * ==========================================================
 *  PERINGATAN KEAMANAN
 * ==========================================================
 *  Script ini SENGAJA tidak memvalidasi file yang diupload:
 *  - Tidak ada pengecekan ekstensi file
 *  - Tidak ada pengecekan MIME type
 *  - Tidak ada pengecekan ukuran file
 *  - Nama file asli dipakai apa adanya
 *
 *  HANYA untuk pembelajaran mengenai risiko
 *  "Unrestricted File Upload" (OWASP). JANGAN dijalankan
 *  di server yang bisa diakses publik/internet.
 * ==========================================================
 */

$uploadDir = __DIR__ . '/uploads/';

if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo "Tidak ada file yang dikirim atau terjadi error saat upload.";
    exit;
}

$originalName = $_FILES['file']['name']; // sengaja: tidak disanitasi
$tmpPath = $_FILES['file']['tmp_name'];
$targetPath = $uploadDir . $originalName; // sengaja: tidak ada whitelist ekstensi/MIME

if (move_uploaded_file($tmpPath, $targetPath)) {
    $size = filesize($targetPath);
    echo "<h2>Upload berhasil (tanpa validasi)</h2>";
    echo "<p>Nama file: " . htmlspecialchars($originalName) . "</p>";
    echo "<p>Ukuran: $size bytes</p>";
    echo "<p><a href='uploads/" . rawurlencode($originalName) . "'>Lihat/akses file</a></p>";
    echo "<p><a href='index.html'>Kembali</a></p>";
} else {
    http_response_code(500);
    echo "Gagal menyimpan file.";
}
