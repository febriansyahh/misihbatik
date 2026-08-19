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
                            <form role="form" method="post" action="<?php echo site_url('report/penjualan'); ?>">
                                <h5 class="card-title text-primary">Status & Tanggal Pesanan</h5>
                                <div class="row clearfix mt-4">
                                    <div class="col-lg-10 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group form-float">
                                            <div class="form-line">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <select name="status" id="" class="form-select">
                                                            <option value="">- Semua Status -</option>
                                                            <?php
                                                            foreach ($status as $key => $value) {
                                                            ?>
                                                                <option value="<?= $key ?>" <?= ($fstatus !== null && $fstatus !== '' && (int) $fstatus === (int) $key) ? 'selected' : '' ?>><?= $value ?></option>
                                                            <?php
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <input type="date" class="form-control" name="tglawal" value="<?= $tglawal ?>" required>
                                                    </div>
                                                    <div class="col-sm-2">
                                                        <p style=" margin: 0px; vertical-align: middle; padding: 9px; text-align: center">s/d</p>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <input type="date" class="form-control" name="tglakhir" value="<?= $tglakhir ?>" required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-2 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group form-float">
                                            <div class="form-line">
                                                <button type="submit" name="btnCari" class="btn btn-primary waves-effect"><i class='bx bx-search'></i> Cari</button>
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
                        <h5 class="card-title text-primary">Laporan Penjualan</h5>
                        <p class="mb-3">Jumlah pesanan : <b><?= count($val) ?></b></p>
                        <div class="table-responsive">
                            <table id="example" class="table table-bordered table-striped table-hover" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>No. Invoice</th>
                                        <th>Customer</th>
                                        <th>No. HP</th>
                                        <th>Jml Item</th>
                                        <th>Total</th>
                                        <th>Tgl. Order</th>
                                        <th>Status</th>
                                        <th>Pilihan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $badge = array(0 => 'warning', 1 => 'primary', 2 => 'success', 3 => 'danger');
                                    $no = 1;
                                    $totalRp = 0;
                                    foreach ($val as $key => $value) {
                                        $sts = (int) $value->status;
                                        $totalRp += (int) $value->total;
                                    ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= $value->no_invoice ?></td>
                                            <td><?= $value->nama ?></td>
                                            <td><?= $value->nohp ?></td>
                                            <td><?= $value->jmlitem ?></td>
                                            <td><?= rupiah($value->total) ?></td>
                                            <td><?= date_indo($value->create_at) ?></td>
                                            <td>
                                                <span class="badge bg-<?= isset($badge[$sts]) ? $badge[$sts] : 'secondary' ?>">
                                                    <?= isset($status[$sts]) ? $status[$sts] : '-' ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="<?= site_url('core/order/detail/' . encryption($value->idorder)) ?>" class="btn btn-outline-primary btn-sm">Detail</a>
                                                <a href="<?= site_url('core/order/invoice/' . encryption($value->idorder)) ?>" target="_blank" class="btn btn-outline-success btn-sm">Invoice</a>
                                            </td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="5" class="text-end">Total Penjualan</th>
                                        <th colspan="4"><?= rupiah($totalRp) ?></th>
                                    </tr>
                                </tfoot>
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
