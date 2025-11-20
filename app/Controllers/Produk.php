<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProdukModel;
use App\Models\KategoriModel;

class Produk extends BaseController
{
    protected $produkModel;
    protected $kategoriModel;
    protected $validation;

    public function __construct()
    {
        $this->produkModel   = new ProdukModel();
        $this->kategoriModel = new KategoriModel();
        $this->validation    = \Config\Services::validation();
    }

    // LIST DATA
    public function index()
    {
        $data = [
            'title'  => 'Master Produk',
            'produk' => $this->produkModel->getWithKategori(),
        ];

        return view('produk/index', $data);
    }

    // FORM TAMBAH
    public function create()
    {
        $data = [
            'title'     => 'Tambah Produk',
            'kategori'  => $this->kategoriModel->findAll(),
            'validation'=> $this->validation
        ];

        return view('produk/create', $data);
    }

    // PROSES SIMPAN TAMBAH
    public function store()
{
    $rules = [
        'nama_produk'  => 'required|min_length[3]',
        'id_kategori'  => 'required|integer',
        'stok_minimum' => 'permit_empty|integer'
    ];

    if (! $this->validate($rules)) {
        return redirect()->back()
                         ->withInput()
                         ->with('errors', $this->validator->getErrors());
    }

    $stokMinimum = (int) $this->request->getPost('stok_minimum');
    if ($stokMinimum < 0) $stokMinimum = 0;

    $this->produkModel->save([
        'nama_produk'  => $this->request->getPost('nama_produk'),
        'id_kategori'  => $this->request->getPost('id_kategori'),
        'stok'         => 0,             // stok awal tetap 0, berubah lewat transaksi
        'stok_minimum' => $stokMinimum,
    ]);
        $this->logActivity('Tambah Produk', 'Menambahkan produk: ' . $this->request->getPost('nama_produk'));

        return redirect()->to('/produk')->with('success', 'Produk berhasil ditambahkan.');
}


    // FORM EDIT
    public function edit($id)
    {
        $produk = $this->produkModel->find($id);

        if (! $produk) {
            return redirect()->to('/produk')->with('error', 'Produk tidak ditemukan.');
        }

        $data = [
            'title'     => 'Edit Produk',
            'produk'    => $produk,
            'kategori'  => $this->kategoriModel->findAll(),
            'validation'=> $this->validation
        ];

        return view('produk/edit', $data);
    }

    // PROSES UPDATE
    public function update($id)
{
    $rules = [
        'nama_produk'  => 'required|min_length[3]',
        'id_kategori'  => 'required|integer',
        'stok_minimum' => 'permit_empty|integer'
    ];

    if (! $this->validate($rules)) {
        return redirect()->back()
                         ->withInput()
                         ->with('errors', $this->validator->getErrors());
    }

    $stokMinimum = (int) $this->request->getPost('stok_minimum');
    if ($stokMinimum < 0) $stokMinimum = 0;

    $this->produkModel->update($id, [
        'nama_produk'  => $this->request->getPost('nama_produk'),
        'id_kategori'  => $this->request->getPost('id_kategori'),
        'stok_minimum' => $stokMinimum,
        // stok tidak diubah di sini
    ]);

    $this->logActivity('Edit Produk', 'Mengubah produk ID: ' . $id);

    return redirect()->to('/produk')->with('success', 'Produk berhasil diupdate.');
}


    // HAPUS
    public function delete($id)
    {
        $produk = $this->produkModel->find($id);
        if (! $produk) {
            return redirect()->to('/produk')->with('error', 'Produk tidak ditemukan.');
        }

        // NOTE (opsional): Sebelum delete bisa cek apakah produk dipakai di tabel transaksi

        $this->produkModel->delete($id);
       $this->logActivity('Hapus Produk', 'Menghapus produk ID: ' . $id);

        return redirect()->to('/produk')->with('success', 'Produk berhasil dihapus.');
    }
}
