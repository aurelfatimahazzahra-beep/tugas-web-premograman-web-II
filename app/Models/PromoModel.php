<?php

namespace App\Models;

use CodeIgniter\Model;

class PromoModel extends Model
{
    protected $table = 'promo';
    protected $primaryKey = 'id_promo';
    protected $returnType = 'array';
    protected $allowedFields = ['kode_promo', 'nama_promo', 'jenis_diskon', 'nilai_diskon', 'minimal_pembelian', 'tanggal_mulai', 'tanggal_selesai', 'status'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getActivePromos(): array
    {
        $today = date('Y-m-d');
        return $this->where('status', 'aktif')
            ->groupStart()->where('tanggal_mulai IS NULL', null, false)->orWhere('tanggal_mulai <=', $today)->groupEnd()
            ->groupStart()->where('tanggal_selesai IS NULL', null, false)->orWhere('tanggal_selesai >=', $today)->groupEnd()
            ->orderBy('nama_promo', 'ASC')->findAll();
    }
}
