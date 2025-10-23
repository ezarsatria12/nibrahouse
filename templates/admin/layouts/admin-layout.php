<?php
// templates/admin/layouts/admin-layout.php
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title><?= $pageTitle ?? 'Admin Panel' ?> - yourhijab</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="<?php echo BASE_URL_ADMIN; ?>/img/kaiadmin/favicon.ico" type="image/x-icon" />

    <script src="<?php echo BASE_URL_ADMIN; ?>/js/plugin/webfont/webfont.min.js"></script>
    <script>
    WebFont.load({
        google: {
            families: ["Public Sans:300,400,500,600,700"]
        },
        custom: {
            families: [
                "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands",
                "simple-line-icons",
            ],
            urls: ["<?php echo BASE_URL_ADMIN; ?>/css/fonts.min.css"],
        },
        active: function() {
            sessionStorage.fonts = true;
        },
    });
    </script>

    <link rel="stylesheet" href="<?php echo BASE_URL_ADMIN; ?>/css/bootstrap.min.css" />
    <link rel="stylesheet" href="<?php echo BASE_URL_ADMIN; ?>/css/plugins.min.css" />
    <link rel="stylesheet" href="<?php echo BASE_URL_ADMIN; ?>/css/kaiadmin.min.css" />
</head>

<body>
    <div class="wrapper">

        <?php include __DIR__ . '/../partials/sidebar.php'; ?>

        <div class="main-panel">
            <div class="main-header">
                <?php include __DIR__ . '/../partials/navbar.php'; ?>
            </div>

            <div class="container">
                <div class="page-inner">
                    <?php include __DIR__ . '/../../' . $contentView; ?>
                </div>
            </div>

            <footer class="footer">
                <div class="container-fluid d-flex justify-content-between">
                    <div class="copyright">
                        2025, yourhijab Admin Panel
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="<?php echo BASE_URL_ADMIN; ?>/js/core/jquery-3.7.1.min.js"></script>
    <script src="<?php echo BASE_URL_ADMIN; ?>/js/core/popper.min.js"></script>
    <script src="<?php echo BASE_URL_ADMIN; ?>/js/core/bootstrap.min.js"></script>
    <script src="<?php echo BASE_URL_ADMIN; ?>/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>
    <script src="<?php echo BASE_URL_ADMIN; ?>/js/kaiadmin.min.js"></script>
</body>

</html>