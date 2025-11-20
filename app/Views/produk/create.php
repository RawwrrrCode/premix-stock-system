<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Tambah Produk</h3>
      </div>
      <div class="card-body">

        <?php if (session()->getFlashdata('errors')): ?>
          <div class="alert alert-danger">
            <ul>
              <?php foreach(session()->getFlashdata('errors') as $err): ?>
                <li><?= esc($err) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form action="<?= site_url('produk/store') ?>" method="post">
          <?= csrf_field() ?>

          <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="nama_produk" class="form-control"
                   value="<?= old('nama_produk') ?>">
          </div>

          <div class="mb-3">
            <label>Kategori</label>
            <select name="id_kategori" class="form-control">
              <option value="">-- Pilih Kategori --</option>
              <?php foreach ($kategori as $k): ?>
                <option value="<?= $k['id_kategori'] ?>"
                  <?= old('id_kategori') == $k['id_kategori'] ? 'selected' : '' ?>>
                  <?= esc($k['nama_kategori']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
  <label>Stok Minimum (untuk notifikasi)</label>
  <input type="number" name="stok_minimum" class="form-control"
         value="<?= old('stok_minimum', 0) ?>">
  <small class="form-text text-muted">
    Jika 0, produk ini tidak akan ikut notifikasi stok menipis.
  </small>
</div>


          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="<?= site_url('produk') ?>" class="btn btn-secondary">Kembali</a>
        </form>

      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
