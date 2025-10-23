<?php
// templates/admin/pages/blog-content.php
?>
<div class="page-header">
    <h3 class="fw-bold mb-3">Manajemen Blog</h3>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title">Daftar Artikel</h4>
                    <a href="blog-form.php" class="btn btn-primary btn-round ms-auto">
                        <i class="fa fa-plus"></i>
                        Tulis Artikel Baru
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="display-table table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Gambar</th>
                                <th>Judul Artikel</th>
                                <th>Penulis</th>
                                <th>Tanggal Publikasi</th>
                                <th style="width: 10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($blogs)) : ?>
                            <?php $i = 1 + (($page - 1) * $perPage); ?>
                            <?php foreach ($blogs as $blog) : ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td>
                                    <img src="<?php echo BASE_URL_UPLOAD; ?>/blogs/<?= htmlspecialchars($blog->image) ?>"
                                        alt="<?= htmlspecialchars($blog->title) ?>"
                                        style="width: 60px; height: 60px; object-fit: cover;" class="rounded">
                                </td>
                                <td><?= htmlspecialchars($blog->title) ?></td>
                                <td><?= htmlspecialchars($blog->author_name ?? 'N/A') ?></td>
                                <td><?= date('d M Y', strtotime($blog->published_at)) ?></td>
                                <td>
                                    <div class="form-button-action">
                                        <a href="blog-form.php?id=<?= $blog->id ?>" data-bs-toggle="tooltip"
                                            title="Edit" class="btn btn-link btn-primary btn-lg">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <button type="button" data-bs-toggle="tooltip" title="Hapus"
                                            class="btn btn-link btn-danger" onclick="confirmDelete(<?= $blog->id ?>)">
                                            <i class="fa fa-times"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php else : ?>
                            <tr>
                                <td colspan="6" class="text-center">Belum ada artikel yang ditulis.</td>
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
function confirmDelete(blogId) {
    swal({
        title: 'Apakah Anda Yakin?',
        text: "Artikel yang dihapus tidak dapat dikembalikan!",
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
            window.location.href = 'blog-action.php?action=delete&id=' + blogId;
        }
    });
}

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