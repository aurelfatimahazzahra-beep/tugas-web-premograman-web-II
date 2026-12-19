<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'id_transaksi';
    protected $returnType = 'array';
    protected $allowedFields = [
        'no_struk', 'tanggal', 'waktu', 'order_no', 'order_type', 'no_antrean',
        'id_kasir', 'nama_kasir_snapshot', 'id_promo', 'id_metode_pembayaran',
        'subtotal', 'diskon', 'total_akhir', 'jumlah_bayar', 'kembalian', 'catatan', 'status'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}
