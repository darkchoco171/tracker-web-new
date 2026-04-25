<?php

namespace App\Controllers;

use App\Models\M_Task;
use App\Models\M_Timer;
use App\Models\M_Reminder;
use App\Models\M_Report;
use App\Models\M_Pomodoro;

class Dashboard extends BaseController
{
    public function index()
    {
        $session = session();
        $userId  = $session->get('user_id');
        $role    = $session->get('role');

        // Satpam (AuthFilter) sudah menjaga pintu, kita tinggal ambil data
        $taskModel     = new M_Task();
        $timerModel    = new M_Timer();
        $reminderModel = new M_Reminder();
        $reportModel   = new M_Report();
        $pomodoroModel = new M_Pomodoro();

        // --- 1. DATA UNTUK GUEST (Penting agar tidak error Undefined $stat) ---
        // Variabel $stat ini dicari oleh baris ke-29 di View Anda
        $stat = [
            'tasks'     => 0,
            'pomodoros' => 0,
            'reminders' => 0,
            'reports'   => 0
        ];

        // --- 2. DATA UNTUK MEMBER (User Login) ---
        // Variabel-variabel ini dicari oleh bagian 'if (session(user_id))' di View Anda
        $taskStats     = ['total' => 0, 'completed' => 0, 'pending' => 0, 'completion_rate' => 0];
        $pomodoroStats = ['total_hours' => 0, 'total_sessions' => 0];
        $reminderStats = ['pending' => 0, 'sent_rate' => 0, 'total' => 0, 'sent' => 0];
        $recentTasks   = [];

        if ($userId) {
            // Ambil data asli dari Database
            $taskStats   = $taskModel->getTaskStatsOptimized($userId);
            $recentTasks = $taskModel->where('user_id', $userId)->orderBy('created_at', 'DESC')->limit(5)->findAll();
            
            // Untuk sementara kita isi 0, nanti bisa kita buatkan fungsi hitungnya di Model masing-masing
            $pomodoroStats = ['total_hours' => 0, 'total_sessions' => 0]; 
            $reminderStats = ['pending' => 0, 'sent_rate' => 0, 'total' => 0, 'sent' => 0];
        }

        // --- 3. KIRIM KE VIEW ---
        // Nama-nama kunci di bawah ini HARUS SAMA dengan variabel di file View
        $data = [
            'title'           => 'Dashboard Utama',
            'user_fullname'   => $session->get('fullname'),
            'stat'            => $stat,          // Ini yang tadi bikin error karena belum ada
            'taskStats'       => $taskStats,     // Digunakan di bagian Member
            'pomodoroStats'   => $pomodoroStats,
            'reminderStats'   => $reminderStats,
            'recentTasks'     => $recentTasks,
            'recentReminders' => [], 
            'recentReports'   => [],
            'recentPomodoros' => []
        ];

        return view('Backend/Dashboard/index', $data);
    }
}