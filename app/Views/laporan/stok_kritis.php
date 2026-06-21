<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php if (empty($data)): ?>
<div class="card-custom">
    <div class="empty-state">
        <i class="bi bi-check-circle d-block"></i>
        <p>Semua stok dalam kondisi aman!</p>
    </div>
</div>
<?php else: ?>
<div class="alert alert-warning">
    <i class="bi bi-exclamation-triangle"></i> <strong><?= count($data) ?> barang</strong> memiliki stok di bawah batas minimum dan perlu segera dipesan ulang!
</div>
<div class="card-custom">
    <div class="card-header"><i class="bi bi-exclamation-triangle me-2"></i> Daftar Stok Kritis</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr><th>No</th><th>Kode</th><th>Barang</th><th>Kategori</th><th>Stok</th><th>Minimum</th><th>Kekurangan</th><th>Rak</th></tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($data as $item): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><code><?= esc($item['kode_barang']) ?></code></td>
                        <td><strong><?= esc($item['nama_barang']) ?></strong></td>
                        <td><?= esc($item['nama_kategori']) ?></td>
                        <td><span class="badge-stok-rendah"><?= $item['jumlah_stok'] ?> <?= esc($item['satuan']) ?></span></td>
                        <td><?= $item['minimum_stok'] ?></td>
                        <td class="text-danger fw-bold"><?= max(0, $item['minimum_stok'] - $item['jumlah_stok'] + 1) ?> <?= esc($item['satuan']) ?></td>
                        <td><?= esc($item['lokasi_rak'] ?? '-') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
