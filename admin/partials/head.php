<?php
$base_path = isset($base_path) ? $base_path : '../';
$page_title = isset($page_title) ? $page_title : 'Dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#0f766e">
  <link rel="icon" href="<?php echo $base_path; ?>img/logo/logo.png">
  <title><?php echo $page_title; ?> - SambatPasien</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.5.1/dist/css/tabler.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.34.1/dist/tabler-icons.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.dataTables.min.css">
  <link rel="stylesheet" href="<?php echo $base_path; ?>assets/base.css">
  <link rel="stylesheet" href="<?php echo $base_path; ?>assets/admin.css">
  <?php include __DIR__ . '/../../partials/ui.php'; ?>
</head>
<body>
