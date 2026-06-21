<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <p class="text-muted mb-0">Kelola penerimaan barang dari supplier</p>
    <div class="d-flex gap-2 flex-wrap">
        <?php if (is_admin()): ?>
        <a href="<?= base_url('export/excel/masuk') ?>" class="btn btn-export-excel btn-sm"><i class="bi bi-file-earmark-excel"></i> Excel</a>
        <a href="<?= base_url('export/pdf/masuk') ?>" class="btn btn-export-pdf btn-sm"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
        <a href="<?= base_url('inbound/po/tambah') ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Buat Purchase Order
        </a>
        <?php endif; ?>
    </div>
</div>

<ul class="nav nav-tabs mb-4" role="tablist">
    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-po">Purchase Order</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-terima">Penerimaan Barang</button></li>
</ul>

<div class="tab-content">
    <div class="tab-pane fade show active" id="tab-po">
        <div class="card-custom">
            <div class="card-header"><i class="bi bi-receipt me-2"></i> Daftar Purchase Order</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr><th>No PO</th><th>Supplier</th><th>Tanggal</th><th>Status</th><th>Petugas</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($po_list as $po): ?>
                            <tr>
                                <td><code><?= esc($po['no_po']) ?></code></td>
                                <td><?= esc($po['supplier']) ?></td>
                                <td><?= date('d/m/Y', strtotime($po['tanggal_po'])) ?></td>
                                <td><?= status_badge($po['status']) ?></td>
                                <td><?= esc($po['petugas']) ?></td>
                                <td>
                                    <a href="<?= base_url('inbound/po/' . $po['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                                    <?php if ($po['status'] !== 'selesai'): ?>
                                    <a href="<?= base_url('inbound/terima/' . $po['id']) ?>" class="btn btn-sm btn-success"><i class="bi bi-box-arrow-in-down"></i> Terima</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="tab-terima">
        <div class="card-custom">
            <div class="card-header"><i class="bi bi-clipboard-check me-2"></i> Riwayat Penerimaan</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr><th>No Terima</th><th>No PO</th><th>Supplier</th><th>Tanggal</th><th>QC</th><th>Petugas</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($penerimaan as $t): ?>
                            <tr>
                                <td><code><?= esc($t['no_terima']) ?></code></td>
                                <td><?= esc($t['no_po']) ?></td>
                                <td><?= esc($t['supplier']) ?></td>
                                <td><?= date('d/m/Y', strtotime($t['tanggal_terima'])) ?></td>
                                <td><?= status_badge($t['status_qc']) ?></td>
                                <td><?= esc($t['petugas']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
