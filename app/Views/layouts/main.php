<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Dashboard') ?> - MAGER</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('css/style.css') ?>" rel="stylesheet">
</head>
<body>
    <div class="d-flex" id="wrapper">
        <div class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <img src="<?= base_url('img/logo-mager.png') ?>" alt="MAGER" class="sidebar-logo">
                <div>
                    <h5 class="mb-0">MAGER</h5>
                    <small>Manajemen Gudang</small>
                </div>
            </div>

            <nav class="sidebar-nav">
                <a href="<?= base_url('/') ?>" class="nav-link <?= uri_string() === '' ? 'active' : '' ?>">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>

                <div class="nav-section">Master Data</div>
                <a href="<?= base_url('barang') ?>" class="nav-link <?= str_starts_with(uri_string(), 'barang') ? 'active' : '' ?>">
                    <i class="bi bi-boxes"></i> Data Barang
                </a>
                <?php if (is_admin()): ?>
                <a href="<?= base_url('kategori') ?>" class="nav-link <?= str_starts_with(uri_string(), 'kategori') ? 'active' : '' ?>">
                    <i class="bi bi-tags"></i> Kategori
                </a>
                <?php endif; ?>

                <div class="nav-section">Logistik</div>
                <a href="<?= base_url('inbound') ?>" class="nav-link <?= str_starts_with(uri_string(), 'inbound') ? 'active' : '' ?>">
                    <i class="bi bi-box-arrow-in-down"></i> Barang Masuk
                </a>
                <a href="<?= base_url('outbound') ?>" class="nav-link <?= str_starts_with(uri_string(), 'outbound') ? 'active' : '' ?>">
                    <i class="bi bi-box-arrow-up"></i> Barang Keluar
                </a>

                <div class="nav-section">Laporan</div>
                <a href="<?= base_url('laporan') ?>" class="nav-link <?= uri_string() === 'laporan' ? 'active' : '' ?>">
                    <i class="bi bi-file-text"></i> Laporan
                </a>
                <a href="<?= base_url('laporan/stok-kritis') ?>" class="nav-link <?= uri_string() === 'laporan/stok-kritis' ? 'active' : '' ?>">
                    <i class="bi bi-exclamation-triangle"></i> Stok Kritis
                </a>
                <?php if (is_admin()): ?>
                <a href="<?= base_url('laporan/mutasi') ?>" class="nav-link <?= uri_string() === 'laporan/mutasi' ? 'active' : '' ?>">
                    <i class="bi bi-arrow-left-right"></i> Mutasi Barang
                </a>
                <?php endif; ?>

                <?php if (is_admin()): ?>
                <div class="nav-section">Export Data</div>
                <a href="<?= base_url('export/excel') ?>" class="nav-link export-link" title="3 sheet: Barang, Masuk, Keluar">
                    <i class="bi bi-file-earmark-excel"></i> Excel Lengkap
                </a>
                <a href="<?= base_url('export/pdf') ?>" class="nav-link export-link" title="Barang + Masuk + Keluar">
                    <i class="bi bi-file-earmark-pdf"></i> PDF Lengkap
                </a>
                <a href="<?= base_url('export/excel/masuk') ?>" class="nav-link export-link">
                    <i class="bi bi-box-arrow-in-down"></i> Excel Barang Masuk
                </a>
                <a href="<?= base_url('export/excel/keluar') ?>" class="nav-link export-link">
                    <i class="bi bi-box-arrow-up"></i> Excel Barang Keluar
                </a>
                <div class="nav-section">Admin</div>
                <a href="<?= base_url('users') ?>" class="nav-link <?= str_starts_with(uri_string(), 'users') ? 'active' : '' ?>">
                    <i class="bi bi-people"></i> Pengguna
                </a>
                <?php endif; ?>
            </nav>

            <div class="sidebar-footer">
                <small>&copy; <?= date('Y') ?> MAGER System</small>
            </div>
        </div>

        <div class="main-content flex-grow-1">
            <nav class="topbar d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-link text-dark d-lg-none" id="sidebarToggle">
                        <i class="bi bi-list fs-4"></i>
                    </button>
                    <h4 class="mb-0 page-title"><?= esc($title ?? 'Dashboard') ?></h4>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="badge bg-primary-subtle text-primary d-none d-md-inline">
                        <i class="bi bi-calendar3"></i> <?= date('d M Y') ?>
                    </span>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i>
                            <?= esc(session()->get('nama')) ?>
                            <span class="badge bg-<?= is_admin() ? 'danger' : 'info' ?> ms-1"><?= is_admin() ? 'Admin' : 'Operator' ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text small text-muted"><?= esc(session()->get('username')) ?></span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= base_url('logout') ?>"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                        </ul>
                    </div>
                </div>
            </nav>

            <div class="content-area">
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0"><?php foreach (session()->getFlashdata('errors') as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?></ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?= $this->renderSection('content') ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
    (function () {
        var SELECTOR = '.positive-input, .qty-input';

        function parseNum(v) {
            if (v === '' || v === null || v === undefined) return null;
            var n = Number(v);
            return Number.isFinite(n) ? n : null;
        }

        function getMin(input) {
            var m = parseFloat(input.getAttribute('min'));
            return Number.isFinite(m) && m > 0 ? m : 1;
        }

        function getLabel(input) {
            if (input.dataset.label) return input.dataset.label;
            var col = input.closest('[class*="col-"], td');
            if (col) {
                var lbl = col.querySelector('.form-label');
                if (lbl) return lbl.textContent.replace(/\(min\.\s*\d+\)/gi, '').trim();
            }
            return 'Nilai';
        }

        function getWrap(input) {
            return input.closest('.positive-field, .qty-field') || input.parentElement;
        }

        function clearErr(input) {
            input.classList.remove('is-invalid');
            var w = getWrap(input);
            w.querySelectorAll('.positive-error').forEach(function (e) { e.remove(); });
        }

        function showErr(input) {
            clearErr(input);
            var val = parseNum(input.value);
            var min = getMin(input);
            var label = getLabel(input);
            var msg = val === 0
                ? label + ' tidak boleh 0. Silakan isi ulang, minimum ' + min + '.'
                : label + ' wajib diisi minimal ' + min + '. Nilai 0 tidak diperbolehkan.';
            var div = document.createElement('div');
            div.className = 'invalid-feedback positive-error d-block';
            div.textContent = msg;
            input.classList.add('is-invalid');
            getWrap(input).appendChild(div);
        }

        function isInvalid(input) {
            var val = parseNum(input.value);
            var min = getMin(input);
            return val === null || val < min;
        }

        function clearAlert(form) {
            var a = form.querySelector('.positive-input-alert');
            if (a) a.remove();
        }

        function showAlert(form) {
            clearAlert(form);
            var a = document.createElement('div');
            a.className = 'alert alert-danger positive-input-alert mb-3';
            a.innerHTML = '<i class="bi bi-exclamation-triangle me-2"></i>Terdapat input bernilai <strong>0</strong> atau kosong. Silakan isi ulang dengan nilai minimal <strong>1</strong>.';
            form.insertBefore(a, form.firstChild);
        }

        window.magerValidateForm = function (form) {
            if (!form) return false;
            var inputs = form.querySelectorAll(SELECTOR);
            var firstBad = null;
            inputs.forEach(function (input) {
                if (isInvalid(input)) {
                    showErr(input);
                    if (!firstBad) firstBad = input;
                } else {
                    clearErr(input);
                }
            });
            if (firstBad) {
                clearAlert(form);
                showAlert(form);
                firstBad.focus();
                firstBad.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return false;
            }
            clearAlert(form);
            return true;
        };

        document.addEventListener('input', function (e) {
            if (!e.target.matches(SELECTOR)) return;
            if (isInvalid(e.target)) showErr(e.target);
            else clearErr(e.target);
        }, true);

        document.addEventListener('blur', function (e) {
            if (!e.target.matches(SELECTOR)) return;
            if (isInvalid(e.target)) showErr(e.target);
        }, true);

        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (!(form instanceof HTMLFormElement)) return;
            if (!form.querySelector(SELECTOR)) return;
            if (!window.magerValidateForm(form)) {
                e.preventDefault();
                e.stopImmediatePropagation();
            }
        }, true);
    })();
    </script>
    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', () => {
            document.getElementById('sidebar').classList.toggle('show');
        });
    </script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
