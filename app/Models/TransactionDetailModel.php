<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionDetailModel extends Model
{
    protected $table = 'detail_transaksi';
    protected $primaryKey = 'id_detail';
    protected $returnType = 'array';
    protected $allowedFields = [
        'id_transaksi', 'id_produk', 'nama_produk_snapshot', 'kategori_snapshot',
        'qty', 'harga_satuan', 'subtotal'
    ];
    protected $useTimestamps = false;
}
