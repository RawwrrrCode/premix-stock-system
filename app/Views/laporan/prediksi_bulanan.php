<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Prediksi Keluar Bulanan</h3>

        <form class="form-inline" method="get" action="<?= site_url('laporan/prediksi-bulanan') ?>">
          <label class="mr-2">Periode Target</label>
          <input type="month" name="periode" class="form-control mr-2"
                 value="<?= esc($periodeTarget) ?>">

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
          $namaTarget  = date('F Y', strtotime($periodeTarget . '-01'));
          $periodeHist = date('M Y', strtotime($historyStart)) . ' - ' .
                         date('M Y', strtotime($historyEnd));
        ?>
        <p>
          <strong>Periode Target:</strong> <?= $namaTarget ?><br>
          <strong>Data Historis:</strong> <?= $periodeHist ?> (3 bulan terakhir)
        </p>

        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th style="width:50px;">No</th>
              <th>Nama Produk</th>
              <th style="width:150px;">Kategori</th>
              <th style="width:120px;">Total 3 Bulan</th>
              <th style="width:120px;">Rata-rata / Bulan</th>
              <th style="width:120px;">Prediksi Bulan Target</th>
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
                <td>
                  <?php
                    $jmlBulan = (int)$r['jml_bulan'];
                    $avg = $jmlBulan > 0 ? round($r['total_keluar'] / $jmlBulan) : 0;
                    echo $avg;
                  ?>
                </td>
                <td><?= (int)$r['prediksi'] ?></td>
              </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="text-center">Belum ada cukup data untuk prediksi.</td>
              </tr>
            <?php endif; ?>
          </tbody>

          <?php if (!empty($rows)): ?>
          <tfoot>
            <tr>
              <th colspan="5" class="text-right">TOTAL PREDIKSI</th>
              <th><?= $totalPrediksi ?></th>
            </tr>
          </tfoot>
          <?php endif; ?>
        </table>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
