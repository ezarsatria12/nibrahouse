<?php
// templates/main/pages/produk-content.php
?>

<div class="hero">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-5">
                <div class="intro-excerpt">
                    <h1>Koleksi Kami</h1>
                    <p class="mb-4">Jelajahi semua koleksi hijab dan gamis terbaru dari yourhijab. Temukan gaya yang
                        paling cocok untukmu.</p>
                </div>
            </div>
            <div class="col-lg-7">

            </div>
        </div>
    </div>
</div>
<div class="untree_co-section product-section before-footer">
    <div class="container">
        <div class="row">

            <?php if (!empty($products)) : ?>
            <?php foreach ($products as $product) : ?>
            <div class="col-12 col-md-4 col-lg-3 mb-5">
                <a class="product-item" href="detail-produk.php?slug=<?= htmlspecialchars($product->slug) ?>">
                    <img src="<?php echo BASE_URL_UPLOAD; ?>/products/<?= htmlspecialchars($product->image_path ?? 'placeholder.png') ?>"
                        class="img-fluid product-thumbnail">
                    <h3 class="product-title"><?= htmlspecialchars($product->name) ?></h3>
                    <strong class="product-price">Rp <?= number_format($product->price, 0, ',', '.') ?></strong>
                </a>
            </div>
            <?php endforeach; ?>
            <?php else : ?>
            <div class="col-12">
                <p class="text-center">Belum ada produk yang tersedia saat ini.</p>
            </div>
            <?php endif; ?>

        </div>

        <div class="row">
            <div class="col-md-12 text-center">
                <nav>
                    <ul class="pagination justify-content-center">
                        <?php for ($i = 1; $i <= $totalPages; $i++) : ?>
                        <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                        </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>