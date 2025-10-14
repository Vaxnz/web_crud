<?php
require 'config.php';
require_login();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $jabatan = trim($_POST['jabatan'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');

    if ($nama === '' || $jabatan === '' || $email === '') {
        $errors[] = 'Nama, jabatan, dan email wajib diisi.';
    }

    // Handle upload
    $fotoName = null;
    if (!empty($_FILES['foto']['name'])) {
        $file = $_FILES['foto'];
        $allowed = ['image/jpeg','image/png','image/webp'];
        // basic MIME check
        if (!in_array($file['type'], $allowed)) {
            $errors[] = 'Tipe file tidak diperbolehkan. Gunakan JPG/PNG/WEBP.';
        }
        if ($file['size'] > 4 * 1024 * 1024) {
            $errors[] = 'Ukuran file maksimal 4MB.';
        }

        if (empty($errors)) {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $fotoName = uniqid('kry_') . '.' . $ext;
            if (!is_dir(__DIR__ . '/uploads')) mkdir(__DIR__ . '/uploads', 0755, true);
            move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $fotoName);

            // resize if possible (max 800x800)
            $srcPath = __DIR__ . '/uploads/' . $fotoName;
            list($w,$h) = getimagesize($srcPath);
            $max = 800;
            if ($w > $max || $h > $max) {
                $ratio = $w/$h;
                if ($ratio > 1) {
                    $nw = $max;
                    $nh = round($max / $ratio);
                } else {
                    $nh = $max;
                    $nw = round($max * $ratio);
                }
                $dst = imagecreatetruecolor($nw, $nh);
                $mime = mime_content_type($srcPath);
                if ($mime === 'image/png') {
                    $srcImg = imagecreatefrompng($srcPath);
                    imagealphablending($dst, false);
                    imagesavealpha($dst, true);
                } elseif ($mime === 'image/webp') {
                    $srcImg = imagecreatefromwebp($srcPath);
                } else {
                    $srcImg = imagecreatefromjpeg($srcPath);
                }
                imagecopyresampled($dst, $srcImg, 0,0,0,0, $nw,$nh, $w,$h);
                if ($mime === 'image/png') {
                    imagepng($dst, $srcPath);
                } elseif ($mime === 'image/webp') {
                    imagewebp($dst, $srcPath);
                } else {
                    imagejpeg($dst, $srcPath, 85);
                }
                imagedestroy($dst);
                imagedestroy($srcImg);
            }
        }
    }

    if (empty($errors)) {
        $stmt = $mysqli->prepare('INSERT INTO karyawan (nama,jabatan,email,telepon,alamat,foto) VALUES (?,?,?,?,?,?)');
        $stmt->bind_param('ssssss', $nama, $jabatan, $email, $telepon, $alamat, $fotoName);
        $stmt->execute();
        $stmt->close();
        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tambah Karyawan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <a href="index.php" class="btn btn-link mb-3">← Kembali</a>
  <div class="card shadow-sm">
    <div class="card-body">
      <h4 class="card-title mb-3">Tambah Karyawan</h4>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <ul class="mb-0">
            <?php foreach ($errors as $e): ?>
              <li><?= e($e) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
          <label class="form-label">Nama</label>
          <input type="text" name="nama" class="form-control" required value="<?= e($_POST['nama'] ?? '') ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Jabatan</label>
          <input type="text" name="jabatan" class="form-control" required value="<?= e($_POST['jabatan'] ?? '') ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required value="<?= e($_POST['email'] ?? '') ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Telepon</label>
          <input type="text" name="telepon" class="form-control" value="<?= e($_POST['telepon'] ?? '') ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Alamat</label>
          <textarea name="alamat" class="form-control"><?= e($_POST['alamat'] ?? '') ?></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">Foto (JPG/PNG/WEBP, max 4MB)</label>
          <input type="file" name="foto" class="form-control">
        </div>
        <button class="btn btn-primary">Simpan</button>
      </form>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
