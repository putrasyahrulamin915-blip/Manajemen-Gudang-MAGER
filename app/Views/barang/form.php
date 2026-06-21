<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-custom">
            <div class="card-header">
                <i class="bi bi-<?= isset($barang) ? 'pencil' : 'plus-circle' ?> me-2"></i>
                <?= isset($barang) ? 'Edit Barang' : 'Tambah Barang Baru' ?>
            </div>
            <div class="card-body">
                <form action="<?= isset($barang) ? base_url('barang/update/' . $barang['id']) : base_url('barang/simpan') ?>" method="post" id="barangForm" onsubmit="return magerValidateForm(this)">
                    <?= csrf_field() ?>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Kode Barang</label>
                            <input type="text" name="kode_barang" class="form-control" value="<?= old('kode_barang', $barang['kode_barang'] ?? $kode) ?>" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Nama Barang</label>
                            <input type="text" name="nama_barang" class="form-control" value="<?= old('nama_barang', $barang['nama_barang'] ?? '') ?>" placeholder="Masukkan nama barang" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Kategori</label>
                            <select name="kategori_id" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach ($kategori as $kat): ?>
                                    <option value="<?= $kat['id'] ?>" <?= old('kategori_id', $barang['kategori_id'] ?? '') == $kat['id'] ? 'selected' : '' ?>>
                                        <?= esc($kat['nama_kategori']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Jumlah Stok <small class="text-muted">(min. 1)</small></label>
                            <div class="positive-field">
                                <input type="number" name="jumlah_stok" class="form-control positive-input" data-label="Stok" value="<?= old('jumlah_stok', $barang['jumlah_stok'] ?? '') ?>" min="1" step="1" placeholder="Min. 1" required>
                                <small class="positive-hint text-muted">Stok tidak boleh 0</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Satuan</label>
                            <select name="satuan" class="form-select" required>
                                <?php $satuanList = ['pcs', 'box', 'dus', 'pack', 'kg', 'liter', 'meter']; ?>
                                <?php foreach ($satuanList as $s): ?>
                                    <option value="<?= $s ?>" <?= old('satuan', $barang['satuan'] ?? 'pcs') === $s ? 'selected' : '' ?>><?= $s ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Harga Beli (Rp) <small class="text-muted">(min. 1)</small></label>
                            <div class="positive-field">
                                <input type="number" name="harga_beli" class="form-control positive-input" data-label="Harga beli" value="<?= old('harga_beli', $barang['harga_beli'] ?? '') ?>" min="1" step="100" placeholder="Min. 1" required>
                                <small class="positive-hint text-muted">Harga beli tidak boleh 0</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Harga Jual (Rp) <small class="text-muted">(min. 1)</small></label>
                            <div class="positive-field">
                                <input type="number" name="harga_jual" class="form-control positive-input" data-label="Harga jual" value="<?= old('harga_jual', $barang['harga_jual'] ?? '') ?>" min="1" step="100" placeholder="Min. 1" required>
                                <small class="positive-hint text-muted">Harga jual tidak boleh 0</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Minimum Stok</label>
                            <input type="number" name="minimum_stok" class="form-control" value="<?= old('minimum_stok', $barang['minimum_stok'] ?? 5) ?>" min="0">
                            <small class="text-muted">Peringatan jika stok di bawah nilai ini</small>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Lokasi Rak</label>
                            <input type="text" name="lokasi_rak" class="form-control" value="<?= old('lokasi_rak', $barang['lokasi_rak'] ?? '') ?>" placeholder="Contoh: A-01">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Keterangan</label>
                            <input type="text" name="keterangan" class="form-control" value="<?= old('keterangan', $barang['keterangan'] ?? '') ?>" placeholder="Keterangan tambahan (opsional)">
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Simpan
                        </button>
                        <a href="<?= base_url('barang') ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
