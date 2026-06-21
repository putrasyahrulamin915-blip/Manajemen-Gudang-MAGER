<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card-custom">
            <div class="card-header">
                <i class="bi bi-<?= isset($kategori) ? 'pencil' : 'plus-circle' ?> me-2"></i>
                <?= isset($kategori) ? 'Edit Kategori' : 'Tambah Kategori Baru' ?>
            </div>
            <div class="card-body">
                <form action="<?= isset($kategori) ? base_url('kategori/update/' . $kategori['id']) : base_url('kategori/simpan') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control" value="<?= old('nama_kategori', $kategori['nama_kategori'] ?? '') ?>" placeholder="Contoh: Elektronik" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi kategori (opsional)"><?= old('deskripsi', $kategori['deskripsi'] ?? '') ?></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Simpan
                        </button>
                        <a href="<?= base_url('kategori') ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
