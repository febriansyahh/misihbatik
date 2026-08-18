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
                            <a href="<?= site_url('core/berita/') ?>" class="btn btn-warning" type="button" style="color: white;"><i class="ti ti-arrow-left fs-3"></i> Kembali</a>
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
                            <h5 class="card-title text-primary mb-3"><strong>Edit Berita : <?= $val->judul ?></strong></h5>
                            <hr>
                            <form action="<?= site_url('core/berita/update') ?>" method="post" enctype="multipart/form-data">
                                <input type="hidden" class="form-control" name="id" value="<?= encryption($val->id) ?>" required>
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Judul Berita</label>
                                    <input type="text" class="form-control" name="judul" value="<?= $val->judul ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Keterangan Singkat</label>
                                    <input type="text" class="form-control" name="keterangan" value="<?= $val->keterangan ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Isi Berita</label>
                                    <textarea name="isiberita" class="form-control" id="aboutus"><?= $val->isi_berita ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="nameBasic" class="form-label">Foto Berita</label>
                                    <input type="file" class="form-control" name="gambar" accept=".jpg, .png, .jpeg">
                                    <small style="color: black;"><em>* Tambahkan Jika Ingin Merubah File</em></small>
                                </div>
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Status</label>
                                    <select name="status" class="form-select" id="sts_edit" value="<?= $val->status ?>">
                                        <?php
                                        $activ = $val->status == 1 ? ' selected' : '';
                                        $nonactiv = $val->status == 0 ? ' selected' : '';
                                        ?>
                                        <option value="1" <?= $activ ?>>Aktif</option>
                                        <option value="0" <?= $nonactiv ?>>Non Aktif</option>
                                    </select>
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