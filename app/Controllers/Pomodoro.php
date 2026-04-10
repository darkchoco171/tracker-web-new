<?php
namespace App\Controllers;

use App\Models\M_Pomodoro;
use App\Models\M_Task;

class Pomodoro extends BaseController
{
    public function index()
    {
        $model = new M_Pomodoro();
        $user_id = session()->get('user_id');

        if ($user_id) {
            // Tampilkan pomodoro milik user + pomodoro guest
            $pomodoros = $model->where('(user_id = "' . $user_id . '" OR user_id IS NULL)')
                               ->orderBy('created_at', 'DESC')
                               ->findAll();
        } else {
            // Guest: hanya pomodoro guest
            $pomodoros = $model->where('user_id', null)
                               ->orderBy('created_at', 'DESC')
                               ->findAll();
        }
        return view('Backend/Pomodoro/list', ['pomodoros' => $pomodoros]);
    }

    public function create()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login');
        }
        
        try {
            $taskModel = new M_Task();
            $user_id = session()->get('user_id');
            $pendingTasks = $taskModel->where('user_id', $user_id)
                                     ->where('completed', 0)
                                     ->findAll();
            
            return view('Backend/Pomodoro/form', ['pendingTasks' => $pendingTasks]);
        } catch (\Exception $e) {
            return view('Backend/Pomodoro/form', ['pendingTasks' => [], 'error' => $e->getMessage()]);
        }
    }

    public function store()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login');
        }
        
        try {
            $model = new M_Pomodoro();
            $data = [
                'pomodoro_id' => $model->generatePomodoroId(),
                'title' => $this->request->getPost('title'),
                'duration' => $this->request->getPost('duration'),
                'break_duration' => $this->request->getPost('break_duration'),
                'task_id' => $this->request->getPost('task_id') ?: null,
                'status' => 'pending',
                'user_id' => session()->get('user_id'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            $model->insert($data);
            // Insert otomatis ke tbl_timers
            $timerModel = new \App\Models\M_Timer();
            $timerData = [
                'timer_id' => $timerModel->generateTimerId(),
                'user_id' => $data['user_id'],
                'task_id' => $data['task_id'],
                'title' => $data['title'],
                'duration' => $data['duration'],
                'method' => 'pomodoro',
                'status' => 'pending',
                'created_at' => $data['created_at'],
                'pomodoro_id' => $data['pomodoro_id'],
                'start_time' => null,
                'end_time' => null
            ];
            $timerModel->insert($timerData);
            return redirect()->to('/pomodoro')->with('success', 'Pomodoro berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->to('/pomodoro/create')->with('error', 'Gagal menambahkan pomodoro: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login');
        }
        
        try {
            $model = new M_Pomodoro();
            $pomodoro = $model->where('pomodoro_id', $id)->first();
            
            if (!$pomodoro) {
                return redirect()->to('/pomodoro')->with('error', 'Pomodoro tidak ditemukan');
            }
            
            $taskModel = new M_Task();
            $user_id = session()->get('user_id');
            $pendingTasks = $taskModel->where('user_id', $user_id)
                                     ->where('completed', 0)
                                     ->findAll();
            
            return view('Backend/Pomodoro/form', ['pomodoro' => $pomodoro, 'pendingTasks' => $pendingTasks]);
        } catch (\Exception $e) {
            return redirect()->to('/pomodoro')->with('error', 'Gagal memuat data: ' . $e->getMessage());
        }
    }

    public function update($id)
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login');
        }
        
        try {
            $model = new M_Pomodoro();
            $data = [
                'title' => $this->request->getPost('title'),
                'duration' => $this->request->getPost('duration'),
                'break_duration' => $this->request->getPost('break_duration'),
                'task_id' => $this->request->getPost('task_id') ?: null,
                'updated_at' => date('Y-m-d H:i:s')
            ];
            $model->where('pomodoro_id', $id)->set($data)->update();
            return redirect()->to('/pomodoro')->with('success', 'Pomodoro berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->to('/pomodoro/edit/' . $id)->with('error', 'Gagal memperbarui pomodoro: ' . $e->getMessage());
        }
    }

    public function delete($id = null)
    {
        if (!session()->get('user_id') || empty($id)) {
            return redirect()->to('/pomodoro');
        }
        
        try {
            $model = new M_Pomodoro();
            $pomodoro = $model->where('pomodoro_id', $id)->first();
            
            if (!$pomodoro) {
                return redirect()->to('/pomodoro')->with('error', 'Pomodoro tidak ditemukan');
            }
            
            $model->where('pomodoro_id', $id)->delete();
            return redirect()->to('/pomodoro')->with('success', 'Pomodoro berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->to('/pomodoro')->with('error', 'Gagal menghapus pomodoro: ' . $e->getMessage());
        }
    }

    public function start($id = null)
    {
        if (!session()->get('user_id') || empty($id)) {
            return redirect()->to('/pomodoro');
        }
        try {
            $model = new M_Pomodoro();
            $model->where('pomodoro_id', $id)->set([
                'status' => 'in_progress',
                'started_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ])->update();
            // Update timer terkait
            $timerModel = new \App\Models\M_Timer();
            $timerModel->where('pomodoro_id', $id)->set(['status' => 'in_progress'])->update();
            return redirect()->to('/pomodoro/timer/' . $id);
        } catch (\Exception $e) {
            return redirect()->to('/pomodoro')->with('error', 'Gagal memulai pomodoro: ' . $e->getMessage());
        }
    }

    public function pause($id = null)
    {
        if (!session()->get('user_id') || empty($id)) {
            return redirect()->to('/pomodoro');
        }
        try {
            $model = new M_Pomodoro();
            $model->where('pomodoro_id', $id)->set([
                'status' => 'paused',
                'updated_at' => date('Y-m-d H:i:s')
            ])->update();
            // Update timer terkait
            $timerModel = new \App\Models\M_Timer();
            $timerModel->where('pomodoro_id', $id)->set(['status' => 'paused'])->update();
            return redirect()->to('/pomodoro/timer/' . $id);
        } catch (\Exception $e) {
            return redirect()->to('/pomodoro')->with('error', 'Gagal menjeda pomodoro: ' . $e->getMessage());
        }
    }

    public function resume($id = null)
    {
        if (!session()->get('user_id') || empty($id)) {
            return redirect()->to('/pomodoro');
        }
        try {
            $model = new M_Pomodoro();
            $model->where('pomodoro_id', $id)->set([
                'status' => 'in_progress',
                'updated_at' => date('Y-m-d H:i:s')
            ])->update();
            // Update timer terkait
            $timerModel = new \App\Models\M_Timer();
            $timerModel->where('pomodoro_id', $id)->set(['status' => 'in_progress'])->update();
            return redirect()->to('/pomodoro/timer/' . $id);
        } catch (\Exception $e) {
            return redirect()->to('/pomodoro')->with('error', 'Gagal melanjutkan pomodoro: ' . $e->getMessage());
        }
    }

    public function complete($id = null)
    {
        if (!session()->get('user_id') || empty($id)) {
            return redirect()->to('/pomodoro');
        }
        try {
            $model = new M_Pomodoro();
            $model->where('pomodoro_id', $id)->set([
                'status' => 'completed',
                'completed_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ])->update();
            // Update timer terkait
            $timerModel = new \App\Models\M_Timer();
            $timerModel->where('pomodoro_id', $id)->set(['status' => 'completed'])->update();
            return redirect()->to('/pomodoro');
        } catch (\Exception $e) {
            return redirect()->to('/pomodoro')->with('error', 'Gagal menyelesaikan pomodoro: ' . $e->getMessage());
        }
    }

    public function timer($id = null)
    {
        if (!session()->get('user_id') || empty($id)) {
            return redirect()->to('/pomodoro');
        }
        
        try {
            $model = new M_Pomodoro();
            $pomodoro = $model->where('pomodoro_id', $id)->first();
            
            if (!$pomodoro) {
                return redirect()->to('/pomodoro')->with('error', 'Pomodoro tidak ditemukan');
            }
            
            return view('Backend/Pomodoro/timer', ['pomodoro' => $pomodoro]);
        } catch (\Exception $e) {
            return redirect()->to('/pomodoro')->with('error', 'Gagal memuat timer: ' . $e->getMessage());
        }
    }

    public function updateTimer()
    {
        try {
            $id = $this->request->getPost('pomodoro_id');
            $elapsed = $this->request->getPost('elapsed');
            $status = $this->request->getPost('status');
            
            if (empty($id)) {
                return $this->response->setJSON(['success' => false, 'message' => 'ID tidak valid']);
            }
            
            $model = new M_Pomodoro();
            $pomodoro = $model->where('pomodoro_id', $id)->first();
            
            if (!$pomodoro) {
                return $this->response->setJSON(['success' => false, 'message' => 'Pomodoro tidak ditemukan']);
            }
            
            $data = [
                'elapsed_time' => $elapsed,
                'status' => $status,
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            if ($status === 'completed') {
                $data['completed_at'] = date('Y-m-d H:i:s');
            }
            
            $model->where('pomodoro_id', $id)->set($data)->update();

            // Sinkronkan ke tbl_timers jika ada
            $timerModel = new \App\Models\M_Timer();
            $timerModel->where('pomodoro_id', $id)->set([
                'elapsed_time' => $elapsed,
                'status' => $status
            ])->update();
            
            return $this->response->setJSON(['success' => true, 'message' => 'Timer berhasil diupdate']);
        } catch (\Exception $e) {
            return $this->response->setJSON(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function completeAjax($id)
    {
        $model = new M_Pomodoro();
        $pomodoro = $model->where('pomodoro_id', $id)->first();
        if (!$pomodoro) {
            return $this->response->setJSON(['success' => false, 'message' => 'Pomodoro tidak ditemukan']);
        }
        $model->where('pomodoro_id', $id)->set(['status' => 'completed', 'completed_at' => date('Y-m-d H:i:s')])->update();
        // Update timer terkait jika ada
        $timerModel = new \App\Models\M_Timer();
        $timerModel->where('pomodoro_id', $id)->set(['status' => 'completed'])->update();
        return $this->response->setJSON(['success' => true]);
    }
} 