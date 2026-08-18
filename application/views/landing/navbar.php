<?php
$route = $this->uri->segment(1);
$subs = $this->uri->segment(2);
$home = $route == '' ? 'active' : '';
$shop = $route == 'shop' ? 'active' : '';
$news = $route == 'news' ? 'active' : '';
$about = $route == 'about' ? 'active' : '';
$contact = $route == 'contact' ? 'active' : '';
$cart = $subs == 'cart' ? 'active' : '';
?>
<!-- Start Header/Navigation -->
<nav class="custom-navbar navbar navbar navbar-expand-md navbar-dark bg-dark" arial-label="Furni navigation bar">

    <div class="container">
        <a class="navbar-brand" href="<?= site_url() ?>"><?= tagline()->header ?><span>.</span></a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsFurni" aria-controls="navbarsFurni" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarsFurni">
            <ul class="custom-navbar-nav navbar-nav ms-auto mb-2 mb-md-0">
                <li class="nav-item <?= $home ?>">
                    <a class="nav-link" href="<?= site_url() ?>">Beranda</a>
                </li>
                <li class="nav-item <?= $about ?>"><a class="nav-link" href="<?= site_url('about') ?>">Tentang Kami</a></li>
                <li class="nav-item <?= $contact ?>"><a class="nav-link" href="<?= site_url('contact') ?>">Kontak</a></li>
                <li class="nav-item <?= $shop ?>"><a class="nav-link" href="<?= site_url('shop') ?>">Produk</a></li>
            </ul>

            <ul class="custom-navbar-cta navbar-nav mb-2 mb-md-0 ms-5">
                <li>
                    <a class="nav-link" href="<?= site_url('shop/cart') ?>"><img src="<?= base_url('assets/front/images/cart.svg') ?>">
                        <?php
                        if (cartcount() > 0) {
                            echo '<span class="position-absolute top-10 start-90 translate-middle badge rounded-pill bg-primary">
                                 ' . cartcount() . ' </span>';
                        }
                        ?>
                    </a>
                </li>
            </ul>
        </div>
    </div>

</nav>
<!-- End Header/Navigation -->