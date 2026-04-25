<?php
namespace App\Controllers;
use App\Models\M_Pomodoro;
use App\Models\M_Task;

class Pomodoro extends BaseController {
    protected $pomoModel;
    protected $taskModel;

    public function __construct() {
        $this->pomoModel = new M_Pomodoro();
        $this->taskModel = new M_Task();
    }

    public function index() {
        $userId = session()->get('user_id');
        $pomodoros = ($userId) ? $this->pomoModel->where('user_id', $userId)->orderBy('created_at', 'DESC')->findAll() : [];
        return view('Backend/Pomodoro/list', [
            'pomodoros' => $pomodoros,
            'is_guest'  => !$userId
        ]);
    }

    public function create() {
        $userId = session()->get('user_id');
        
        // Inisialisasi data dasar
        $data = [
            'is_guest'     => !$userId,
            'pendingTasks' => [] // Selalu buat array kosong agar View tidak error
        ];
        
        // Jika login, baru ambil data dari database
        if ($userId) {
            $data['pendingTasks'] = $this->taskModel->where([
                'user_id' => $userId, 
                'completed' => 0
            ])->findAll();
        }
        
        return view('Backend/Pomodoro/form', $data);
    }

    public function store() {
        $userId = session()->get('user_id');
        if (!$userId) {
            // Guest Logic: Simpan ke session untuk sementara
            $id = 'GUEST-' . time();
            session()->setFlashdata('guest_pomo', [
                'pomodoro_id' => $id,
                'title' => $this->request->getPost('title'),
                'duration' => $this->request->getPost('duration'),
                'break_duration' => $this->request->getPost('break_duration'),
                'status' => 'pending', 'elapsed_time' => 0
            ]);
            return redirect()->to('/pomodoro/timer/' . $id);
        }

        $id = $this->pomoModel->generatePomodoroId();
        $this->pomoModel->insert([
            'pomodoro_id'    => $id,
            'user_id'        => $userId,
            'title'          => $this->request->getPost('title'),
            'duration'       => $this->request->getPost('duration'),
            'break_duration' => $this->request->getPost('break_duration'),
            'task_id'        => $this->request->getPost('task_id') ?: null,
            'status'         => 'pending'
        ]);
        return redirect()->to('/pomodoro/timer/' . $id);
    }

    public function timer($id) {
        $userId = session()->get('user_id');
        if (strpos($id, 'GUEST') !== false) {
            $pomo = session()->getFlashdata('guest_pomo');
            $is_guest = true;
        } else {
            $pomo = $this->pomoModel->find($id);
            $is_guest = false;
        }
        if (!$pomo) return redirect()->to('/pomodoro');
        return view('Backend/Pomodoro/timer', ['pomodoro' => $pomo, 'is_guest' => $is_guest]);
    }

    public function delete($id) {
        $this->pomoModel->delete($id);
        return redirect()->to('/pomodoro')->with('success', 'Sesi berhasil dihapus!');
    }

    // Endpoint untuk JavaScript
    
    public function edit($id) {
        $userId = session()->get('user_id');
        if (!$userId) return redirect()->to('/pomodoro');

        $pomo = $this->pomoModel->where(['pomodoro_id' => $id, 'user_id' => $userId])->first();
        if (!$pomo) return redirect()->to('/pomodoro')->with('error', 'Sesi tidak ditemukan');

        $data = [
            'title' => 'Edit Sesi Pomodoro',
            'pomodoro' => $pomo,
            'pendingTasks' => $this->taskModel->where(['user_id' => $userId, 'completed' => 0])->findAll(),
            'is_guest' => false
        ];

        return view('Backend/Pomodoro/form', $data);
    }

    public function update($id) {
        $userId = session()->get('user_id');
        if (!$userId) return redirect()->to('/pomodoro');

        $dataUpdate = [
            'title' => $this->request->getPost('title'),
            'duration' => $this->request->getPost('duration'),
            'break_duration' => $this->request->getPost('break_duration'),
            'task_id' => $this->request->getPost('task_id') ?: null,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $this->pomoModel->where(['pomodoro_id' => $id, 'user_id' => $userId])->set($dataUpdate)->update();
        return redirect()->to('/pomodoro')->with('success', 'Sesi berhasil diperbarui!');
    }

    public function completeAjax($id) {
        $pomo = $this->pomoModel->find($id);
        if ($pomo) {
            $this->pomoModel->update($id, [
                'status' => 'completed',
                'completed' => 1,
                'completed_at' => date('Y-m-d H:i:s')
            ]);
            // Auto-update Task
            if ($pomo['task_id']) {
                $this->taskModel->update($pomo['task_id'], [
                    'completed' => 1,
                    'completed_at' => date('Y-m-d H:i:s')
                ]);
            }
        }
        return $this->response->setJSON(['success' => true]);
    }
}