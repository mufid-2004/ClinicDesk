<?php
/*
  Header partial - loaded at the top of every page
 Mufid Shehada  120220424
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?php
        if (isset($pageTitle)) {
            echo sanitize($pageTitle) . ' | ' . APP_NAME;
        } else {
            echo APP_NAME;
        }
        ?>
    </title>
    <link rel="stylesheet"
          href="<?= BASE_URL ?>/public/assets/adminlte/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet"
          href="<?= BASE_URL ?>/public/assets/adminlte/dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">