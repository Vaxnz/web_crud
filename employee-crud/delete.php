<?php
require 'config.php';
require_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id) {
    // ambil nama file
    $stmt = $mysqli->prepare('SELECT foto FROM karyawan WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->bind_result($foto);
    $stmt->fetch();
    $stmt->close();

    $stmt = $mysqli->prepare('DELETE FROM karyawan WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();

    if ($foto && file_exists(__DIR__ . '/uploads/' . $foto)) {
        @unlink(__DIR__ . '/uploads/' . $foto);
    }
}
header('Location: index.php');
exit;
