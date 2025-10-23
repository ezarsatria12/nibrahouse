<?php
// templates/admin/pages/form/kategori-blog-form-content.php
?>
<div class="page-header">
    <h3 class="fw-bold mb-3"><?= htmlspecialchars($pageTitle) ?></h3>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <form id="category-form" action="kategori-blog-action.php" method="POST">
                    <input type="hidden" name="mode" value="<?= $mode ?>">
                    <input type="hidden" name="category_id" value="<?= htmlspecialchars($category->id ?? '') ?>">

                    <div class="form-group">
                        <label for="name">Nama Kategori</label>
                        <input type="text" class="form-control" id="name" name="name"
                            placeholder="Masukkan nama kategori (e.g., Tips & Trik)"
                            value="<?= htmlspecialchars($category->name ?? '') ?>" required>
                    </div>

                    <div class="card-action">
                        <button type="submit" class="btn btn-success">Simpan</button>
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
    const form = document.getElementById('category-form');
    let isDirty = false;

    form.addEventListener('input', () => {
        isDirty = true;
    });

    // 1. Alert saat meninggalkan halaman
    window.addEventListener('beforeunload', function(e) {
        if (isDirty) {
            e.preventDefault();
            e.returnValue = '';
        }
    });

    // 2. Alert konfirmasi untuk tombol Batal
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
                    window.location.href = 'kategori-blog.php';
                }
            });
        } else {
            window.location.href = 'kategori-blog.php';
        }
    });
});
</script>