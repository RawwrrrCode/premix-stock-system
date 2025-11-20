<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row">
  <div class="col-12">

    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <h3 class="card-title">Laporan Harian <?= esc($kategoriNama) ?></h3>
        </div>

        <div class="d-flex align-items-center">
          <!-- Tombol ganti kategori -->
          <div class="btn-group mr-3" role="group">
            <a href="<?= site_url('laporan/harian/premix?tanggal=' . $tanggal) ?>"
               class="btn btn-sm <?= $kategoriSlug === 'premix' ? 'btn-primary' : 'btn-outline-primary' ?>">
              Premix
            </a>
            <a href="<?= site_url('laporan/harian/filling?tanggal=' . $tanggal) ?>"
               class="btn btn-sm <?= $kategoriSlug === 'filling' ? 'btn-primary' : 'btn-outline-primary' ?>">
              Filling
            </a>
            <a href="<?= site_url('laporan/harian/fluffy?tanggal=' . $tanggal) ?>"
               class="btn btn-sm <?= $kategoriSlug === 'fluffy' ? 'btn-primary' : 'btn-outline-primary' ?>">
              Fluffy
            </a>
          </div>

          <!-- Filter tanggal -->
          <form class="form-inline" method="get"
                action="<?= site_url('laporan/harian/' . $kategoriSlug) ?>">
            <label class="mr-2">Tanggal</label>
            <input type="date" name="tanggal" class="form-control mr-2"
                   value="<?= esc($tanggal) ?>">
            <button type="submit" class="btn btn-primary btn-sm">Tampilkan</button>
             <a href="<?= site_url('laporan/harian-export-excel/' . $kategoriSlug . '?tanggal=' . $tanggal) ?>"
         class="btn btn-success btn-sm mr-1">
        Excel
      </a>
      <a href="<?= site_url('laporan/harian-export-pdf/' . $kategoriSlug . '?tanggal=' . $tanggal) ?>"
         class="btn btn-danger btn-sm">
        PDF
      </a>
          </form>
        </div>
      </div>

      <div class="card-body">

        <p><strong>Tanggal:</strong> <?= date('d-m-Y', strtotime($tanggal)) ?></p>

        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th style="width: 50px;">No</th>
              <th>Nama Produk</th>
              <th style="width: 100px;">Stok Awal</th>
              <th style="width: 100px;">Masuk</th>
              <th style="width: 100px;">Keluar</th>
              <th style="width: 100px;">Stok Akhir</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($rows)): ?>
              <?php $no = 1; foreach ($rows as $r): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= esc($r['nama_produk']) ?></td>
                <td><?= $r['stok_awal'] ?></td>
                <td><?= $r['masuk'] ?></td>
                <td><?= $r['keluar'] ?></td>
                <td><?= $r['stok_akhir'] ?></td>
              </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="text-center">Tidak ada data.</td>
              </tr>
            <?php endif; ?>
          </tbody>

          <?php if (!empty($rows)): ?>
          <tfoot>
            <tr>
              <th colspan="2" class="text-right">TOTAL</th>
              <th><?= $totalAwal ?></th>
              <th><?= $totalMasuk ?></th>
              <th><?= $totalKeluar ?></th>
              <th><?= $totalAkhir ?></th>
            </tr>
          </tfoot>
          <?php endif; ?>
        </table>

      </div>
    </div>

  </div>
</div>

<?= $this->endSection() ?>
