<?php
require 'config.php';
require_login();

// Pencarian dan pagination
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 8;
$offset = ($page - 1) * $perPage;

$where = '';
$params = [];
$types = '';

if ($q !== '') {
    $where = "WHERE nama LIKE ? OR jabatan LIKE ? OR email LIKE ?";
    $like = "%{$q}%";
}

// Hitung total
if ($where) {
    $stmt = $mysqli->prepare("SELECT COUNT(*) FROM karyawan $where");
    $stmt->bind_param('sss', $like, $like, $like);
} else {
    $stmt = $mysqli->prepare("SELECT COUNT(*) FROM karyawan");
}
$stmt->execute();
$stmt->bind_result($totalRows);
$stmt->fetch();
$stmt->close();

$totalPages = max(1, ceil($totalRows / $perPage));

// Ambil data
if ($where) {
    $stmt = $mysqli->prepare("SELECT id,nama,jabatan,email,foto FROM karyawan $where ORDER BY id DESC LIMIT ?,?");
    $stmt->bind_param('sssii', $like, $like, $like, $offset, $perPage);
} else {
    $stmt = $mysqli->prepare("SELECT id,nama,jabatan,email,foto FROM karyawan ORDER BY id DESC LIMIT ?,?");
    $stmt->bind_param('ii', $offset, $perPage);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manajemen Karyawan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/style.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="index.php">Manajemen Karyawan</a>
    <div class="d-flex ms-auto">
      <a class="btn btn-outline-light btn-sm me-2" href="create.php">Tambah Karyawan</a>
      <a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
    </div>
  </div>
</nav>

<div class="container py-4">
  <form class="row g-2 mb-3" method="get">
    <div class="col-md-8">
      <input type="search" name="q" class="form-control" placeholder="Cari nama / jabatan / email" value="<?= e($q) ?>">
    </div>
    <div class="col-md-4 d-flex gap-2">
      <button class="btn btn-primary">Cari</button>
      <a href="index.php" class="btn btn-outline-secondary">Reset</a>
    </div>
  </form>

  <div class="row g-3">
    <?php while ($row = $result->fetch_assoc()): ?>
      <div class="col-md-3">
        <div class="card h-100 shadow-sm">
          <?php if ($row['foto'] && file_exists(__DIR__ . '/uploads/' . $row['foto'])): ?>
            <img src="uploads/<?= e($row['foto']) ?>" class="card-img-top" style="height:180px; object-fit:cover;" alt="<?= e($row['nama']) ?>">
          <?php else: ?>
            <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height:180px;">No Photo</div>
          <?php endif; ?>
          <div class="card-body d-flex flex-column">
            <h5 class="card-title mb-1"><?= e($row['nama']) ?></h5>
            <p class="card-text small mb-2"><?= e($row['jabatan']) ?></p>
            <p class="card-text small text-muted mb-3"><?= e($row['email']) ?></p>
            <div class="mt-auto d-flex gap-2">
              <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
              <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus karyawan ini?')">Hapus</a>
            </div>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>

  <!-- Pagination -->
  <nav class="mt-4" aria-label="Page navigation">
    <ul class="pagination">
      <?php for ($p = 1; $p <= $totalPages; $p++): ?>
        <li class="page-item <?= $p == $page ? 'active' : '' ?>">
          <a class="page-link" href="?q=<?= urlencode($q) ?>&page=<?= $p ?>"><?= $p ?></a>
        </li>
      <?php endfor; ?>
    </ul>
  </nav>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
