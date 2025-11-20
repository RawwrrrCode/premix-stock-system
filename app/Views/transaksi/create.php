<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Input Transaksi Stok</h3>
      </div>

      <div class="card-body">

        <?php if (session()->getFlashdata('error')): ?>
          <div class="alert alert-danger">
            <?= session()->getFlashdata('error') ?>
          </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')): ?>
          <div class="alert alert-danger">
            <ul>
              <?php foreach(session()->getFlashdata('errors') as $err): ?>
                <li><?= esc($err) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form action="<?= site_url('transaksi/store') ?>" method="post">
          <?= csrf_field() ?>

          <div class="mb-3">
            <label>Produk</label>
            <select name="id_produk" class="form-control">
              <option value="">-- Pilih Produk --</option>
              <?php foreach ($produk as $p): ?>
                <option value="<?= $p['id_produk'] ?>" <?= old('id_produk') == $p['id_produk'] ? 'selected' : '' ?>>
                  <?= esc($p['nama_produk']) ?> (<?= esc($p['nama_kategori']) ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label>Jenis Transaksi</label>
            <select name="tipe" class="form-control">
              <option value="masuk"  <?= old('tipe') === 'masuk' ? 'selected' : '' ?>>Stok Masuk</option>
              <option value="keluar" <?= old('tipe') === 'keluar' ? 'selected' : '' ?>>Stok Keluar</option>
            </select>
          </div>

          <div class="mb-3">
            <label>Qty</label>
            <input type="number" name="qty" class="form-control" value="<?= old('qty', 1) ?>">
          </div>

          <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control"
                   value="<?= old('tanggal', date('Y-m-d')) ?>">
          </div>

          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="<?= site_url('transaksi') ?>" class="btn btn-secondary">Kembali</a>
        </form>

      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
