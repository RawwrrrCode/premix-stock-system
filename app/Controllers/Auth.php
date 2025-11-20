<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        // Kalau sudah login, langsung ke dashboard
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    public function attemptLogin()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'username' => 'required',
            'password' => 'required'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $validation->getErrors());
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();
        $user = $userModel->where('username', $username)
                          ->where('status', 'active')
                          ->first();

        if (! $user) {
            return redirect()->back()->with('error', 'User tidak ditemukan atau tidak aktif.');
        }

        // Cek password hash
        if (! password_verify($password, $user['password'])) {
            return redirect()->back()->with('error', 'Password salah.');
        }

        // Set session
        $sesData = [
            'id_user'   => $user['id_user'],
            'username'  => $user['username'],
            'full_name' => $user['full_name'],
            'role'      => $user['role'],
            'isLoggedIn'=> true,
        ];
       session()->set($sesData);

       $this->logActivity('Login', 'User login ke sistem');

        return redirect()->to('/dashboard');

    }

   public function logout()
{
    $this->logActivity('Logout', 'User logout dari sistem');

    session()->destroy();
    return redirect()->to('/login');
}




}
