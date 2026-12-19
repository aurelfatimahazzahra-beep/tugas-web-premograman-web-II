<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id_produk';
    protected $returnType = 'array';
    protected $allowedFields = ['kode_produk', 'nama_produk', 'id_kategori', 'harga', 'stok', 'gambar', 'is_active'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getProdukWithKategori(?int $id = null, bool $activeOnly = false): array|null
    {
        $builder = $this->select('produk.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id_kategori = produk.id_kategori', 'left');
        if ($activeOnly) {
            $builder->where('produk.is_active', 1);
        }
        if ($id !== null) {
            return $builder->where('produk.id_produk', $id)->first();
        }
        return $builder->orderBy('kategori.nama_kategori', 'ASC')->orderBy('produk.nama_produk', 'ASC')->findAll();
    }
}
