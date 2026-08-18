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
                <div class="card w-100">
                    <div class="card-body">
                        <?php
                        if ($this->session->flashdata('update')) echo '<div class="alert alert-success alert-dismissible" role="alert">
                            Berhasil melakukan perubahan status pesanan
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>';

                        if ($this->session->flashdata('gglupdate')) echo '<div class="alert alert-danger alert-dismissible" role="alert">
                            Gagal melakukan perubahan status pesanan
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>';

                        if ($this->session->flashdata('delete')) echo '<div class="alert alert-success alert-dismissible" role="alert">
                            Berhasil hapus data pesanan !
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>';

                        if ($this->session->flashdata('ggldelete')) echo '<div class="alert alert-danger alert-dismissible" role="alert">
                            Gagal hapus data pesanan !
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>';
                        ?>
                        <h5 class="card-title text-primary">Data Pesanan Customer</h5>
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
                                    foreach ($val as $key => $value) {
                                        $sts = (int) $value->status;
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
                                                <a href="<?= site_url('core/order/delete/' . encryption($value->idorder)) ?>" onclick="return confirm('Apakah yakin untuk menghapus data pesanan ini ?');" class="btn btn-outline-danger btn-sm">Hapus</a>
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
