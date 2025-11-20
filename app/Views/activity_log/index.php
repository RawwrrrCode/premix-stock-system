<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Log Aktivitas User (100 terakhir)</h3>
      </div>
      <div class="card-body">
        <table class="table table-bordered table-striped table-sm">
          <thead>
            <tr>
              <th style="width: 50px;">No</th>
              <th>Waktu</th>
              <th>User</th>
              <th>Aktivitas</th>
              <th>Deskripsi</th>
              <th>IP Address</th>
              <th>User Agent</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($logs)): ?>
              <?php $no = 1; foreach ($logs as $log): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= $log['created_at'] ?></td>
                <td>
                  <?php
                    $uid = $log['id_user'];
                    echo isset($userMap[$uid]) ? esc($userMap[$uid]) : '-';
                  ?>
                </td>
                <td><?= esc($log['aktivitas']) ?></td>
                <td><?= esc($log['deskripsi']) ?></td>
                <td><?= esc($log['ip_address']) ?></td>
                <td><?= esc($log['user_agent']) ?></td>
              </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" class="text-center">Belum ada aktivitas.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
