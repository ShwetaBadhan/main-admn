<?php
$env = parse_ini_file(__DIR__ . '/../.env');

$BASE_URL = $env['BASE_URL'] ?? '';
?>
<!-- Favicons -->
<link href="assets/img/favicon.png" rel="icon">
<link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

<!-- Google Fonts - Plus Jakarta Sans (body) + Outfit (headings) -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- Vendor CSS Files -->
<link href="<?= $BASE_URL ?>vendors/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= $BASE_URL ?>vendors/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
<link href="<?= $BASE_URL ?>vendors/remixicon/remixicon.css" rel="stylesheet">
<link href="<?= $BASE_URL ?>vendors/fontawesome-free/css/all.min.css" rel="stylesheet">
<link href="<?= $BASE_URL ?>vendors/phosphor-icons/phosphor-icons.css" rel="stylesheet">
<link href="<?= $BASE_URL ?>vendors/lucide-icons/lucide.css" rel="stylesheet">
<link href="<?= $BASE_URL ?>vendors/simple-datatables/style.css" rel="stylesheet">
<link href="<?= $BASE_URL ?>vendors/quill/quill.snow.css" rel="stylesheet">
<link href="<?= $BASE_URL ?>vendors/quill/quill.bubble.css" rel="stylesheet">
<link href="<?= $BASE_URL ?>vendors/choices.js/choices.min.css" rel="stylesheet">
<link href="<?= $BASE_URL ?>vendors/flatpickr/flatpickr.min.css" rel="stylesheet">

<!-- Template Main CSS File -->
<link href="<?= $BASE_URL ?>assets/css/main.css" rel="stylesheet">