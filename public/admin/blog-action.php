<?php
// File: public/admin/blog-action.php
// Memproses Tambah, Edit, dan Hapus artikel blog dengan manajemen file gambar.
require_once __DIR__ . '/../../app/auth_check.php';
session_start();
// (Pengecekan login admin)

require_once __DIR__ . '/../../app/bootstrap.php';
require_once __DIR__ . '/../../app/database.php';

$uploadDir = __DIR__ . '/../../uploads/blogs/';

// --- PROSES AKSI HAPUS (DARI LINK) ---
$action = $_GET['action'] ?? null;
$blogId_get = $_GET['id'] ?? null;

if ($action === 'delete' && $blogId_get) {
    try {
        // Ambil nama file gambar sebelum dihapus dari DB
        $stmt = $pdo->prepare("SELECT image FROM blogs WHERE id = ?");
        $stmt->execute([$blogId_get]);
        $imageToDelete = $stmt->fetchColumn();

        // Hapus data dari database
        $stmtDelete = $pdo->prepare("DELETE FROM blogs WHERE id = ?");
        $stmtDelete->execute([$blogId_get]);

        // Hapus file gambar dari server jika ada
        if ($imageToDelete && file_exists($uploadDir . $imageToDelete)) {
            unlink($uploadDir . $imageToDelete);
        }

        $_SESSION['success_message'] = "Artikel berhasil dihapus!";
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Gagal menghapus artikel: " . $e->getMessage();
    }
    header('Location: blog.php');
    exit();
}

// --- PROSES DATA DARI FORM (METHOD POST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode = $_POST['mode'];
    $blogId_post = $_POST['blog_id'] ?? null;
    $title = trim($_POST['title']);
    $categoryId = $_POST['category_id'];
    $content = trim($_POST['content']);
    $slug = create_slug($title);
    $authorId = 1; // Ganti dengan ID admin dari session
    $oldImage = $_POST['old_image'] ?? null; // Ambil nama gambar lama

    $imageFileName = $oldImage; // Defaultnya, gunakan gambar lama

    // --- LOGIKA UPLOAD GAMBAR BARU ---
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $imageFileType = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        $newFileName = uniqid('blog_', true) . '.' . $imageFileType;
        $targetFile = $uploadDir . $newFileName;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            // Hapus gambar lama dari server jika ada
            if ($oldImage && file_exists($uploadDir . $oldImage)) {
                unlink($uploadDir . $oldImage);
            }
            $imageFileName = $newFileName; // Gunakan nama file yang baru
        }
    }

    try {
        if ($mode === 'add') {
            $stmt = $pdo->prepare("INSERT INTO blogs (category_id, author_id, title, slug, content, image) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$categoryId, $authorId, $title, $slug, $content, $imageFileName]);
        } elseif ($mode === 'edit' && $blogId_post) {
            $stmt = $pdo->prepare("UPDATE blogs SET category_id = ?, title = ?, slug = ?, content = ?, image = ? WHERE id = ?");
            $stmt->execute([$categoryId, $title, $slug, $content, $imageFileName, $blogId_post]);
        }
        $_SESSION['success_message'] = "Data artikel berhasil disimpan!";
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Gagal menyimpan data artikel: " . $e->getMessage();
    }
    header('Location: blog.php');
    exit();
}

// Jika akses langsung, redirect
header('Location: blog.php');
exit();