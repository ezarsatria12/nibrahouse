<?php
// templates/main/pages/blog-content.php
?>

<!-- Start Hero Section -->
<div class="hero">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-5">
                <div class="intro-excerpt">
                    <h1>Blog</h1>
                    <p class="mb-4">Temukan berbagai tips, tutorial, dan inspirasi seputar dunia fashion muslimah untuk
                        melengkapi gayamu setiap hari.</p>
                </div>
            </div>
            <div class="col-lg-7"></div>
        </div>
    </div>
</div>
<!-- End Hero Section -->

<!-- Start Blog Section -->
<div class="blog-section">
    <div class="container">
        <div class="row">

            <?php if (!empty($blogs)) : ?>
            <?php foreach ($blogs as $blog) : ?>
            <div class="col-12 col-sm-6 col-md-4 mb-5">
                <div class="post-entry">
                    <a href="detail-blog.php?slug=<?= htmlspecialchars($blog->slug) ?>" class="post-thumbnail">
                        <img src="<?php echo BASE_URL_UPLOAD; ?>/blogs/<?= htmlspecialchars($blog->image ?: 'placeholder.png') ?>"
                            alt="Image" class="img-fluid">
                    </a>
                    <div class="post-content-entry">
                        <h3><a
                                href="detail-blog.php?slug=<?= htmlspecialchars($blog->slug) ?>"><?= htmlspecialchars($blog->title) ?></a>
                        </h3>
                        <div class="meta">
                            <span>by <a href="#"><?= htmlspecialchars($blog->author_name ?? 'Admin') ?></a></span>
                            <span>on <span
                                    class="date"><?= date('M d, Y', strtotime($blog->published_at)) ?></span></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php else : ?>
            <div class="col-12 text-center">
                <p>Belum ada artikel yang tersedia saat ini.</p>
            </div>
            <?php endif; ?>

        </div>

        <!-- Pagination Section Dinamis -->
        <div class="row">
            <div class="col-md-12 text-center">
                <nav>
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
<!-- End Blog Section -->