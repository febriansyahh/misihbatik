<!DOCTYPE html>
<html lang="en">

<?php $this->load->view("landing/header.php") ?>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<style>
    .slider {
        width: 40%;
        display: block;
        margin: auto;
    }

    .carousel-inner img {
        width: 80%;
        height: 80%;
    }

    .valueofprod {
        color: black;
    }
</style>
<div class="flash-data" data-flashdata="<?= $this->session->flashdata('flash'); ?>"></div>
<?php if ($this->session->flashdata('flash')) : ?>
<?php endif; ?>

<body>
    <?php $this->load->view("landing/navbar.php") ?>

    <div class="container mt-5">
        <a href="<?= site_url('shop') ?>" class="btn btn-secondary btn-sm me-2"><i class="fa fa-arrow-left"></i> Kembali</a>
    </div>

    <div class="section" style="margin-top: 4%;">
        <div class="container">
            <div class="row justify-content-center mb-3">
                <div class="col-lg-6">
                    <div class="testimonial-slider-wrap text-center">

                        <div id="testimonial-nav">
                            <span class="prev" data-controls="prev"><span class="fa fa-chevron-left"></span></span>
                            <span class="next" data-controls="next"><span class="fa fa-chevron-right"></span></span>
                        </div>

                        <div class="testimonial-slider">
                            <?php
                            // $testimoni = testimonial();
                            foreach ($foto as $key => $value) {
                            ?>
                                <div class="item">
                                    <div class="row justify-content-center">
                                        <div class="col-lg-8 mx-auto">
                                            <div class="testimonial-block text-center">
                                                <img src="<?= base_url('upload/product/' . $value->gambar) ?>" style="width: 70%;" alt="Maria Jones" class="img-fluid">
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
                <div class="col-lg-6 text-dark">
                    <h2 class="heading text-primary"><?= $detail->nama ?></h2>
                    <p class="meta"><?= $detail->caption ?></p>
                    <p class="text-black-50" style="text-align: justify;">
                        <?= $detail->deskripsi ?>
                    </p>
                    <br>
                    <p>Kami, juga ada di beberapa platform sosial media & marketplace</p>
                    <table class="mb-3">
                        <?php
                        $sosmed = sosmed();
                        foreach ($sosmed as $key => $value) {
                        ?>
                            <tr>
                                <td width="80px"><?= $value->sosmed ?></td>
                                <td width="15px">:</td>
                                <td><a href="<?= $value->link ?>" style="color: blue;" target="_blank">Link</a></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </table>


                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#detailProgram" onclick="getdata(this)" data-i="<?= encryption($detail->id) ?>" data-harga="<?= rupiah($detail->harga) ?>" data-val="<?= base64_encode(json_encode($detail)) ?>" class="btn btn-primary btn-sm"><i class="fa fa-cart-plus"></i> Check Out</a>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="detailProgram" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel1" style="color: black;">Check Out Product</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= site_url('shop/checkout') ?>" method="post" enctype="multipart/form-data">
                    <div class="modal-body" style="padding: 3%;">
                        <input type="hidden" class="form-control" name="idproduct" id="id_prod" required>
                        <div class="row">
                            <div class="row mb-2">
                                <div class="col-lg-2">
                                    Produk
                                </div>
                                <div class="valueofprod col-lg-10">
                                    <p id="nameprod"></p>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-lg-2">
                                    Harga
                                </div>
                                <div class="valueofprod col-lg-10">
                                    <p id="hargaprod"></p>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-lg-2">
                                    Kuantitas
                                </div>
                                <div class="site-blocks-table col-lg-10">
                                    <div class="input-group mb-3 d-flex align-items-center quantity-container" style="max-width: 150px;">
                                        <div class="input-group-prepend">
                                            <button class="btn btn-outline-black decrease" type="button">&minus;</button>
                                        </div>
                                        <input type="text" class="form-control text-center quantity-amount" name="jumlah" style="border-radius: 10px; margin-left: 5px; margin-right: 5px;" value="1" placeholder="" aria-label="Example text with button addon" aria-describedby="button-addon1">
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-black increase" type="button">&plus;</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-lg-2">
                                    Keterangan
                                </div>
                                <div class="valueofprod col-lg-10">
                                    <textarea name="keterangan" class="form-control" rows="2" placeholder="Ketikkan keterangan mengenai pemesanan"></textarea>
                                </div>
                            </div>
                            <?php

                            $req = '';
                            if (is_null($this->session->userdata('customer')) || $this->session->userdata('customer')['nohp'] == null) {
                                $req .= 'required';
                            ?>
                                <hr>
                                <div class="row mb-2">
                                    <div class="col-lg-2">
                                        Pemesan
                                    </div>
                                    <div class="valueofprod col-lg-10">
                                        <input type="text" class="form-control" name="nama" placeholder="Ketikkan Nama Pemesan" <?= $req ?>>
                                    </div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-lg-2">
                                        WhatsApp
                                    </div>
                                    <div class="valueofprod col-lg-10">
                                        <input type="text" class="form-control" name="nowa" placeholder="Ketikkan Nomor Telepone / WA" <?= $req ?>>
                                    </div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-lg-2">
                                        Email
                                    </div>
                                    <div class="valueofprod col-lg-10">
                                        <input type="text" class="form-control" name="email" placeholder="Ketikkan email anda" <?= $req ?>>
                                    </div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-lg-2">
                                        Alamat
                                    </div>
                                    <div class="valueofprod col-lg-10">
                                        <input type="text" class="form-control" name="alamat" placeholder="Ketikkan alamat pemesan anda" <?= $req ?>>
                                    </div>
                                </div>
                            <?php
                            }
                            ?>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary btn-sm mb-2" data-bs-dismiss="modal">
                            Tambah Ke Keranjang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php $this->load->view("landing/footer.php") ?>

    <?php $this->load->view("landing/js.php") ?>

    <script>
        const flashData = $('.flash-data').data('flashdata');
        console.log(flashData);
        if (flashData) {
            Swal.fire({
                title: "Checkout Barang Sukses",
                icon: "success",
                title: "Your work has been saved",
                showConfirmButton: false,
                timer: 1500
            });
        }

        if (flashData == 'gagal') {
            Swal.fire({
                title: "Checkout Barang Gagal",
                icon: "danger",
                title: "Your work has been canceled",
                showConfirmButton: false,
                timer: 1500
            });
        }

        var base_url = '<?php echo base_url(); ?>';

        function getdata(param) {
            let val = $(param).data("val");
            let idnya = $(param).data("i");

            let harga = $(param).data("harga");
            let vals = atob(val);
            data = JSON.parse(vals);

            $('#id_prod').val(idnya);
            $('#nama_prod').val(data.nama);
            $('#nameprod').html(data.nama);
            $('#harga_prod').val(harga);
            $('#hargaprod').html(harga);
        }
    </script>

</body>

</html>