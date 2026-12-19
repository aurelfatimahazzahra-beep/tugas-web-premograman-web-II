<?php

namespace App\Controllers;

use App\Models\PromoModel;

class Promo extends BaseController
{
    protected PromoModel $model;

    public function __construct()
    {
        $this->model = new PromoModel();
    }

    public function index()
    {
        return view('promo/index', ['title' => 'Promo', 'promo' => $this->model->orderBy('id_promo', 'DESC')->findAll()]);
    }

    public function new()
    {
        return view('promo/form', ['title' => 'Tambah Promo', 'promo' => null]);
    }

    public function create()
    {
        return $this->savePromo();
    }

    public function edit(int $id)
    {
        $row = $this->model->find($id);
        if (!$row) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Promo tidak ditemukan.');
        return view('promo/form', ['title' => 'Edit Promo', 'promo' => $row]);
    }

    public function update(int $id)
    {
        if (!$this->model->find($id)) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Promo tidak ditemukan.');
        return $this->savePromo($id);
    }

    private function savePromo(?int $id = null)
    {
        $name = trim((string) $this->request->getPost('nama_promo'));
        $kind = $this->request->getPost('jenis_diskon') === 'persen' ? 'persen' : 'nominal';
        $value = (float) $this->request->getPost('nilai_diskon');
        $min = (float) ($this->request->getPost('minimal_pembelian') ?: 0);
        if ($name === '' || $value <= 0 || ($kind === 'persen' && $value > 100)) {
            return redirect()->back()->withInput()->with('error', 'Nama promo dan nilai diskon harus valid. Diskon persen maksimal 100%.');
        }
        $start = $this->request->getPost('tanggal_mulai') ?: null;
        $end = $this->request->getPost('tanggal_selesai') ?: null;
        if ($start && $end && $end < $start) return redirect()->back()->withInput()->with('error', 'Tanggal selesai tidak boleh sebelum tanggal mulai.');
        $data = [
            'kode_promo' => trim((string) $this->request->getPost('kode_promo')) ?: 'PRM-' . strtoupper(bin2hex(random_bytes(3))),
            'nama_promo' => $name, 'jenis_diskon' => $kind, 'nilai_diskon' => $value,
            'minimal_pembelian' => $min, 'tanggal_mulai' => $start, 'tanggal_selesai' => $end,
            'status' => $this->request->getPost('status') === 'nonaktif' ? 'nonaktif' : 'aktif',
        ];
        $ok = $id ? $this->model->update($id, $data) : $this->model->insert($data);
        if (!$ok) return redirect()->back()->withInput()->with('error', 'Promo gagal disimpan. Periksa kode promo.');
        return redirect()->to('/promo')->with('success', $id ? 'Promo berhasil diperbarui.' : 'Promo berhasil ditambahkan.');
    }

    public function delete(int $id)
    {
        $used = db_connect()->table('transaksi')->where('id_promo', $id)->countAllResults();
        if ($used > 0) {
            $this->model->update($id, ['status' => 'nonaktif']);
            return redirect()->to('/promo')->with('success', 'Promo pernah digunakan, sehingga dinonaktifkan agar riwayat transaksi tetap utuh.');
        }
        $this->model->delete($id);
        return redirect()->to('/promo')->with('success', 'Promo berhasil dihapus.');
    }
}
