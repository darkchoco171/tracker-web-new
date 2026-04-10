<?php
namespace App\Controllers;

use App\Models\M_Member;
use CodeIgniter\Controller;

class Auth extends BaseController
{
    public function login()
    {
        return view('Backend/Login/login');
    }

    public function doLogin()
    {
        $userModel = new M_Member();
        $usernameOrEmail = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $user = $userModel->checkLogin($usernameOrEmail, $password);
        if ($user) {
            session()->set([
                'user_id' => $user['user_id'],
                'username' => $user['username'],
                'fullname' => $user['fullname'],
                'email' => $user['email'],
                'role' => $user['role'],
                'logged_in' => true
            ]);
            if ($user['role'] === 'admin') {
                return redirect()->to('/admin');
            } else {
                return redirect()->to('/dashboard-index');
            }
        } else {
            session()->setFlashdata('error', 'Kombinasi username & password salah!');
            return redirect()->back()->withInput();
        }
    }

    public function register()
    {
        return view('Backend/Login/register');
    }

    public function doRegister()
    {
        $userModel = new M_Member();
        $data = [
            'fullname' => $this->request->getPost('fullname'),
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        if (!$userModel->isEmailUnique($data['email'])) {
            session()->setFlashdata('error', 'Email sudah digunakan!');
            return redirect()->back()->withInput();
        }
        if (!$userModel->isUsernameUnique($data['username'])) {
            session()->setFlashdata('error', 'Username sudah digunakan!');
            return redirect()->back()->withInput();
        }
        $userModel->insert($data);
        session()->setFlashdata('success', 'Registrasi berhasil! Silakan login.');
        return redirect()->to('/auth/login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/dashboard-index');
    }
} 