<?php
$val = function ($field) use ($barang) {
    return set_value($field, $barang->$field ?? '');
};
?>
<h3 class="mb-3"><?= $title ?></h3>

<div class="card shadow-sm">
  <div class="card-body">
    <?= form_open($action) ?>

      <div class="mb-3">
        <label class="form-label">Nama Barang</label>
        <input type="text" name="nama_barang" class="form-control" value="<?= html_escape($val('nama_barang')) ?>">
        <?= form_error('nama_barang', '<div class="text-danger small">', '</div>') ?>
      </div>

      <div class="mb-3">
        <label class="form-label">Lokasi</label>
        <input type="text" name="lokasi" class="form-control" value="<?= html_escape($val('lokasi')) ?>">
        <?= form_error('lokasi', '<div class="text-danger small">', '</div>') ?>
      </div>

      <div class="mb-3">
        <label class="form-label">Tanggal</label>
        <input type="date" name="tanggal" class="form-control" value="<?= html_escape($val('tanggal')) ?>">
        <?= form_error('tanggal', '<div class="text-danger small">', '</div>') ?>
      </div>

      <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
          <?php foreach (['Hilang', 'Ditemukan', 'Sudah Dikembalikan'] as $s): ?>
            <option value="<?= $s ?>" <?= ($val('status') == $s) ? 'selected' : '' ?>><?= $s ?></option>
          <?php endforeach; ?>
        </select>
        <?= form_error('status', '<div class="text-danger small">', '</div>') ?>
      </div>

      <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" rows="3" class="form-control"><?= html_escape($val('deskripsi')) ?></textarea>
      </div>

      <button type="submit" class="btn btn-primary">Simpan</button>
      <a href="<?= site_url('barang') ?>" class="btn btn-secondary">Batal</a>

    <?= form_close() ?>
  </div>
</div>