<?php
// templates/admin/pages/form/produk-form-content.php
?>
<div class="page-header">
    <h3 class="fw-bold mb-3"><?= htmlspecialchars($pageTitle) ?></h3>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <form id="product-form" action="produk-action.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="mode" value="<?= $mode ?>">
                    <input type="hidden" name="product_id" value="<?= htmlspecialchars($product->id ?? '') ?>">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">Nama Produk</label>
                                <input type="text" class="form-control" id="name" name="name"
                                    placeholder="Masukkan nama produk"
                                    value="<?= htmlspecialchars($product->name ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="category_id">Kategori Produk</label>
                                <select class="form-select" id="category_id" name="category_id" required>
                                    <option value="">Pilih Kategori...</option>
                                    <?php foreach ($categories as $category) : ?>
                                    <option value="<?= $category->id ?>"
                                        <?= (($product->category_id ?? '') == $category->id) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($category->name) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="price">Harga</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control" id="price" name="price"
                                        placeholder="Contoh: 75000"
                                        value="<?= htmlspecialchars($product->price ?? '') ?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="description">Deskripsi</label>
                                <textarea class="form-control" id="description" name="description" rows="5"
                                    required><?= htmlspecialchars($product->description ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>
                    <hr>

                    <h4 class="mb-3">Spesifikasi (Warna & Ukuran)</h4>
                    <div id="specs-container">
                        <?php if (!empty($productSpecs)) : foreach ($productSpecs as $spec) : ?>
                        <div class="row align-items-center mb-2 spec-row">
                            <div class="col-md-5"><input type="text" class="form-control" name="spec_warna[]"
                                    placeholder="Warna" value="<?= htmlspecialchars($spec->warna) ?>" required></div>
                            <div class="col-md-5"><input type="text" class="form-control" name="spec_ukuran[]"
                                    placeholder="Ukuran" value="<?= htmlspecialchars($spec->ukuran) ?>" required></div>
                            <div class="col-md-2"><button type="button"
                                    class="btn btn-sm btn-danger remove-spec-btn">Hapus</button></div>
                        </div>
                        <?php endforeach;
                        endif; ?>
                    </div>
                    <button type="button" class="btn btn-sm btn-secondary" id="add-spec-btn"><i class="fa fa-plus"></i>
                        Tambah Spesifikasi</button>
                    <hr>

                    <h4 class="mb-3">Link Marketplace</h4>
                    <div id="links-container">
                        <?php if (!empty($productLinks)) : foreach ($productLinks as $link) : ?>
                        <div class="row align-items-center mb-2 link-row">
                            <div class="col-md-4">
                                <select class="form-select" name="link_platform[]">
                                    <option value="Shopee" <?= ($link->platform_name == 'Shopee') ? 'selected' : '' ?>>
                                        Shopee</option>
                                    <option value="Tokopedia"
                                        <?= ($link->platform_name == 'Tokopedia') ? 'selected' : '' ?>>Tokopedia
                                    </option>
                                    <option value="Lazada" <?= ($link->platform_name == 'Lazada') ? 'selected' : '' ?>>
                                        Lazada</option>
                                    <option value="TikTok Shop"
                                        <?= ($link->platform_name == 'TikTok Shop') ? 'selected' : '' ?>>TikTok Shop
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-6"><input type="url" class="form-control" name="link_url[]"
                                    placeholder="https://..." value="<?= htmlspecialchars($link->url) ?>" required>
                            </div>
                            <div class="col-md-2"><button type="button"
                                    class="btn btn-sm btn-danger remove-link-btn">Hapus</button></div>
                        </div>
                        <?php endforeach;
                        endif; ?>
                    </div>
                    <button type="button" class="btn btn-sm btn-secondary" id="add-link-btn"><i class="fa fa-plus"></i>
                        Tambah Link</button>
                    <hr>

                    <h4 class="mb-3">Gambar Produk</h4>
                    <?php if ($mode === 'edit' && !empty($productImages)) : ?>
                    <div class="mb-3">
                        <label>Gambar Saat Ini:</label>
                        <div class="d-flex flex-wrap gap-3">
                            <?php foreach ($productImages as $image) : ?>
                            <div class="text-center">
                                <img src="<?php echo BASE_URL; ?>/uploads/products/<?= htmlspecialchars($image->image_path) ?>"
                                    style="width: 100px; height: 100px; object-fit: cover; border-radius: 5px;">
                                <div class="form-check mt-2"><input class="form-check-input" type="checkbox"
                                        name="delete_images[]" value="<?= $image->id ?>"
                                        id="del_img_<?= $image->id ?>"><label class="form-check-label"
                                        for="del_img_<?= $image->id ?>">Hapus</label></div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="images">Upload Gambar Baru</label>
                        <input type="file" class="form-control" name="images[]" multiple>
                        <small class="form-text text-muted">Anda bisa memilih lebih dari satu gambar.</small>
                    </div>

                    <div class="card-action">
                        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                        <button type="button" class="btn btn-danger" id="cancel-btn">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo BASE_URL_ADMIN; ?>/js/plugin/sweetalert/sweetalert.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const form = document.getElementById('product-form');
    let isDirty = false;
    form.addEventListener('input', () => {
        isDirty = true;
    });
    window.addEventListener('beforeunload', function(e) {
        if (isDirty) {
            e.preventDefault();
            e.returnValue = '';
        }
    });
    document.getElementById('cancel-btn').addEventListener('click', function() {
        /* ... kode alert batal ... */
    });

    // Fungsionalitas Spesifikasi
    const specsContainer = document.getElementById('specs-container');
    document.getElementById('add-spec-btn').addEventListener('click', function() {
        const specRow = document.createElement('div');
        specRow.className = 'row align-items-center mb-2 spec-row';
        specRow.innerHTML =
            `
            <div class="col-md-5"><input type="text" class="form-control" name="spec_warna[]" placeholder="Warna (misal: Maroon)" required></div>
            <div class="col-md-5"><input type="text" class="form-control" name="spec_ukuran[]" placeholder="Ukuran (misal: All Size)" required></div>
            <div class="col-md-2"><button type="button" class="btn btn-sm btn-danger remove-spec-btn">Hapus</button></div>`;
        specsContainer.appendChild(specRow);
        isDirty = true;
    });
    specsContainer.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-spec-btn')) {
            e.target.closest('.spec-row').remove();
            isDirty = true;
        }
    });

    // Fungsionalitas Link Marketplace
    const linksContainer = document.getElementById('links-container');
    document.getElementById('add-link-btn').addEventListener('click', function() {
        const linkRow = document.createElement('div');
        linkRow.className = 'row align-items-center mb-2 link-row';
        linkRow.innerHTML =
            `
            <div class="col-md-4"><select class="form-select" name="link_platform[]" required><option value="Shopee">Shopee</option><option value="Tokopedia">Tokopedia</option><option value="Lazada">Lazada</option><option value="TikTok Shop">TikTok Shop</option></select></div>
            <div class="col-md-6"><input type="url" class="form-control" name="link_url[]" placeholder="https://..." required></div>
            <div class="col-md-2"><button type="button" class="btn btn-sm btn-danger remove-link-btn">Hapus</button></div>`;
        linksContainer.appendChild(linkRow);
        isDirty = true;
    });
    linksContainer.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-link-btn')) {
            e.target.closest('.link-row').remove();
            isDirty = true;
        }
    });
});
</script>