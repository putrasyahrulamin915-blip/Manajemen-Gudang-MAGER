<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-custom mb-4">
            <div class="card-header d-flex justify-content-between">
                <span>Detail PO: <?= esc($po['no_po']) ?></span>
                <?= status_badge($po['status']) ?>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6"><strong>Supplier:</strong> <?= esc($po['supplier']) ?></div>
                    <div class="col-md-6"><strong>Tanggal:</strong> <?= date('d/m/Y', strtotime($po['tanggal_po'])) ?></div>
                    <div class="col-md-6 mt-2"><strong>Petugas:</strong> <?= esc($po['petugas']) ?></div>
                    <?php if ($po['catatan']): ?><div class="col-12 mt-2"><strong>Catatan:</strong> <?= esc($po['catatan']) ?></div><?php endif; ?>
                </div>
                <table class="table table-custom">
                    <thead><tr><th>Barang</th><th>Qty Pesan</th><th>Qty Diterima</th><th>Progress</th></tr></thead>
                    <tbody>
                        <?php foreach ($po['items'] as $item): ?>
                        <tr>
                            <td><strong><?= esc($item['nama_barang']) ?></strong><br><small class="text-muted"><?= esc($item['kode_barang']) ?></small></td>
                            <td><?= $item['qty_pesan'] ?> <?= esc($item['satuan']) ?></td>
                            <td><?= $item['qty_diterima'] ?> <?= esc($item['satuan']) ?></td>
                            <td>
                                <?php $pct = $item['qty_pesan'] > 0 ? round($item['qty_diterima'] / $item['qty_pesan'] * 100) : 0; ?>
                                <div class="progress" style="height:8px"><div class="progress-bar bg-success" style="width:<?= $pct ?>%"></div></div>
                                <small><?= $pct ?>%</small>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php if ($po['status'] !== 'selesai'): ?>
                <a href="<?= base_url('inbound/terima/' . $po['id']) ?>" class="btn btn-success"><i class="bi bi-box-arrow-in-down"></i> Terima Barang</a>
                <?php endif; ?>
                <a href="<?= base_url('inbound') ?>" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
