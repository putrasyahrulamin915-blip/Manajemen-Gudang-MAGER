<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card-custom">
            <div class="card-header"><i class="bi bi-receipt me-2"></i> Buat Purchase Order Baru</div>
            <div class="card-body">
                <form action="<?= base_url('inbound/po/simpan') ?>" method="post" id="poForm" onsubmit="return magerValidateForm(this)">
                    <?= csrf_field() ?>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label">No. PO</label>
                            <input type="text" name="no_po" class="form-control" value="<?= esc($no_po) ?>" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Supplier</label>
                            <input type="text" name="supplier" class="form-control" placeholder="Nama supplier" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tanggal PO</label>
                            <input type="date" name="tanggal_po" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Catatan</label>
                            <textarea name="catatan" class="form-control" rows="2" placeholder="Catatan tambahan (opsional)"></textarea>
                        </div>
                    </div>

                    <h6 class="mb-3"><i class="bi bi-box"></i> Item Barang</h6>
                    <div id="itemContainer">
                        <div class="row g-2 mb-2 item-row">
                            <div class="col-md-7">
                                <select name="barang_id[]" class="form-select" required>
                                    <option value="">-- Pilih Barang --</option>
                                    <?php foreach ($barang as $b): ?>
                                    <option value="<?= $b['id'] ?>"><?= esc($b['kode_barang']) ?> - <?= esc($b['nama_barang']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label mb-1">Qty <small class="text-muted">(min. 1)</small></label>
                                <div class="qty-field">
                                    <input type="number" name="qty_pesan[]" class="form-control qty-input positive-input" data-label="Qty" placeholder="Min. 1" min="1" step="1" required>
                                    <small class="qty-hint text-muted">Minimum qty: 1</small>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-outline-danger w-100 remove-item" disabled><i class="bi bi-trash"></i></button>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="addItem"><i class="bi bi-plus"></i> Tambah Item</button>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan PO</button>
                        <a href="<?= base_url('inbound') ?>" class="btn btn-outline-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('addItem').addEventListener('click', function() {
    const row = document.querySelector('.item-row').cloneNode(true);
    row.querySelector('select').value = '';
    row.querySelector('input').value = '';
    row.querySelector('.remove-item').disabled = false;
    document.getElementById('itemContainer').appendChild(row);
});
document.addEventListener('click', function(e) {
    if (e.target.closest('.remove-item') && !e.target.closest('.remove-item').disabled) {
        e.target.closest('.item-row').remove();
    }
});
</script>
<?= $this->endSection() ?>
