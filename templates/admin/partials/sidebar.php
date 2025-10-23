<?php
// templates/admin/partials/sidebar.php
$currentPage = $currentPage ?? '';
?>
<div class="sidebar" data-background-color="dark">
    <div class="sidebar-logo">
        <div class="logo-header" data-background-color="dark">
            <a href="<?php echo BASE_URL; ?>/admin/index.php" class="logo">
                <h3 class="text-white mt-2">yourhijab</h3>
            </a>
            <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar"><i class="gg-menu-right"></i></button>
                <button class="btn btn-toggle sidenav-toggler"><i class="gg-menu-left"></i></button>
            </div>
            <button class="topbar-toggler more"><i class="gg-more-vertical-alt"></i></button>
        </div>
    </div>
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-secondary">
                <li class="nav-item <?= ($currentPage === 'dashboard') ? 'active' : ''; ?>">
                    <a href="<?php echo BASE_URL; ?>/admin/index.php">
                        <i class="fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-section">
                    <span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
                    <h4 class="text-section">Manajemen Konten</h4>
                </li>
                <li class="nav-item <?= ($currentPage === 'products') ? 'active' : ''; ?>">
                    <a href="produk.php">
                        <i class="fas fa-box-open"></i>
                        <p>Produk</p>
                    </a>
                </li>
                <li class="nav-item <?= ($currentPage === 'product_categories') ? 'active' : ''; ?>">
                    <a href="kategori-produk.php">
                        <i class="fas fa-tags"></i>
                        <p>Kategori Produk</p>
                    </a>
                </li>
                <li class="nav-item <?= ($currentPage === 'blogs') ? 'active' : ''; ?>">
                    <a href="blog.php">
                        <i class="fas fa-newspaper"></i>
                        <p>Blog</p>
                    </a>
                </li>
                <li class="nav-item <?= ($currentPage === 'blog_categories') ? 'active' : ''; ?>">
                    <a href="kategori-blog.php">
                        <i class="fas fa-tag"></i>
                        <p>Kategori Blog</p>
                    </a>
                </li>
                <li class="nav-item <?= ($currentPage === 'blog_comments') ? 'active' : ''; ?>">
                    <a href="komentar-blog.php">
                        <i class="fas fa-comments"></i>
                        <p>Komentar Blog</p>
                    </a>
                </li>
                <li class="nav-section">
                    <span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
                    <h4 class="text-section">Manajemen User</h4>
                </li>
                <li class="nav-item <?= ($currentPage === 'users') ? 'active' : ''; ?>">
                    <a href="#">
                        <i class="fas fa-users"></i>
                        <p>Users</p>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>