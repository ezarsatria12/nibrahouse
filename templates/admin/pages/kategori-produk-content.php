<?php
// templates/admin/pages/kategori-produk-content.php
?>
<div class="page-header">
    <h3 class="fw-bold mb-3">Manajemen Kategori Produk</h3>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title">Daftar Kategori</h4>
                    <a href="kategori-produk-form.php" class="btn btn-primary btn-round ms-auto">
                        <i class="fa fa-plus"></i>
                        Tambah Kategori
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="display-table table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Kategori</th>
                                <th>Slug</th>
                                <th style="width: 10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($categories)) : ?>
                            <?php // Inisialisasi nomor urut berdasarkan halaman
                                $i = 1 + (($page - 1) * $perPage); ?>
                            <?php foreach ($categories as $category) : ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= htmlspecialchars($category->name) ?></td>
                                <td><?= htmlspecialchars($category->slug) ?></td>
                                <td>
                                    <div class="form-button-action">
                                        <a href="kategori-produk-form.php?id=<?= $category->id ?>"
                                            data-bs-toggle="tooltip" title="Edit"
                                            class="btn btn-link btn-primary btn-lg">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <button type="button" data-bs-toggle="tooltip" title="Hapus"
                                            class="btn btn-link btn-danger">
                                            <i class="fa fa-times"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php else : ?>
                            <tr>
                                <td colspan="4" class="text-center">Belum ada data kategori produk.</td>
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