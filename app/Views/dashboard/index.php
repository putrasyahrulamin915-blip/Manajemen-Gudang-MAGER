<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="welcome-banner">
    <div class="row align-items-center">
        <div class="col-auto d-none d-md-block">
            <img src="<?= base_url('img/logo-mager.png') ?>" alt="MAGER" class="welcome-logo">
        </div>
        <div class="col-md">
            <h2>Selamat Datang di MAGER!</h2>
            <p>Manajemen Gudang Efektif & Rapi — Kelola stok barang dengan mudah dan efisien.</p>
        </div>
        <?php if (is_admin()): ?>
        <div class="col-md-auto text-md-end mt-3 mt-md-0">
            <a href="<?= base_url('export/excel') ?>" class="btn btn-export-excel me-2" title="Barang + Masuk + Keluar">
                <i class="bi bi-file-earmark-excel"></i> Excel
            </a>
            <a href="<?= base_url('export/pdf') ?>" class="btn btn-export-pdf" title="Barang + Masuk + Keluar">
                <i class="bi bi-file-earmark-pdf"></i> PDF
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Statistik Cards -->
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon purple">
                    <i class="bi bi-boxes"></i>
                </div>
                <div>
                    <div class="stat-value"><?= number_format($stats['total_barang']) ?></div>
                    <div class="stat-label">Total Jenis Barang</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon green">
                    <i class="bi bi-stack"></i>
                </div>
                <div>
                    <div class="stat-value"><?= number_format($stats['total_stok']) ?></div>
                    <div class="stat-label">Total Stok Barang</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon orange">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <div>
                    <div class="stat-value"><?= number_format($stats['stok_rendah']) ?></div>
                    <div class="stat-label">Stok Rendah</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon blue">
                    <i class="bi bi-currency-dollar"></i>
                </div>
                <div>
                    <div class="stat-value" style="font-size: 1.3rem;">Rp <?= number_format($stats['nilai_inventori'], 0, ',', '.') ?></div>
                    <div class="stat-label">Nilai Inventori</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card-custom">
            <div class="card-header">
                <i class="bi bi-pie-chart me-2"></i> Barang per Kategori
            </div>
            <div class="card-body">
                <canvas id="chartKategori" height="250"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card-custom">
            <div class="card-header">
                <i class="bi bi-bar-chart me-2"></i> Stok per Kategori
            </div>
            <div class="card-body">
                <canvas id="chartStok" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Stok Rendah -->
    <div class="col-lg-6">
        <div class="card-custom">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-exclamation-triangle text-warning me-2"></i> Peringatan Stok Rendah</span>
                <span class="badge bg-danger"><?= count($stok_rendah) ?> item</span>
            </div>
            <div class="card-body p-0">
                <?php if (empty($stok_rendah)): ?>
                    <div class="empty-state">
                        <i class="bi bi-check-circle d-block"></i>
                        <p>Semua stok dalam kondisi aman!</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-custom">
                            <thead>
                                <tr>
                                    <th>Barang</th>
                                    <th>Stok</th>
                                    <th>Min.</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($stok_rendah as $item): ?>
                                    <tr>
                                        <td>
                                            <strong><?= esc($item['nama_barang']) ?></strong>
                                            <br><small class="text-muted"><?= esc($item['kode_barang']) ?></small>
                                        </td>
                                        <td><span class="badge-stok-rendah"><?= $item['jumlah_stok'] ?> <?= esc($item['satuan']) ?></span></td>
                                        <td><?= $item['minimum_stok'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Barang Terbaru -->
    <div class="col-lg-6">
        <div class="card-custom">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history me-2"></i> Barang Terbaru</span>
                <a href="<?= base_url('barang') ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>Barang</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($barang_terbaru as $item): ?>
                                <tr>
                                    <td>
                                        <strong><?= esc($item['nama_barang']) ?></strong>
                                        <br><small class="text-muted"><?= esc($item['kode_barang']) ?></small>
                                    </td>
                                    <td><?= esc($item['nama_kategori']) ?></td>
                                    <td>
                                        <?php if ($item['jumlah_stok'] <= $item['minimum_stok']): ?>
                                            <span class="badge-stok-rendah"><?= $item['jumlah_stok'] ?></span>
                                        <?php else: ?>
                                            <span class="badge-stok-aman"><?= $item['jumlah_stok'] ?></span>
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
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const kategoriLabels = <?= json_encode(array_column($statistik_kategori, 'nama_kategori')) ?>;
const kategoriJumlah = <?= json_encode(array_map('intval', array_column($statistik_kategori, 'jumlah'))) ?>;
const kategoriStok   = <?= json_encode(array_map('intval', array_column($statistik_kategori, 'total_stok'))) ?>;

const colors = ['#4F46E5', '#7C3AED', '#2563EB', '#059669', '#EA580C', '#DC2626', '#0891B2', '#CA8A04'];

new Chart(document.getElementById('chartKategori'), {
    type: 'doughnut',
    data: {
        labels: kategoriLabels,
        datasets: [{
            data: kategoriJumlah,
            backgroundColor: colors,
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom', labels: { padding: 15, usePointStyle: true } }
        }
    }
});

new Chart(document.getElementById('chartStok'), {
    type: 'bar',
    data: {
        labels: kategoriLabels,
        datasets: [{
            label: 'Total Stok',
            data: kategoriStok,
            backgroundColor: colors.map(c => c + '99'),
            borderColor: colors,
            borderWidth: 1,
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#F1F5F9' } },
            x: { grid: { display: false } }
        }
    }
});
</script>
<?= $this->endSection() ?>
