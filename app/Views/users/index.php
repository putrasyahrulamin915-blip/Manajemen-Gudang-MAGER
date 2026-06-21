<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between mb-4">
    <p class="text-muted mb-0">Kelola akun pengguna dan hak akses</p>
    <a href="<?= base_url('users/tambah') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Pengguna</a>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card-custom p-3">
            <h6><span class="badge bg-danger">Admin</span> Manajer</h6>
            <small class="text-muted">Akses penuh: laporan, master data, export, hapus data, kelola pengguna</small>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card-custom p-3">
            <h6><span class="badge bg-info">Operator</span> Staf Gudang</h6>
            <small class="text-muted">Input barang masuk, picking/packing, lihat posisi rak. Tidak bisa edit master data & laporan mutasi</small>
        </div>
    </div>
</div>

<div class="card-custom">
    <div class="card-body p-0">
        <table class="table table-custom">
            <thead><tr><th>Nama</th><th>Username</th><th>Email</th><th>Role</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td><strong><?= esc($u['nama']) ?></strong></td>
                    <td><?= esc($u['username']) ?></td>
                    <td><?= esc($u['email']) ?></td>
                    <td><span class="badge bg-<?= $u['role'] === 'admin' ? 'danger' : 'info' ?>"><?= ucfirst($u['role']) ?></span></td>
                    <td>
                        <a href="<?= base_url('users/edit/' . $u['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <?php if ($u['id'] != session()->get('user_id')): ?>
                        <a href="<?= base_url('users/hapus/' . $u['id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus pengguna ini?')"><i class="bi bi-trash"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
