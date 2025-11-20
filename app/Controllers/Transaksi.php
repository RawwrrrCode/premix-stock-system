<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TransaksiModel;
use App\Models\ProdukModel;

class Transaksi extends BaseController
{
    protected $transaksiModel;
    protected $produkModel;
    protected $validation;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
        $this->produkModel    = new ProdukModel();
        $this->validation     = \Config\Services::validation();
    }

    // LIST TRANSAKSI
    public function index()
    {
        $data = [
            'title'      => 'Transaksi Stok',
            'transaksi'  => $this->transaksiModel->getWithProduk(100),
        ];

        return view('transaksi/index', $data);
    }

    // FORM TAMBAH
    public function create()
    {
        // BATASIN: hanya role 'user' yang boleh input
        if (session()->get('role') !== 'user') {
            return redirect()->to('/dashboard')->with('error', 'Hanya user yang boleh input transaksi.');
        }

        $data = [
            'title'    => 'Input Transaksi Stok',
            'produk'   => $this->produkModel->getWithKategori(), // biar bisa tampil nama + kategori
        ];

        return view('transaksi/create', $data);
    }

    // PROSES SIMPAN
    public function store()
    {
        if (session()->get('role') !== 'user') {
            return redirect()->to('/dashboard')->with('error', 'Hanya user yang boleh input transaksi.');
        }

        $rules = [
            'id_produk' => 'required|integer',
            'tipe'      => 'required|in_list[masuk,keluar]',
            'qty'       => 'required|integer|greater_than[0]',
            'tanggal'   => 'required|valid_date[Y-m-d]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                             ->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        $idProduk = (int) $this->request->getPost('id_produk');
        $tipe     = $this->request->getPost('tipe'); // masuk / keluar
        $qty      = (int) $this->request->getPost('qty');
        $tanggal  = $this->request->getPost('tanggal');

        $produk = $this->produkModel->find($idProduk);
        if (! $produk) {
            return redirect()->back()->withInput()->with('error', 'Produk tidak ditemukan.');
        }

        // Cek stok cukup kalau transaksi keluar
        if ($tipe === 'keluar' && $qty > (int)$produk['stok']) {
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'Stok tidak mencukupi. Stok saat ini: ' . $produk['stok']);
        }

        $db = \Config\Database::connect();
        $db->transStart();

        if ($tipe === 'masuk') {
            $this->transaksiModel->insert([
                'id_produk'   => $idProduk,
                'stok_masuk'  => $qty,
                'stok_keluar' => 0,
                'tanggal'     => $tanggal,
            ]);

            $this->produkModel->update($idProduk, [
                'stok' => (int)$produk['stok'] + $qty
            ]);
        } else { // keluar
            $this->transaksiModel->insert([
                'id_produk'   => $idProduk,
                'stok_masuk'  => 0,
                'stok_keluar' => $qty,
                'tanggal'     => $tanggal,
            ]);

            $this->produkModel->update($idProduk, [
                'stok' => (int)$produk['stok'] - $qty
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'Gagal menyimpan transaksi. Silakan coba lagi.');
        }

$produkNama = $produk['nama_produk'] ?? '';
$keterangan = 'Transaksi ' . $tipe . ' ' . $qty . ' untuk produk: ' . $produkNama;
$this->logActivity('Transaksi Stok', $keterangan);

return redirect()->to('/transaksi')->with('success', 'Transaksi berhasil disimpan.');
    }
    
}