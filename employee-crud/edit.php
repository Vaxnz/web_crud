<?php
require 'config.php';
require_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $mysqli->prepare('SELECT * FROM karyawan WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$k = $res->fetch_assoc();
$stmt->close();
if (!$k) {
    die('Karyawan tidak ditemukan');
}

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

    $fotoName = $k['foto'];
    if (!empty($_FILES['foto']['name'])) {
        $file = $_FILES['foto'];
        $allowed = ['image/jpeg','image/png','image/webp'];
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

            // resize similar as create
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

            // hapus file lama bila ada
            if ($k['foto'] && file_exists(__DIR__ . '/uploads/' . $k['foto'])) {
                @unlink(__DIR__ . '/uploads/' . $k['foto']);
            }
        }
    }

    if (empty($errors)) {
        $stmt = $mysqli->prepare('UPDATE karyawan SET nama=?,jabatan=?,email=?,telepon=?,alamat=?,foto=? WHERE id=?');
        $stmt->bind_param('ssssssi', $nama, $jabatan, $email, $telepon, $alamat, $fotoName, $id);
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
  <title>Edit Karyawan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <a href="index.php" class="btn btn-link mb-3">← Kembali</a>
  <div class="card shadow-sm">
    <div class="card-body">
      <h4 class="card-title mb-3">Edit Karyawan</h4>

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
          <input type="text" name="nama" class="form-control" required value="<?= e($_POST['nama'] ?? $k['nama']) ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Jabatan</label>
          <input type="text" name="jabatan" class="form-control" required value="<?= e($_POST['jabatan'] ?? $k['jabatan']) ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required value="<?= e($_POST['email'] ?? $k['email']) ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Telepon</label>
          <input type="text" name="telepon" class="form-control" value="<?= e($_POST['telepon'] ?? $k['telepon']) ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Alamat</label>
          <textarea name="alamat" class="form-control"><?= e($_POST['alamat'] ?? $k['alamat']) ?></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">Foto saat ini</label><br>
          <?php if ($k['foto'] && file_exists(__DIR__ . '/uploads/' . $k['foto'])): ?>
            <img src="uploads/<?= e($k['foto']) ?>" alt="foto" style="height:120px; object-fit:cover;" class="mb-2">
          <?php else: ?>
            <div class="mb-2">No Photo</div>
          <?php endif; ?>
          <input type="file" name="foto" class="form-control">
          <div class="form-text">Kosongkan jika tidak ingin mengganti foto.</div>
        </div>
        <button class="btn btn-primary">Simpan Perubahan</button>
      </form>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
