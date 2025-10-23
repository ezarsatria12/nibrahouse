<?php
// File: public/blog.php
// Controller untuk halaman daftar artikel blog di situs utama.

// Langkah 1: Muat semua file aplikasi inti
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/database.php';

// Langkah 2: Logika Pagination dan Pengambilan Data
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 6; // Tampilkan 6 artikel per halaman (2 baris x 3 kolom)
$offset = ($page > 1) ? ($page - 1) * $perPage : 0;

try {
    // Hitung total artikel untuk menentukan jumlah halaman
    $totalBlogs = $pdo->query("SELECT COUNT(id) FROM blogs")->fetchColumn();
    $totalPages = ceil($totalBlogs / $perPage);

    // Ambil data artikel untuk halaman yang sedang aktif
    $stmt = $pdo->prepare(
        "SELECT b.*, u.full_name as author_name 
         FROM blogs b
         LEFT JOIN users u ON b.author_id = u.id
         ORDER BY b.published_at DESC 
         LIMIT :limit OFFSET :offset"
    );
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $blogs = $stmt->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    $blogs = [];
    $totalPages = 0;
    // die("Error: " . $e->getMessage()); // Aktifkan untuk debugging
}

// Langkah 3: Siapkan semua variabel yang dibutuhkan oleh template.
$pageTitle = 'Blog - Tips & Inspirasi Hijab';
$metaDescription = 'Baca artikel terbaru dari yourhijab seputar tips perawatan, tutorial, dan inspirasi gaya hijab modern.';
$metaKeywords = 'blog, artikel, tips, tutorial, hijab, gamis';
$currentPage = 'blog'; // Untuk menandai menu navbar aktif
$contentView = 'main/pages/blog-content.php';

// Langkah 4: Panggil kerangka utama untuk menampilkan halaman.
include __DIR__ . '/../templates/main/layouts/main-layout.php';