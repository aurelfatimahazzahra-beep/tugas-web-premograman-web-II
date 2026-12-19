<?php

namespace App\Models;

use CodeIgniter\Model;

class MetodePembayaranModel extends Model
{
    protected $table = 'metode_pembayaran';
    protected $primaryKey = 'id_metode_pembayaran';
    protected $returnType = 'array';
    protected $allowedFields = ['nama_metode', 'bank', 'nomor', 'is_cash', 'status'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}
