<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice <?= str_replace('/', '-', $order->no_invoice) ?></title>
    <link rel="shortcut icon" type="image/png" href="<?= base_url('assets/core/images/logos/favicon.png') ?>" />
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #000;
            background: #f2f2f2;
            margin: 0;
            padding: 20px;
        }

        .sheet {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            padding: 30px 35px 25px 35px;
            border: 1px solid #ddd;
        }

        .toolbar {
            max-width: 800px;
            margin: 0 auto 12px auto;
            text-align: right;
        }

        .toolbar a,
        .toolbar button {
            display: inline-block;
            font-family: inherit;
            font-size: 12px;
            padding: 8px 16px;
            border: 1px solid #3b5d50;
            border-radius: 4px;
            text-decoration: none;
            cursor: pointer;
        }

        .toolbar button {
            background: #3b5d50;
            color: #fff;
        }

        .toolbar a {
            background: #fff;
            color: #3b5d50;
        }

        .kop {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            border-bottom: 2px solid #000;
            padding-bottom: 12px;
        }

        .kop .toko {
            display: flex;
            align-items: center;
        }

        .kop img {
            height: 42px;
            margin-right: 12px;
        }

        .kop .toko-nama {
            font-size: 17px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .kop .toko-info {
            font-size: 11px;
            color: #444;
            line-height: 1.5;
            max-width: 320px;
        }

        .kop .judul {
            text-align: right;
        }

        .kop .judul h1 {
            margin: 0;
            font-size: 24px;
            letter-spacing: 2px;
        }

        .kop .judul .nomor {
            font-size: 12px;
            font-weight: bold;
            margin-top: 4px;
        }

        .identitas {
            display: flex;
            justify-content: space-between;
            margin: 18px 0;
        }

        .identitas .blok {
            width: 48%;
        }

        .identitas .label {
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: 1px;
            color: #666;
            border-bottom: 1px solid #ccc;
            padding-bottom: 3px;
            margin-bottom: 6px;
        }

        .identitas table {
            width: 100%;
            border-collapse: collapse;
        }

        .identitas td {
            padding: 2px 0;
            vertical-align: top;
        }

        .status-box {
            display: inline-block;
            border: 1px solid #000;
            border-radius: 3px;
            padding: 1px 8px;
            font-weight: bold;
            font-size: 11px;
        }

        table.rincian {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        table.rincian th,
        table.rincian td {
            border: 1px solid #999;
            padding: 7px 8px;
            text-align: left;
        }

        table.rincian th {
            background: #eee;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        table.rincian td.angka,
        table.rincian th.angka {
            text-align: right;
        }

        table.rincian td.tengah,
        table.rincian th.tengah {
            text-align: center;
        }

        table.rincian tfoot td {
            font-weight: bold;
            background: #f7f7f7;
        }

        .ket {
            color: #666;
            font-size: 11px;
        }

        .catatan {
            margin-top: 14px;
            border: 1px solid #ccc;
            padding: 8px 10px;
        }

        .kaki {
            margin-top: 28px;
            border-top: 1px solid #ccc;
            padding-top: 8px;
            font-size: 10px;
            color: #666;
            display: flex;
            justify-content: space-between;
        }

        @page {
            size: A4;
            margin: 15mm;
        }

        @media print {
            body {
                background: #fff;
                padding: 0;
                margin: 0;
            }

            .sheet {
                max-width: none;
                border: 0;
                padding: 0;
                margin: 0;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>

    <?php
    $toko = tagline();
    $kontak = contact();
    $sts = (int) $order->status;
    ?>

    <div class="toolbar no-print">
        <a href="<?= $back ?>">Kembali</a>
        <button type="button" onclick="window.print()">Cetak</button>
    </div>

    <div class="sheet">

        <div class="kop">
            <div>
                <div class="toko">
                    <img src="<?= base_url('assets/core/images/logos/logo.png') ?>" alt="">
                    <!-- <span class="toko-nama"><?= $toko ? $toko->header : 'Misih Batik' ?></span> -->
                </div>
                <?php if ($kontak) : ?>
                    <div class="toko-info">
                        <?= $kontak->alamat ?><br>
                        Telp / WA : <?= $kontak->telepon ?> &nbsp;|&nbsp; Email : <?= $kontak->email ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="judul">
                <h1>INVOICE</h1>
                <div class="nomor"><?= $order->no_invoice ?></div>
                <div><?= date_indo($order->create_at) ?></div>
            </div>
        </div>

        <div class="identitas">
            <div class="blok">
                <div class="label">Ditagihkan Kepada</div>
                <table>
                    <tr>
                        <td width="70">Nama</td>
                        <td width="10">:</td>
                        <td><strong><?= $order->nama ?></strong></td>
                    </tr>
                    <tr>
                        <td>No. HP</td>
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
            <div class="blok">
                <div class="label">Informasi Pesanan</div>
                <table>
                    <tr>
                        <td width="90">No. Invoice</td>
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
                        <td><span class="status-box"><?= isset($status[$sts]) ? $status[$sts] : '-' ?></span></td>
                    </tr>
                    <tr>
                        <td>Total Tagihan</td>
                        <td>:</td>
                        <td><strong><?= rupiah($order->total) ?></strong></td>
                    </tr>
                </table>
            </div>
        </div>

        <table class="rincian">
            <thead>
                <tr>
                    <th width="35" class="tengah">No</th>
                    <th>Produk</th>
                    <th width="130" class="angka">Harga</th>
                    <th width="60" class="tengah">Jumlah</th>
                    <th width="140" class="angka">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($item as $key => $value) {
                ?>
                    <tr>
                        <td class="tengah"><?= $no++ ?></td>
                        <td>
                            <?= $value->nama ?>
                            <?php if ($value->keterangan != '') : ?>
                                <br><span class="ket"><?= $value->keterangan ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="angka"><?= rupiah($value->harga) ?></td>
                        <td class="tengah"><?= $value->jumlah ?></td>
                        <td class="angka"><?= rupiah($value->subtotal) ?></td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" class="angka">TOTAL</td>
                    <td class="angka"><?= rupiah($order->total) ?></td>
                </tr>
            </tfoot>
        </table>

        <?php if ($order->catatan != '') : ?>
            <div class="catatan">
                <strong>Catatan Pemesan :</strong> <?= $order->catatan ?>
            </div>
        <?php endif; ?>

        <div class="kaki">
            <span>Invoice ini dicetak dari sistem, sah tanpa tanda tangan.</span>
            <span>Dicetak : <?= date_indo(date('Y-m-d')) ?></span>
        </div>

    </div>

</body>

</html>
