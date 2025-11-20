<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row">
  <!-- CARD 1: Transaksi hari ini -->
  <div class="col-md-6">
    <div class="small-box bg-info">
      <div class="inner">
        <h3><?= $totalTransHariIni ?></h3>
        <p>Transaksi Hari Ini (<?= date('d-m-Y', strtotime($today)) ?>)</p>
      </div>
      <div class="icon">
        <i class="fas fa-exchange-alt"></i>
      </div>
      <a href="<?= site_url('transaksi/create') ?>" class="small-box-footer">
        Input Transaksi Baru <i class="fas fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>

  <!-- CARD 2: Total keluar hari ini -->
  <div class="col-md-6">
    <div class="small-box bg-warning">
      <div class="inner">
        <h3><?= $totalKeluarHariIni ?></h3>
        <p>Total Keluar Hari Ini</p>
      </div>
      <div class="icon">
        <i class="fas fa-arrow-up"></i>
      </div>
      <a href="<?= site_url('transaksi') ?>" class="small-box-footer">
        Lihat Semua Transaksi <i class="fas fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">10 Transaksi Terbaru</h3>
      </div>
      <div class="card-body">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th style="width: 50px;">No</th>
              <th>Tanggal</th>
              <th>Produk</th>
              <th>Masuk</th>
              <th>Keluar</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($recentTrans)): ?>
              <?php $no = 1; foreach ($recentTrans as $t): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= date('d-m-Y', strtotime($t['tanggal'])) ?></td>
                <td><?= esc($t['nama_produk']) ?></td>
                <td><?= (int)$t['stok_masuk'] ?></td>
                <td><?= (int)$t['stok_keluar'] ?></td>
              </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="5" class="text-center">Belum ada transaksi.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
