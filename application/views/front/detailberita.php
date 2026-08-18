<!DOCTYPE html>
<html lang="en">

<?php $this->load->view("landing/header.php") ?>

<body>
    <?php $this->load->view("landing/navbar.php") ?>

    <div class="hero page-inner overlay" style="background-image: url(<?= base_url('upload/berita/' . $detail->gambar) ?>)">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-lg-9 text-center mt-5">
                    <h1 class="heading" data-aos="fade-up">
                        <?= $detail->judul ?>
                    </h1>

                    <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="200">
                        <ol class="breadcrumb text-center justify-content-center">
                            <li class="breadcrumb-item"><a href="<?= site_url() ?>">Home</a></li>
                            <li class="breadcrumb-item">
                                <a href="<?= site_url('news') ?>">News</a>
                            </li>
                            <li class="breadcrumb-item active text-white-50" aria-current="page">
                                <?= $detail->judul ?>
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="container">
            <div class="row text-left mb-5">
                <div class="col-12">
                    <center>
                        <h2 class="font-weight-bold heading text-primary mb-4"><?= $detail->judul ?></h2>
                        <h6 class="font-weight-bold heading text-primary mb-4"><?= $detail->keterangan ?></h6>
                    </center>
                </div>
                <div class="col-lg-12">
                    <p class="text-black-50" style="text-align: justify;">
                        <?= $detail->isi_berita ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <?php $this->load->view("landing/footer.php") ?>

    <?php $this->load->view("landing/js.php") ?>
</body>

</html>