<?php

namespace App\Models;

use CodeIgniter\Model;

class KasirModel extends Model
{
    protected $table = 'kasir';
    protected $primaryKey = 'id_kasir';
    protected $returnType = 'array';
    protected $allowedFields = ['kode_kasir', 'nama_kasir', 'no_hp', 'status'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}
