<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        // Cek role dari session
        $role = session()->get('role');

        if ($role === 'admin') {
            return $this->adminDashboard();
        }

        // default: user
        return $this->userDashboard();
    }

    private function adminDashboard()
{
    $db = \Config\Database::connect();

    // ====== REKAP KELUAR BULAN INI (seperti sebelumnya) ======
    $year  = date('Y');
    $month = date('m');

    $rekapRows = $db->table('transaksi t')
        ->select('k.nama_kategori, SUM(t.stok_keluar) AS total_keluar')
        ->join('produk p', 'p.id_produk = t.id_produk')
        ->join('kategori_produk k', 'k.id_kategori = p.id_kategori', 'left')
        ->where('YEAR(t.tanggal)', $year)
        ->where('MONTH(t.tanggal)', $month)
        ->groupBy('k.nama_kategori')
        ->orderBy('k.nama_kategori', 'ASC')
        ->get()
        ->getResultArray();

    $labels = [];
    $data   = [];
    $totalKeluarBulanIni = 0;

    foreach ($rekapRows as $row) {
        $labels[] = $row['nama_kategori'] ?: 'Tanpa Kategori';
        $val      = (int) $row['total_keluar'];
        $data[]   = $val;
        $totalKeluarBulanIni += $val;
    }

    $chartLabels = json_encode($labels);
    $chartData   = json_encode($data);

    // ====== PREDIKSI BULAN DEPAN (seperti sebelumnya) ======
    $targetDate      = new \DateTime('first day of next month');
    $targetStartStr  = $targetDate->format('Y-m-01');

    $historyStart    = (clone $targetDate)->modify('-3 months');
    $historyStartStr = $historyStart->format('Y-m-01');

    $predRow = $db->table('transaksi t')
        ->select("
            SUM(t.stok_keluar) AS total_keluar,
            COUNT(DISTINCT DATE_FORMAT(t.tanggal, '%Y-%m')) AS jml_bulan
        ")
        ->where('t.tanggal >=', $historyStartStr)
        ->where('t.tanggal <',  $targetStartStr)
        ->get()
        ->getRowArray();

    $prediksiTotal = 0;
    if ($predRow && (int)$predRow['jml_bulan'] > 0) {
        $prediksiTotal = (int) round($predRow['total_keluar'] / $predRow['jml_bulan']);
    }

    // ====== DATA STOK MENIPIS ======
    $stokMenipis = $db->table('produk p')
        ->select('p.nama_produk, p.stok, p.stok_minimum, k.nama_kategori')
        ->join('kategori_produk k', 'k.id_kategori = p.id_kategori', 'left')
        ->where('p.stok_minimum >', 0)
        ->where('p.stok <= p.stok_minimum')
        ->orderBy('p.stok', 'ASC')
        ->get()
        ->getResultArray();

    $jumlahStokMenipis = count($stokMenipis);

    $dataView = [
        'title'               => 'Dashboard',
        'chartLabels'         => $chartLabels,
        'chartData'           => $chartData,
        'totalKeluarBulanIni' => $totalKeluarBulanIni,
        'prediksiBulanDepan'  => $prediksiTotal,
        'namaBulanIni'        => date('F Y'),
        'namaBulanDepan'      => $targetDate->format('F Y'),
        'stokMenipis'         => $stokMenipis,
        'jumlahStokMenipis'   => $jumlahStokMenipis,
    ];

    return view('dashboard/admin', $dataView);
}


    private function userDashboard()
    {
        $db    = \Config\Database::connect();
        $today = date('Y-m-d');

        // total transaksi & total keluar hari ini
        $row = $db->table('transaksi')
            ->select('COUNT(*) AS jml, SUM(stok_keluar) AS total_keluar')
            ->where('tanggal', $today)
            ->get()
            ->getRowArray();

        $totalTransHariIni  = $row ? (int)$row['jml'] : 0;
        $totalKeluarHariIni = $row && $row['total_keluar'] !== null ? (int)$row['total_keluar'] : 0;

        // 10 transaksi terbaru
        $recent = $db->table('transaksi t')
            ->select('t.*, p.nama_produk')
            ->join('produk p', 'p.id_produk = t.id_produk')
            ->orderBy('t.tanggal', 'DESC')
            ->orderBy('t.id_transaksi', 'DESC')
            ->limit(10)
            ->get()
            ->getResultArray();

        $dataView = [
            'title'               => 'Dashboard',
            'today'               => $today,
            'totalTransHariIni'   => $totalTransHariIni,
            'totalKeluarHariIni'  => $totalKeluarHariIni,
            'recentTrans'         => $recent,
        ];

        return view('dashboard/user', $dataView);
    }
}
