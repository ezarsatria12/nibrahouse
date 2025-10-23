<?php
// File: public/admin/komentar-blog-action.php
// Bertugas memproses aksi Setujui & Hapus komentar.

require_once __DIR__ . '/../../app/auth_check.php';
require_once __DIR__ . '/../../app/bootstrap.php';
require_once __DIR__ . '/../../app/database.php';

$action = $_GET['action'] ?? null;
$commentId = $_GET['id'] ?? null;

if (!$action || !$commentId) {
    header('Location: komentar-blog.php');
    exit();
}

try {
    if ($action === 'approve') {
        $stmt = $pdo->prepare("UPDATE blog_comments SET is_approved = 1 WHERE id = ?");
        $stmt->execute([$commentId]);
        $_SESSION['success_message'] = "Komentar berhasil disetujui.";
    } elseif ($action === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM blog_comments WHERE id = ?");
        $stmt->execute([$commentId]);
        $_SESSION['success_message'] = "Komentar berhasil dihapus.";
    }
} catch (PDOException $e) {
    $_SESSION['error_message'] = "Gagal memproses aksi: " . $e->getMessage();
}

header('Location: komentar-blog.php');
exit();