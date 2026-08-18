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
                <div class="card w-100">
                    <div class="card-body">
                        <?php
                        if ($this->session->flashdata('clear')) echo '<div class="alert alert-success alert-dismissible" role="alert">
                            Berhasil melakukan perubahan data status checkout
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>';

                        if ($this->session->flashdata('gglclear')) echo '<div class="alert alert-danger alert-dismissible" role="alert">
                                Gagal melakukan perubahan data status checkout
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>';

                        if ($this->session->flashdata('delete')) echo '<div class="alert alert-success alert-dismissible" role="alert">
                            Berhasil hapus data checkout !
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>';

                        if ($this->session->flashdata('ggldelete')) echo '<div class="alert alert-danger alert-dismissible" role="alert">
                                Gagal hapus data checkout !
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>';

                        ?>
                        <h5 class="card-title text-primary">Data Cart Customer</h5>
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
                                        <th>Pilihan</th>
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
                                            <td><?= date_indo($value->create_at)?></td>
                                            <td><?php
                                                if ($value->status == 1) {
                                                    echo '<span class="badge bg-primary">Selesai</span>';
                                                } elseif ($value->status == 2) {
                                                    echo '<span class="badge bg-info">Sudah Diorder</span>';
                                                } else {
                                                    echo '<span class="badge bg-warning">Belum Selesai</span>';
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <a href="<?= site_url('core/cart/clear/' . encryption($value->idcart)) ?>" onclick="return confirm('Apakah anda yakin sudah menyelesaikan data ini ?');" class="btn btn-outline-primary btn-sm">Clear</a>
                                                <a href="<?= site_url('core/cart/delete/' . encryption($value->idcart)) ?>" onclick="return confirm('Apakah yakin untuk menghapus data ini ?');" class="btn btn-outline-danger btn-sm">Hapus</a>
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