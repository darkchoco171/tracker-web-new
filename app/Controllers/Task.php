<?php
namespace App\Controllers;

use App\Models\M_Task;

class Task extends BaseController
{
    public function index()
    {
        $taskModel = new M_Task();
        $user_id = session()->get('user_id');
        if (!$user_id) {
            // Guest: tampilkan data dummy
            $tasks = [
                [
                    'task_id' => 'TASK001',
                    'title' => 'Contoh Tugas 1',
                    'category' => 'Belajar',
                    'priority' => 'high',
                    'deadline' => date('Y-m-d H:i:s', strtotime('+1 days')),
                    'created_at' => date('Y-m-d H:i:s', strtotime('-1 days'))
                ],
                [
                    'task_id' => 'TASK002',
                    'title' => 'Contoh Tugas 2',
                    'category' => 'Kerja',
                    'priority' => 'medium',
                    'deadline' => date('Y-m-d H:i:s', strtotime('+2 days')),
                    'created_at' => date('Y-m-d H:i:s', strtotime('-2 days'))
                ]
            ];
            $pager = null;
        } else {
            $tasks = $taskModel->getTasksByUserPaginated($user_id, 10);
            $pager = $taskModel->pager;
        }
        return view('Backend/Task/list', ['tasks' => $tasks, 'pager' => $pager]);
    }

    public function create()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login');
        }
        return view('Backend/Task/form');
    }

    public function store()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login');
        }
        
        try {
            $taskModel = new M_Task();
            $data = [
                'task_id' => $taskModel->generateTaskId(),
                'user_id' => session()->get('user_id'),
                'title' => $this->request->getPost('title'),
                'category' => $this->request->getPost('category'),
                'priority' => $this->request->getPost('priority'),
                'deadline' => $this->request->getPost('deadline'),
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $taskModel->insert($data);
            return redirect()->to('/task')->with('success', 'Tugas berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->to('/task/create')->with('error', 'Gagal menambahkan tugas: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login');
        }
        $taskModel = new M_Task();
        $task = $taskModel->where('task_id', $id)->first();
        if (!$task) {
            return redirect()->to('/task')->with('error', 'Tugas tidak ditemukan');
        }
        return view('Backend/Task/form', ['task' => $task]);
    }

    public function update($id)
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login');
        }
        
        try {
            $taskModel = new M_Task();
            $data = [
                'title' => $this->request->getPost('title'),
                'category' => $this->request->getPost('category'),
                'priority' => $this->request->getPost('priority'),
                'deadline' => $this->request->getPost('deadline')
            ];
            $taskModel->where('task_id', $id)->set($data)->update();
            return redirect()->to('/task')->with('success', 'Tugas berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->to('/task/edit/' . $id)->with('error', 'Gagal memperbarui tugas: ' . $e->getMessage());
        }
    }

    public function delete($id = null)
    {
        if (!session()->get('user_id') || empty($id)) {
            return redirect()->to('/task');
        }
        
        try {
            $taskModel = new M_Task();
            $task = $taskModel->where('task_id', $id)->first();
            
            if (!$task) {
                return redirect()->to('/task')->with('error', 'Tugas tidak ditemukan');
            }
            
            $taskModel->where('task_id', $id)->delete();
            return redirect()->to('/task')->with('success', 'Tugas berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->to('/task')->with('error', 'Gagal menghapus tugas: ' . $e->getMessage());
        }
    }

    public function complete($id = null)
    {
        if (!session()->get('user_id') || empty($id)) {
            return redirect()->to('/task');
        }
        
        try {
            $taskModel = new M_Task();
            $taskModel->where('task_id', $id)->set(['completed' => 1])->update();
            return redirect()->to('/task')->with('success', 'Tugas berhasil ditandai selesai!');
        } catch (\Exception $e) {
            return redirect()->to('/task')->with('error', 'Gagal menandai tugas selesai: ' . $e->getMessage());
        }
    }

    public function uncomplete($id = null)
    {
        if (!session()->get('user_id') || empty($id)) {
            return redirect()->to('/task');
        }
        
        try {
            $taskModel = new M_Task();
            $taskModel->where('task_id', $id)->set(['completed' => 0])->update();
            return redirect()->to('/task')->with('success', 'Tugas berhasil ditandai pending!');
        } catch (\Exception $e) {
            return redirect()->to('/task')->with('error', 'Gagal menandai tugas pending: ' . $e->getMessage());
        }
    }
} 