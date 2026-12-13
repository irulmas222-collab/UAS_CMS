<?php
$badge = [
  'Hilang' => 'danger',
  'Ditemukan' => 'success',
  'Sudah Dikembalikan' => 'secondary'
];
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Daftar Barang</h3>
  <a href="<?= site_url('barang/tambah') ?>" class="btn btn-primary">+ Tambah Barang</a>
</div>

<form method="get" action="<?= site_url('barang') ?>" class="row g-2 mb-3">
  <div class="col-md-6">
    <input type="text" name="keyword" class="form-control" placeholder="Cari nama barang..."
           value="<?= html_escape($keyword) ?>">
  </div>
  <div class="col-md-3">
    <select name="status" class="form-select">
      <option value="">Semua Status</option>
      <?php foreach (array_keys($badge) as $s): ?>
        <option value="<?= $s ?>" <?= ($status == $s) ? 'selected' : '' ?>><?= $s ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-3">
    <button class="btn btn-outline-primary">Cari</button>
    <a href="<?= site_url('barang') ?>" class="btn btn-outline-secondary">Reset</a>
  </div>
</form>

<div class="table-responsive bg-white shadow-sm rounded">
  <table class="table table-hover align-middle mb-0">
    <thead class="table-light">
      <tr>
        <th>No</th><th>Nama Barang</th><th>Lokasi</th><th>Tanggal</th>
        <th>Deskripsi</th><th>Status</th><th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($barang)): ?>
        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data.</td></tr>
      <?php endif; ?>

      <?php $no = 1; foreach ($barang as $b): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= html_escape($b->nama_barang) ?></td>
        <td><?= html_escape($b->lokasi) ?></td>
        <td><?= date('d-m-Y', strtotime($b->tanggal)) ?></td>
        <td><?= html_escape($b->deskripsi) ?></td>
        <td><span class="badge bg-<?= $badge[$b->status] ?>"><?= $b->status ?></span></td>
        <td class="text-nowrap">
          <a href="<?= site_url('barang/edit/' . $b->id_barang) ?>" class="btn btn-sm btn-warning">Edit</a>
          <?= form_open('barang/hapus/' . $b->id_barang, [
                'class' => 'd-inline',
                'onsubmit' => "return confirm('Yakin ingin menghapus data ini?')"
          ]) ?>
            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
          <?= form_close() ?>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>