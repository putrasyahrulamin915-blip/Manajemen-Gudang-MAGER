<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="card-custom mb-4">
    <div class="card-body py-3">
        <form method="get" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" name="dari" class="form-control" value="<?= esc($dari ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="sampai" class="form-control" value="<?= esc($sampai ?? '') ?>">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card-custom">
    <div class="card-header"><i class="bi bi-arrow-left-right me-2"></i> Laporan Mutasi Barang (<?= count($data) ?> record)</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr><th>Tanggal</th><th>Barang</th><th>Jenis</th><th>Jumlah</th><th>Stok Sebelum</th><th>Stok Sesudah</th><th>Petugas</th><th>Keterangan</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($data as $row): ?>
                    <tr>
                        <td><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
                        <td><strong><?= esc($row['nama_barang']) ?></strong><br><small><?= esc($row['kode_barang']) ?></small></td>
                        <td><?= $row['jenis'] === 'masuk' ? '<span class="badge bg-success">Masuk</span>' : '<span class="badge bg-danger">Keluar</span>' ?></td>
                        <td><?= $row['jumlah'] ?></td>
                        <td><?= $row['stok_sebelum'] ?></td>
                        <td><?= $row['stok_sesudah'] ?></td>
                        <td><?= esc($row['petugas']) ?></td>
                        <td><small><?= esc($row['keterangan']) ?></small></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
