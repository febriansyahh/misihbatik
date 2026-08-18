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
                            <a href="<?= site_url('core/berita/add') ?>" class="btn btn-primary" type="button" style="color: white;"><i class="ti ti-plus fs-3"></i> Berita</a>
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
                        ?>
                        <h5 class="card-title text-primary">Data Berita</h5>
                        <div class="table-responsive">
                            <table id="example" class="table table-bordered table-striped table-hover" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Judul</th>
                                        <th>Deskripsi Singkat</th>
                                        <th>Isi Berita</th>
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
                                            <td><?= $value->judul ?></td>
                                            <td><?= $value->keterangan ?></td>
                                            <td><?= substr($value->isi_berita, 0, 60) . '...' ?></td>
                                            <td><a href="<?= site_url('upload/berita/' . $value->gambar) ?>" class="btn btn-primary btn-sm" target="_blank">Lihat Foto</a></td>
                                            <td><?php
                                                if ($value->status == 1) {
                                                    echo '<span class="badge bg-primary">Aktif</span>';
                                                } else {
                                                    echo '<span class="badge bg-warning">Non Aktif</span>';
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <a href="<?= site_url('core/berita/edit/' . encryption($value->id)) ?>" class="btn btn-warning btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Berita"><i class="ti ti-edit"></i></a>
                                                <a href="<?= site_url('core/berita/delete/' . encryption($value->id)) ?>" onclick="return confirm('Apakah yakin untuk menghapus data ini ?');" class="btn btn-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus Berita"><i class="ti ti-trash"></i></a>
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
        console.log($(param).data("deskripsi"));
        $('#id_edit').val($(param).data("x"));
        $('#nama_edit').val($(param).data("nama"));
        $('#capt_edit').val($(param).data("caption"));
        $('#sts_edit').val($(param).data("status"));
    }
</script>