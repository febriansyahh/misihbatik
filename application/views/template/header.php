<?php
if ($this->session->userdata('iduser') == NULL) {
    redirect('login');
}
?>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= tagline()->header ?></title>
    <link rel="shortcut icon" type="image/png" href="<?= base_url('assets/core/images/logos/favicon.png') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/core/css/styles.min.css') ?>" />

    <!-- Datatable -->
    <link href="https://cdn.datatables.net/1.11.2/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/buttons/2.0.1/css/buttons.bootstrap5.min.css" rel="stylesheet" />

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.rtl.min.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

</head>

<style>
    .app-header {
        /* box-shadow: 10px 10px 5px black; */
        background-color: #b1dfcd;
    }

    .cke_notification.cke_notification_warning {
        display: none;
    }
</style>