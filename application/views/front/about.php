<!DOCTYPE html>
<html lang="en">

<?php $this->load->view("landing/header.php") ?>

<body>
    <?php $this->load->view("landing/navbar.php") ?>
    <!-- Start Hero Section -->
    <div class="hero">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-lg-5">
                    <div class="intro-excerpt">
                        <h1>Tentang <span clsas="d-block"><?= tagline()->header ?></span></h1>
                        <p><a href="<?= site_url('shop') ?>" class="btn btn-secondary me-2">Belanja Sekarang</a></p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="hero-img-wrap">
                        <?php
                        if (imagehero()) {
                        ?>
                            <img src="<?= base_url('upload/slider/' . imagehero()->image) ?>" style="width: 80%;" class="img-fluid">
                        <?php
                        } else {
                        ?>
                            <img src="<?= base_url('assets/front/images/couch.png') ?>" style="width: 80%;" class="img-fluid">
                        <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Hero Section -->

    <!-- Start Why Choose Us Section -->
    <div class="why-choose-section">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-lg-12">
                    <h2 class="section-title">Tentang Kami</h2>
                    <p class="text-black-50" style="text-align: justify;">
                        <?= $val->keterangan ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
    <!-- End Why Choose Us Section -->


    <!-- <div class="section">
        <div class="container">
            <div class="row text-left mb-5">
                <div class="col-12">
                    <h2 class="font-weight-bold heading text-primary mb-4">About Us Jasmine Regency</h2>
                </div>
                <div class="col-lg-12">
                    <p class="text-black-50" style="text-align: justify;">
                        <?= $val->keterangan ?>
                    </p>
                </div>
            </div>
        </div>
    </div> -->
    <?php $this->load->view("landing/footer.php") ?>

    <?php $this->load->view("landing/js.php") ?>
</body>

</html>