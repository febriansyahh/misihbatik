<!doctype html>
<html lang="en">

<?php $this->load->view("template/header.php") ?>

<body>
    <!--  Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">
        <!-- Sidebar Start -->
        <?php $this->load->view("template/sidebar.php") ?>
        <!--  Sidebar End -->

        <!--  Main wrapper -->
        <div class="body-wrapper">
            <!--  Header Start -->
            <?php $this->load->view("template/navbar.php") ?>
            <!--  Header End -->
            <div class="container-fluid">
                <!--  Row 1 -->
                <div class="row">
                    <div class="col-lg-6 d-flex align-items-strech">
                        <div class="card w-100">
                            <div class="card-body">
                                <div class="d-sm-flex d-block align-items-center justify-content-between mb-9">
                                    <center>
                                        <h5>Selamat Datang Di Dashboard Admin <?= tagline()->header ?></h5>
                                    </center>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-12 col-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <span class="fw-semibold d-block mb-1">Total Customer</span>
                                <h5 class="card-title mb-2 mt-3"><?= $val['cus'] ?></h5>
                                <small class="text-success fw-semibold"><a href="<?= site_url('core/customer') ?>">View Detail</a></small>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-12 col-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <span class="fw-semibold d-block mb-1">Total Produk</span>
                                <h5 class="card-title mb-2 mt-3"><?= $val['produk'] ?></h5>
                                <small class="text-success fw-semibold"><a href="<?= site_url('core/product') ?>">View Detail</a></small>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-12 col-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <span class="fw-semibold d-block mb-1">Total Checkout</span>
                                <h5 class="card-title mb-2 mt-3"><?= $val['co'] ?></h5>
                                <small class="text-success fw-semibold"><a href="<?= site_url('core/cart') ?>">View Detail</a></small>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
    <?php $this->load->view("template/js.php") ?>

</body>

</html>