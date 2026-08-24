<?php
$uploadDir = __DIR__ . '/uploads/';
$files = array_diff(scandir($uploadDir), ['.', '..']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar File Upload</title>
<style>
  body { font-family: sans-serif; max-width: 600px; margin: 40px auto; padding: 0 16px; }
</style>
</head>
<body>
  <h2>Daftar file yang sudah diupload</h2>
  <ul>
    <?php foreach ($files as $f): ?>
      <li><a href="uploads/<?= rawurlencode($f) ?>"><?= htmlspecialchars($f) ?></a></li>
    <?php endforeach; ?>
  </ul>
  <p><a href="index.html">Kembali</a></p>
</body>
</html>
