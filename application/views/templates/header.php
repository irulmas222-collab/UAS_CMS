<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $title ?> | Lost &amp; Found Kampus</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="<?= site_url('home') ?>">Lost &amp; Found Kampus</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="<?= site_url('home') ?>">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= site_url('barang') ?>">Daftar Barang</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <?php if ($this->session->flashdata('sukses')): ?>
    <div class="alert alert-success alert-dismissible fade show">
      <?= $this->session->flashdata('sukses') ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>