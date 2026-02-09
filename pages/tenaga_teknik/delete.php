<?php
/**
 * SILAKER - Delete Tenaga Teknik
 */
require_once __DIR__ . '/../../config/auth.php';

requireLogin();
$db = db();
$currentUser = getCurrentUser();

$id = $_GET['id'] ?? 0;

if ($id) {
    // Validate ownership
    $stmt = $db->prepare("SELECT id FROM tenaga_teknik WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $currentUser['id']]);

    if ($stmt->fetch()) {
        try {
            $stmt = $db->prepare("DELETE FROM tenaga_teknik WHERE id = ?");
            $stmt->execute([$id]);
            header("Location: list.php?success=" . urlencode("Data berhasil dihapus"));
        } catch (PDOException $e) {
            header("Location: list.php?error=" . urlencode("Gagal menghapus data"));
        }
    } else {
        header("Location: list.php?error=" . urlencode("Data tidak ditemukan atau Anda tidak memiliki akses"));
    }
} else {
    header("Location: list.php");
}
