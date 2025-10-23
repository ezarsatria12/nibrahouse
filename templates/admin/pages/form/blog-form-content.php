<?php
// templates/admin/pages/form/blog-form-content.php
?>
<div class="page-header">
    <h3 class="fw-bold mb-3"><?= htmlspecialchars($pageTitle) ?></h3>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <form id="blog-form" action="blog-action.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="mode" value="<?= $mode ?>">
                    <input type="hidden" name="blog_id" value="<?= htmlspecialchars($blog->id ?? '') ?>">
                    <input type="hidden" name="old_image" value="<?= htmlspecialchars($blog->image ?? '') ?>">

                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="title">Judul Artikel</label>
                                <input type="text" class="form-control" id="title" name="title"
                                    placeholder="Masukkan judul artikel"
                                    value="<?= htmlspecialchars($blog->title ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="category_id">Kategori Artikel</label>
                                <select class="form-select" id="category_id" name="category_id" required>
                                    <option value="">Pilih Kategori...</option>
                                    <?php foreach ($categories as $category) : ?>
                                    <option value="<?= $category->id ?>"
                                        <?= (($blog->category_id ?? '') == $category->id) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($category->name) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="content">Isi Konten</label>
                        <textarea class="form-control" id="content" name="content" rows="10"
                            required><?= htmlspecialchars($blog->content ?? '') ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="image">Gambar Unggulan</label>
                        <input type="file" class="form-control" id="image" name="image">
                        <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengubah gambar.</small>
                    </div>

                    <?php if ($mode === 'edit' && !empty($blog->image)) : ?>
                    <div class="form-group">
                        <label>Gambar Saat Ini:</label>
                        <div>
                            <img src="<?php echo BASE_URL_UPLOAD; ?>/blogs/<?= htmlspecialchars($blog->image) ?>"
                                alt="Gambar saat ini" style="max-height: 150px; border-radius: 5px;">
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="card-action">
                        <button type="submit" class="btn btn-success">Publikasikan</button>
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
    const form = document.getElementById('blog-form');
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
        if (isDirty) {
            swal({
                title: 'Apakah Anda Yakin?',
                text: "Perubahan yang belum disimpan akan hilang.",
                type: 'warning',
                buttons: {
                    cancel: {
                        visible: true,
                        text: "Tidak, Lanjutkan",
                        className: 'btn btn-success'
                    },
                    confirm: {
                        text: "Ya, Batalkan",
                        className: 'btn btn-danger'
                    }
                }
            }).then((willCancel) => {
                if (willCancel) {
                    window.location.href = 'blog.php';
                }
            });
        } else {
            window.location.href = 'blog.php';
        }
    });
});
</script>