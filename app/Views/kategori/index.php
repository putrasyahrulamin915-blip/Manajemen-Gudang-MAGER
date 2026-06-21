<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <p class="text-muted mb-0">Kelola kategori barang di gudang</p>
    <a href="<?= base_url('kategori/tambah') ?>" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> Tambah Kategori
    </a>
</div>

<div class="row g-4">
    <?php if (empty($kategori)): ?>
        <div class="col-12">
            <div class="card-custom">
                <div class="empty-state">
                    <i class="bi bi-tags d-block"></i>
                    <p>Belum ada kategori. <a href="<?= base_url('kategori/tambah') ?>">Tambah kategori pertama</a></p>
                </div>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($kategori as $item): ?>
            <div class="col-sm-6 col-lg-4">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="stat-icon purple">
                            <i class="bi bi-tag"></i>
                        </div>
                        <div class="btn-group btn-group-sm">
                            <a href="<?= base_url('kategori/edit/' . $item['id']) ?>" class="btn btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="<?= base_url('kategori/hapus/' . $item['id']) ?>" class="btn btn-outline-danger"
                               onclick="return confirm('Yakin ingin menghapus kategori ini? Barang terkait juga akan terhapus.')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </div>
                    <h5 class="mb-1"><?= esc($item['nama_kategori']) ?></h5>
                    <p class="text-muted small mb-2"><?= esc($item['deskripsi'] ?? 'Tidak ada deskripsi') ?></p>
                    <span class="badge bg-primary-subtle text-primary">
                        <i class="bi bi-box"></i> <?= $item['jumlah_barang'] ?> barang
                    </span>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
