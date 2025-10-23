<?php
// templates/main/partials/navbar.php

// Inisialisasi variabel $currentPage untuk mencegah error jika belum di-set.
$currentPage = $currentPage ?? '';
?>
<nav class="custom-navbar navbar navbar-expand-md navbar-dark bg-dark" arial-label="Furni navigation bar">
    <div class="container">
        <a class="navbar-brand" href="<?php echo BASE_URL; ?>/index.php">
            <img src="<?php echo BASE_URL; ?>/assets/main/images/logo.jpg" alt="yourhijab Logo"
                style="max-height: 40px;">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsFurni"
            aria-controls="navbarsFurni" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarsFurni">
            <ul class="custom-navbar-nav navbar-nav ms-auto mb-2 mb-md-0">
                <!-- Logika PHP untuk menambahkan class 'active' secara dinamis -->
                <li class="nav-item <?= ($currentPage === 'home') ? 'active' : ''; ?>">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>/index.php">Home</a>
                </li>
                <li class="nav-item <?= ($currentPage === 'produk') ? 'active' : ''; ?>">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>/produk.php">Produk</a>
                </li>
                <li class="nav-item <?= ($currentPage === 'tentang-kami') ? 'active' : ''; ?>">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>/tentang-kami.php">Tentang Kami</a>
                </li>
                <li class="nav-item <?= ($currentPage === 'blog') ? 'active' : ''; ?>">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>/blog.php">Blog</a>
                </li>
                <li class="nav-item <?= ($currentPage === 'faq') ? 'active' : ''; ?>">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>/#.php">FAQ</a>
                </li>
            </ul>

            <ul class="custom-navbar-cta navbar-nav mb-2 mb-md-0 ms-5">
                <!-- (Ikon user bisa ditambahkan di sini jika perlu) -->
            </ul>
        </div>
    </div>
</nav>