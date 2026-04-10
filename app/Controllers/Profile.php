<?php
namespace App\Controllers;

use App\Models\M_Member;

class Profile extends BaseController
{
    public function index()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login');
        }
        
        $model = new M_Member();
        $user = $model->where('user_id', session()->get('user_id'))->first();
        
        return view('Backend/Profile/form', ['user' => $user]);
    }

    public function edit()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login');
        }
        
        $model = new M_Member();
        $user = $model->where('user_id', session()->get('user_id'))->first();
        
        return view('Backend/Profile/form', ['user' => $user, 'edit_mode' => true]);
    }

    public function update()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login');
        }
        
        $model = new M_Member();
        $user_id = session()->get('user_id');
        
        $data = [
            'fullname' => $this->request->getPost('fullname'),
            'email' => $this->request->getPost('email'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        // If password is provided, update it
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }
        
        $model->where('user_id', $user_id)->set($data)->update();
        
        // Update session data
        session()->set('fullname', $data['fullname']);
        session()->set('email', $data['email']);
        
        return redirect()->to('/profile')->with('success', 'Profile updated successfully!');
    }
} 