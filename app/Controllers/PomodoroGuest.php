<?php
namespace App\Controllers;

use App\Models\M_Pomodoro;

class PomodoroGuest extends BaseController
{
    public function index()
    {
        $model = new M_Pomodoro();
        // Hanya tampilkan pomodoro guest (user_id NULL)
        $pomodoros = $model->where('user_id', null)->orderBy('created_at', 'DESC')->findAll();
        return view('Backend/Pomodoro/list', ['pomodoros' => $pomodoros, 'is_guest' => true]);
    }

    public function create()
    {
        // Tampilkan form tanpa butuh login
        return view('Backend/Pomodoro/form', ['is_guest' => true]);
    }

    public function store()
    {
        $model = new M_Pomodoro();
        $data = [
            'pomodoro_id'    => $model->generatePomodoroId(),
            'title'          => $this->request->getPost('title'),
            'duration'       => $this->request->getPost('duration'),
            'break_duration' => $this->request->getPost('break_duration'),
            'status'         => 'pending',
            'user_id'        => null, // Guest
            'created_at'     => date('Y-m-d H:i:s'),
            'updated_at'     => date('Y-m-d H:i:s')
        ];
        $model->insert($data);
        return redirect()->to('/pomodoro-guest')->with('success', 'Pomodoro guest berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $model = new M_Pomodoro();
        $pomodoro = $model->where('pomodoro_id', $id)->where('user_id', null)->first();
        if (!$pomodoro) {
            return redirect()->to('/pomodoro-guest')->with('error', 'Pomodoro tidak ditemukan');
        }
        return view('Backend/Pomodoro/form', ['pomodoro' => $pomodoro, 'is_guest' => true]);
    }

    public function update($id)
    {
        $model = new M_Pomodoro();
        $pomodoro = $model->where('pomodoro_id', $id)->where('user_id', null)->first();
        if (!$pomodoro) {
            return redirect()->to('/pomodoro-guest')->with('error', 'Pomodoro tidak ditemukan');
        }
        $data = [
            'title' => $this->request->getPost('title'),
            'duration' => $this->request->getPost('duration'),
            'break_duration' => $this->request->getPost('break_duration'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        $model->where('pomodoro_id', $id)->set($data)->update();
        return redirect()->to('/pomodoro-guest')->with('success', 'Pomodoro berhasil diperbarui!');
    }

    public function delete($id)
    {
        $model = new M_Pomodoro();
        $pomodoro = $model->where('pomodoro_id', $id)->where('user_id', null)->first();
        if (!$pomodoro) {
            return redirect()->to('/pomodoro-guest')->with('error', 'Pomodoro tidak ditemukan');
        }
        $model->where('pomodoro_id', $id)->delete();
        return redirect()->to('/pomodoro-guest')->with('success', 'Pomodoro berhasil dihapus!');
    }

    public function start($id)
    {
        $model = new M_Pomodoro();
        $pomodoro = $model->where('pomodoro_id', $id)->where('user_id', null)->first();
        if (!$pomodoro) {
            return redirect()->to('/pomodoro-guest')->with('error', 'Pomodoro tidak ditemukan');
        }
        $model->where('pomodoro_id', $id)->set([
            'status' => 'in_progress',
            'started_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ])->update();
        return redirect()->to('/pomodoro-guest/timer/' . $id);
    }

    public function pause($id)
    {
        $model = new M_Pomodoro();
        $pomodoro = $model->where('pomodoro_id', $id)->where('user_id', null)->first();
        if (!$pomodoro) {
            return redirect()->to('/pomodoro-guest')->with('error', 'Pomodoro tidak ditemukan');
        }
        $model->where('pomodoro_id', $id)->set([
            'status' => 'paused',
            'updated_at' => date('Y-m-d H:i:s')
        ])->update();
        return redirect()->to('/pomodoro-guest/timer/' . $id);
    }

    public function resume($id)
    {
        $model = new M_Pomodoro();
        $pomodoro = $model->where('pomodoro_id', $id)->where('user_id', null)->first();
        if (!$pomodoro) {
            return redirect()->to('/pomodoro-guest')->with('error', 'Pomodoro tidak ditemukan');
        }
        $model->where('pomodoro_id', $id)->set([
            'status' => 'in_progress',
            'updated_at' => date('Y-m-d H:i:s')
        ])->update();
        return redirect()->to('/pomodoro-guest/timer/' . $id);
    }

    public function complete($id)
    {
        $model = new M_Pomodoro();
        $pomodoro = $model->where('pomodoro_id', $id)->where('user_id', null)->first();
        if (!$pomodoro) {
            return redirect()->to('/pomodoro-guest')->with('error', 'Pomodoro tidak ditemukan');
        }
        $model->where('pomodoro_id', $id)->set([
            'status' => 'completed',
            'completed_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ])->update();
        return redirect()->to('/pomodoro-guest')->with('success', 'Pomodoro selesai!');
    }

    public function timer($id)
    {
        $model = new M_Pomodoro();
        $pomodoro = $model->where('pomodoro_id', $id)->where('user_id', null)->first();
        if (!$pomodoro) {
            return redirect()->to('/pomodoro-guest')->with('error', 'Pomodoro tidak ditemukan');
        }
        return view('Backend/Pomodoro/timer', ['pomodoro' => $pomodoro, 'is_guest' => true]);
    }
} 