<?php
namespace App\Controllers;

use App\Models\M_Reminder;

class Reminder extends BaseController
{
    public function index()
    {
        if (!session()->get('user_id')) {
            // Data dummy untuk guest
            $reminders = [
                [
                    'title' => 'Contoh Reminder 1',
                    'reminder_date' => date('Y-m-d', strtotime('+1 days')),
                    'reminder_time' => '09:00:00',
                    'is_sent' => false
                ],
                [
                    'title' => 'Contoh Reminder 2',
                    'reminder_date' => date('Y-m-d', strtotime('+2 days')),
                    'reminder_time' => '14:00:00',
                    'is_sent' => false
                ]
            ];
            return view('Backend/Reminder/list', ['reminders' => $reminders, 'pager' => null]);
        }
        $model = new M_Reminder();
        $user_id = session()->get('user_id');
        $reminders = $model->getByUser($user_id);
        return view('Backend/Reminder/list', ['reminders' => $reminders]);
    }

    public function create()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login');
        }
        return view('Backend/Reminder/form');
    }

    public function store()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login');
        }
        
        $model = new M_Reminder();
        $data = [
            'reminder_id' => $model->generateReminderId(),
            'title' => $this->request->getPost('title'),
            'message' => $this->request->getPost('message'),
            'reminder_date' => $this->request->getPost('reminder_date'),
            'reminder_time' => $this->request->getPost('reminder_time'),
            'user_id' => session()->get('user_id'),
            'is_sent' => false,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $model->insert($data);
            
            // Kirim email reminder ke user
            $userEmail = session()->get('email'); // Pastikan session email tersedia
            if ($userEmail) {
                $emailService = new \App\Libraries\EmailService();
                $subject = 'Reminder dari Fokusin: ' . $data['title'];
                $message = $data['message'] . "\nWaktu: " . $data['reminder_date'] . ' ' . $data['reminder_time'];
                $emailService->sendReminder($userEmail, $subject, $message);
            }
            
            return redirect()->to('/reminder')->with('success', 'Reminder berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->to('/reminder/create')->with('error', 'Gagal menambahkan reminder: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login');
        }
        
        $model = new M_Reminder();
        $reminder = $model->where('reminder_id', $id)
                         ->where('user_id', session()->get('user_id'))
                         ->first();
        
        if (!$reminder) {
            return redirect()->to('/reminder')->with('error', 'Reminder tidak ditemukan');
        }
        
        return view('Backend/Reminder/form', ['reminder' => $reminder]);
    }

    public function update($id)
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login');
        }
        
        $model = new M_Reminder();
        $reminder = $model->where('reminder_id', $id)
                         ->where('user_id', session()->get('user_id'))
                         ->first();
        
        if (!$reminder) {
            return redirect()->to('/reminder')->with('error', 'Reminder tidak ditemukan');
        }
        
        $data = [
            'title' => $this->request->getPost('title'),
            'message' => $this->request->getPost('message'),
            'reminder_date' => $this->request->getPost('reminder_date'),
            'reminder_time' => $this->request->getPost('reminder_time'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $model->where('reminder_id', $id)->set($data)->update();
            return redirect()->to('/reminder')->with('success', 'Reminder berhasil diupdate');
        } catch (\Exception $e) {
            return redirect()->to('/reminder/edit/' . $id)->with('error', 'Gagal mengupdate reminder: ' . $e->getMessage());
        }
    }

    public function delete($id = null)
    {
        if (!session()->get('user_id') || empty($id)) {
            return redirect()->to('/reminder');
        }
        
        $model = new M_Reminder();
        $reminder = $model->where('reminder_id', $id)
                         ->where('user_id', session()->get('user_id'))
                         ->first();
        
        if (!$reminder) {
            return redirect()->to('/reminder')->with('error', 'Reminder tidak ditemukan');
        }
        
        try {
            $model->where('reminder_id', $id)->delete();
            return redirect()->to('/reminder')->with('success', 'Reminder berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->to('/reminder')->with('error', 'Gagal menghapus reminder: ' . $e->getMessage());
        }
    }
} 