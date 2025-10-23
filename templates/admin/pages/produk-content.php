<?php
// templates/admin/pages/produk-content.php
?>
<div class="page-header">
    <h3 class="fw-bold mb-3">Manajemen Produk</h3>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title">Daftar Produk</h4>
                    <a href="produk-form.php" class="btn btn-primary btn-round ms-auto">
                        <i class="fa fa-plus"></i>
                        Tambah Produk
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="add-row" class="display-table table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Deskripsi Singkat</th>
                                <th style="width: 10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($products)) : ?>
                            <?php $i = 1 + (($page - 1) * $perPage); ?>
                            <?php foreach ($products as $product) : ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= htmlspecialchars($product->name) ?></td>
                                <td><?= htmlspecialchars($product->category_name ?? 'N/A') ?></td>
                                <td>Rp <?= number_format($product->price, 0, ',', '.') ?></td>
                                <td><?= htmlspecialchars(limit_text($product->description, 10)) ?></td>
                                <td>
                                    <div class="form-button-action">
                                        <a href="produk-form.php?id=<?= $product->id ?>" data-bs-toggle="tooltip"
                                            title="Edit" class="btn btn-link btn-primary btn-lg">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <button type="button" data-bs-toggle="tooltip" title="Hapus"
                                            class="btn btn-link btn-danger"
                                            onclick="confirmDelete(<?= $product->id ?>)">
                                            <i class="fa fa-times"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php else : ?>
                            <tr>
                                <td colspan="6" class="text-center">Belum ada data produk.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <nav class="mt-4">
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

<script src="<?php echo BASE_URL_ADMIN; ?>/js/plugin/sweetalert/sweetalert.min.js"></script>
<script>
// Fungsi untuk konfirmasi hapus
function confirmDelete(productId) {
    swal({
        title: 'Apakah Anda Yakin?',
        text: "Data yang dihapus tidak dapat dikembalikan!",
        type: 'warning',
        buttons: {
            cancel: {
                visible: true,
                text: 'Batal',
                className: 'btn btn-success'
            },
            confirm: {
                text: 'Ya, Hapus!',
                className: 'btn btn-danger'
            }
        }
    }).then((willDelete) => {
        if (willDelete) {
            // Jika user menekan "Ya, Hapus!", arahkan ke file action
            window.location.href = 'produk-action.php?action=delete&id=' + productId;
        }
    });
}

// Tampilkan notifikasi dari session
<?php if (isset($_SESSION['success_message'])) : ?>
swal('Berhasil!', '<?= $_SESSION['success_message'] ?>', 'success', {
    buttons: {
        confirm: {
            className: 'btn btn-success'
        }
    }
});
<?php unset($_SESSION['success_message']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error_message'])) : ?>
swal('Gagal!', '<?= $_SESSION['error_message'] ?>', 'error', {
    buttons: {
        confirm: {
            className: 'btn btn-danger'
        }
    }
});
<?php unset($_SESSION['error_message']); ?>
<?php endif; ?>
</script>