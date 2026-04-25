<?php

namespace App\Controllers;

use App\Models\M_Task;

class Task extends BaseController
{
    protected $taskModel;

    public function __construct()
    {
        // Inisialisasi Model Tugas
        $this->taskModel = new M_Task();
    }

    // 1. Menampilkan Daftar Tugas
    public function index()
    {
        $userId = session()->get('user_id');
        if (!$userId) return redirect()->to('/auth/login');

        $data = [
            'tasks' => $this->taskModel->where('user_id', $userId)
                                       ->orderBy('completed', 'ASC') // Tugas belum selesai di atas
                                       ->orderBy('created_at', 'DESC')
                                       ->findAll()
        ];

        return view('Backend/Task/list', $data);
    }

    // 2. Form Tambah Tugas
    public function create()
    {
        if (!session()->get('user_id')) return redirect()->to('/auth/login');
        
        $data = [
            'title' => 'Tambah Tugas Baru'
        ];
        return view('Backend/Task/form', $data);
    }

    // 3. Simpan Tugas Baru
    public function store()
    {
        $userId = session()->get('user_id');
        if (!$userId) return redirect()->to('/auth/login');

        $id = $this->taskModel->generateTaskId();

        $this->taskModel->insert([
            'task_id'     => $id,
            'user_id'     => $userId,
            'title'       => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'category'    => $this->request->getPost('category'),
            'priority'    => $this->request->getPost('priority'),
            'deadline'    => $this->request->getPost('deadline'),
            'completed'   => 0
        ]);

        return redirect()->to('/task')->with('success', 'Tugas baru berhasil ditambahkan!');
    }

    // 4. Form Edit Tugas
    public function edit($id)
    {
        $userId = session()->get('user_id');
        $task = $this->taskModel->where(['task_id' => $id, 'user_id' => $userId])->first();

        if (!$task) {
            return redirect()->to('/task')->with('error', 'Tugas tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Tugas',
            'task'  => $task
        ];
        return view('Backend/Task/form', $data);
    }

    // 5. Update Data Tugas
    public function update($id)
    {
        $userId = session()->get('user_id');
        
        $dataUpdate = [
            'title'       => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'category'    => $this->request->getPost('category'),
            'priority'    => $this->request->getPost('priority'),
            'deadline'    => $this->request->getPost('deadline'),
        ];

        $this->taskModel->where(['task_id' => $id, 'user_id' => $userId])
                        ->set($dataUpdate)
                        ->update();

        return redirect()->to('/task')->with('success', 'Tugas berhasil diperbarui!');
    }

    // 6. Hapus Tugas
    public function delete($id)
    {
        $userId = session()->get('user_id');
        $this->taskModel->where(['task_id' => $id, 'user_id' => $userId])->delete();

        return redirect()->to('/task')->with('success', 'Tugas telah dihapus.');
    }

    // 7. Toggle Selesai/Belum Selesai (Fitur Cepat)
    public function toggle($id)
    {
        $userId = session()->get('user_id');
        $task = $this->taskModel->where(['task_id' => $id, 'user_id' => $userId])->first();

        if ($task) {
            $newStatus = $task['completed'] ? 0 : 1;
            $this->taskModel->update($id, [
                'completed'    => $newStatus,
                'completed_at' => $newStatus ? date('Y-m-d H:i:s') : null
            ]);
        }

        return redirect()->to('/task');
    }
}