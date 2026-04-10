<?php
namespace App\Controllers;

use App\Models\M_Timer;
use App\Models\M_Task;
use App\Models\M_Pomodoro;

class Timer extends BaseController
{
    public function index()
    {
        $user_id = session()->get('user_id');
        $task_id = $this->request->getGet('task_id');
        $model = new M_Timer();
        if ($user_id) {
            // Tampilkan timer milik user + timer guest
            $timers = $model->where('(user_id = "' . $user_id . '" OR user_id IS NULL)')
                            ->orderBy('created_at', 'DESC')
                            ->findAll();
        } else {
            // Guest: hanya timer guest
            $timers = $model->where('user_id', null)
                            ->orderBy('created_at', 'DESC')
                            ->findAll();
        }
        $pomodoroModel = new \App\Models\M_Pomodoro();
        foreach ($timers as &$timer) {
            if (($timer['method'] ?? '') === 'pomodoro' && !empty($timer['pomodoro_id'])) {
                $pomodoro = $pomodoroModel->where('pomodoro_id', $timer['pomodoro_id'])->first();
                if ($pomodoro && isset($pomodoro['status'])) {
                    $timer['status'] = $pomodoro['status'];
                }
            }
        }
        unset($timer);
        return view('Backend/Timer/list', ['timers' => $timers, 'task_id' => $task_id]);
    }

    public function create()
    {
        $taskModel = new M_Task();
        $user_id = session()->get('user_id');
        $tasks = $user_id ? $taskModel->getTasksByUser($user_id) : [];
        $task_id = $this->request->getGet('task_id');
        return view('Backend/Timer/form', ['tasks' => $tasks, 'task_id' => $task_id]);
    }

    public function store()
    {
        $user_id = session()->get('user_id');
        $model = new \App\Models\M_Timer();
        $pomodoroModel = new \App\Models\M_Pomodoro();
        $method = $this->request->getPost('method');
        $timer_id = $model->generateTimerId();
        $pomodoro_id = null;
        $data = [
            'timer_id' => $timer_id,
            'user_id' => $user_id ?: null,
            'title' => $this->request->getPost('title'),
            'task_id' => $this->request->getPost('task_id') ?: null,
            'start_time' => $this->request->getPost('start_time'),
            'end_time' => $this->request->getPost('end_time'),
            'duration' => $this->request->getPost('duration'),
            'method' => $method,
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        ];
        if ($method === 'pomodoro') {
            $pomodoro_id = $pomodoroModel->generatePomodoroId();
            $pomodoroData = [
                'pomodoro_id' => $pomodoro_id,
                'title' => $data['title'],
                'duration' => $data['duration'],
                'break_duration' => 5,
                'task_id' => $this->request->getPost('task_id') ?: null,
                'status' => 'Not Started',
                'user_id' => $user_id ?: null,
                'started_at' => null,
                'completed_at' => null,
                'elapsed_time' => 0,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            $pomodoroModel->insert($pomodoroData);
            $data['pomodoro_id'] = $pomodoro_id;
        }
        $model->insert($data);
        return redirect()->to('/timer')->with('success', 'Timer berhasil ditambahkan');
    }

    public function edit($id)
    {
        $user_id = session()->get('user_id');
        $model = new M_Timer();
        if ($user_id) {
            $timer = $model->where('timer_id', $id)
                           ->where('(user_id = "' . $user_id . '" OR user_id IS NULL)')
                           ->first();
        } else {
            $timer = $model->where('timer_id', $id)
                           ->where('user_id', null)
                           ->first();
        }
        if (!$timer) {
            return redirect()->to('/timer')->with('error', 'Timer tidak ditemukan');
        }
        $taskModel = new M_Task();
        $tasks = $user_id ? $taskModel->getTasksByUser($user_id) : [];
        return view('Backend/Timer/form', ['timer' => $timer, 'tasks' => $tasks, 'task_id' => $timer['task_id']]);
    }

    public function update($id)
    {
        $user_id = session()->get('user_id');
        $model = new M_Timer();
        if ($user_id) {
            $timer = $model->where('timer_id', $id)
                           ->where('(user_id = "' . $user_id . '" OR user_id IS NULL)')
                           ->first();
        } else {
            $timer = $model->where('timer_id', $id)
                           ->where('user_id', null)
                           ->first();
        }
        if (!$timer) {
            return redirect()->to('/timer')->with('error', 'Timer tidak ditemukan');
        }
        $data = [
            'title' => $this->request->getPost('title'),
            'task_id' => $this->request->getPost('task_id') ?: null,
            'start_time' => $this->request->getPost('start_time'),
            'end_time' => $this->request->getPost('end_time'),
            'duration' => $this->request->getPost('duration'),
            'method' => $this->request->getPost('method')
        ];
        $model->where('timer_id', $id)->set($data)->update();
        return redirect()->to('/timer')->with('success', 'Timer berhasil diupdate');
    }

    public function delete($id)
    {
        $user_id = session()->get('user_id');
        $model = new M_Timer();
        if ($user_id) {
            $timer = $model->where('timer_id', $id)
                           ->where('(user_id = "' . $user_id . '" OR user_id IS NULL)')
                           ->first();
        } else {
            $timer = $model->where('timer_id', $id)
                           ->where('user_id', null)
                           ->first();
        }
        if (!$timer) {
            return redirect()->to('/timer')->with('error', 'Timer tidak ditemukan');
        }
        $model->where('timer_id', $id)->delete();
        return redirect()->to('/timer')->with('success', 'Timer berhasil dihapus');
    }

    public function complete($id)
    {
        $model = new M_Timer();
        $timer = $model->where('timer_id', $id)->first();
        if (!$timer) {
            return $this->response->setJSON(['success' => false, 'message' => 'Timer tidak ditemukan']);
        }
        $model->where('timer_id', $id)->set(['status' => 'completed'])->update();
        return $this->response->setJSON(['success' => true]);
    }

    public function run($id)
    {
        $model = new M_Timer();
        $timer = $model->where('timer_id', $id)->first();
        if (!$timer) {
            return redirect()->to('/timer')->with('error', 'Timer tidak ditemukan');
        }
        return view('Backend/Timer/timer', ['timer' => $timer]);
    }
} 