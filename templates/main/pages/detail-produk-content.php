<?php
// templates/main/pages/detail-produk-content.php
?>

<div class="hero">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-5">
                <div class="intro-excerpt">
                    <h1>Detail Produk</h1>
                </div>
            </div>
            <div class="col-lg-7"></div>
        </div>
    </div>
</div>
<div class="untree_co-section product-section before-footer">
    <div class="container">
        <div class="row">
            <div class="col-md-6 mb-4">
                <?php if (!empty($productImages)) : ?>
                <div class="main-image mb-3">
                    <img src="<?php echo BASE_URL_UPLOAD; ?>/products/<?= htmlspecialchars($productImages[0]->image_path) ?>"
                        alt="Image" class="img-fluid rounded shadow-sm w-100" id="mainProductImage">
                </div>
                <div class="thumbnail-gallery d-flex gap-2">
                    <?php foreach ($productImages as $index => $image) : ?>
                    <img src="<?php echo BASE_URL_UPLOAD; ?>/products/<?= htmlspecialchars($image->image_path) ?>"
                        class="img-thumbnail <?= ($index == 0) ? 'active' : '' ?>"
                        style="width: 80px; height: 80px; object-fit: cover; cursor: pointer;">
                    <?php endforeach; ?>
                </div>
                <?php else : ?>
                <img src="<?php echo BASE_URL; ?>/uploads/products/placeholder.png"
                    class="img-fluid rounded shadow-sm w-100">
                <?php endif; ?>
            </div>

            <div class="col-md-6">
                <h2 class="mb-3"><?= htmlspecialchars($product->name) ?></h2>
                <p class="display-5 mb-4" style="color: var(--brand-pink); font-weight: 600;">Rp
                    <?= number_format($product->price, 0, ',', '.') ?></p>

                <?php if (!empty($productSpecs)) : ?>
                <div class="product-specs">
                    <h4 class="mb-3">Spesifikasi Produk</h4>
                    <table class="table table-bordered">
                        <tbody>
                            <?php foreach ($productSpecs as $spec) : ?>
                            <tr>
                                <th scope="row" style="width: 120px;"><?= htmlspecialchars(ucfirst($spec->warna)) ?>
                                </th>
                                <td><?= htmlspecialchars($spec->ukuran) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>

                <?php if (!empty($productLinks)) : ?>
                <div class="d-grid gap-2 mt-4">
                    <?php foreach ($productLinks as $link) : ?>
                    <a href="<?= htmlspecialchars($link->url) ?>" target="_blank" class="btn btn-primary">Beli di
                        <?= htmlspecialchars($link->platform_name) ?></a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-md-12">
                <h3 class="mb-3">Deskripsi Lengkap Produk</h3>
                <p><?= nl2br(htmlspecialchars($product->description)) // nl2br untuk menjaga format baris baru 
                    ?></p>
            </div>
        </div>
    </div>
</div>

<style>
.thumbnail-gallery .img-thumbnail.active {
    border-color: var(--brand-pink);
    border-width: 2px;
}
</style>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const thumbnails = document.querySelectorAll('.thumbnail-gallery .img-thumbnail');
    const mainImage = document.getElementById('mainProductImage');
    if (thumbnails && mainImage) {
        thumbnails.forEach(thumbnail => {
            thumbnail.addEventListener('click', function() {
                thumbnails.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                mainImage.src = this.src;
            });
        });
    }
});
</script>