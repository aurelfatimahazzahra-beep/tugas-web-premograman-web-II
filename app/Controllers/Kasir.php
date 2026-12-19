<?php

namespace App\Controllers;

use App\Models\KasirModel;
use App\Models\UserModel;

class Kasir extends BaseController
{
    protected KasirModel $kasirModel;
    protected UserModel $userModel;

    public function __construct()
    {
        $this->kasirModel = new KasirModel();
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $rows = db_connect()->table('kasir k')
            ->select('k.*, u.username')
            ->join('users u', 'u.id_kasir = k.id_kasir', 'left')
            ->orderBy('k.nama_kasir')->get()->getResultArray();
        return view('kasir/index', ['title' => 'Data Kasir', 'kasir' => $rows]);
    }

    public function new()
    {
        return view('kasir/form', ['title' => 'Tambah Kasir', 'kasir' => null, 'username' => '']);
    }

    public function create()
    {
        $nama = trim((string) $this->request->getPost('nama_kasir'));
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');
        if ($nama === '' || mb_strlen($nama) > 100) return redirect()->back()->withInput()->with('error', 'Nama kasir wajib diisi (maksimal 100 karakter).');
        if ($username !== '' && ($password === '' || strlen($password) < 6)) return redirect()->back()->withInput()->with('error', 'Password akun kasir minimal 6 karakter.');
        if ($username !== '' && $this->userModel->where('username', $username)->first()) return redirect()->back()->withInput()->with('error', 'Username sudah digunakan.');

        $id = $this->kasirModel->insert([
            'kode_kasir' => 'KSR-' . strtoupper(bin2hex(random_bytes(3))),
            'nama_kasir' => $nama,
            'no_hp' => trim((string) $this->request->getPost('no_hp')) ?: null,
            'status' => 'aktif',
        ]);
        if (!$id) return redirect()->back()->withInput()->with('error', 'Data kasir gagal disimpan.');

        if ($username !== '') {
            $this->userModel->insert([
                'id_kasir' => $id, 'nama_pengguna' => $nama, 'username' => $username,
                'password' => password_hash($password, PASSWORD_DEFAULT), 'role' => 'kasir', 'is_active' => 1,
            ]);
        }
        return redirect()->to('/kasir')->with('success', 'Data kasir berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $row = $this->kasirModel->find($id);
        if (!$row) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kasir tidak ditemukan.');
        $account = $this->userModel->where('id_kasir', $id)->first();
        return view('kasir/form', ['title' => 'Edit Kasir', 'kasir' => $row, 'username' => $account['username'] ?? '']);
    }

    public function update(int $id)
    {
        $row = $this->kasirModel->find($id);
        if (!$row) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kasir tidak ditemukan.');
        $nama = trim((string) $this->request->getPost('nama_kasir'));
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');
        if ($nama === '' || mb_strlen($nama) > 100) return redirect()->back()->withInput()->with('error', 'Nama kasir wajib diisi.');
        if ($username !== '' && $password !== '' && strlen($password) < 6) return redirect()->back()->withInput()->with('error', 'Password minimal 6 karakter.');
        $account = $this->userModel->where('id_kasir', $id)->first();
        if ($username !== '') {
            if (!$account && ($password === '' || strlen($password) < 6)) {
                return redirect()->back()->withInput()->with('error', 'Password minimal 6 karakter diperlukan untuk membuat akun login kasir.');
            }
            $duplicate = $this->userModel->where('username', $username)->where('id_user !=', $account['id_user'] ?? 0)->first();
            if ($duplicate) return redirect()->back()->withInput()->with('error', 'Username sudah digunakan akun lain.');
        }
        $this->kasirModel->update($id, [
            'nama_kasir' => $nama,
            'no_hp' => trim((string) $this->request->getPost('no_hp')) ?: null,
            'status' => $this->request->getPost('status') === 'nonaktif' ? 'nonaktif' : 'aktif',
        ]);
        if ($username !== '') {
            $payload = ['nama_pengguna' => $nama, 'username' => $username];
            if ($password !== '') $payload['password'] = password_hash($password, PASSWORD_DEFAULT);
            if ($account) $this->userModel->update($account['id_user'], $payload);
            elseif ($password !== '') $this->userModel->insert($payload + ['id_kasir' => $id, 'role' => 'kasir', 'is_active' => 1]);
            else return redirect()->back()->withInput()->with('error', 'Isi password untuk membuat akun login baru.');
        } elseif ($account) {
            $this->userModel->update($account['id_user'], ['nama_pengguna' => $nama]);
        }
        return redirect()->to('/kasir')->with('success', 'Data kasir berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        if ($id === (int) session()->get('id_kasir')) return redirect()->to('/kasir')->with('error', 'Akun kasir yang sedang digunakan tidak dapat dihapus.');
        $account = $this->userModel->where('id_kasir', $id)->first();
        if ($account) $this->userModel->delete($account['id_user']);
        $this->kasirModel->delete($id);
        return redirect()->to('/kasir')->with('success', 'Data kasir dan akun login terkait berhasil dihapus.');
    }
}
