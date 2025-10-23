<?php
// templates/main/layouts/main-layout.php
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="Untree.co">
    <link rel="shortcut icon" href="<?php echo BASE_URL; ?>/favicon.png">

    <meta name="description" content="Toko Hijab Modern dan Casual" />
    <meta name="keywords" content="hijab, gamis, fashion muslim, casual" />

    <link href="<?php echo BASE_URL; ?>/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="<?php echo BASE_URL; ?>/assets/css/tiny-slider.css" rel="stylesheet">
    <link href="<?php echo BASE_URL; ?>/assets/css/style.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <title><?= $title ?? 'yourhijab - Gaya Hijab Terbaikmu' ?></title>
</head>

<body>

    <?php
    // Menggantikan @include('main.layout.navbar')
    // Path ini menunjuk ke file partials dari lokasi layout ini
    include __DIR__ . '/../partials/navbar.php';
    ?>

    <main class="main">
        <?php
        // Menggantikan @yield('content')
        // Ini akan memuat file konten spesifik yang path-nya didefinisikan dalam variabel $contentView
        include __DIR__ . '/../../' . $contentView;
        ?>
    </main>

    <?php
    // Menggantikan @include('main.layout.footer')
    include __DIR__ . '/../partials/footer.php';
    ?>


    <script src="<?php echo BASE_URL; ?>/assets/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo BASE_URL; ?>/assets/js/tiny-slider.js"></script>
    <script src="<?php echo BASE_URL; ?>/assets/js/custom.js"></script>
</body>

</html>