<!DOCTYPE html>
<html lang="en">

<?php $this->load->view("landing/header.php") ?>

<body>
    <?php $this->load->view("landing/navbar.php") ?>
    <div class="hero page-inner overlay" style="background-image: url('<?= base_url('assets/front/images/hero_bg_1.jpg') ?>')">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-lg-9 text-center mt-5">
                    <h1 class="heading" data-aos="fade-up">News</h1>

                    <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="200">
                        <ol class="breadcrumb text-center justify-content-center">
                            <li class="breadcrumb-item"><a href="<?= site_url() ?>">Home</a></li>
                            <li class="breadcrumb-item active text-white-50" aria-current="page">
                                News
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="container">
            <div class="row mb-5 align-items-center">
                <div class="col-lg-6 text-center mx-auto">
                    <h2 class="font-weight-bold text-primary heading">
                        News Jasmine Regency
                    </h2>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="property-slider-wrap">
                        <div class="property-slider">
                            <?php
                            foreach ($berita as $key => $val) {
                            ?>
                                <div class="property-item">
                                    <a href="<?= site_url('news/detail/' . encryption($val->id)) ?>" class="img">
                                        <img src="<?= site_url('upload/berita/' . $val->gambar) ?>" alt="Image" class="img-fluid" style="vertical-align: middle;" />
                                    </a>

                                    <div class="property-content">
                                        <div>
                                            <span class="city d-block mb-3"><?= $val->judul ?></span>
                                            <span class="d-block mb-2 text-black-50"><?= $val->keterangan ?></span>

                                            <div class="specs d-flex mb-4">
                                                <?= substr($val->isi_berita, 0, 60) . '...' ?>
                                            </div>

                                            <a href="<?= site_url('news/detail/' . encryption($val->id)) ?>" class="btn btn-primary py-2 px-3">See details</a>
                                        </div>
                                    </div>
                                </div>
                            <?php
                            }
                            ?>
                        </div>

                        <div id="property-nav" class="controls" tabindex="0" aria-label="Carousel Navigation">
                            <span class="prev" data-controls="prev" aria-controls="property" tabindex="-1">Prev</span>
                            <span class="next" data-controls="next" aria-controls="property" tabindex="-1">Next</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container mt-5">
            <div class="row">
                <?php
                foreach ($berita as $key => $val) {
                ?>
                    <div class="col-5">
                        <center>
                            <img src="<?= site_url('upload/berita/' . $val->gambar) ?>" alt="Image" class="img-fluid" style="vertical-align: middle;" width="40%" />
                        </center>
                    </div>
                    <div class="col-7">
                        <div>
                            <h3><?= $val->judul ?></h3>
                            <span class="d-block mb-2 text-black-50"><?= $val->keterangan ?></span>

                            <div class="specs d-flex mb-4">
                                <?= substr($val->isi_berita, 0, 100) . '...' ?>
                            </div>

                            <a href="<?= site_url('news/detail/' . encryption($val->id)) ?>" class="btn btn-primary py-2 px-3">See details</a>
                        </div>
                    </div>
                <?php
                }
                ?>
            </div>
        </div>
    </div>

    <?php $this->load->view("landing/footer.php") ?>

    <?php $this->load->view("landing/js.php") ?>
</body>

</html>