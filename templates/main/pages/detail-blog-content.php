<?php
// templates/main/pages/detail-blog-content.php
?>

<!-- Start Hero Section -->
<div class="hero">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-5">
                <div class="intro-excerpt">
                    <h2><?= htmlspecialchars($blog->title) ?></h2>
                    <p class="mb-0">by <a href="#"><?= htmlspecialchars($blog->author_name ?? 'Admin') ?></a> on <span
                            class="date"><?= date('M d, Y', strtotime($blog->published_at)) ?></span></p>
                </div>
            </div>
            <div class="col-lg-7"></div>
        </div>
    </div>
</div>
<!-- End Hero Section -->

<div class="untree_co-section">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <!-- Konten Artikel -->
                <div class="post-content-wrap">
                    <img src="<?php echo BASE_URL_UPLOAD; ?>/blogs/<?= htmlspecialchars($blog->image ?: 'placeholder.png') ?>"
                        alt="Image" class="img-fluid rounded mb-4">
                    <div class="post-content">
                        <?= nl2br(htmlspecialchars($blog->content)) ?>
                    </div>
                </div>

                <!-- Bagian Komentar -->
                <div class="pt-5 mt-5">
                    <h3 class="mb-5"><?= count($comments) ?> Komentar</h3>
                    <ul class="comment-list">
                        <?php if (!empty($comments)) : ?>
                        <?php foreach ($comments as $comment): ?>
                        <li class="comment">
                            <div class="comment-body">
                                <h3><?= htmlspecialchars($comment->commenter_name) ?></h3>
                                <div class="meta"><?= date('M d, Y \a\t h:i a', strtotime($comment->created_at)) ?>
                                </div>
                                <p><?= htmlspecialchars($comment->comment_text) ?></p>
                            </div>
                        </li>
                        <?php endforeach; ?>
                        <?php else : ?>
                        <p>Belum ada komentar. Jadilah yang pertama!</p>
                        <?php endif; ?>
                    </ul>

                    <!-- Form Komentar -->
                    <div class="comment-form-wrap pt-5">
                        <h3 class="mb-5">Tinggalkan Komentar</h3>
                        <?php if (isset($_SESSION['success_message'])): ?>
                        <div class="alert alert-success"><?= $_SESSION['success_message'] ?></div>
                        <?php unset($_SESSION['success_message']); ?>
                        <?php endif; ?>
                        <?php if (isset($_SESSION['error_message'])): ?>
                        <div class="alert alert-danger"><?= $_SESSION['error_message'] ?></div>
                        <?php unset($_SESSION['error_message']); ?>
                        <?php endif; ?>

                        <form action="<?php echo BASE_URL; ?>/komentar-action.php" method="POST" class="p-5 bg-light">
                            <input type="hidden" name="blog_id" value="<?= $blog->id ?>">
                            <div class="form-group mb-3">
                                <label for="name">Nama *</label>
                                <input type="text" class="form-control" id="name" name="commenter_name" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="email">Email *</label>
                                <input type="email" class="form-control" id="email" name="commenter_email" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="message">Komentar</label>
                                <textarea name="comment_text" id="message" cols="30" rows="5" class="form-control"
                                    required></textarea>
                            </div>
                            <div class="form-group">
                                <input type="submit" value="Kirim Komentar" class="btn btn-primary">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- (Sidebar bisa ditambahkan di sini jika perlu) -->
        </div>
    </div>
</div>