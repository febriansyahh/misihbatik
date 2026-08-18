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
                <div class="card">
                    <div class="card-body">
                        <div class="form-group mt-1">
                            <form role="form" method="post" action="<?php echo site_url('report/transaksi'); ?>">
                                <h5 class="card-title text-primary">Product & Tanggal Transaksi</h5>
                                <div class="row clearfix mt-4">
                                    <div class="col-lg-10 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group form-float">
                                            <div class="form-line">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <select name="idprod" id="" class="form-select">
                                                            <option value="0">- Pilih -</option>
                                                            <?php
                                                            foreach ($product as $key => $value) {
                                                            ?>
                                                                <option value="<?= encryption($value->id) ?>"><?= $value->nama ?></option>
                                                            <?php
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <input type="date" class="form-control" name="tglawal" required>
                                                    </div>
                                                    <div class="col-sm-2">
                                                        <p style=" margin: 0px; vertical-align: middle; padding: 9px; text-align: center">s/d</p>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <input type="date" class="form-control" name="tglakhir" required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-2 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group form-float">
                                            <div class="form-line">
                                                <button type="submit" name="btnCari" class="btn btn-primary waves-effect"><i class='bx bx-search'></i> Cari</button>
                                                <!-- <a data-bs-toggle="modal" data-bs-target="#baseKomponen" class="btn btn-success waves-effect" type="button" style="color: white;"><i class="ti ti-print"></i> PDF</a> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="card w-100">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Laporan Transaksi Produk</h5>
                        <div class="table-responsive">
                            <table id="example" class="table table-bordered table-striped table-hover" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Customer</th>
                                        <th>Produk</th>
                                        <th>Jumlah</th>
                                        <th>Harga / Produk</th>
                                        <th>Total</th>
                                        <th>Tgl. Order</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    foreach ($val as $key => $value) {
                                    ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= $value->customer ?></td>
                                            <td><?= $value->nama ?></td>
                                            <td><?= $value->jumlah ?></td>
                                            <td><?= rupiah($value->harga) ?></td>
                                            <td><?= rupiah($value->jumlahharga) ?></td>
                                            <td><?= date_indo($value->create_at) ?></td>
                                            <td><?php
                                                if ($value->status == 1) {
                                                    echo '<span class="badge bg-primary">Selesai</span>';
                                                } else {
                                                    echo '<span class="badge bg-warning">Belum Selesai</span>';
                                                }
                                                ?>
                                            </td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <?php $this->load->view("template/js.php") ?>

</body>

</html>
<script>
    function getdata(param) {
        $('#id_edit').val($(param).data("x"));
        $('#nama_edit').val($(param).data("nama"));
        $('#usr_edit').val($(param).data("username"));
        $('#sts_edit').val($(param).data("status"));
    }
</script>