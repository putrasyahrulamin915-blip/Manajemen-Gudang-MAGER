<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card-custom">
            <div class="card-header"><i class="bi bi-box-seam me-2"></i> Picking & Packing — <?= esc($so['no_so']) ?></div>
            <div class="card-body">
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <h6><i class="bi bi-hand-index"></i> Status Picking</h6>
                        <p class="text-muted small">Apakah barang sudah diambil dari rak?</p>
                    </div>
                    <div class="col-md-6">
                        <h6><i class="bi bi-gift"></i> Status Packing</h6>
                        <p class="text-muted small">Apakah barang sudah dibungkus?</p>
                    </div>
                </div>

                <table class="table table-custom mb-4">
                    <thead><tr><th>Barang</th><th>Rak</th><th>Qty</th></tr></thead>
                    <tbody>
                        <?php foreach ($so['items'] as $item): ?>
                        <tr>
                            <td><?= esc($item['nama_barang']) ?> <small class="text-muted">(<?= esc($item['kode_barang']) ?>)</small></td>
                            <td><span class="badge bg-primary"><?= esc($item['lokasi_rak'] ?? '-') ?></span></td>
                            <td><?= $item['qty_pesan'] ?> <?= esc($item['satuan']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <form action="<?= base_url('outbound/proses/' . $so['id'] . '/update/' . $pengeluaran['id']) ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Status Picking</label>
                            <select name="status_picking" class="form-select" required>
                                <?php foreach (['menunggu','proses','selesai'] as $s): ?>
                                <option value="<?= $s ?>" <?= $pengeluaran['status_picking'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status Packing</label>
                            <select name="status_packing" class="form-select" required>
                                <?php foreach (['menunggu','proses','selesai'] as $s): ?>
                                <option value="<?= $s ?>" <?= $pengeluaran['status_packing'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12"><hr><h6><i class="bi bi-truck"></i> Konfirmasi Pengiriman</h6></div>
                        <div class="col-md-4">
                            <label class="form-label">Kurir</label>
                            <input type="text" name="kurir" class="form-control" value="<?= esc($pengeluaran['kurir'] ?? '') ?>" placeholder="JNE, J&T, dll">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">No. Resi</label>
                            <input type="text" name="no_resi" class="form-control" value="<?= esc($pengeluaran['no_resi'] ?? '') ?>" placeholder="Nomor resi pengiriman">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Kirim</label>
                            <input type="date" name="tanggal_kirim" class="form-control" value="<?= esc($pengeluaran['tanggal_kirim'] ?? '') ?>">
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input type="checkbox" name="konfirmasi_keluar" value="1" class="form-check-input" id="konfirmasi">
                                <label class="form-check-label" for="konfirmasi">Konfirmasi pengeluaran barang (kurangi stok gudang)</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan</button>
                        <a href="<?= base_url('outbound') ?>" class="btn btn-outline-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
