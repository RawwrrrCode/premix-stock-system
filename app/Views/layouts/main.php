<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title><?= esc($title ?? 'Sistem Premix') ?></title>

  <link rel="stylesheet" href="<?= base_url('adminlte/plugins/fontawesome-free/css/all.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('adminlte/dist/css/adminlte.min.css') ?>">
</head>

<body class="hold-transition sidebar-mini">
  <div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
      <ul class="navbar-nav ml-auto">
        <li class="nav-item">
          <a href="<?= site_url('logout') ?>" class="nav-link">Logout</a>
        </li>
      </ul>
    </nav>

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
      <a href="<?= site_url('dashboard') ?>" class="brand-link">
        <span class="brand-text font-weight-light">Premix System</span>
      </a>

      <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
          <div class="info">
            <a href="#" class="d-block">
              <?= esc(session()->get('full_name')) ?> (<?= esc(session()->get('role')) ?>)
            </a>
          </div>
        </div>

        <nav class="mt-2">
          <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
            <li class="nav-item">
              <a href="<?= site_url('dashboard') ?>" class="nav-link">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p>Dashboard</p>
              </a>
            </li>

            <?php if (session()->get('role') === 'admin'): ?>
              <li class="nav-item">
                <a href="<?= site_url('produk') ?>" class="nav-link">
                  <i class="nav-icon fas fa-box"></i>
                  <p>Master Produk</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?= site_url('laporan/harian') ?>" class="nav-link">
                  <i class="nav-icon fas fa-file-alt"></i>
                  <p>Laporan Harian</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?= site_url('laporan/bulanan') ?>" class="nav-link">
                  <i class="nav-icon fas fa-chart-bar"></i>
                  <p>Rekap Bulanan</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="<?= site_url('laporan/prediksi-bulanan') ?>" class="nav-link">
                  <i class="nav-icon fas fa-chart-line"></i>
                  <p>Prediksi Bulanan</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="<?= site_url('activity-log') ?>" class="nav-link">
                  <i class="nav-icon fas fa-list"></i>
                  <p>Log Aktivitas</p>
                </a>
              </li>

            <?php endif; ?>

            <li class="nav-item">
              <a href="<?= site_url('transaksi') ?>" class="nav-link">
                <i class="nav-icon fas fa-exchange-alt"></i>
                <p>Transaksi Stok</p>
              </a>
            </li>

          </ul>
        </nav>
      </div>
    </aside>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      <section class="content pt-3">
        <div class="container-fluid">
          <?= $this->renderSection('content') ?>
        </div>
      </section>
    </div>

    <footer class="main-footer text-sm text-center">
      <strong>&copy; <?= date('Y') ?> PT Mimosa Tarte Indonesia.</strong>
    </footer>
  </div>

  <script src="<?= base_url('adminlte/plugins/jquery/jquery.min.js') ?>"></script>
  <script src="<?= base_url('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
  <script src="<?= base_url('adminlte/dist/js/adminlte.min.js') ?>"></script>
</body>

</html>