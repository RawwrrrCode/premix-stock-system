<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Rekap Keluar Bulanan</h3>

        <form class="form-inline" method="get" action="<?= site_url('laporan/bulanan') ?>">
          <label class="mr-2">Periode</label>
          <input type="month" name="periode" class="form-control mr-2"
                 value="<?= esc($periode) ?>">

          <label class="mr-2">Kategori</label>
          <select name="kategori" class="form-control mr-2">
            <option value="all">Semua</option>
            <?php foreach ($listKategori as $k): ?>
              <option value="<?= esc($k['nama_kategori']) ?>"
                <?= $kategori === $k['nama_kategori'] ? 'selected' : '' ?>>
                <?= esc($k['nama_kategori']) ?>
              </option>
            <?php endforeach; ?>
          </select>

          <button type="submit" class="btn btn-primary btn-sm">Tampilkan</button>
        </form>
      </div>

      <div class="card-body">
        <?php
          [$y, $m] = explode('-', $periode);
          $namaBulan = date('F Y', strtotime($periode . '-01'));
        ?>
        <p><strong>Periode:</strong> <?= $namaBulan ?></p>

        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th style="width:50px;">No</th>
              <th>Nama Produk</th>
              <th style="width:150px;">Kategori</th>
              <th style="width:120px;">Total Keluar</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($rows)): ?>
              <?php $no = 1; foreach ($rows as $r): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= esc($r['nama_produk']) ?></td>
                <td><?= esc($r['nama_kategori']) ?></td>
                <td><?= (int)$r['total_keluar'] ?></td>
              </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="4" class="text-center">Tidak ada data.</td>
              </tr>
            <?php endif; ?>
          </tbody>
          <?php if (!empty($rows)): ?>
          <tfoot>
            <tr>
              <th colspan="3" class="text-right">TOTAL KELUAR</th>
              <th><?= $totalKeluar ?></th>
            </tr>
          </tfoot>
          <?php endif; ?>
        </table>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
