<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-custom">
            <div class="card-header d-flex justify-content-between">
                <span>Detail SO: <?= esc($so['no_so']) ?></span>
                <?= status_badge($so['status']) ?>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6"><strong>Customer:</strong> <?= esc($so['customer']) ?></div>
                    <div class="col-md-6"><strong>Tanggal:</strong> <?= date('d/m/Y', strtotime($so['tanggal_so'])) ?></div>
                </div>
                <table class="table table-custom">
                    <thead><tr><th>Barang</th><th>Rak</th><th>Stok</th><th>Qty Pesan</th><th>Qty Keluar</th></tr></thead>
                    <tbody>
                        <?php foreach ($so['items'] as $item): ?>
                        <tr>
                            <td><strong><?= esc($item['nama_barang']) ?></strong><br><small><?= esc($item['kode_barang']) ?></small></td>
                            <td><span class="badge bg-secondary"><?= esc($item['lokasi_rak'] ?? '-') ?></span></td>
                            <td><?= $item['jumlah_stok'] ?></td>
                            <td><?= $item['qty_pesan'] ?></td>
                            <td><?= $item['qty_dikeluarkan'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php if (! in_array($so['status'], ['selesai', 'dikirim'])): ?>
                <a href="<?= base_url('outbound/proses/' . $so['id']) ?>" class="btn btn-warning"><i class="bi bi-box-seam"></i> Proses Picking & Packing</a>
                <?php endif; ?>
                <a href="<?= base_url('outbound') ?>" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
