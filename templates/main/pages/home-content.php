<?php
// templates/main/pages/home-content.php
?>
<!-- Start Hero Section -->
<div class="hero">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-5">
                <div class="intro-excerpt">
                    <h1>Gaya Casual <span clsas="d-block">Setiap Hari</span></h1>
                    <p class="mb-4">Temukan koleksi hijab dan gamis dengan desain modern dan bahan premium yang nyaman
                        untuk segala aktivitasmu.</p>
                    <p><a href="<?php echo BASE_URL; ?>/produk.php" class="btn btn-secondary me-2">Belanja
                            Sekarang</a><a href="<?php echo BASE_URL; ?>/produk.php"
                            class="btn btn-white-outline">Jelajahi</a></p>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="hero-img-wrap">
                    <img src="<?php echo BASE_URL; ?>/assets/images/couch.png" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Hero Section -->

<!-- Start Product Section -->
<div class="product-section">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-lg-3 mb-5 mb-lg-0">
                <h2 class="mb-4 section-title">Koleksi Terbaru Kami.</h2>
                <p class="mb-4">Setiap produk kami dibuat dengan teliti menggunakan bahan-bahan pilihan yang lembut,
                    adem, dan tidak mudah kusut.</p>
                <p><a href="<?php echo BASE_URL; ?>/produk.php" class="btn">Jelajahi Semua</a></p>
            </div>

            <!-- Menampilkan 3 Produk Terbaru dari Database -->
            <?php if (!empty($newProducts)) : ?>
            <?php foreach ($newProducts as $product) : ?>
            <div class="col-12 col-md-4 col-lg-3 mb-5 mb-md-0">
                <a class="product-item" href="detail-produk.php?slug=<?= htmlspecialchars($product->slug) ?>">
                    <img src="<?php echo BASE_URL_UPLOAD; ?>/products/<?= htmlspecialchars($product->image_path ?? 'placeholder.png') ?>"
                        class="img-fluid product-thumbnail">
                    <h3 class="product-title"><?= htmlspecialchars($product->name) ?></h3>
                    <strong class="product-price">Rp <?= number_format($product->price, 0, ',', '.') ?></strong>
                </a>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>

        </div>
    </div>
</div>
<!-- End Product Section -->

<!-- Start Blog Section -->
<div class="blog-section">
    <div class="container">
        <div class="row mb-5">
            <div class="col-md-6">
                <h2 class="section-title">Artikel & Tips Terbaru</h2>
            </div>
            <div class="col-md-6 text-start text-md-end">
                <a href="<?php echo BASE_URL; ?>/blog.php" class="more">Lihat Semua Postingan</a>
            </div>
        </div>

        <div class="row">
            <!-- Menampilkan 3 Blog Terbaru dari Database -->
            <?php if (!empty($latestBlogs)) : ?>
            <?php foreach ($latestBlogs as $blog) : ?>
            <div class="col-12 col-sm-6 col-md-4 mb-4 mb-md-0">
                <div class="post-entry">
                    <a href="detail-blog.php?slug=<?= htmlspecialchars($blog->slug) ?>" class="post-thumbnail">
                        <img src="<?php echo BASE_URL_UPLOAD; ?>/blogs/<?= htmlspecialchars($blog->image ?: 'placeholder.png') ?>"
                            alt="Image" class="img-fluid">
                    </a>
                    <div class="post-content-entry">
                        <h3><a
                                href="detail-blog.php?slug=<?= htmlspecialchars($blog->slug) ?>"><?= htmlspecialchars($blog->title) ?></a>
                        </h3>
                        <div class="meta">
                            <span>by <a href="#"><?= htmlspecialchars($blog->author_name ?? 'Admin') ?></a></span>
                            <span>on <span
                                    class="date"><?= date('M d, Y', strtotime($blog->published_at)) ?></span></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
<!-- End Blog Section -->