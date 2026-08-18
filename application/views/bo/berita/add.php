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

                        <div class="responsive">
                            <h5 class="card-title text-primary mb-3"><strong>Tambah Berita</strong></h5>
                            <hr>
                            <form action="<?= site_url('core/berita/insert') ?>" method="post" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Judul Berita</label>
                                    <input type="text" class="form-control" name="judul" placeholder="Ketikkan Judul Berita Yang Akan Ditambahkan" required>
                                </div>
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Keterangan Singkat</label>
                                    <input type="text" class="form-control" name="keterangan" placeholder="Ketikkan Keterangan Singkat Untuk Berita Ini" required>
                                </div>
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Isi Berita</label>
                                    <textarea name="isiberita" class="form-control" id="aboutus"></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="nameBasic" class="form-label">Foto Berita</label>
                                    <input type="file" class="form-control" name="gambar" accept=".jpg, .png, .jpeg">
                                </div>
                                <button type="submit" style="float: right;" class="btn btn-primary">Simpan</button>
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
        height: 150
    });
</script>