<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row">
  <div class="col-12">

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success">
        <?= session()->getFlashdata('success') ?>
      </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger">
        <?= session()->getFlashdata('error') ?>
      </div>
    <?php endif; ?>

    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Transaksi Stok Terakhir</h3>
        <?php if (session()->get('role') === 'user'): ?>
          <a href="<?= site_url('transaksi/create') ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Input Transaksi
          </a>
        <?php endif; ?>
      </div>

      <div class="card-body">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th style="width: 60px;">No</th>
              <th>Tanggal</th>
              <th>Produk</th>
              <th>Jenis</th>
              <th style="width: 80px;">Qty</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($transaksi)): ?>
              <?php $no = 1; foreach ($transaksi as $t): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= esc($t['tanggal']) ?></td>
                <td><?= esc($t['nama_produk']) ?></td>
                <td>
                  <?php if ($t['stok_masuk'] > 0): ?>
                    <span class="badge badge-success">Masuk</span>
                  <?php else: ?>
                    <span class="badge badge-danger">Keluar</span>
                  <?php endif; ?>
                </td>
                <td>
                  <?= $t['stok_masuk'] > 0 ? $t['stok_masuk'] : $t['stok_keluar'] ?>
                </td>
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
