<?php
/**
 * SILAKER - IUPTLS Delete Handler
 */
require_once __DIR__ . '/../../config/auth.php';

$id = (int) ($_GET['id'] ?? 0);

if (!$id) {
    header('Location: ' . BASE_URL . '/pages/iuptls/list.php?error=ID tidak valid');
    exit();
}

$db = db();

// Check if data exists
$stmt = $db->prepare("SELECT id FROM laporan_iuptls WHERE id = ?");
$stmt->execute([$id]);

if (!$stmt->fetch()) {
    header('Location: ' . BASE_URL . '/pages/iuptls/list.php?error=Data tidak ditemukan');
    exit();
}

// Delete data
try {
    $stmt = $db->prepare("DELETE FROM laporan_iuptls WHERE id = ?");
    $stmt->execute([$id]);

    header('Location: ' . BASE_URL . '/pages/iuptls/list.php?success=Data berhasil dihapus');
} catch (PDOException $e) {
    header('Location: ' . BASE_URL . '/pages/iuptls/list.php?error=Gagal menghapus data');
}
exit();
