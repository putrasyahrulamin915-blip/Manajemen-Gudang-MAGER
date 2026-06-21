<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <p class="text-muted mb-0">Kelola pengeluaran barang ke konsumen/cabang</p>
    <div class="d-flex gap-2 flex-wrap">
        <?php if (is_admin()): ?>
        <a href="<?= base_url('export/excel/keluar') ?>" class="btn btn-export-excel btn-sm"><i class="bi bi-file-earmark-excel"></i> Excel</a>
        <a href="<?= base_url('export/pdf/keluar') ?>" class="btn btn-export-pdf btn-sm"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
        <a href="<?= base_url('outbound/so/tambah') ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Buat Sales Order
        </a>
        <?php endif; ?>
    </div>
</div>

<ul class="nav nav-tabs mb-4">
    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-so">Sales Order</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-keluar">Pengeluaran</button></li>
</ul>

<div class="tab-content">
    <div class="tab-pane fade show active" id="tab-so">
        <div class="card-custom">
            <div class="card-header"><i class="bi bi-cart me-2"></i> Daftar Sales Order</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead><tr><th>No SO</th><th>Customer</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead>
                        <tbody>
                            <?php foreach ($so_list as $so): ?>
                            <tr>
                                <td><code><?= esc($so['no_so']) ?></code></td>
                                <td><?= esc($so['customer']) ?></td>
                                <td><?= date('d/m/Y', strtotime($so['tanggal_so'])) ?></td>
                                <td><?= status_badge($so['status']) ?></td>
                                <td>
                                    <a href="<?= base_url('outbound/so/' . $so['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                                    <?php if (! in_array($so['status'], ['selesai', 'dikirim'])): ?>
                                    <a href="<?= base_url('outbound/proses/' . $so['id']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-box-seam"></i> Proses</a>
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

    <div class="tab-pane fade" id="tab-keluar">
        <div class="card-custom">
            <div class="card-header"><i class="bi bi-truck me-2"></i> Riwayat Pengeluaran</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead><tr><th>No Keluar</th><th>No SO</th><th>Customer</th><th>Picking</th><th>Packing</th><th>Kurir/Resi</th></tr></thead>
                        <tbody>
                            <?php foreach ($pengeluaran as $p): ?>
                            <tr>
                                <td><code><?= esc($p['no_keluar']) ?></code></td>
                                <td><?= esc($p['no_so']) ?></td>
                                <td><?= esc($p['customer']) ?></td>
                                <td><?= status_badge($p['status_picking']) ?></td>
                                <td><?= status_badge($p['status_packing']) ?></td>
                                <td><?= esc($p['kurir'] ?? '-') ?> / <?= esc($p['no_resi'] ?? '-') ?></td>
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
