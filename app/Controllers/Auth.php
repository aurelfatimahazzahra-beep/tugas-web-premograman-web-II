<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function homeRedirect()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        return redirect()->to(session()->get('role') === 'admin' ? '/report' : '/pos');
    }

    public function login()
    {
        if (session()->get('logged_in')) {
            return $this->homeRedirect();
        }
        return view('auth/login', ['title' => 'Login Truffle Belly']);
    }

    public function attemptLogin()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        if ($username === '' || $password === '') {
            return redirect()->back()->withInput()->with('error', 'Username dan password wajib diisi.');
        }

        $userModel = new UserModel();
        $user = $userModel->where('username', $username)->where('is_active', 1)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau password tidak benar.');
        }
        if (!empty($user['id_kasir'])) {
            $cashier = db_connect()->table('kasir')->where('id_kasir', $user['id_kasir'])->get()->getRowArray();
            if (!$cashier || $cashier['status'] !== 'aktif') {
                return redirect()->back()->withInput()->with('error', 'Akun kasir sedang nonaktif. Hubungi administrator.');
            }
        }

        session()->regenerate(true);
        session()->set([
            'id_user'   => (int) $user['id_user'],
            'id_kasir'  => $user['id_kasir'] ? (int) $user['id_kasir'] : null,
            'nama'      => $user['nama_pengguna'],
            'username'  => $user['username'],
            'role'      => $user['role'],
            'logged_in' => true,
        ]);

        $userModel->update($user['id_user'], ['last_login' => date('Y-m-d H:i:s')]);
        return redirect()->to($user['role'] === 'admin' ? '/report' : '/pos');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda berhasil logout.');
    }
}
