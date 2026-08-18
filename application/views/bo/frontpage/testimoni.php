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
                            <a href="<?= site_url('core/setup/frontpage') ?>" class="btn btn-warning" type="button" style="color: white;"><i class="ti ti-arrow-left fs-3"></i> Kembali</a>
                        </div>
                        <hr>
                    </div>
                    <div class="card-body">
                        <?php
                        if (tagline()->testimoni == 1) echo '<div class="alert alert-success alert-dismissible" role="alert">
                            Slider Testimoni Aktif
                            </div>';
                        if (tagline()->testimoni == 0) echo '<div class="alert alert-warning alert-dismissible" role="alert">
                            Slider Testimoni Non Aktif
                            </div>';
                        ?>
                        <div class="form-group">
                            <div class="row">
                                <div class="col-lg-3">
                                    Aktifkan Slider Testimoni Di Website ?
                                </div>
                                <div class="col-lg-8">
                                    <?php
                                    if (tagline()->testimoni == 1) {
                                    ?>
                                        <a href="<?= site_url('core/setup/change_testimoni/' . 0) ?>" class="btn btn-warning">Non Aktifkan</a>
                                    <?php
                                    } else {
                                    ?>
                                        <a href="<?= site_url('core/setup/change_testimoni/' . 1) ?>" class="btn btn-primary">Aktifkan</a>
                                    <?php
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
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
                        <a data-bs-toggle="modal" data-bs-target="#baseKomponen" class="btn btn-primary mt-3 mb-3" type="button" style="color: white;"><i class="ti ti-plus fs-3"></i> Testimoni</a>
                        <h5 class="card-title text-primary">Testimoni Pembeli / Customer</h5>
                        <div class="table-responsive">
                            <table id="example" class="table table-bordered table-striped table-hover" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th width="40%">Keterangan</th>
                                        <th>Gambar</th>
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
                                            <td><?= $value->nama ?></td>
                                            <td><?= substr($value->keterangan, 0, 100) . '...' ?></td>
                                            <td><a href="<?= site_url('upload/testimoni/' . $value->image) ?>" class="btn btn-primary btn-sm" target="_blank">Lihat Foto</a></td>
                                            <td><?php
                                                if ($value->status == 1) {
                                                    echo '<span class="badge bg-primary">Aktif</span>';
                                                } else {
                                                    echo '<span class="badge bg-warning">Non Aktif</span>';
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <a href="javascript:void(0)" data-bs-toggle="modal" data-x="<?= encryption($value->id) ?>" data-nama="<?= $value->nama ?>" data-keterangan="<?= $value->keterangan ?>" data-status="<?= $value->status ?>" data-bs-target="#editkomponen" onclick="getdata(this)" class="btn btn-outline-primary btn-sm"><b>Edit</b></a>
                                                <a href="<?= site_url('core/setup/deletetestimoni/' . encryption($value->id)) ?>" onclick="return confirm('Apakah yakin untuk menghapus data ini ?');" class="btn btn-outline-danger btn-sm">Hapus</a>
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
                        <h5 class="modal-title" id="exampleModalLabel1">Tambah Testimoni</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="<?php echo site_url('core/setup/inserttestimoni') ?>" method="post" enctype="multipart/form-data">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Nama Customer</label>
                                    <input type="text" class="form-control" placeholder="Masukkan Nama Customer" name="nama" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Foto Customer</label>
                                    <input type="file" class="form-control" name="gambar" accept=".jpg, .png, .jpeg" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Narasi Testimoni</label>
                                    <textarea name="keterangan" class="form-control"></textarea>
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

        <div class="modal fade" id="editkomponen" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel1">Edit User Pengguna</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="<?php echo site_url('core/setup/updatetestimoni') ?>" method="post" enctype="multipart/form-data">
                        <div class="modal-body">
                            <input type="hidden" name="id" id="id_edit" class="form-control" />
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Nama Customer</label>
                                    <input type="text" class="form-control" id="nm_edit" placeholder="Masukkan Keterangan Singkat" name="nama" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Foto Customer</label>
                                    <input type="file" class="form-control" name="gambar" accept=".jpg, .png, .jpeg">
                                    <small><em>* Tambahkan foto jika ingin merubahnya</em></small>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Narasi Testimoni</label>
                                    <textarea name="keterangan" id="ket_edit" class="form-control" required></textarea>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Status Akun</label>
                                    <select name="status" class="form-select" id="sts_edit">
                                        <option value="1">Aktif</option>
                                        <option value="0">Non Aktif</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                Close
                            </button>
                            <button type="submit" class="btn btn-primary">Ubah Data</button>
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
    function getdata(param) {
        $('#id_edit').val($(param).data("x"));
        $('#nm_edit').val($(param).data("nama"));
        $('#ket_edit').val($(param).data("keterangan"));
        $('#sts_edit').val($(param).data("status"));
    }
</script>