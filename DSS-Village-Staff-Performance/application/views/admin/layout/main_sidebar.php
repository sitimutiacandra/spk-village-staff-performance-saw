<!-- Brand Logo -->
<a href="<?= base_url() ?>dashboard" class="brand-link">
    <img src="<?= base_url() ?>assets/template/admin/dist/img/morotaii.jpeg" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
    <span class="brand-text font-weight-light">SPK Penilaian SAW</span>
</a>

<!-- Sidebar -->
<div class="sidebar">
    <!-- Sidebar user (optional) -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
            <img src="<?= base_url() ?>/assets/template/admin/dist/img/mutia.jpg" class="img-squere elevation-2" alt="User Image">
        </div>
        <div class="info">
            <a href="" class="d-block">Admin</a>
            <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
        </div>
    </div>

    <!-- SidebarSearch Form -->
    <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
            <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
            <div class="input-group-append">
                <button class="btn btn-sidebar">
                    <i class="fas fa-search fa-fw"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Sidebar Menu -->
    <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column">
            <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
            <li class="nav-item">
                <a href="<?= base_url() ?>dashboard" class="nav-link">
                    <i class="fas fa-home nav-icon"></i>
                    <p>Dashboard</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url() ?>user" class="nav-link">
                    <i class="fas fa-users nav-icon"></i>
                    <p>Data User</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url() ?>staff" class="nav-link">
                    <i class="fas fa-users nav-icon"></i>
                    <p>Data Staff</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url() ?>kriteria" class="nav-link">
                    <i class="fas fa-users nav-icon"></i>
                    <p>Kriteria</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url() ?>bobot" class="nav-link">
                    <i class="fas fa-inbox"></i>
                    <p>Bobot</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url() ?>kinerja" class="nav-link">
                    <i class="fas fa-inbox"></i>
                    <p>Kinerja</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url() ?>penilaian" class="nav-link">
                    <i class="fas fa-users nav-icon"></i>
                    <p>Penilaian</p>
                    </a>
            </li></li>
            <li class="nav-item">
                <a href="<?= base_url() ?>normalisasi" class="nav-link">
                    <i class="fas fa-inbox"></i>
                    <p>Normalisasi</p>
                </a>
            </li></li>
            <li class="nav-item">
                <a href="<?= base_url() ?>perhitungan" class="nav-link">
                    <i class="fas fa-inbox"></i>
                    <p>Perhitungan</p>
                </a>
            </li></li>
            <li class="nav-item">
                <a href="<?= base_url() ?>perangkingan" class="nav-link">
                    <i class="fas fa-inbox"></i>
                    <p>Perangkingan</p>
                </a>
            </li></li>
            <li class="nav-item">
                <a href="<?= base_url() ?>laporan" class="nav-link">
                    <i class="fas fa-inbox"></i>
                    <p>Laporan</p>
        </ul>
    </nav>
    <!-- /.sidebar-menu -->
</div>
<!-- /.sidebar -->