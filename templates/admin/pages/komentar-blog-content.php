<?php
// templates/admin/pages/komentar-blog-content.php
?>
<div class="page-header">
    <h3 class="fw-bold mb-3">Manajemen Komentar</h3>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Daftar Komentar Masuk</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="display-table table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Komentar</th>
                                <th>Artikel Terkait</th>
                                <th>Status</th>
                                <th style="width: 15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($comments)) : ?>
                            <?php $i = 1 + (($page - 1) * $perPage); ?>
                            <?php foreach ($comments as $comment) : ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= htmlspecialchars($comment->commenter_name) ?></td>
                                <td><?= htmlspecialchars(limit_text($comment->comment_text, 15)) ?></td>
                                <td><?= htmlspecialchars($comment->blog_title ?? 'Artikel Dihapus') ?></td>
                                <td>
                                    <?php if ($comment->is_approved) : ?>
                                    <span class="badge bg-success">Disetujui</span>
                                    <?php else : ?>
                                    <span class="badge bg-warning">Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="form-button-action">
                                        <?php if (!$comment->is_approved) : ?>
                                        <a href="komentar-blog-action.php?action=approve&id=<?= $comment->id ?>"
                                            data-bs-toggle="tooltip" title="Setujui"
                                            class="btn btn-link btn-success btn-lg">
                                            <i class="fa fa-check"></i>
                                        </a>
                                        <?php endif; ?>
                                        <button type="button" data-bs-toggle="tooltip" title="Hapus"
                                            class="btn btn-link btn-danger"
                                            onclick="confirmDelete(<?= $comment->id ?>)">
                                            <i class="fa fa-times"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php else : ?>
                            <tr>
                                <td colspan="6" class="text-center">Belum ada komentar yang masuk.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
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

<!-- JavaScript untuk SweetAlert dan Notifikasi -->
<script src="<?php echo BASE_URL_ADMIN; ?>/js/plugin/sweetalert/sweetalert.min.js"></script>
<script>
function confirmDelete(commentId) {
    swal({
        title: 'Apakah Anda Yakin?',
        text: "Komentar yang dihapus tidak dapat dikembalikan!",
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
            window.location.href = 'komentar-blog-action.php?action=delete&id=' + commentId;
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