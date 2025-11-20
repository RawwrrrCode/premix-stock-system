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
        <h3 class="card-title">Data Produk</h3>
        <a href="<?= site_url('produk/create') ?>" class="btn btn-primary btn-sm">
          <i class="fas fa-plus"></i> Tambah Produk
        </a>
      </div>

      <div class="card-body">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th style="width: 50px;">No</th>
              <th>Nama Produk</th>
              <th>Kategori</th>
              <th style="width: 150px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($produk)): ?>
              <?php $no = 1; foreach ($produk as $p): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= esc($p['nama_produk']) ?></td>
                <td><?= esc($p['nama_kategori']) ?></td>
                <td>
                  <a href="<?= site_url('produk/edit/' . $p['id_produk']) ?>" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i>
                  </a>

                  <form action="<?= site_url('produk/delete/' . $p['id_produk']) ?>" method="post" class="d-inline"
                        onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger btn-sm">
                      <i class="fas fa-trash"></i>
                    </button>
                  </form>
                </td>
              </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="5" class="text-center">Belum ada data produk.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
