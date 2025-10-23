<?php
// File: public/detail-blog.php
// Controller untuk halaman detail artikel tunggal.

// Langkah 1: Muat semua file aplikasi inti
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/database.php';

// Langkah 2: Ambil data berdasarkan slug dari URL
$slug = $_GET['slug'] ?? null;

if (!$slug) {
    header("Location: blog.php");
    exit();
}

try {
    // Ambil data artikel utama, gabungkan dengan nama penulis
    $stmt = $pdo->prepare(
        "SELECT b.*, u.full_name as author_name 
         FROM blogs b
         LEFT JOIN users u ON b.author_id = u.id
         WHERE b.slug = ?"
    );
    $stmt->execute([$slug]);
    $blog = $stmt->fetch(PDO::FETCH_OBJ);

    if (!$blog) {
        exit('Artikel tidak ditemukan!');
    }

    // Ambil semua komentar yang sudah disetujui untuk artikel ini
    $stmtComments = $pdo->prepare("SELECT * FROM blog_comments WHERE blog_id = ? AND is_approved = 1 ORDER BY created_at DESC");
    $stmtComments->execute([$blog->id]);
    $comments = $stmtComments->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    die("Error mengambil data artikel: " . $e->getMessage());
}

// Langkah 3: Siapkan variabel untuk template
$pageTitle = htmlspecialchars($blog->title) . ' - yourhijab';
$metaDescription = htmlspecialchars(limit_text($blog->content, 20));
$metaKeywords = 'blog, ' . htmlspecialchars($blog->title);
$currentPage = 'blog';
$contentView = 'main/pages/detail-blog-content.php';

// Langkah 4: Panggil kerangka utama
include __DIR__ . '/../templates/main/layouts/main-layout.php';