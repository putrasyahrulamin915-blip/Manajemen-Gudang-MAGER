<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row g-4">
    <?php if (is_admin()): ?>
    <div class="col-md-6">
        <a href="<?= base_url('laporan/mutasi') ?>" class="text-decoration-none">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon purple"><i class="bi bi-arrow-left-right"></i></div>
                    <div>
                        <h5 class="mb-1">Laporan Mutasi Barang</h5>
                        <p class="text-muted small mb-0">Riwayat keluar-masuk barang secara detail</p>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <?php endif; ?>
    <div class="col-md-6">
        <a href="<?= base_url('laporan/stok-kritis') ?>" class="text-decoration-none">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon orange"><i class="bi bi-exclamation-triangle"></i></div>
                    <div>
                        <h5 class="mb-1">Laporan Stok Kritis</h5>
                        <p class="text-muted small mb-0">Barang yang perlu dipesan ulang ke supplier</p>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

<?= $this->endSection() ?>
