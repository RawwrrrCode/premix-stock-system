<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProdukModel;
use App\Models\TransaksiModel;
use App\Models\KategoriModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Dompdf\Dompdf;



class Laporan extends BaseController
{
   public function harian($kategoriSlug = 'premix')
{
    if (session()->get('role') !== 'admin') {
        return redirect()->to('/dashboard')->with('error', 'Anda tidak punya akses ke laporan harian.');
    }

    // mapping slug URL -> nama kategori di DB
    $kategoriMap = [
        'premix'  => 'Premix',
        'filling' => 'Filling',
        'fluffy'  => 'Fluffy',
    ];

    if (!isset($kategoriMap[$kategoriSlug])) {
        // kalau kategori tidak dikenal, balikin ke premix
        return redirect()->to('/laporan/harian/premix');
    }

    $kategoriNama = $kategoriMap[$kategoriSlug];

    $tanggal = $this->request->getGet('tanggal');
    if (!$tanggal) {
        $tanggal = date('Y-m-d');
    }

    $db = \Config\Database::connect();

    // 1) produk berdasarkan kategori
    $produkKategori = $db->table('produk p')
        ->select('p.id_produk, p.nama_produk, k.nama_kategori')
        ->join('kategori_produk k', 'k.id_kategori = p.id_kategori')
        ->where('k.nama_kategori', $kategoriNama)
        ->orderBy('p.nama_produk', 'ASC')
        ->get()
        ->getResultArray();

    // 2) saldo sebelum tanggal
    $beforeRows = $db->table('transaksi t')
        ->select('t.id_produk, SUM(t.stok_masuk - t.stok_keluar) AS saldo')
        ->join('produk p', 'p.id_produk = t.id_produk')
        ->join('kategori_produk k', 'k.id_kategori = p.id_kategori')
        ->where('k.nama_kategori', $kategoriNama)
        ->where('t.tanggal <', $tanggal)
        ->groupBy('t.id_produk')
        ->get()
        ->getResultArray();

    $beforeMap = [];
    foreach ($beforeRows as $row) {
        $beforeMap[$row['id_produk']] = (int) $row['saldo'];
    }

    // 3) transaksi hari ini
    $todayRows = $db->table('transaksi t')
        ->select('t.id_produk, SUM(t.stok_masuk) AS masuk, SUM(t.stok_keluar) AS keluar')
        ->join('produk p', 'p.id_produk = t.id_produk')
        ->join('kategori_produk k', 'k.id_kategori = p.id_kategori')
        ->where('k.nama_kategori', $kategoriNama)
        ->where('t.tanggal', $tanggal)
        ->groupBy('t.id_produk')
        ->get()
        ->getResultArray();

    $todayMap = [];
    foreach ($todayRows as $row) {
        $todayMap[$row['id_produk']] = [
            'masuk'  => (int) $row['masuk'],
            'keluar' => (int) $row['keluar'],
        ];
    }

    // 4) susun per produk
    $rows        = [];
    $totalAwal   = 0;
    $totalMasuk  = 0;
    $totalKeluar = 0;
    $totalAkhir  = 0;

    foreach ($produkKategori as $p) {
        $id        = $p['id_produk'];
        $stokAwal  = $beforeMap[$id]           ?? 0;
        $masuk     = $todayMap[$id]['masuk']   ?? 0;
        $keluar    = $todayMap[$id]['keluar']  ?? 0;
        $stokAkhir = $stokAwal + $masuk - $keluar;

        $rows[] = [
            'nama_produk' => $p['nama_produk'],
            'stok_awal'   => $stokAwal,
            'masuk'       => $masuk,
            'keluar'      => $keluar,
            'stok_akhir'  => $stokAkhir,
        ];

        $totalAwal   += $stokAwal;
        $totalMasuk  += $masuk;
        $totalKeluar += $keluar;
        $totalAkhir  += $stokAkhir;
    }

    $data = [
        'title'        => 'Laporan Harian ' . $kategoriNama,
        'tanggal'      => $tanggal,
        'rows'         => $rows,
        'totalAwal'    => $totalAwal,
        'totalMasuk'   => $totalMasuk,
        'totalKeluar'  => $totalKeluar,
        'totalAkhir'   => $totalAkhir,
        'kategoriSlug' => $kategoriSlug,
        'kategoriNama' => $kategoriNama,
    ];

    return view('laporan/harian_kategori', $data);
}
public function bulanan()
{
    if (session()->get('role') !== 'admin') {
        return redirect()->to('/dashboard')->with('error', 'Anda tidak punya akses.');
    }

    $periode  = $this->request->getGet('periode');  // format: YYYY-MM
    $kategori = $this->request->getGet('kategori'); // nama kategori atau kosong

    // default: bulan ini
    if (!$periode) {
        $periode = date('Y-m');
    }

    [$year, $month] = explode('-', $periode);

    $db = \Config\Database::connect();

    $builder = $db->table('transaksi t')
        ->select('p.id_produk, p.nama_produk, k.nama_kategori, SUM(t.stok_keluar) AS total_keluar')
        ->join('produk p', 'p.id_produk = t.id_produk')
        ->join('kategori_produk k', 'k.id_kategori = p.id_kategori', 'left')
        ->where('YEAR(t.tanggal)', $year)
        ->where('MONTH(t.tanggal)', $month)
        ->groupBy('p.id_produk, p.nama_produk, k.nama_kategori')
        ->orderBy('k.nama_kategori', 'ASC')
        ->orderBy('p.nama_produk', 'ASC');

    if ($kategori && $kategori !== 'all') {
        $builder->where('k.nama_kategori', $kategori);
    }

    $rows = $builder->get()->getResultArray();

    $totalKeluar = 0;
    foreach ($rows as $r) {
        $totalKeluar += (int) $r['total_keluar'];
    }

    // untuk dropdown kategori
    $kategoriModel = new KategoriModel();
    $listKategori  = $kategoriModel->orderBy('nama_kategori', 'ASC')->findAll();

    $data = [
        'title'       => 'Rekap Keluar Bulanan',
        'periode'     => $periode,
        'rows'        => $rows,
        'totalKeluar' => $totalKeluar,
        'kategori'    => $kategori ?: 'all',
        'listKategori'=> $listKategori,
    ];

    return view('laporan/bulanan', $data);
}

public function prediksiBulanan()
{
    if (session()->get('role') !== 'admin') {
        return redirect()->to('/dashboard')->with('error', 'Anda tidak punya akses.');
    }

    $periodeTarget = $this->request->getGet('periode'); // YYYY-MM
    $kategori      = $this->request->getGet('kategori');

    // default: bulan depan
    if (!$periodeTarget) {
        $dt = new \DateTime('first day of next month');
        $periodeTarget = $dt->format('Y-m');
    }

    [$year, $month] = explode('-', $periodeTarget);
    $targetStart = new \DateTime("$year-$month-01");

    // history 3 bulan sebelum target
    $historyStart = (clone $targetStart)->modify('-3 months');
    $historyStartStr = $historyStart->format('Y-m-01');
    $targetStartStr  = $targetStart->format('Y-m-01');

    $db = \Config\Database::connect();

    $builder = $db->table('transaksi t')
        ->select("
            p.id_produk,
            p.nama_produk,
            k.nama_kategori,
            SUM(t.stok_keluar) AS total_keluar,
            COUNT(DISTINCT DATE_FORMAT(t.tanggal, '%Y-%m')) AS jml_bulan,
            ROUND(SUM(t.stok_keluar) / NULLIF(COUNT(DISTINCT DATE_FORMAT(t.tanggal, '%Y-%m')),0)) AS prediksi
        ")
        ->join('produk p', 'p.id_produk = t.id_produk')
        ->join('kategori_produk k', 'k.id_kategori = p.id_kategori', 'left')
        ->where('t.tanggal >=', $historyStartStr)
        ->where('t.tanggal <',  $targetStartStr)
        ->groupBy('p.id_produk, p.nama_produk, k.nama_kategori')
        ->having('total_keluar >', 0) // hanya yang pernah keluar
        ->orderBy('k.nama_kategori', 'ASC')
        ->orderBy('p.nama_produk', 'ASC');

    if ($kategori && $kategori !== 'all') {
        $builder->where('k.nama_kategori', $kategori);
    }

    $rows = $builder->get()->getResultArray();

    $totalPrediksi = 0;
    foreach ($rows as $r) {
        $totalPrediksi += (int)$r['prediksi'];
    }

    // list kategori
    $kategoriModel = new KategoriModel();
    $listKategori  = $kategoriModel->orderBy('nama_kategori', 'ASC')->findAll();

    $data = [
        'title'         => 'Prediksi Keluar Bulanan',
        'periodeTarget' => $periodeTarget,
        'rows'          => $rows,
        'totalPrediksi' => $totalPrediksi,
        'kategori'      => $kategori ?: 'all',
        'listKategori'  => $listKategori,
        'historyStart'  => $historyStartStr,
        'historyEnd'    => (clone $targetStart)->modify('-1 day')->format('Y-m-d'),
    ];

    return view('laporan/prediksi_bulanan', $data);
}

public function exportHarianExcel($kategoriSlug = 'premix')
{
    if (session()->get('role') !== 'admin') {
        return redirect()->to('/dashboard');
    }

    $tanggal = $this->request->getGet('tanggal');
    if (!$tanggal) {
        $tanggal = date('Y-m-d');
    }

    $db = \Config\Database::connect();

    // 1) Ambil SEMUA produk beserta kategori
    $produkSemua = $db->table('produk p')
        ->select('p.id_produk, p.nama_produk, k.nama_kategori')
        ->join('kategori_produk k', 'k.id_kategori = p.id_kategori', 'left')
        ->orderBy('k.nama_kategori', 'ASC')
        ->orderBy('p.nama_produk', 'ASC')
        ->get()
        ->getResultArray();

    // 2) saldo sebelum tanggal (untuk stok awal)
    $beforeRows = $db->table('transaksi t')
        ->select('t.id_produk, SUM(t.stok_masuk - t.stok_keluar) AS saldo')
        ->groupBy('t.id_produk')
        ->where('t.tanggal <', $tanggal)
        ->get()
        ->getResultArray();

    $beforeMap = [];
    foreach ($beforeRows as $row) {
        $beforeMap[$row['id_produk']] = (int) $row['saldo'];
    }

    // 3) transaksi hari ini (masuk & keluar)
    $todayRows = $db->table('transaksi t')
        ->select('t.id_produk, SUM(t.stok_masuk) AS masuk, SUM(t.stok_keluar) AS keluar')
        ->where('t.tanggal', $tanggal)
        ->groupBy('t.id_produk')
        ->get()
        ->getResultArray();

    $todayMap = [];
    foreach ($todayRows as $row) {
        $todayMap[$row['id_produk']] = [
            'masuk'  => (int) $row['masuk'],
            'keluar' => (int) $row['keluar'],
        ];
    }

    // 4) susun data
    $rows        = [];
    $totalAwal   = 0;
    $totalMasuk  = 0;
    $totalKeluar = 0;
    $totalAkhir  = 0;

    foreach ($produkSemua as $p) {
        $id        = $p['id_produk'];
        $stokAwal  = $beforeMap[$id]           ?? 0;
        $masuk     = $todayMap[$id]['masuk']   ?? 0;
        $keluar    = $todayMap[$id]['keluar']  ?? 0;
        $stokAkhir = $stokAwal + $masuk - $keluar;

        // skip baris yang benar-benar nol kalau mau
        // if ($stokAwal == 0 && $masuk == 0 && $keluar == 0 && $stokAkhir == 0) continue;

        $rows[] = [
            'nama_kategori' => $p['nama_kategori'] ?: '-',
            'nama_produk'   => $p['nama_produk'],
            'stok_awal'     => $stokAwal,
            'masuk'         => $masuk,
            'keluar'        => $keluar,
            'stok_akhir'    => $stokAkhir,
        ];

        $totalAwal   += $stokAwal;
        $totalMasuk  += $masuk;
        $totalKeluar += $keluar;
        $totalAkhir  += $stokAkhir;
    }

    // -------- BUAT EXCEL --------
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Judul
    $sheet->setCellValue('A1', 'Laporan Harian Stok Barang (Semua Kategori)');
    $sheet->mergeCells('A1:G1');
    $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

    $sheet->setCellValue('A2', 'Tanggal: ' . date('d-m-Y', strtotime($tanggal)));
    $sheet->mergeCells('A2:G2');

    // Header tabel
    $sheet->setCellValue('A4', 'No');
    $sheet->setCellValue('B4', 'Kategori');
    $sheet->setCellValue('C4', 'Nama Produk');
    $sheet->setCellValue('D4', 'Stok Awal');
    $sheet->setCellValue('E4', 'Masuk');
    $sheet->setCellValue('F4', 'Keluar');
    $sheet->setCellValue('G4', 'Stok Akhir');

    $sheet->getStyle('A4:G4')->getFont()->setBold(true);

    // Isi tabel
    $rowNum = 5;
    $no = 1;
    foreach ($rows as $r) {
        $sheet->setCellValue('A' . $rowNum, $no++);
        $sheet->setCellValue('B' . $rowNum, $r['nama_kategori']);
        $sheet->setCellValue('C' . $rowNum, $r['nama_produk']);
        $sheet->setCellValue('D' . $rowNum, $r['stok_awal']);
        $sheet->setCellValue('E' . $rowNum, $r['masuk']);
        $sheet->setCellValue('F' . $rowNum, $r['keluar']);
        $sheet->setCellValue('G' . $rowNum, $r['stok_akhir']);
        $rowNum++;
    }

    // Total
    if (!empty($rows)) {
        $sheet->setCellValue('A' . $rowNum, 'TOTAL');
        $sheet->mergeCells('A' . $rowNum . ':C' . $rowNum);
        $sheet->setCellValue('D' . $rowNum, $totalAwal);
        $sheet->setCellValue('E' . $rowNum, $totalMasuk);
        $sheet->setCellValue('F' . $rowNum, $totalKeluar);
        $sheet->setCellValue('G' . $rowNum, $totalAkhir);
        $sheet->getStyle('A' . $rowNum . ':G' . $rowNum)->getFont()->setBold(true);
    }

    foreach (range('A', 'G') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    $filename = 'Laporan_Harian_Semua_Kategori_' . $tanggal . '.xlsx';

    $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: max-age=0');
    $writer->save('php://output');
    exit();
}

public function exportHarianPdf($kategoriSlug = 'premix')
{
    if (session()->get('role') !== 'admin') {
        return redirect()->to('/dashboard');
    }

    $tanggal = $this->request->getGet('tanggal');
    if (!$tanggal) {
        $tanggal = date('Y-m-d');
    }

    $db = \Config\Database::connect();

    // 1) Semua produk + kategori
    $produkSemua = $db->table('produk p')
        ->select('p.id_produk, p.nama_produk, k.nama_kategori')
        ->join('kategori_produk k', 'k.id_kategori = p.id_kategori', 'left')
        ->orderBy('k.nama_kategori', 'ASC')
        ->orderBy('p.nama_produk', 'ASC')
        ->get()
        ->getResultArray();

    // 2) saldo sebelum tanggal
    $beforeRows = $db->table('transaksi t')
        ->select('t.id_produk, SUM(t.stok_masuk - t.stok_keluar) AS saldo')
        ->where('t.tanggal <', $tanggal)
        ->groupBy('t.id_produk')
        ->get()
        ->getResultArray();

    $beforeMap = [];
    foreach ($beforeRows as $row) {
        $beforeMap[$row['id_produk']] = (int) $row['saldo'];
    }

    // 3) transaksi hari ini
    $todayRows = $db->table('transaksi t')
        ->select('t.id_produk, SUM(t.stok_masuk) AS masuk, SUM(t.stok_keluar) AS keluar')
        ->where('t.tanggal', $tanggal)
        ->groupBy('t.id_produk')
        ->get()
        ->getResultArray();

    $todayMap = [];
    foreach ($todayRows as $row) {
        $todayMap[$row['id_produk']] = [
            'masuk'  => (int) $row['masuk'],
            'keluar' => (int) $row['keluar'],
        ];
    }

    $rows = [];
    foreach ($produkSemua as $p) {
        $id        = $p['id_produk'];
        $stokAwal  = $beforeMap[$id]           ?? 0;
        $masuk     = $todayMap[$id]['masuk']   ?? 0;
        $keluar    = $todayMap[$id]['keluar']  ?? 0;
        $stokAkhir = $stokAwal + $masuk - $keluar;

        $rows[] = [
            'nama_kategori' => $p['nama_kategori'] ?: '-',
            'nama_produk'   => $p['nama_produk'],
            'stok_awal'     => $stokAwal,
            'masuk'         => $masuk,
            'keluar'        => $keluar,
            'stok_akhir'    => $stokAkhir,
        ];
    }

    // -------- HTML untuk PDF --------
    $html  = '<h3 style="text-align:center;">Laporan Harian Stok Barang (Semua Kategori)</h3>';
    $html .= '<p>Tanggal: ' . date('d-m-Y', strtotime($tanggal)) . '</p>';
    $html .= '<table width="100%" border="1" cellspacing="0" cellpadding="4">';
    $html .= '<thead>
                <tr style="background:#f0f0f0;">
                    <th>No</th>
                    <th>Kategori</th>
                    <th>Nama Produk</th>
                    <th>Stok Awal</th>
                    <th>Masuk</th>
                    <th>Keluar</th>
                    <th>Stok Akhir</th>
                </tr>
              </thead><tbody>';

    $no = 1;
    foreach ($rows as $r) {
        $html .= '<tr>
                    <td align="center">' . $no++ . '</td>
                    <td>' . htmlspecialchars($r['nama_kategori']) . '</td>
                    <td>' . htmlspecialchars($r['nama_produk']) . '</td>
                    <td align="right">' . $r['stok_awal'] . '</td>
                    <td align="right">' . $r['masuk'] . '</td>
                    <td align="right">' . $r['keluar'] . '</td>
                    <td align="right">' . $r['stok_akhir'] . '</td>
                  </tr>';
    }

    if (empty($rows)) {
        $html .= '<tr><td colspan="7" align="center">Tidak ada data.</td></tr>';
    }

    $html .= '</tbody></table>';

    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape'); // landscape biar muat lebar
    $dompdf->render();

    $filename = 'Laporan_Harian_Semua_Kategori_' . $tanggal . '.pdf';
    $dompdf->stream($filename, ['Attachment' => true]);
    exit();
}



}