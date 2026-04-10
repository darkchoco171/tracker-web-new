<?php
namespace App\Controllers;

use App\Models\M_Member;

class Member extends BaseController
{
    public function __construct()
    {
        if (!session()->get('role') || session()->get('role') !== 'admin') {
            // Redirect jika bukan admin
            header('Location: ' . base_url('dashboard-index'));
            exit;
        }
    }

    public function index()
    {
        $memberModel = new M_Member();
        $members = $memberModel->findAll();
        return view('Backend/Member/list', ['members' => $members]);
    }

    public function create()
    {
        return view('Backend/Member/form');
    }

    public function store()
    {
        $memberModel = new M_Member();
        $role = $this->request->getPost('role');
        $data = [
            'user_id' => $memberModel->generateUserId($role),
            'fullname' => $this->request->getPost('fullname'),
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'email' => $this->request->getPost('email'),
            'role' => $role,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        $memberModel->insert($data);
        return redirect()->to('/member')->with('success', 'Member berhasil ditambahkan');
    }

    public function edit($id)
    {
        $memberModel = new M_Member();
        $member = $memberModel->where('user_id', $id)->first();
        if (!$member) {
            return redirect()->to('/member')->with('error', 'Member tidak ditemukan');
        }
        return view('Backend/Member/form', ['member' => $member]);
    }

    public function update($id)
    {
        $memberModel = new M_Member();
        $data = [
            'fullname' => $this->request->getPost('fullname'),
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'role' => $this->request->getPost('role'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }
        $memberModel->where('user_id', $id)->set($data)->update();
        return redirect()->to('/member')->with('success', 'Data member berhasil diupdate');
    }

    public function delete($id)
    {
        $memberModel = new M_Member();
        $memberModel->where('user_id', $id)->delete();
        return redirect()->to('/member')->with('success', 'Member berhasil dihapus');
    }
}