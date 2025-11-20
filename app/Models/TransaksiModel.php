<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table            = 'transaksi';
    protected $primaryKey       = 'id_transaksi';
    protected $allowedFields    = ['id_produk', 'stok_masuk', 'stok_keluar', 'tanggal'];
    protected $useAutoIncrement = true;

    // pakai field timestamp bawaan tabel
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getWithProduk($limit = 50)
    {
        return $this->select('transaksi.*, produk.nama_produk')
                    ->join('produk', 'produk.id_produk = transaksi.id_produk')
                    ->orderBy('tanggal', 'DESC')
                    ->orderBy('id_transaksi', 'DESC')
                    ->findAll($limit);
    }
}
