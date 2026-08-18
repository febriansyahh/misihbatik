<!DOCTYPE html>
<html>

<head>

</head>

<body>
    <style type="text/css">
        body {
            font-family: sans-serif;
        }

        table {
            margin: 20px auto;
            border-collapse: collapse;
        }

        table th,
        table td {
            border: 1px solid #3c3c3c;
            padding: 3px 8px;

        }

        a {
            background: blue;
            color: #fff;
            padding: 8px 10px;
            text-decoration: none;
            border-radius: 2px;
        }
    </style>

    <center>
        <h5>DATA FIFI EXISTING</h5>
    </center>

    <table id="tablereport" class="table table-bordered table-striped table-hover" style="width:100%">
        <thead>
            <tr>
                <th>No</th>
                <th>External ID</th>
                <th>Date</th>
                <th>Internal Reff</th>
                <th>Product</th>
                <th>Lot/Serial Number</th>
                <th>From</th>
                <th>To</th>
                <th>To (Updated)</th>
                <th>Qty Odoo</th>
                <th>Unit of Measure</th>
                <th>Qty Updated</th>
                <th>UoM</th>
                <th>Cost</th>
                <th>Total Value</th>
                <th>Updated Cost</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            foreach ($data as $key => $value) {
            ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $value->external_id ?></td>
                    <td><?= $value->date ?></td>
                    <td><?= $value->internal_reff ?></td>
                    <td><?= $value->product ?></td>
                    <td><?= $value->lot_serial ?></td>
                    <td><?= $value->from ?></td>
                    <td><?= $value->to ?></td>
                    <td><?= $value->to_updated ?></td>
                    <td><?= $value->Qty ?></td>
                    <td><?= $value->Unit_of ?></td>
                    <td><?= $value->Qty_updated ?></td>
                    <td><?= $value->uom ?></td>
                    <td><?= $value->cost ?></td>
                    <td><?= $value->total_value ?></td>
                    <td><?= $value->upd_cost == NULL ? '0' : $value->upd_cost ?></td>
                </tr>
            <?php
            }
            ?>
    </table>
</body>

</html>