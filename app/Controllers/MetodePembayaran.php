<?php

namespace App\Controllers;

use App\Models\MetodePembayaranModel;

class MetodePembayaran extends BaseController
{
    protected MetodePembayaranModel $model;

    public function __construct()
    {
        $this->model = new MetodePembayaranModel();
    }

    public function index()
    {
        return view('metode_pembayaran/index', ['title' => 'Metode Pembayaran', 'metode' => $this->model->orderBy('nama_metode')->findAll()]);
    }

    public function new()
    {
        return view('metode_pembayaran/form', ['title' => 'Tambah Metode Pembayaran', 'metode' => null]);
    }

    public function create()
    {
        return $this->saveMethod();
    }

    public function edit(int $id)
    {
        $row = $this->model->find($id);
        if (!$row) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Metode pembayaran tidak ditemukan.');
        return view('metode_pembayaran/form', ['title' => 'Edit Metode Pembayaran', 'metode' => $row]);
    }

    public function update(int $id)
    {
        if (!$this->model->find($id)) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Metode pembayaran tidak ditemukan.');
        return $this->saveMethod($id);
    }

    private function saveMethod(?int $id = null)
    {
        $name = trim((string) $this->request->getPost('nama_metode'));
        if ($name === '') return redirect()->back()->withInput()->with('error', 'Nama metode pembayaran wajib diisi.');
        $data = [
            'nama_metode' => $name,
            'bank' => trim((string) $this->request->getPost('bank')) ?: null,
            'nomor' => trim((string) $this->request->getPost('nomor')) ?: null,
            'is_cash' => $this->request->getPost('is_cash') ? 1 : 0,
            'status' => $this->request->getPost('status') === 'nonaktif' ? 'nonaktif' : 'aktif',
        ];
        $ok = $id ? $this->model->update($id, $data) : $this->model->insert($data);
        if (!$ok) return redirect()->back()->withInput()->with('error', 'Metode pembayaran gagal disimpan.');
        return redirect()->to('/metode-pembayaran')->with('success', $id ? 'Metode pembayaran diperbarui.' : 'Metode pembayaran ditambahkan.');
    }

    public function delete(int $id)
    {
        $used = db_connect()->table('transaksi')->where('id_metode_pembayaran', $id)->countAllResults();
        if ($used > 0) {
            $this->model->update($id, ['status' => 'nonaktif']);
            return redirect()->to('/metode-pembayaran')->with('success', 'Metode pernah digunakan, sehingga dinonaktifkan.');
        }
        $this->model->delete($id);
        return redirect()->to('/metode-pembayaran')->with('success', 'Metode pembayaran dihapus.');
    }
}
