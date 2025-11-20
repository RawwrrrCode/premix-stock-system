<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Edit Produk</h3>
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

        <form action="<?= site_url('produk/update/' . $produk['id_produk']) ?>" method="post">
          <?= csrf_field() ?>

          <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="nama_produk" class="form-control"
                   value="<?= old('nama_produk', $produk['nama_produk']) ?>">
          </div>

          <div class="mb-3">
            <label>Kategori</label>
            <select name="id_kategori" class="form-control">
              <option value="">-- Pilih Kategori --</option>
              <?php foreach ($kategori as $k): ?>
                <option value="<?= $k['id_kategori'] ?>"
                  <?= old('id_kategori', $produk['id_kategori']) == $k['id_kategori'] ? 'selected' : '' ?>>
                  <?= esc($k['nama_kategori']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

         <div class="mb-3">
  <label>Stok Saat Ini</label>
  <input type="number" class="form-control" value="<?= $produk['stok'] ?>" readonly>
  <small class="form-text text-muted">
    Stok hanya bisa berubah dari transaksi masuk/keluar, bukan dari form ini.
  </small>
</div>

<div class="mb-3">
  <label>Stok Minimum (untuk notifikasi)</label>
  <input type="number" name="stok_minimum" class="form-control"
         value="<?= old('stok_minimum', $produk['stok_minimum'] ?? 0) ?>">
  <small class="form-text text-muted">
    Jika stok saat ini &le; stok minimum, produk akan muncul di notifikasi dashboard.
  </small>
</div>


          <button type="submit" class="btn btn-primary">Update</button>
          <a href="<?= site_url('produk') ?>" class="btn btn-secondary">Kembali</a>
        </form>

      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
