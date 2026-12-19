<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use App\Models\ProdukModel;

class Produk extends BaseController
{
    protected ProdukModel $produkModel;
    protected KategoriModel $kategoriModel;

    public function __construct()
    {
        $this->produkModel = new ProdukModel();
        $this->kategoriModel = new KategoriModel();
    }

    public function index()
    {
        return view('produk/index', [
            'title' => 'Menu & Produk',
            'produk' => $this->produkModel->getProdukWithKategori(),
        ]);
    }

    public function new()
    {
        return view('produk/form', [
            'title' => 'Tambah Menu',
            'produk' => null,
            'kategori' => $this->kategoriModel->orderBy('nama_kategori')->findAll(),
        ]);
    }

    public function create()
    {
        $rules = [
            'nama_produk' => 'required|max_length[120]',
            'id_kategori' => 'required|is_natural_no_zero',
            'harga' => 'required|is_natural',
            'stok' => 'permit_empty|is_natural',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $idKategori = (int) $this->request->getPost('id_kategori');
        if (!$this->kategoriModel->find($idKategori)) {
            return redirect()->back()->withInput()->with('error', 'Kategori yang dipilih tidak ditemukan.');
        }

        $id = $this->produkModel->insert([
            'kode_produk' => trim((string) $this->request->getPost('kode_produk')) ?: 'PRD-' . strtoupper(bin2hex(random_bytes(3))),
            'nama_produk' => trim((string) $this->request->getPost('nama_produk')),
            'id_kategori' => $idKategori,
            'harga' => (int) $this->request->getPost('harga'),
            'stok' => $this->request->getPost('stok') === '' ? null : (int) $this->request->getPost('stok'),
            'gambar' => $this->uploadImage(),
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        if (!$id) {
            return redirect()->back()->withInput()->with('error', 'Menu gagal disimpan. Pastikan kode produk belum digunakan.');
        }
        return redirect()->to('/produk')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $produk = $this->produkModel->find($id);
        if (!$produk) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Menu tidak ditemukan.');
        }
        return view('produk/form', [
            'title' => 'Edit Menu',
            'produk' => $produk,
            'kategori' => $this->kategoriModel->orderBy('nama_kategori')->findAll(),
        ]);
    }

    public function update(int $id)
    {
        $produk = $this->produkModel->find($id);
        if (!$produk) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Menu tidak ditemukan.');
        }
        $rules = [
            'nama_produk' => 'required|max_length[120]',
            'id_kategori' => 'required|is_natural_no_zero',
            'harga' => 'required|is_natural',
            'stok' => 'permit_empty|is_natural',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $gambar = $this->uploadImage() ?: $produk['gambar'];
        $updated = $this->produkModel->update($id, [
            'kode_produk' => trim((string) $this->request->getPost('kode_produk')) ?: $produk['kode_produk'],
            'nama_produk' => trim((string) $this->request->getPost('nama_produk')),
            'id_kategori' => (int) $this->request->getPost('id_kategori'),
            'harga' => (int) $this->request->getPost('harga'),
            'stok' => $this->request->getPost('stok') === '' ? null : (int) $this->request->getPost('stok'),
            'gambar' => $gambar,
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
        ]);
        if (!$updated) {
            return redirect()->back()->withInput()->with('error', 'Menu gagal diperbarui. Periksa kode produk.');
        }
        return redirect()->to('/produk')->with('success', 'Menu berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $produk = $this->produkModel->find($id);
        if (!$produk) {
            return redirect()->to('/produk')->with('error', 'Menu tidak ditemukan.');
        }

        $used = db_connect()->table('detail_transaksi')->where('id_produk', $id)->countAllResults();
        if ($used > 0) {
            $this->produkModel->update($id, ['is_active' => 0]);
            return redirect()->to('/produk')->with('success', 'Menu pernah digunakan dalam transaksi, sehingga dinonaktifkan dan tidak dihapus.');
        }

        $this->produkModel->delete($id);
        if ($produk['gambar'] && is_file(FCPATH . 'uploads/menus/' . $produk['gambar'])) {
            @unlink(FCPATH . 'uploads/menus/' . $produk['gambar']);
        }
        return redirect()->to('/produk')->with('success', 'Menu berhasil dihapus.');
    }

    private function uploadImage(): ?string
    {
        $file = $this->request->getFile('gambar');
        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return null;
        }
        if (!in_array($file->getMimeType(), ['image/jpeg', 'image/png', 'image/webp'], true) || $file->getSizeByUnit('mb') > 3) {
            return null;
        }
        $directory = FCPATH . 'uploads/menus';
        if (!is_dir($directory)) {
            mkdir($directory, 0775, true);
        }
        $name = $file->getRandomName();
        return $file->move($directory, $name) ? $name : null;
    }
}
