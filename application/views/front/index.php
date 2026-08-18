<!DOCTYPE html>
<html lang="en">
<?php
// $model = $this->Something_model->tagline();
// $image = $this->Something_model->imageslider();
// $keuntungan = $this->Something_model->keuntungan();
// $product = $this->Something_model->product();

// $berita = $this->Something_model->beritaterbaru();
// $testimoni = $this->Something_model->testimoni();
?>
<?php $this->load->view("landing/header.php") ?>

<style>
    .whats-app {
        position: fixed;
        width: 50px;
        height: 50px;
        bottom: 40px;
        background-color: #25d366;
        color: #FFF;
        border-radius: 50px;
        text-align: center;
        font-size: 30px;
        box-shadow: 3px 4px 3px #999;
        right: 15px;
        bottom: 40px;
        z-index: 100;
    }

    .my-float {
        margin-top: 10px;
    }
</style>

<body>
    <?php $this->load->view("landing/navbar.php") ?>

    <!-- Start Hero Section -->
    <div class="hero">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-lg-5">
                    <div class="intro-excerpt">
                        <h1><?= tagline()->tagline ?></h1>
                        <p class="mb-4"><?= tagline()->caption ?></p>
                        <p><a href="<?= site_url('shop') ?>" class="btn btn-secondary me-2">Belanja Sekarang</a></p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <!--<div class="hero-img-wrap">-->
                    <div class="hero-img-wrap" style="left: 80px">
                        <?php
                        if (imagehero()) {
                        ?>
                            <img src="<?= base_url('upload/slider/' . imagehero()->image) ?>" style="width: 60%;" class="img-fluid">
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

    <!-- Start Product Section -->
    <div class="product-section">
        <div class="container">
            <div class="row">

                <!-- Start Column 1 -->
                <div class="col-md-12 col-lg-3 mb-5 mb-lg-0">
                    <h2 class="mb-4 section-title">Produk Terbaru.</h2>
                    <p class="mb-4">Produk terakhir yang kami tambahkan, lihat produk produk kami yang lainnya dibawah ini. </p>
                    <p><a href="<?= site_url('shop') ?>" class="btn">Jelajahi</a></p>
                </div>
                <!-- End Column 1 -->

                <!-- Start Column 2 -->
                <?php
                $shop = product_new();
                foreach ($shop as $key => $value) {
                ?>
                    <div class="col-12 col-md-4 col-lg-3 mb-5 mb-md-0">
                        <a class="product-item" href="<?= site_url('shop/detail/' . encryption($value->id)) ?>">
                            <img src="<?= base_url('upload/product/' . $value->thumbnail) ?>" class="img-fluid product-thumbnail">
                            <h3 class="product-title"><?= $value->nama ?></h3>
                            <strong class="product-price"><?= rupiah($value->harga) ?></strong>

                            <span class="icon-cross">
                                <img src="<?= base_url('assets/front/images/cross.svg') ?>" class="img-fluid">
                            </span>
                        </a>
                    </div>
                <?php
                }
                ?>
            </div>
        </div>
    </div>
    <!-- End Product Section -->

    <!-- Start Popular Product -->
    <div class="popular-product">
        <div class="container">
            <h4 class="mb-4" style="color: black;">Produk Terpopuler</h4>
            <div class="row">
                <?php
                $shop = populer();
                foreach ($shop as $key => $value) {
                ?>
                    <div class="col-12 col-md-6 col-lg-4 mb-4 mb-lg-0">
                        <div class="product-item-sm d-flex">
                            <div class="thumbnail">
                                <img src="<?= base_url('upload/product/' . $value->thumbnail) ?>" alt="Image" class="img-fluid">
                            </div>
                            <div class="pt-3">
                                <h3><?= $value->nama ?></h3>
                                <p><?= $value->caption ?></p>
                                <p class="mt-4 mb-0"><a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#detailProgram" onclick="getdata(this)" data-val="<?= base64_encode(json_encode($value)) ?>">Baca Selanjutnya</a></p>
                            </div>
                        </div>
                    </div>
                <?php
                }
                ?>
            </div>
        </div>
    </div>
    <!-- End Popular Product -->
    <?php
    if (tagline()->testimoni == 1) {
    ?>
        <!-- Start Testimonial Slider -->
        <div class="testimonial-section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-7 mx-auto text-center">
                        <h2 class="section-title">Testimoni</h2>
                    </div>
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="testimonial-slider-wrap text-center">

                            <div id="testimonial-nav">
                                <span class="prev" data-controls="prev"><span class="fa fa-chevron-left"></span></span>
                                <span class="next" data-controls="next"><span class="fa fa-chevron-right"></span></span>
                            </div>

                            <div class="testimonial-slider">
                                <?php
                                $testimoni = testimonial();
                                foreach ($testimoni as $key => $value) {
                                ?>
                                    <div class="item">
                                        <div class="row justify-content-center">
                                            <div class="col-lg-8 mx-auto">

                                                <div class="testimonial-block text-center">
                                                    <blockquote class="mb-5">
                                                        <p>&ldquo;<?= $value->keterangan ?>.&rdquo;</p>
                                                    </blockquote>

                                                    <div class="author-info">
                                                        <div class="author-pic">
                                                            <img src="<?= base_url('upload/testimoni/' . $value->image) ?>" alt="Maria Jones" class="img-fluid">
                                                        </div>
                                                        <h3 class="font-weight-bold"><?= $value->nama ?></h3>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                <?php
                                }
                                ?>
                                <!-- END item -->
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Testimonial Slider -->
    <?php
    }
    ?>
    <?php
    $contact = contact();
    ?>
    <a class="whats-app" href="https://wa.me/<?= $contact->whatsapp ?>" target="_blank">
        <img class="my-float" src="<?= site_url('assets/front/images/whatsapp.png') ?>" width="60%" style="margin-bottom: 10px;" alt="">
    </a>

    <div class="modal fade" id="detailProgram" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel1">Detail Produk <span id="nameofproduct"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding: 5%;">
                    <div class="row">
                        <div class="col-lg-5">
                            <div id="imgthumbnail"></div>
                        </div>
                        <div class="col-lg-7" style="text-align: justify;">
                            <span id="caption"></span>
                            <p id="narasidetail"></p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm" style="background-color: #ff9000;" data-bs-dismiss="modal">
                        Close
                    </button>
                </div>
                </form>
            </div>
        </div>
    </div>


    <?php $this->load->view("landing/footer.php") ?>

    <?php $this->load->view("landing/js.php") ?>
    <script>
        var base_url = '<?php echo base_url(); ?>';

        function getdata(param) {
            let val = $(param).data("val");
            let vals = atob(val);
            data = JSON.parse(vals);
            var caption = '<p><b>' + data.caption + '</b></p>';
            var narasi = data.deskripsi;
            var img = '<img src="' + base_url + '/upload/product/' + data.thumbnail + '" alt="Image" class="img-fluid" >'

            $('#nameofproduct').html(data.nama);
            $('#caption').html(caption);
            $('#narasidetail').html(narasi);
            $('#imgthumbnail').html(img);
        }
    </script>

</body>

</html>