<?php
$c = $this->Something_model->contact();
?>
<!-- Start Footer Section -->
<footer class="footer-section">
    <div class="container relative">
        <div class="row g-5 mb-5">
            <div class="col-lg-4">
                <div class="mb-2 footer-logo-wrap"><a href="#" class="footer-logo"><?= tagline()->header ?><span>.</span></a></div>
                <h5 style="color: black; font-weight: bold;">Contact</h5>
                <p class="mb-2"><?= $c->alamat ?></p>
                <p><?= $c->telepon ?></p>
                <?php
                if ($c->whatsapp  != '')
                    echo '<p class="mb-2">' . $c->whatsapp . '</p>';
                ?>
                <p><a href="mailto:<?= $c->email ?>" class="mb-2"><?= $c->email ?></a></p>
                <!-- <ul class="list-unstyled custom-social">
                    <li><a href="#"><span class="fa fa-brands fa-facebook-f"></span></a></li>
                    <li><a href="#"><span class="fa fa-brands fa-twitter"></span></a></li>
                    <li><a href="#"><span class="fa fa-brands fa-instagram"></span></a></li>
                    <li><a href="#"><span class="fa fa-brands fa-linkedin"></span></a></li>
                </ul> -->
            </div>

            <div class="col-lg-4">
                <div class="row links-wrap">
                    <h5 style="color: black; font-weight: bold;">Extenal Link</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?= site_url('shop') ?>">Shop</a></li>
                        <li><a href="<?= site_url('about') ?>">About us</a></li>
                        <li><a href="<?= site_url('contact') ?>">Contact us</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="row links-wrap">
                    <h5 style="color: black; font-weight: bold;">Sosial Media & Marketplace</h5>
                    <ul class="list-unstyled">
                        <?php
                        $sosmed = sosmed();
                        foreach ($sosmed as $key => $value) {
                        ?>
                            <li><a href="<?= $value->link ?>" style="color: blue;" target="_blank"><?= $value->sosmed ?></a></li>
                        <?php
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- End Footer Section -->
<!-- /.site-footer -->