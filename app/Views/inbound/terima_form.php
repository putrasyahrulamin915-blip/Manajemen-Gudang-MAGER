<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card-custom">
            <div class="card-header"><i class="bi bi-clipboard-check me-2"></i> Penerimaan Barang & Quality Control</div>
            <div class="card-body">
                <div class="alert alert-info small">
                    <i class="bi bi-info-circle"></i> Mencocokkan barang dari PO <strong><?= esc($po['no_po']) ?></strong> — Supplier: <strong><?= esc($po['supplier']) ?></strong>
                </div>

                <form action="<?= base_url('inbound/terima') ?>" method="post" id="terimaForm" onsubmit="return magerValidateForm(this)">
                    <?= csrf_field() ?>
                    <input type="hidden" name="po_id" value="<?= $po['id'] ?>">
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label">No. Penerimaan</label>
                            <input type="text" name="no_terima" class="form-control" value="<?= esc($no_terima) ?>" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Terima</label>
                            <input type="date" name="tanggal_terima" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status QC</label>
                            <select name="status_qc" class="form-select" required>
                                <option value="lolos">Lolos QC</option>
                                <option value="sebagian">Sebagian Lolos</option>
                                <option value="tolak">Ditolak</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Catatan Quality Control</label>
                            <textarea name="catatan_qc" class="form-control" rows="2" placeholder="Hasil pemeriksaan kualitas barang..."></textarea>
                        </div>
                    </div>

                    <h6 class="mb-3">Input Kuantitas Barang Masuk</h6>
                    <table class="table table-custom">
                        <thead>
                            <tr><th>Barang</th><th>Sisa PO</th><th>Jumlah Terima</th><th>Kualitas</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($po['items'] as $item):
                                $sisa = $item['qty_pesan'] - $item['qty_diterima'];
                                if ($sisa <= 0) continue;
                            ?>
                            <tr>
                                <td>
                                    <strong><?= esc($item['nama_barang']) ?></strong>
                                    <input type="hidden" name="barang_id[]" value="<?= $item['barang_id'] ?>">
                                </td>
                                <td><?= $sisa ?> <?= esc($item['satuan']) ?></td>
                                <td>
                                    <div class="qty-field">
                                        <input type="number" name="jumlah[]" class="form-control form-control-sm qty-input positive-input" data-label="Qty" min="1" max="<?= $sisa ?>" step="1" value="<?= $sisa ?>" placeholder="Min. 1" required>
                                        <small class="qty-hint text-muted">Minimum qty: 1</small>
                                    </div>
                                </td>
                                <td>
                                    <select name="kualitas[]" class="form-select form-select-sm">
                                        <option value="baik">Baik</option>
                                        <option value="rusak">Rusak</option>
                                    </select>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-success"><i class="bi bi-check-lg"></i> Konfirmasi Penerimaan</button>
                        <a href="<?= base_url('inbound') ?>" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
