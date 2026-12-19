<?php

namespace App\Controllers;

use App\Models\KategoriModel;

class Kategori extends BaseController
{
    protected KategoriModel $model;

    public function __construct()
    {
        $this->model = new KategoriModel();
    }

    public function index()
    {
        $rows = db_connect()->table('kategori k')
            ->select('k.*, COUNT(p.id_produk) AS jumlah_produk')
            ->join('produk p', 'p.id_kategori = k.id_kategori', 'left')
            ->groupBy('k.id_kategori')->orderBy('k.nama_kategori')->get()->getResultArray();
        return view('kategori/index', ['title' => 'Kategori Menu', 'kategori' => $rows]);
    }

    public function new()
    {
        return view('kategori/form', ['title' => 'Tambah Kategori', 'kategori' => null]);
    }

    public function create()
    {
        $name = trim((string) $this->request->getPost('nama_kategori'));
        if ($name === '' || mb_strlen($name) > 60) {
            return redirect()->back()->withInput()->with('error', 'Nama kategori wajib diisi (maksimal 60 karakter).');
        }
        if ($this->model->where('nama_kategori', $name)->first()) {
            return redirect()->back()->withInput()->with('error', 'Nama kategori sudah digunakan.');
        }
        $this->model->insert(['nama_kategori' => $name]);
        return redirect()->to('/kategori')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $row = $this->model->find($id);
        if (!$row) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        return view('kategori/form', ['title' => 'Edit Kategori', 'kategori' => $row]);
    }

    public function update(int $id)
    {
        $name = trim((string) $this->request->getPost('nama_kategori'));
        if ($name === '' || mb_strlen($name) > 60) {
            return redirect()->back()->withInput()->with('error', 'Nama kategori wajib diisi (maksimal 60 karakter).');
        }
        $duplicate = $this->model->where('nama_kategori', $name)->where('id_kategori !=', $id)->first();
        if ($duplicate) return redirect()->back()->withInput()->with('error', 'Nama kategori sudah digunakan.');
        $this->model->update($id, ['nama_kategori' => $name]);
        return redirect()->to('/kategori')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $used = db_connect()->table('produk')->where('id_kategori', $id)->countAllResults();
        if ($used > 0) return redirect()->to('/kategori')->with('error', 'Kategori masih digunakan oleh produk. Pindahkan produk terlebih dahulu.');
        $this->model->delete($id);
        return redirect()->to('/kategori')->with('success', 'Kategori berhasil dihapus.');
    }
}
