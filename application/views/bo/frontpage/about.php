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
                    <div class="container">
                        <div class="form-group" style="margin-left: 15px;">
                            <a href="<?= site_url('core/setup/frontpage') ?>" class="btn btn-warning" type="button" style="color: white;"><i class="ti ti-arrow-left fs-3"></i> Kembali</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php
                        if ($this->session->flashdata('ubah')) echo '<div class="alert alert-success alert-dismissible" role="alert">
                            Berhasil melakukan perubahan sekilas tentang perusahaan
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>';

                        if ($this->session->flashdata('gglubah')) echo '<div class="alert alert-danger alert-dismissible" role="alert">
                                Gagal melakukan perubahan sekilas tentang perusahaan
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>';
                        ?>
                        <div class="responsive">
                            <h5 class="card-title text-primary mb-3"><strong>Tentang Perusahaan</strong></h5>
                            <hr>
                            <form action="<?= site_url('core/setup/updateabout') ?>" method="post" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Isian Tentang Perusahaan</label>
                                    <input type="hidden" class="form-control" name="id" value="<?= encryption($val->id) ?>">
                                    <textarea name="keterangan" class="form-control" id="aboutus"><?= $val->keterangan ?></textarea>
                                </div>
                                <button type="submit" style="float: right;" class="btn btn-primary">Update</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php $this->load->view("template/js.php") ?>

</body>

</html>
<script>
    CKEDITOR.replace('aboutus', {
        height: 250
    });
</script>