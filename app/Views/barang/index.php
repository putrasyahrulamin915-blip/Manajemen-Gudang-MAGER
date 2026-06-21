<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <p class="text-muted mb-0">Kelola semua data barang di gudang</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <?php if (is_admin()): ?>
        <a href="<?= base_url('export/excel') ?>" class="btn btn-export-excel btn-sm">
            <i class="bi bi-file-earmark-excel"></i> Export Excel
        </a>
        <a href="<?= base_url('export/pdf') ?>" class="btn btn-export-pdf btn-sm">
            <i class="bi bi-file-earmark-pdf"></i> Export PDF
        </a>
        <a href="<?= base_url('barang/tambah') ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Tambah Barang
        </a>
        <?php endif; ?>
    </div>
</div>

<!-- Search -->
<div class="card-custom mb-4">
    <div class="card-body py-3">
        <form action="<?= base_url('barang') ?>" method="get" class="row g-2 align-items-center">
            <div class="col-md-8">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" name="cari" class="form-control" placeholder="Cari nama barang, kode, atau kategori..." value="<?= esc($keyword ?? '') ?>">
                </div>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">Cari</button>
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card-custom">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-table me-2"></i> Daftar Barang (<?= count($barang) ?>)</span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($barang)): ?>
            <div class="empty-state">
                <i class="bi bi-inbox d-block"></i>
                <p>Belum ada data barang. <a href="<?= base_url('barang/tambah') ?>">Tambah barang pertama</a></p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <?php if (is_admin()): ?><th>Harga Jual</th><?php endif; ?>
                            <th>Rak</th>
                            <?php if (is_admin()): ?><th>Aksi</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($barang as $item): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><code><?= esc($item['kode_barang']) ?></code></td>
                                <td><strong><?= esc($item['nama_barang']) ?></strong></td>
                                <td><span class="badge bg-primary-subtle text-primary"><?= esc($item['nama_kategori']) ?></span></td>
                                <td>
                                    <?php if ($item['jumlah_stok'] <= $item['minimum_stok']): ?>
                                        <span class="badge-stok-rendah"><?= $item['jumlah_stok'] ?> <?= esc($item['satuan']) ?></span>
                                    <?php else: ?>
                                        <span class="badge-stok-aman"><?= $item['jumlah_stok'] ?> <?= esc($item['satuan']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <?php if (is_admin()): ?><td>Rp <?= number_format($item['harga_jual'], 0, ',', '.') ?></td><?php endif; ?>
                                <td><span class="badge bg-secondary"><?= esc($item['lokasi_rak'] ?? '-') ?></span></td>
                                <?php if (is_admin()): ?>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= base_url('barang/edit/' . $item['id']) ?>" class="btn btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="<?= base_url('barang/hapus/' . $item['id']) ?>" class="btn btn-outline-danger" title="Hapus"
                                           onclick="return confirm('Yakin ingin menghapus barang ini?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
