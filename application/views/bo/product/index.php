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
                        <div class="form-group mt-4" style="margin-left: 15px;">
                            <a data-bs-toggle="modal" data-bs-target="#baseKomponen" class="btn btn-primary" type="button" style="color: white;"><i class="ti ti-plus fs-3"></i> Produk</a>
                        </div>
                        <hr>
                    </div>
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
                        <h5 class="card-title text-primary">Data Product Property</h5>
                        <div class="table-responsive">
                            <table id="example" class="table table-bordered table-striped table-hover" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Produk</th>
                                        <th>Deskripsi Singkat</th>
                                        <th>Ulasan</th>
                                        <th style="width: 10%;">Thumbnail</th>
                                        <th>Harga</th>
                                        <th>Status</th>
                                        <th style="width: 15%;">Pilihan</th>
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
                                            <td><?= $value->caption ?></td>
                                            <td><?= substr($value->deskripsi, 0, 60) . '...' ?></td>
                                            <td><a href="<?= site_url('upload/product/' . $value->thumbnail) ?>" class="btn btn-primary btn-sm" target="_blank">Lihat</a></td>
                                            <td><?= rupiah($value->harga) ?></td>
                                            <td><?php
                                                if ($value->status == 1) {
                                                    echo '<span class="badge bg-primary">Aktif</span>';
                                                } else {
                                                    echo '<span class="badge bg-warning">Non Aktif</span>';
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <a href="<?= site_url('core/product/detail/' . encryption($value->id)) ?>" class="btn btn-primary btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Detail Product"><i class="ti ti-eye"></i></a>
                                                <a href="<?= site_url('core/product/edit/' . encryption($value->id)) ?>" class="btn btn-warning btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Product"><i class="ti ti-edit"></i></a>
                                                <a href="<?= site_url('core/product/delete/' . encryption($value->id)) ?>" onclick="return confirm('Apakah yakin untuk menghapus data ini ?');" class="btn btn-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus Product"><i class="ti ti-trash"></i></a>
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

        <div class="modal fade" id="baseKomponen" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel1">Tambah Produk Properti</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="<?php echo site_url('core/product/insert') ?>" method="post" enctype="multipart/form-data">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Nama Produk</label>
                                    <input type="text" class="form-control" placeholder="Masukkan Nama" name="nama" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Deskripsi Singkat / Caption</label>
                                    <input type="text" class="form-control" placeholder="Masukkan Deskripsi Singkat" name="caption" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Harga Produk</label>
                                    <input type="text" class="form-control" placeholder="Masukkan Harga product" name="harga" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Deskripsi Lengkap</label>
                                    <textarea name="keterangan" class="form-control" id="aboutus"></textarea>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Thumbnail Produk</label>
                                    <input type="file" class="form-control" name="gambar" accept=".jpg, .png, .jpeg" required>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                Close
                            </button>
                            <button type="submit" class="btn btn-primary">Simpan Data</button>
                        </div>
                    </form>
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

    CKEDITOR.replace('aboutusedit', {
        height: 150
    });

    function getdata(param) {
        console.log($(param).data("deskripsi"));
        $('#id_edit').val($(param).data("x"));
        $('#nama_edit').val($(param).data("nama"));
        $('#capt_edit').val($(param).data("caption"));
        $('#sts_edit').val($(param).data("status"));
        let ulasan = $(param).data("deskripsi");
        // console.log(usulan);
        // document.getElementById('ulasannya').innerHTML = usulan;
        // document.getElementById('editulasan').innerHTML = '<div class="row"><div class="col mb-3"><label for="nameBasic" class="form-label">Deskripsi Lengkap</label><textarea name="keterangan" class="form-control" id="aboutusedit"> ' + usulan + '</textarea></div></div>';
    }
</script>