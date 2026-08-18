<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="author" content="Untree.co">
  <link rel="shortcut icon" href="<?= base_url('assets/front/favicon.png') ?>">

  <meta name="description" content="" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <meta name="keywords" content="bootstrap, bootstrap4" />

  <!-- Bootstrap CSS -->
  <link href="<?= base_url('assets/front/css/bootstrap.min.css') ?>" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <link href="<?= base_url('assets/front/css/tiny-slider.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/front/css/style.css') ?>" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <title><?= tagline()->header ?></title>
</head>

<style>
  .hero .hero-img-wrap img {
    left: 80px;
  }

  .footer-section {
    padding-top: 80px;
    padding-bottom: 30px;
  }

  .hero {
    background: <?= tagline()->color ?>;
  }

  .custom-navbar {
    background: <?= tagline()->color ?> !important;
  }
</style>