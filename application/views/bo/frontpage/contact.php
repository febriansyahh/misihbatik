<!doctype html>
<html lang="en">

<?php $this->load->view("template/header.php") ?>
<style>
    .h_iframe {
        width: 530px;
        height: 250
    }
</style>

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
                        if ($this->session->flashdata('gglubah')) echo '<div class="alert alert-danger alert-dismissible" role="alert">
                            Gagal melakukan perubahan data
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>';

                        if ($this->session->flashdata('delete')) echo '<div class="alert alert-success alert-dismissible" role="alert">
                            Berhasil hapus data !
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>';

                        if ($this->session->flashdata('ubah')) echo '<div class="alert alert-success alert-dismissible" role="alert">
                            Berhasil melakukan perubahan data contact company
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>';

                        if ($this->session->flashdata('gglubah')) echo '<div class="alert alert-danger alert-dismissible" role="alert">
                            Gagal melakukan perubahan data contact company
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>';

                        if ($this->session->flashdata('updates')) echo '<div class="alert alert-success alert-dismissible" role="alert">
                            Berhasil melakukan perubahan data sosmed
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>';

                        if ($this->session->flashdata('gglupdates')) echo '<div class="alert alert-danger alert-dismissible" role="alert">
                            Gagal melakukan perubahan data sosmed
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>';

                        if ($this->session->flashdata('terhapus')) echo '<div class="alert alert-success alert-dismissible" role="alert">
                            Berhasil melakukan hapus data sosmed
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>';

                        if ($this->session->flashdata('simpan')) echo '<div class="alert alert-success alert-dismissible" role="alert">
                            Berhasil melakukan penambahan data sosmed
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>';

                        if ($this->session->flashdata('gglsimpan')) echo '<div class="alert alert-danger alert-dismissible" role="alert">
                            Gagal melakukan penambahan data sosmed
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>';
                        ?>
                        <div class="responsive">
                            <h5 class="card-title text-primary mb-3"><strong>Contact Perusahaan</strong></h5>
                            <hr>
                            <form action="<?= site_url('core/setup/updatecontact') ?>" method="post" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label">Alamat</label>
                                            <input type="hidden" class="form-control" name="id" value="<?= encryption($val->id) ?>">
                                            <input type="text" class="form-control" name="alamat" value="<?= $val->alamat ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label">Email Perusahaan</label>
                                            <input type="text" class="form-control" name="email" value="<?= $val->email ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label for="exampleInputPassword1" class="form-label">Telepon Kantor</label>
                                            <input type="text" class="form-control" name="telepon" value="<?= $val->telepon ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label for="exampleInputPassword1" class="form-label">No Whatsapp</label>
                                            <input type="text" class="form-control" name="whatsapp" value="<?= $val->whatsapp ?>">
                                        </div>
                                        <h6>Sosial Media & E-commerce</h6>
                                        <a data-bs-toggle="modal" data-bs-target="#baseKomponen" class="btn btn-primary" type="button" style="color: white;"><i class="fa fa-plus"></i> Akun Sosmed</a>
                                        <hr>
                                        <div class="table-responsive">
                                            <table id="" class="table table-bordered table-hover" style="width:100%">
                                                <thead>
                                                    <tr>
                                                        <th width="10%">No</th>
                                                        <th>Sosmed</th>
                                                        <th>Link</th>
                                                        <th>Pilihan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $no = 1;
                                                    foreach ($sosmed as $key => $value) {
                                                    ?>
                                                        <tr>
                                                            <td><?= $no++ ?></td>
                                                            <td><?= $value->sosmed ?></td>
                                                            <td><a href="<?= $value->link ?>" class="btn btn-primary btn-sm" target="_blank">Link</a></td>
                                                            <td><?php
                                                                if ($value->status == 1) {
                                                                    echo '<span class="badge bg-primary">Aktif</span>';
                                                                } else {
                                                                    echo '<span class="badge bg-warning">Non Aktif</span>';
                                                                }
                                                                ?>
                                                            </td>
                                                            <td>
                                                                <a href="javascript:void(0)" data-bs-toggle="modal" data-x="<?= encryption($value->id) ?>" data-sosmed="<?= $value->sosmed ?>" data-link="<?= $value->link ?>" data-status="<?= $value->status ?>" data-bs-target="#editkomponen" onclick="getdata(this)" class="btn btn-outline-primary btn-sm"><b>Edit</b></a>
                                                                <a href="<?= site_url('core/setup/deletesosmed/' . encryption($value->id)) ?>" onclick="return confirm('Apakah yakin untuk menghapus data ini ?');" class="btn btn-outline-danger btn-sm">Hapus</a>
                                                            </td>
                                                        </tr>
                                                    <?php
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label for="exampleInputPassword1" class="form-label">Alamat Maps</label>
                                            <textarea name="maps" id="" class="form-control" rows="6"><?= $val->maps ?>
                                            </textarea>
                                        </div>
                                        <div class="h_iframe mb-3">
                                            <iframe src="<?= $val->maps ?>" width="530" height="250" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" style="float: right;" class="btn btn-primary">Update</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="baseKomponen" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel1">Tambah Akun Sosmed</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="<?php echo site_url('core/setup/sosmed_store') ?>" method="post" enctype="multipart/form-data">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Platform Sosmed</label>
                                    <input type="text" class="form-control" placeholder="Masukkan Keterangan Singkat" name="sosmed" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Link Sosmed</label>
                                    <input type="text" class="form-control" placeholder="Masukkan Link" name="link" required>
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
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel1">Edit Gambar Slider</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="<?php echo site_url('core/setup/sosmed_upd') ?>" method="post" enctype="multipart/form-data">
                        <div class="modal-body">
                            <input type="hidden" name="id" id="id_edit" class="form-control" />
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Platform Sosmed</label>
                                    <input type="text" class="form-control" id="plat_edit" placeholder="Masukkan Sosmed" name="sosmed" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Link Sosmed</label>
                                    <input type="text" class="form-control" id="link_edit" placeholder="Masukkan Link" name="link" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Status Sosmed</label>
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

        <?php $this->load->view("template/js.php") ?>

</body>

</html>
<script>
    function getdata(param) {
        $('#id_edit').val($(param).data("x"));
        $('#plat_edit').val($(param).data("sosmed"));
        $('#link_edit').val($(param).data("link"));
        $('#sts_edit').val($(param).data("status"));
    }
</script>