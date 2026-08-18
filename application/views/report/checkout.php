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
                            <form role="form" method="post" action="<?php echo site_url('report/checkout'); ?>">
                                <h5 class="card-title text-primary">Product & Periode</h5>
                                <div class="row clearfix mt-4">
                                    <div class="col-lg-12 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group form-float">
                                            <div class="form-line">
                                                <div class="row">
                                                    <div class="col-md-3">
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
                                                        <select id="month" name="bulan" class="form-select" required>
                                                            <option value="0">- Pilih Bulan -</option>
                                                            <option value="1">Januari</option>
                                                            <option value="2">Februari</option>
                                                            <option value="3">Maret</option>
                                                            <option value="4">April</option>
                                                            <option value="5">Mei</option>
                                                            <option value="6">Juni</option>
                                                            <option value="7">Juli</option>
                                                            <option value="8">Agustus</option>
                                                            <option value="9">September</option>
                                                            <option value="10">Oktober</option>
                                                            <option value="11">November</option>
                                                            <option value="12">Desember</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <select id="" name="tahun" class="form-select" required>
                                                            <option value="0">- Pilih Tahun -</option>
                                                            <option value="2022">2022</option>
                                                            <option value="2023">2023</option>
                                                            <option value="2024">2024</option>
                                                            <option value="2025">2025</option>
                                                            <option value="2026">2026</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-lg-3">
                                                        <button type="submit" name="btnCari" class="btn btn-primary waves-effect"><i class='bx bx-search'></i> Cari</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- <div class="col-lg-2 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group form-float">
                                            <div class="form-line">
                                                <button type="submit" name="btnCari" class="btn btn-primary waves-effect"><i class='bx bx-search'></i> Cari</button>
                                                <a data-bs-toggle="modal" data-bs-target="#baseKomponen" class="btn btn-success waves-effect" type="button" style="color: white;"><i class="ti ti-print"></i> PDF</a>
                                            </div>
                                        </div>
                                    </div> -->
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="card w-100">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Laporan Penjualan Product</h5>
                        <div class="table-responsive">
                            <table id="example" class="table table-bordered table-striped table-hover" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Produk</th>
                                        <th>Jumlah</th>
                                        <th>Tgl. Order</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    foreach ($val as $key => $value) {
                                    ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= $value->nama ?></td>
                                            <td><?= $value->jumlahCo . ' Item' ?></td>
                                             <td><?= date_indo($value->tanggal) ?></td> 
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