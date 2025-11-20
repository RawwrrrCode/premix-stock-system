<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row">
  <!-- CARD TOTAL KELUAR BULAN INI -->
  <div class="col-md-6">
    <div class="small-box bg-info">
      <div class="inner">
        <h3><?= $totalKeluarBulanIni ?></h3>
        <p>Total Keluar Bulan Ini (<?= esc($namaBulanIni) ?>)</p>
      </div>
      <div class="icon">
        <i class="fas fa-arrow-up"></i>
      </div>
      <a href="<?= site_url('laporan/bulanan?periode=' . date('Y-m')) ?>" class="small-box-footer">
        Lihat Rekap Bulanan <i class="fas fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>

  <!-- CARD PREDIKSI BULAN DEPAN -->
  <div class="col-md-6">
    <div class="small-box bg-success">
      <div class="inner">
        <h3><?= $prediksiBulanDepan ?></h3>
        <p>Prediksi Keluar Bulan Depan (<?= esc($namaBulanDepan) ?>)</p>
      </div>
      <div class="icon">
        <i class="fas fa-chart-line"></i>
      </div>
      <a href="<?= site_url('laporan/prediksi-bulanan') ?>" class="small-box-footer">
        Detail Prediksi <i class="fas fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>
</div>

<div class="row">
  <!-- small-box total keluar & prediksi yang sudah ada -->
  ... (punya kamu sekarang) ...
</div>

<div class="row">
  <div class="col-12">
    <div class="alert <?= $jumlahStokMenipis > 0 ? 'alert-danger' : 'alert-success' ?>">
      <?php if ($jumlahStokMenipis > 0): ?>
        🔔 Ada <strong><?= $jumlahStokMenipis ?></strong> produk dengan stok menipis.
      <?php else: ?>
        ✅ Tidak ada produk dengan stok menipis.
      <?php endif; ?>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Rekap Keluar Bulanan per Kategori (<?= esc($namaBulanIni) ?>)</h3>
      </div>
      <div class="card-body">
        ... (canvas chart ReKap Bulanan yang sudah ada) ...
      </div>
    </div>
  </div>
</div>

<?php if ($jumlahStokMenipis > 0): ?>
<div class="row">
  <div class="col-12">
    <div class="card card-danger">
      <div class="card-header">
        <h3 class="card-title">Produk dengan Stok Menipis</h3>
      </div>
      <div class="card-body">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th style="width:50px;">No</th>
              <th>Nama Produk</th>
              <th>Kategori</th>
              <th style="width:100px;">Stok</th>
              <th style="width:120px;">Stok Minimum</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach ($stokMenipis as $p): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= esc($p['nama_produk']) ?></td>
              <td><?= esc($p['nama_kategori']) ?></td>
              <td><?= (int)$p['stok'] ?></td>
              <td><?= (int)$p['stok_minimum'] ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>


<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Rekap Keluar Bulanan per Kategori (<?= esc($namaBulanIni) ?>)</h3>
      </div>
      <div class="card-body">
        <?php if (!empty(json_decode($chartLabels, true))): ?>
          <canvas id="chartRekapBulanan"></canvas>
        <?php else: ?>
          <p>Belum ada transaksi keluar bulan ini.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- Script Chart.js -->
<script src="<?= base_url('adminlte/plugins/chart.js/Chart.min.js') ?>"></script>
<script>
  <?php if (!empty(json_decode($chartLabels, true))): ?>
  var ctx = document.getElementById('chartRekapBulanan').getContext('2d');
  var chartRekap = new Chart(ctx, {
      type: 'bar',
      data: {
          labels: <?= $chartLabels ?>,
          datasets: [{
              label: 'Total Keluar',
              data: <?= $chartData ?>,
              backgroundColor: 'rgba(54, 162, 235, 0.5)',
              borderColor: 'rgba(54, 162, 235, 1)',
              borderWidth: 1
          }]
      },
      options: {
          responsive: true,
          scales: {
              yAxes: [{
                  ticks: {
                      beginAtZero: true
                  }
              }]
          }
      }
  });
  <?php endif; ?>
</script>

<?= $this->endSection() ?>
