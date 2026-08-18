<!DOCTYPE html>
<html lang="en">
<?php $this->load->view("landing/header.php") ?>

<body>
    <?php $this->load->view("landing/navbar.php") ?>

    <div class="container mt-5">
        <h3 class="mb-5" style="color: black;">Produk - Produk Kami</h3>
    </div>

    <div class="untree_co-section product-section before-footer-section">
        <div class="container">
            <div class="row">
                <!-- Start Column 1 -->
                <?php
                foreach ($val as $key => $value) {
                ?>
                    <div class="col-12 col-md-4 col-lg-3 mb-5">
                        <div class="card">
                            <a class="product-item" href="<?= site_url('shop/detail/' . encryption($value->id)) ?>">
                                <img src="<?= base_url('upload/product/' . $value->thumbnail) ?>" class="img-fluid product-thumbnail">
                                <h3 class="product-title"><?= $value->nama ?></h3>
                                <strong class="product-price"><?= rupiah($value->harga) ?></strong>
                                <span class="icon-cross">
                                    <img src="<?= base_url('assets/front/images/cross.svg') ?>" class="img-fluid">
                                </span>
                        </div>
                        </a>
                    </div>

                <?php
                }
                ?>
                <!-- End Column 1 -->
            </div>
        </div>
        <!-- End Blog Section -->



        <?php $this->load->view("landing/footer.php") ?>

        <?php $this->load->view("landing/js.php") ?>

</body>

</html>