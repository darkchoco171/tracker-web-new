<?php
namespace App\Controllers;

use App\Models\M_Member;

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
        
        // Meminta model untuk mengecek kecocokan data
        $user = $userModel->checkLogin($usernameOrEmail, $password);
        
        if ($user) {
            // TUGAS CONTROLLER: Mengatur session setelah berhasil divalidasi Model
            session()->set([
                'user_id'   => $user['user_id'],
                'username'  => $user['username'],
                'fullname'  => $user['fullname'],
                'email'     => $user['email'],
                'role'      => $user['role'],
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
        
        // 1. Validasi Manual Cepat
        $email = $this->request->getPost('email');
        $username = $this->request->getPost('username');

        if (!$userModel->isEmailUnique($email)) {
            session()->setFlashdata('error', 'Email sudah digunakan!');
            return redirect()->back()->withInput();
        }
        if (!$userModel->isUsernameUnique($username)) {
            session()->setFlashdata('error', 'Username sudah digunakan!');
            return redirect()->back()->withInput();
        }

        // 2. PERBAIKAN BUG: Generate user_id terlebih dahulu
        $newUserId = $userModel->generateUserId('member');

        // 3. Bungkus data (Tanpa created_at karena DB sudah mengurusnya)
        $data = [
            'user_id'  => $newUserId,
            'fullname' => $this->request->getPost('fullname'),
            'username' => $username,
            'email'    => $email,
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'member' // Pastikan default role terisi
        ];
        
        $userModel->insert($data);
        
        session()->setFlashdata('success', 'Registrasi berhasil! Silakan login.');
        return redirect()->to('/auth/login');
    }

    public function logout()
    {
        $session = session();
        $session->remove(['user_id', 'fullname', 'logged_in', 'role']);
        return redirect()->to('/dashboard-index')->with('success', 'Berhasil logout!');
    }
}