<?php
/**
 * SILAKER - IUJPTL Delete Handler
 */
require_once __DIR__ . '/../../config/auth.php';

$id = (int) ($_GET['id'] ?? 0);

if (!$id) {
    header('Location: ' . BASE_URL . '/pages/iujptl/list.php?error=ID tidak valid');
    exit();
}

$db = db();

$stmt = $db->prepare("SELECT id FROM laporan_iujptl WHERE id = ?");
$stmt->execute([$id]);

if (!$stmt->fetch()) {
    header('Location: ' . BASE_URL . '/pages/iujptl/list.php?error=Data tidak ditemukan');
    exit();
}

try {
    $stmt = $db->prepare("DELETE FROM laporan_iujptl WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: ' . BASE_URL . '/pages/iujptl/list.php?success=Data berhasil dihapus');
} catch (PDOException $e) {
    header('Location: ' . BASE_URL . '/pages/iujptl/list.php?error=Gagal menghapus data');
}
exit();
