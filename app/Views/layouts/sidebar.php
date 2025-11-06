<nav id="sidebar" class="bg-white p-3 min-vh-100 border-end">

    <div class="mb-4 pb-2 border-bottom">
        <span class="fw-bold text-dark d-block">Dinas Pengendalian Penduduk</span>
    </div>

    <h6 class="text-uppercase text-secondary small fw-bold mt-4 mb-2">MENU</h6>

    <ul class="nav flex-column">

        <li class="nav-item mb-1">
            <a class="nav-link text-secondary py-2 px-3 rounded-3 <?= (strpos(service('uri')->getPath(), 'dashboard') !== false) ? 'sidebar-active' : '' ?>" href="<?= base_url('admin/dashboard') ?>">
                <i class="bi bi-grid-fill me-2"></i> Dashboard
            </a>
        </li>

        <li class="nav-item mb-1">
            <a class="nav-link text-secondary py-2 px-3 rounded-3 <?= (strpos(service('uri')->getPath(), 'absensi') !== false) ? 'sidebar-active' : '' ?>" href="<?= base_url('admin/absensi') ?>">
                <i class="bi bi-people-fill me-2"></i> Absensi Karyawan
            </a>
        </li>

        <li class="nav-item mb-1">
            <a class="nav-link text-secondary py-2 px-3 rounded-3 <?= (strpos(service('uri')->getPath(), 'pegawai') !== false) ? 'sidebar-active' : '' ?>" href="<?= base_url('admin/pegawai') ?>">
                <i class="bi bi-person-lines-fill me-2"></i> Data Karyawan
            </a>
        </li>

        <li class="nav-item mb-1">
            <a class="nav-link text-secondary py-2 px-3 rounded-3 <?= (strpos(service('uri')->getPath(), 'laporan') !== false) ? 'sidebar-active' : '' ?>" href="<?= base_url('laporan') ?>">
                <i class="bi bi-graph-up me-2"></i> Laporan
            </a>
        </li>

        <li class="nav-item mt-5 pt-3 border-top">
            <a class="nav-link text-secondary py-2 px-3 rounded-3" href="<?= base_url('auth/logout') ?>">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
        </li>
    </ul>
</nav>