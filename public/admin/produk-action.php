<?php
// File: public/admin/produk-action.php
// Memproses Tambah, Edit, dan Hapus produk beserta gambar, spek, dan link.

require_once __DIR__ . '/../../app/auth_check.php';
require_once __DIR__ . '/../../app/bootstrap.php';
require_once __DIR__ . '/../../app/database.php';

$uploadDir = __DIR__ . '/../../uploads/products/';

// --- PROSES AKSI HAPUS PRODUK (DARI LINK) ---
$action = $_GET['action'] ?? null;
$productId_get = $_GET['id'] ?? null;

if ($action === 'delete' && $productId_get) {
    // (Logika hapus produk tidak berubah)
    try {
        $pdo->beginTransaction();
        $stmtImages = $pdo->prepare("SELECT image_path FROM product_images WHERE product_id = ?");
        $stmtImages->execute([$productId_get]);
        $imagesToDelete = $stmtImages->fetchAll(PDO::FETCH_COLUMN);

        $stmtDelete = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmtDelete->execute([$productId_get]);

        foreach ($imagesToDelete as $image) {
            if ($image && file_exists($uploadDir . $image)) {
                unlink($uploadDir . $image);
            }
        }
        $pdo->commit();
        $_SESSION['success_message'] = "Produk berhasil dihapus!";
    } catch (PDOException $e) {
        $pdo->rollBack();
        $_SESSION['error_message'] = "Gagal menghapus produk.";
    }
    header('Location: produk.php');
    exit();
}

// --- PROSES DATA DARI FORM (METHOD POST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data form
    $mode = $_POST['mode'];
    $productId_post = $_POST['product_id'] ?? null;
    $name = trim($_POST['name']);
    $categoryId = $_POST['category_id'];
    $price = $_POST['price'];
    $description = trim($_POST['description']);
    $slug = create_slug($name);

    $spec_warna = $_POST['spec_warna'] ?? [];
    $spec_ukuran = $_POST['spec_ukuran'] ?? [];
    $link_platform = $_POST['link_platform'] ?? [];
    $link_url = $_POST['link_url'] ?? [];
    $imagesToDelete_ids = $_POST['delete_images'] ?? [];

    try {
        $pdo->beginTransaction();

        $productIdToUse = ($mode === 'edit') ? $productId_post : null;

        // Langkah 1: Simpan atau Update data produk utama
        if ($mode === 'add') {
            $stmt = $pdo->prepare("INSERT INTO products (category_id, name, slug, description, price) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$categoryId, $name, $slug, $description, $price]);
            $productIdToUse = $pdo->lastInsertId();
        } elseif ($mode === 'edit') {
            $stmt = $pdo->prepare("UPDATE products SET category_id = ?, name = ?, slug = ?, description = ?, price = ? WHERE id = ?");
            $stmt->execute([$categoryId, $name, $slug, $description, $price, $productIdToUse]);
        }

        // Langkah 2: Proses Spesifikasi (Hapus yang lama, masukkan yang baru)
        if ($mode === 'edit') {
            $pdo->prepare("DELETE FROM product_specs WHERE product_id = ?")->execute([$productIdToUse]);
        }
        if (!empty($spec_warna)) {
            $stmtSpec = $pdo->prepare("INSERT INTO product_specs (product_id, warna, ukuran) VALUES (?, ?, ?)");
            for ($i = 0; $i < count($spec_warna); $i++) {
                if (!empty($spec_warna[$i]) && !empty($spec_ukuran[$i])) {
                    $stmtSpec->execute([$productIdToUse, $spec_warna[$i], $spec_ukuran[$i]]);
                }
            }
        }

        // ======================================================
        // LOGIKA BARU: PROSES LINK MARKETPLACE
        // ======================================================
        if ($mode === 'edit') {
            // Hapus semua link lama agar bisa diganti dengan yang baru
            $pdo->prepare("DELETE FROM product_links WHERE product_id = ?")->execute([$productIdToUse]);
        }
        if (!empty($link_platform)) {
            $stmtLink = $pdo->prepare("INSERT INTO product_links (product_id, platform_name, url) VALUES (?, ?, ?)");
            for ($i = 0; $i < count($link_platform); $i++) {
                if (!empty($link_platform[$i]) && !empty($link_url[$i])) {
                    $stmtLink->execute([$productIdToUse, $link_platform[$i], $link_url[$i]]);
                }
            }
        }

        if ($mode === 'edit' && !empty($imagesToDelete_ids)) {
            foreach ($imagesToDelete_ids as $imageId) {
                // Ambil nama file untuk dihapus dari server
                $stmtImg = $pdo->prepare("SELECT image_path FROM product_images WHERE id = ? AND product_id = ?");
                $stmtImg->execute([$imageId, $productIdToUse]);
                $imagePath = $stmtImg->fetchColumn();

                // Hapus file fisik
                if ($imagePath && file_exists($uploadDir . $imagePath)) {
                    unlink($uploadDir . $imagePath);
                }

                // Hapus record dari database
                $pdo->prepare("DELETE FROM product_images WHERE id = ?")->execute([$imageId]);
            }
        }

        // Langkah 5: Upload gambar baru
        if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            $stmtImage = $pdo->prepare("INSERT INTO product_images (product_id, image_path, is_primary) VALUES (?, ?, ?)");

            // Cek apakah sudah ada gambar primary untuk produk ini
            $stmtCheckPrimary = $pdo->prepare("SELECT COUNT(id) FROM product_images WHERE product_id = ? AND is_primary = 1");
            $stmtCheckPrimary->execute([$productIdToUse]);
            $primaryExists = $stmtCheckPrimary->fetchColumn() > 0;

            foreach ($_FILES['images']['name'] as $key => $imageName) {
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
                    $tmpName = $_FILES['images']['tmp_name'][$key];
                    $newFileName = uniqid('prod_', true) . '-' . basename($imageName);

                    if (move_uploaded_file($tmpName, $uploadDir . $newFileName)) {
                        // Set gambar pertama sebagai primary jika belum ada
                        $isPrimary = !$primaryExists ? 1 : 0;
                        $stmtImage->execute([$productIdToUse, $newFileName, $isPrimary]);
                        $primaryExists = true; // Set true setelah gambar primary pertama ditambahkan
                    }
                }
            }
        }

        $pdo->commit();
        $_SESSION['success_message'] = "Data produk berhasil disimpan!";
    } catch (PDOException $e) {
        $pdo->rollBack();
        $_SESSION['error_message'] = "Gagal menyimpan data: " . $e->getMessage();
    }

    header('Location: produk.php');
    exit();
}