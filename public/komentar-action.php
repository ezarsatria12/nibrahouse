<?php
// File: public/komentar-action.php
// Bertugas memproses data dari form komentar

// Langkah 1: Muat semua file aplikasi inti
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Jika bukan metode POST, alihkan ke halaman utama
    header('Location: index.php');
    exit();
}

// Langkah 2: Ambil dan validasi data dari form
$blog_id = $_POST['blog_id'] ?? null;
$name = trim($_POST['commenter_name'] ?? '');
$email = trim($_POST['commenter_email'] ?? '');
$text = trim($_POST['comment_text'] ?? '');

// Ambil slug artikel untuk redirect kembali
$stmtSlug = $pdo->prepare("SELECT slug FROM blogs WHERE id = ?");
$stmtSlug->execute([$blog_id]);
$slug = $stmtSlug->fetchColumn();
$redirectUrl = "detail-blog.php?slug=" . $slug;

if (empty($blog_id) || empty($name) || empty($email) || empty($text)) {
    $_SESSION['error_message'] = "Semua field wajib diisi!";
    header('Location: ' . $redirectUrl);
    exit();
}

// Langkah 3: Simpan komentar ke database
try {
    $stmt = $pdo->prepare(
        "INSERT INTO blog_comments (blog_id, commenter_name, commenter_email, comment_text) VALUES (?, ?, ?, ?)"
    );
    $stmt->execute([$blog_id, $name, $email, $text]);

    $_SESSION['success_message'] = "Komentar Anda berhasil dikirim dan akan ditampilkan setelah disetujui admin.";
} catch (PDOException $e) {
    $_SESSION['error_message'] = "Gagal mengirim komentar. Silakan coba lagi.";
    // die("Error: " . $e->getMessage()); // Aktifkan untuk debugging
}

// Langkah 4: Arahkan kembali ke halaman artikel
header('Location: ' . $redirectUrl);
exit();