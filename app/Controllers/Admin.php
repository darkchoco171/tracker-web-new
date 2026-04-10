<?php
namespace App\Controllers;

use App\Models\M_Task;
use App\Models\M_Pomodoro;
use App\Models\M_Reminder;
use App\Models\M_Report;
use App\Models\M_Timer;
use App\Models\M_Member;

class Admin extends BaseController
{
    public function __construct()
    {
        // Check if user is admin
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard-index')->with('error', 'Akses ditolak. Hanya admin yang dapat mengakses halaman ini.');
        }
    }

    public function index()
    {
        $memberModel = new M_Member();
        $taskModel = new M_Task();
        $pomodoroModel = new M_Pomodoro();
        $reminderModel = new M_Reminder();
        $reportModel = new M_Report();
        $timerModel = new M_Timer();

        $data = [
            'total_members' => $memberModel->countAllResults(),
            'total_tasks' => $taskModel->countAllResults(),
            'total_pomodoros' => $pomodoroModel->countAllResults(),
            'total_reminders' => $reminderModel->countAllResults(),
            'total_reports' => $reportModel->countAllResults(),
            'total_timers' => $timerModel->countAllResults(),
            'recent_members' => $memberModel->orderBy('created_at', 'DESC')->findAll(5),
            'recent_tasks' => $taskModel->orderBy('created_at', 'DESC')->findAll(5),
            'recent_pomodoros' => $pomodoroModel->orderBy('created_at', 'DESC')->findAll(5),
            'recent_reminders' => $reminderModel->orderBy('created_at', 'DESC')->findAll(5),
            'recent_reports' => $reportModel->orderBy('created_at', 'DESC')->findAll(5)
        ];

        return view('Backend/Admin/index', $data);
    }

    // Admin Task Management
    public function tasks()
    {
        $taskModel = new M_Task();
        $memberModel = new M_Member();

        $tasks = $taskModel->select('tbl_tasks.*, tbl_members.fullname as member_name')
                          ->join('tbl_members', 'tbl_members.user_id = tbl_tasks.user_id', 'left')
                          ->orderBy('tbl_tasks.created_at', 'DESC')
                          ->findAll();

        return view('Backend/Admin/tasks', ['tasks' => $tasks]);
    }

    // Admin Pomodoro Management
    public function pomodoros()
    {
        $pomodoroModel = new M_Pomodoro();
        $memberModel = new M_Member();

        $pomodoros = $pomodoroModel->select('tbl_pomodoro_sessions.*, tbl_members.fullname as member_name')
                                  ->join('tbl_members', 'tbl_members.user_id = tbl_pomodoro_sessions.user_id', 'left')
                                  ->orderBy('tbl_pomodoro_sessions.created_at', 'DESC')
                                  ->findAll();

        return view('Backend/Admin/pomodoros', ['pomodoros' => $pomodoros]);
    }

    // Admin Reminder Management
    public function reminders()
    {
        $reminderModel = new M_Reminder();
        $memberModel = new M_Member();

        $reminders = $reminderModel->select('tbl_reminders.*, tbl_members.fullname as member_name')
                                  ->join('tbl_members', 'tbl_members.user_id = tbl_reminders.user_id', 'left')
                                  ->orderBy('tbl_reminders.created_at', 'DESC')
                                  ->findAll();

        return view('Backend/Admin/reminders', ['reminders' => $reminders]);
    }

    // Admin Report Management
    public function reports()
    {
        $reportModel = new M_Report();
        $memberModel = new M_Member();

        $reports = $reportModel->select('tbl_reports.*, tbl_members.fullname as member_name')
                              ->join('tbl_members', 'tbl_members.user_id = tbl_reports.user_id', 'left')
                              ->orderBy('tbl_reports.created_at', 'DESC')
                              ->findAll();

        return view('Backend/Admin/reports', ['reports' => $reports]);
    }

    // Admin Timer Management
    public function timers()
    {
        $timerModel = new M_Timer();
        $memberModel = new M_Member();

        $timers = $timerModel->select('tbl_timers.*, tbl_members.fullname as member_name')
                            ->join('tbl_members', 'tbl_members.user_id = tbl_timers.user_id', 'left')
                            ->orderBy('tbl_timers.created_at', 'DESC')
                            ->findAll();

        return view('Backend/Admin/timers', ['timers' => $timers]);
    }

    // Admin Member Management
    public function members()
    {
        $memberModel = new M_Member();
        $taskModel = new M_Task();
        $pomodoroModel = new M_Pomodoro();

        $members = $memberModel->findAll();
        
        // Add statistics for each member
        foreach ($members as &$member) {
            $member['total_tasks'] = $taskModel->where('user_id', $member['user_id'])->countAllResults();
            $member['total_pomodoros'] = $pomodoroModel->where('user_id', $member['user_id'])->countAllResults();
        }

        return view('Backend/Admin/members', ['members' => $members]);
    }

    // Delete operations for admin
    public function deleteTask($id)
    {
        $taskModel = new M_Task();
        $taskModel->where('task_id', $id)->delete();
        return redirect()->to('/admin/tasks')->with('success', 'Tugas berhasil dihapus');
    }

    public function deletePomodoro($id)
    {
        $pomodoroModel = new M_Pomodoro();
        try {
            $pomodoroModel->where('pomodoro_id', $id)->delete();
            return redirect()->to('/admin/pomodoros')->with('success', 'Pomodoro berhasil dihapus');
        } catch (\Exception $e) {
            // Cek jika error karena foreign key constraint
            if (strpos($e->getMessage(), 'foreign key constraint') !== false) {
                return redirect()->to('/admin/pomodoros')->with('error', 'Pomodoro tidak bisa dihapus karena masih ada timer terkait. Silakan hapus timer terlebih dahulu.');
            }
            return redirect()->to('/admin/pomodoros')->with('error', 'Gagal menghapus pomodoro: ' . $e->getMessage());
        }
    }

    public function deleteReminder($id)
    {
        $reminderModel = new M_Reminder();
        $reminderModel->where('reminder_id', $id)->delete();
        return redirect()->to('/admin/reminders')->with('success', 'Reminder berhasil dihapus');
    }

    public function deleteReport($id)
    {
        $reportModel = new M_Report();
        $reportModel->where('report_id', $id)->delete();
        return redirect()->to('/admin/reports')->with('success', 'Report berhasil dihapus');
    }

    public function deleteTimer($id)
    {
        $timerModel = new M_Timer();
        $timerModel->where('timer_id', $id)->delete();
        return redirect()->to('/admin/timers')->with('success', 'Timer berhasil dihapus');
    }

    public function deleteMember($id)
    {
        $memberModel = new M_Member();
        $memberModel->where('user_id', $id)->delete();
        return redirect()->to('/admin/members')->with('success', 'Member berhasil dihapus');
    }
} 