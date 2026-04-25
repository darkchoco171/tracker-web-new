<?php
namespace App\Controllers;

use App\Models\M_Reminder;

class Reminder extends BaseController
{
    protected $remindModel;

    public function __construct() {
        $this->remindModel = new M_Reminder();
    }

    public function index()
    {
        $userId = session()->get('user_id');
        // Member: Ambil dari DB. Guest: Kosong (ajakan login)
        $reminders = ($userId) ? $this->remindModel->where('user_id', $userId)->orderBy('remind_at', 'ASC')->findAll() : [];
        
        return view('Backend/Reminder/list', ['reminders' => $reminders]);
    }

    public function create()
    {
        if (!session()->get('user_id')) return redirect()->to('/auth/login');
        return view('Backend/Reminder/form');
    }

    public function store()
    {
        $userId = session()->get('user_id');
        if (!$userId) return redirect()->to('/auth/login');
        
        $date = $this->request->getPost('reminder_date');
        $time = $this->request->getPost('reminder_time');

        $this->remindModel->insert([
            'reminder_id'   => $this->remindModel->generateReminderId(),
            'user_id'       => $userId,
            'title'         => $this->request->getPost('title'),
            'message'       => $this->request->getPost('message'),
            'reminder_date' => $date,
            'reminder_time' => $time,
            'remind_at'     => $date . ' ' . $time, // Gabungan untuk mempermudah notifikasi
            'is_sent'       => 0
        ]);
        
        return redirect()->to('/reminder')->with('success', 'Reminder berhasil ditambahkan!');
    }

    public function delete($id)
    {
        $userId = session()->get('user_id');
        if (!$userId) return redirect()->to('/reminder');
        
        $this->remindModel->where(['reminder_id' => $id, 'user_id' => $userId])->delete();
        return redirect()->to('/reminder')->with('success', 'Reminder berhasil dihapus');
    }
}