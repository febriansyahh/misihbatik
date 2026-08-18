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
                        if ($this->session->flashdata('simpan')) echo '<div class="alert alert-success alert-dismissible" role="alert">
                            Berhasil melakukan penambahan data
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>';

                        if ($this->session->flashdata('gglsimpan')) echo '<div class="alert alert-danger alert-dismissible" role="alert">
                                Gagal melakukan penambahan data
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>';

                        if ($this->session->flashdata('ubah')) echo '<div class="alert alert-success alert-dismissible" role="alert">
                            Berhasil melakukan perubahan data
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>';

                        if ($this->session->flashdata('gglubah')) echo '<div class="alert alert-danger alert-dismissible" role="alert">
                                Gagal melakukan perubahan data
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>';

                        if ($this->session->flashdata('delete')) echo '<div class="alert alert-success alert-dismissible" role="alert">
                            Berhasil hapus data !
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>';

                        if ($this->session->flashdata('ggldelete')) echo '<div class="alert alert-danger alert-dismissible" role="alert">
                                Gagal hapus data !
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>';

                        if ($this->session->flashdata('terhapus')) echo '<div class="alert alert-success alert-dismissible" role="alert">
                            Hapus data berhasil
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>';
                        ?>
                        <h5 class="card-title text-primary mb-4">Setup Kebutuhan Laman Depan</h5>
                        <div class="table-responsive">
                            <table id="example" class="table table-bordered table-striped table-hover" style="width:100%">
                                <thead>
                                    <tr>
                                        <th width="10%">No</th>
                                        <th>Layout</th>
                                        <th>Pilihan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Tagline & Caption Home</td>
                                        <td>
                                            <a href="<?= site_url('core/setup/fronttagline') ?>" class="btn btn-outline-primary btn-sm">Atur</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Kontak</td>
                                        <td>
                                            <a href="<?= site_url('core/setup/contact') ?>" class="btn btn-outline-primary btn-sm">Atur</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Tentang / Sekilas Info</td>
                                        <td>
                                            <a href="<?= site_url('core/setup/about') ?>" class="btn btn-outline-primary btn-sm">Atur</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td>Foto Header Laman Depan</td>
                                        <td>
                                            <a href="<?= site_url('core/setup/slider') ?>" class="btn btn-outline-primary btn-sm">Atur</a>
                                        </td>
                                    </tr>
                                    <!-- <tr>
                                        <td>5</td>
                                        <td>Section Keuntungan</td>
                                        <td>
                                            <a href="<?= site_url('core/setup/keuntungan') ?>" class="btn btn-outline-primary btn-sm">Atur</a>
                                        </td>
                                    </tr> -->
                                    <tr>
                                        <td>5</td>
                                        <td>Setting Testimoni</td>
                                        <td>
                                            <a href="<?= site_url('core/setup/testimoni') ?>" class="btn btn-outline-primary btn-sm">Atur</a>
                                        </td>
                                    </tr>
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