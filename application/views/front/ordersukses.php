<!DOCTYPE html>
<html lang="en">

<?php $this->load->view("landing/header.php") ?>

<style>
    .invoice-card {
        border: 1px solid #e6e6e6;
        border-radius: 10px;
        padding: 30px;
        background: #fff;
    }

    .invoice-card table {
        color: #000;
    }

    @media (min-width: 992px) {
        .hero {
            padding: calc(8rem - 30px) 0 2rem 0;
        }
    }
</style>

<body>
    <?php $this->load->view("landing/navbar.php") ?>

    <div class="hero">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-lg-6">
                    <div class="intro-excerpt">
                        <h1>Pesanan Diterima</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="untree_co-section before-footer-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="invoice-card">

                        <div class="text-center mb-4">
                            <i class="fa fa-check-circle" style="font-size: 55px; color: #3b5d50;"></i>
                            <h3 class="text-black mt-3">Terima Kasih, <?= $order->nama ?>!</h3>
                            <p class="text-black-50 mb-0">
                                Pesanan Anda sudah kami terima. Admin akan menghubungi Anda melalui WhatsApp
                                di nomor <strong><?= $order->nohp ?></strong> untuk konfirmasi pesanan dan proses pembayaran.
                            </p>
                        </div>

                        <hr>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <table class="table table-borderless table-sm">
                                    <tr>
                                        <td width="110">No. Invoice</td>
                                        <td width="10">:</td>
                                        <td><strong><?= $order->no_invoice ?></strong></td>
                                    </tr>
                                    <tr>
                                        <td>Tgl. Pesan</td>
                                        <td>:</td>
                                        <td><?= date_indo($order->create_at) ?></td>
                                    </tr>
                                    <tr>
                                        <td>Status</td>
                                        <td>:</td>
                                        <td>
                                            <?php
                                            $badge = array(0 => 'warning', 1 => 'primary', 2 => 'success', 3 => 'danger');
                                            $label = array(0 => 'Menunggu Konfirmasi', 1 => 'Diproses', 2 => 'Selesai', 3 => 'Batal');
                                            $sts = (int) $order->status;
                                            ?>
                                            <span class="badge bg-<?= isset($badge[$sts]) ? $badge[$sts] : 'secondary' ?>">
                                                <?= isset($label[$sts]) ? $label[$sts] : '-' ?>
                                            </span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless table-sm">
                                    <tr>
                                        <td width="110">Penerima</td>
                                        <td width="10">:</td>
                                        <td><?= $order->nama ?></td>
                                    </tr>
                                    <tr>
                                        <td>WhatsApp</td>
                                        <td>:</td>
                                        <td><?= $order->nohp ?></td>
                                    </tr>
                                    <tr>
                                        <td>Email</td>
                                        <td>:</td>
                                        <td><?= $order->email ?></td>
                                    </tr>
                                    <tr>
                                        <td>Alamat</td>
                                        <td>:</td>
                                        <td><?= $order->alamat ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered">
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
                                                    <br><small class="text-black-50"><?= $value->keterangan ?></small>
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
                                        <th colspan="4" class="text-end">Total Pembayaran</th>
                                        <th><?= rupiah($order->total) ?></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <?php if ($order->catatan != '') : ?>
                            <p class="text-black mb-4"><strong>Catatan :</strong> <?= $order->catatan ?></p>
                        <?php endif; ?>

                        <div class="row mt-4">
                            <div class="col-md-4 mb-2">
                                <a href="<?= site_url('shop') ?>" class="btn btn-outline-black btn-block w-100">Kembali Belanja</a>
                            </div>
                            <div class="col-md-4 mb-2">
                                <a href="<?= site_url('shop/invoice/' . encryption($order->idorder)) ?>" target="_blank" class="btn btn-black btn-block w-100">
                                    <i class="fa fa-print"></i> Cetak Invoice
                                </a>
                            </div>
                            <div class="col-md-4 mb-2">
                                <?php $contact = contact(); ?>
                                <a href="https://wa.me/<?= wa_number($contact->whatsapp) ?>?text=Halo%20Admin%20Misih%20Batik,%20saya%20ingin%20menanyakan%20pesanan%20<?= urlencode($order->no_invoice) ?>"
                                    target="_blank" class="btn btn-primary btn-block w-100">
                                    <i class="fa fa-whatsapp"></i> Hubungi Admin
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php $this->load->view("landing/footer.php") ?>

    <?php $this->load->view("landing/js.php") ?>

</body>

</html>
