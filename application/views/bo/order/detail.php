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
                <?php
                if ($this->session->flashdata('update')) echo '<div class="alert alert-success alert-dismissible" role="alert">
                    Berhasil melakukan perubahan status pesanan
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>';

                if ($this->session->flashdata('gglupdate')) echo '<div class="alert alert-danger alert-dismissible" role="alert">
                    Gagal melakukan perubahan status pesanan
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>';

                $badge = array(0 => 'warning', 1 => 'primary', 2 => 'success', 3 => 'danger');
                $sts = (int) $val->status;
                ?>

                <div class="row">
                    <div class="col-lg-8">
                        <div class="card w-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="card-title text-primary mb-0">Detail Pesanan <?= $val->no_invoice ?></h5>
                                    <div>
                                        <a href="<?= site_url('core/order/invoice/' . encryption($val->idorder)) ?>" target="_blank" class="btn btn-primary btn-sm">Cetak Invoice</a>
                                        <a href="<?= site_url('core/order') ?>" class="btn btn-secondary btn-sm">Kembali</a>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th width="40">No</th>
                                                <th>Produk</th>
                                                <th>Harga</th>
                                                <th width="80">Jumlah</th>
                                                <th>Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 1;
                                            foreach ($item as $key => $value) {
                                            ?>
                                                <tr>
                                                    <td><?= $no++ ?></td>
                                                    <td>
                                                        <?= $value->nama ?>
                                                        <?php if ($value->keterangan != '') : ?>
                                                            <br><small class="text-muted"><?= $value->keterangan ?></small>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= rupiah($value->harga) ?></td>
                                                    <td><?= $value->jumlah ?></td>
                                                    <td><?= rupiah($value->subtotal) ?></td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th colspan="4" class="text-end">Total</th>
                                                <th><?= rupiah($val->total) ?></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>

                                <?php if ($val->catatan != '') : ?>
                                    <p class="mb-0"><strong>Catatan Pemesan :</strong> <?= $val->catatan ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card w-100">
                            <div class="card-body">
                                <h5 class="card-title text-primary">Data Pemesan</h5>
                                <table class="table table-borderless table-sm">
                                    <tr>
                                        <td width="80">Nama</td>
                                        <td width="10">:</td>
                                        <td><?= $val->nama ?></td>
                                    </tr>
                                    <tr>
                                        <td>No. HP</td>
                                        <td>:</td>
                                        <td><?= $val->nohp ?></td>
                                    </tr>
                                    <tr>
                                        <td>Email</td>
                                        <td>:</td>
                                        <td><?= $val->email ?></td>
                                    </tr>
                                    <tr>
                                        <td>Alamat</td>
                                        <td>:</td>
                                        <td><?= $val->alamat ?></td>
                                    </tr>
                                    <tr>
                                        <td>Tgl. Order</td>
                                        <td>:</td>
                                        <td><?= date_indo($val->create_at) ?></td>
                                    </tr>
                                </table>

                                <?php if ($val->nohp != '') : ?>
                                    <a href="https://wa.me/<?= wa_number($val->nohp) ?>?text=<?= urlencode('Halo ' . $val->nama . ', pesanan Anda dengan nomor invoice ' . $val->no_invoice . ' sudah kami terima. Kami ingin mengonfirmasi pesanan dan proses pembayarannya.') ?>"
                                        target="_blank" class="btn btn-success btn-sm w-100 mb-3">
                                        Follow Up via WhatsApp
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="card w-100">
                            <div class="card-body">
                                <h5 class="card-title text-primary">Status Pesanan</h5>
                                <p>
                                    Status saat ini :
                                    <span class="badge bg-<?= isset($badge[$sts]) ? $badge[$sts] : 'secondary' ?>">
                                        <?= isset($status[$sts]) ? $status[$sts] : '-' ?>
                                    </span>
                                </p>
                                <form action="<?= site_url('core/order/updatestatus') ?>" method="post">
                                    <input type="hidden" name="id" value="<?= encryption($val->idorder) ?>">
                                    <div class="mb-3">
                                        <select name="status" class="form-select" required>
                                            <?php foreach ($status as $key => $value) : ?>
                                                <option value="<?= $key ?>" <?= $key == $sts ? 'selected' : '' ?>><?= $value ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-sm w-100">Perbarui Status</button>
                                </form>
                                <?php if ($val->update_at != null) : ?>
                                    <small class="text-muted d-block mt-2">Terakhir diperbarui : <?= date_indo($val->update_at) ?></small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <?php $this->load->view("template/js.php") ?>

</body>

</html>
