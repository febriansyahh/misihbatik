<!DOCTYPE html>
<html lang="en">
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

    .switch {
        position: relative;
        display: inline-block;
        width: 55px;
        height: 30px;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        -webkit-transition: .4s;
        transition: .4s;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 24px;
        width: 24px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        -webkit-transition: .4s;
        transition: .4s;
    }

    input:checked+.slider {
        background-color: #2196F3;
    }

    input:focus+.slider {
        box-shadow: 0 0 1px #2196F3;
    }

    input:checked+.slider:before {
        -webkit-transform: translateX(22px);
        -ms-transform: translateX(22px);
        transform: translateX(22px);
    }

    /* Rounded sliders */
    .slider.round {
        border-radius: 22px;
    }

    .slider.round:before {
        border-radius: 50%;
    }

    @media (min-width: 992px) {
        .hero {
            padding: calc(8rem - 30px) 0 2rem 0;
        }
    }
</style>
<div class="flash-data" data-flashdata="<?= $this->session->flashdata('flash'); ?>"></div>
<?php if ($this->session->flashdata('flash')) : ?>
<?php endif; ?>

<body>
    <?php $this->load->view("landing/navbar.php") ?>

    <!-- Start Hero Section -->

    <!-- Start Hero Section -->
    <div class="hero">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-lg-5">
                    <div class="intro-excerpt">
                        <h1>Cart</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Hero Section -->



    <div class="untree_co-section before-footer-section">
        <div class="container">
            <div class="row mb-3">
                <form action="<?= site_url('shop/updatecart') ?>" class="col-md-12" method="post" enctype="multipart/form-data">
                    <div class="site-blocks-table">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="product-thumbnail">Gambar</th>
                                    <th class="product-name">Produk</th>
                                    <th class="product-price">Harga</th>
                                    <th class="product-quantity">Jumlah</th>
                                    <th class="product-total">Total</th>
                                    <th class="product-remove">Batalkan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $total = 0;
                                foreach ($val as $key => $value) {
                                    $total += $value->jumlahharga;
                                ?>
                                    <tr>
                                        <td class="product-thumbnail">
                                            <input type="hidden" class="form-control" name="idcart[]" value="<?= encryption($value->idcart) ?>">
                                            <input type="hidden" class="form-control" name="idprod[]" value="<?= encryption($value->idproduct) ?>">
                                            <img src="<?= base_url('upload/product/' . $value->thumbnail) ?>" alt="Image" class="img-fluid">
                                        </td>
                                        <td class="product-name">
                                            <h2 class="h5 text-black"><?= $value->nama ?></h2>
                                        </td>
                                        <td><?= rupiah($value->harga) ?></td>
                                        <td>
                                            <div class="input-group mb-3 d-flex align-items-center quantity-container" style="max-width: 120px;">
                                                <div class="input-group-prepend">
                                                    <button class="btncontrol btn btn-outline-black decrease" type="button" id="btnminus" disabled>&minus;</button>
                                                </div>
                                                <input type="text" name="jumlah[]" class="form-control text-center quantity-amount" value="<?= $value->jumlah ?>" placeholder="" aria-label="Example text with button addon" aria-describedby="button-addon1" readonly>
                                                <div class="input-group-append">
                                                    <button class="btncontrol btn btn-outline-black increase" type="button" id="btnplus" disabled>&plus;</button>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?= rupiah($value->jumlahharga) ?></td>
                                        <td><a href="<?= site_url('shop/deletecart/' . encryption($value->idcart)) ?>" class="tombol-hapus btn btn-black btn-sm">X</a></td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <?php
                    if (count($val) > 0) {
                    ?>
                        <div id="btnupdatecart" class="row mb-5" style="visibility: hidden;">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <button type="submit" class="btn btn-primary btn-sm btn-block">Perbarui Pesanan</button>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </form>
            </div>


            <div class="row">
                <div class="col-md-6">
                    <?php
                    if (count($val) > 0) {
                    ?>
                        <strong class="text-black">Perbarui Keranjang ?</strong>
                        <label class="switch">
                            <input type="checkbox" id="checkupd" onclick="updatecart(this)">
                            <span class="slider round"></span>
                        </label>
                    <?php
                    }
                    ?>
                </div>
                <div class="col-md-6 pl-5">
                    <div class="row justify-content-end">
                        <div class="col-md-7">
                            <div class="row">
                                <div class="col-md-12 text-right border-bottom mb-5">
                                    <h3 class="text-black h4 text-uppercase">Total Harga Keranjang</h3>
                                </div>
                            </div>
                            <div class="row mb-5">
                                <div class="col-md-6">
                                    <span class="text-black">Total Pembayaran</span>
                                </div>
                                <div class="col-md-6 text-right">
                                    <strong class="text-black"><?= rupiah($total) ?></strong>
                                </div>
                            </div>
                            <?php
                            if (count($val) > 0) {
                            ?>
                                <div class="row">
                                    <div class="col-md-12 mb-2">
                                        <button type="button" class="btn btn-primary btn-lg py-3 btn-block w-100" data-bs-toggle="modal" data-bs-target="#modalOrder">Pesan Sekarang</button>
                                    </div>
                                    <div class="col-md-12">
                                        <button class="btn btn-black btn-lg py-3 btn-block w-100" target="_blank" onclick="window.location='<?= site_url('shop/hubungi') ?>'">Proses Ke Penjual</button>
                                    </div>
                                </div>
                            <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    $cus = $this->session->userdata('customer');
    if (count($val) > 0) {
    ?>
        <div class="modal fade" id="modalOrder" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" style="color: black;">Konfirmasi Pesanan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="<?= site_url('shop/order') ?>" method="post">
                        <div class="modal-body" style="padding: 3%;">
                            <p class="text-black-50">
                                Lengkapi data di bawah ini. Setelah pesanan dikirim, admin akan menghubungi Anda
                                melalui WhatsApp untuk konfirmasi dan proses pembayaran.
                            </p>
                            <div class="row mb-2">
                                <div class="col-lg-3">Total Pesanan</div>
                                <div class="col-lg-9">
                                    <strong class="text-black"><?= rupiah($total) ?></strong>
                                </div>
                            </div>
                            <hr>
                            <div class="row mb-2">
                                <div class="col-lg-3">Nama Penerima</div>
                                <div class="col-lg-9">
                                    <input type="text" class="form-control" name="nama" value="<?= isset($cus['nama']) ? $cus['nama'] : '' ?>" placeholder="Ketikkan nama penerima" required>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-lg-3">WhatsApp</div>
                                <div class="col-lg-9">
                                    <input type="text" class="form-control" name="nohp" value="<?= isset($cus['nohp']) ? $cus['nohp'] : '' ?>" placeholder="Ketikkan nomor WhatsApp aktif" required>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-lg-3">Email</div>
                                <div class="col-lg-9">
                                    <input type="text" class="form-control" name="email" value="<?= isset($cus['email']) ? $cus['email'] : '' ?>" placeholder="Ketikkan email anda" required>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-lg-3">Alamat Kirim</div>
                                <div class="col-lg-9">
                                    <textarea name="alamat" class="form-control" rows="2" placeholder="Ketikkan alamat pengiriman lengkap" required><?= isset($cus['alamat']) ? $cus['alamat'] : '' ?></textarea>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-lg-3">Catatan</div>
                                <div class="col-lg-9">
                                    <textarea name="catatan" class="form-control" rows="2" placeholder="Catatan tambahan untuk penjual (opsional)"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary btn-sm">Kirim Pesanan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php
    }
    ?>

    <?php
    $contact = contact();
    ?>
    <a class="whats-app" href="https://wa.me/<?= $contact->whatsapp ?>" target="_blank">
        <img class="my-float" src="<?= site_url('assets/front/images/whatsapp.png') ?>" width="60%" style="margin-bottom: 10px;" alt="">
    </a>


    <?php $this->load->view("landing/footer.php") ?>

    <?php $this->load->view("landing/js.php") ?>
    <script>
        $('.tombol-hapus').on('click', function(e) {
            e.preventDefault();
            const href = $(this).attr('href');
            console.log(href);

            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success btn-sm",
                    cancelButton: "btn btn-danger btn-sm"
                },
                buttonsStyling: false
            });

            swalWithBootstrapButtons.fire({
                title: "Apakah anda yakin?",
                text: "Untuk melakukan hapus barang dari keranjang",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Ya !",
                cancelButtonText: "Tidak, Batalkan!",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    if (result.value) {
                        document.location.href = href;
                    }
                }
            });
        });

        const flashData = $('.flash-data').data('flashdata');
        console.log(flashData);
        if (flashData == 'berhasil') {
            Swal.fire({
                title: "Hapus Barang di Keranjang Berhasil",
                icon: "success",
                showConfirmButton: false,
                timer: 1500
            });
        }

        if (flashData == 'ordergagal') {
            Swal.fire({
                title: "Pesanan Gagal Diproses",
                text: "Pastikan keranjang tidak kosong dan data pemesan sudah terisi.",
                icon: "error",
                showConfirmButton: true
            });
        }

        if (flashData == 'update') {
            Swal.fire({
                title: "Update Barang di Keranjang Berhasil",
                icon: "success",
                showConfirmButton: false,
                timer: 1500
            });
        }

        if (flashData == 'hapusgagal') {
            Swal.fire({
                title: "Hapus Barang Gagal",
                icon: "danger",
                showConfirmButton: false,
                timer: 1500
            });
        }

        function updatecart(param) {
            if ($(param).is(':checked')) {
                $(param).parent().parent().parent().parent().parent().find('.form-control').prop("readonly", false);
                $(param).parent().parent().parent().parent().parent().find('.btncontrol').prop("disabled", false);
                document.getElementById("btnupdatecart").style.visibility = "visible";
            } else {
                $(param).parent().parent().parent().parent().parent().find('.form-control').prop("readonly", true);
                $(param).parent().parent().parent().parent().parent().find('.btncontrol').prop("disabled", true);
                document.getElementById("btnupdatecart").style.visibility = "hidden";
            }
        }
    </script>
</body>

</html>