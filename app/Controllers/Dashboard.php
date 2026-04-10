<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\M_Task;
use App\Models\M_Pomodoro;
use App\Models\M_Reminder;
use App\Models\M_Report;
use App\Models\M_Member;

class Dashboard extends BaseController
{
    public function index()
    {
        $taskModel = new M_Task();
        $pomodoroModel = new M_Pomodoro();
        $reminderModel = new M_Reminder();
        $reportModel = new M_Report();
        $memberModel = new M_Member();

        if (!session()->get('user_id')) {
            // Data dummy untuk guest
            $stat = [
                'tasks' => 0,
                'pomodoros' => 0,
                'reminders' => 0,
                'reports' => 0,
                'members' => 0
            ];
            $taskStats = [
                'total' => 0,
                'completed' => 0,
                'pending' => 0,
                'completion_rate' => 0
            ];
            $pomodoroStats = [
                'total_sessions' => 0,
                'total_duration' => 0,
                'today_sessions' => 0
            ];
            $reminderStats = [
                'total' => 0,
                'sent' => 0,
                'pending' => 0
            ];
            $recentTasks = [];
            $recentPomodoros = [];
            $recentReminders = [];
            $recentReports = [];
        } else {
            $user_id = session()->get('user_id');
            $role = session()->get('role');

            if ($role === 'admin') {
                // Admin melihat semua data member
                $stat = [
                    'tasks' => $taskModel->countAllResults(),
                    'pomodoros' => $pomodoroModel->countAllResults(),
                    'reminders' => $reminderModel->countAllResults(),
                    'reports' => $reportModel->countAllResults(),
                    'members' => $memberModel->countAllResults()
                ];
                $taskStats = $taskModel->getTaskStats($user_id);
                $pomodoroStats = $this->getPomodoroStats($pomodoroModel, $user_id);
                $reminderStats = $this->getReminderStats($reminderModel, $user_id);
                $recentTasks = $taskModel->orderBy('created_at', 'DESC')->findAll(5);
                $recentPomodoros = $pomodoroModel->orderBy('created_at', 'DESC')->findAll(3);
                $recentReminders = $reminderModel->orderBy('created_at', 'DESC')->findAll(3);
                $recentReports = $reportModel->orderBy('created_at', 'DESC')->findAll(3);
            } else {
                // Member hanya melihat data sendiri
                $stat = [
                    'tasks' => $taskModel->where('user_id', $user_id)->countAllResults(),
                    'pomodoros' => $pomodoroModel->where('user_id', $user_id)->countAllResults(),
                    'reminders' => $reminderModel->where('user_id', $user_id)->countAllResults(),
                    'reports' => $reportModel->where('user_id', $user_id)->countAllResults(),
                    'members' => 0
                ];
                $taskStats = $taskModel->getTaskStats($user_id);
                $pomodoroStats = $this->getPomodoroStats($pomodoroModel, $user_id);
                $reminderStats = $this->getReminderStats($reminderModel, $user_id);
                $recentTasks = $taskModel->where('user_id', $user_id)->orderBy('created_at', 'DESC')->findAll(5);
                $recentPomodoros = $pomodoroModel->where('user_id', $user_id)->orderBy('created_at', 'DESC')->findAll(3);
                $recentReminders = $reminderModel->where('user_id', $user_id)->orderBy('created_at', 'DESC')->findAll(3);
                $recentReports = $reportModel->where('user_id', $user_id)->orderBy('created_at', 'DESC')->findAll(3);
            }
        }

        return view('Backend/Dashboard/index', [
            'stat' => $stat,
            'taskStats' => $taskStats,
            'pomodoroStats' => $pomodoroStats,
            'reminderStats' => $reminderStats,
            'recentTasks' => $recentTasks,
            'recentPomodoros' => $recentPomodoros,
            'recentReminders' => $recentReminders,
            'recentReports' => $recentReports
        ]);
    }

    private function getPomodoroStats($pomodoroModel, $user_id)
    {
        $totalSessions = $pomodoroModel->where('user_id', $user_id)->countAllResults();
        $todaySessions = $pomodoroModel->where('user_id', $user_id)
                                     ->where('DATE(created_at)', date('Y-m-d'))
                                     ->countAllResults();
        
        // Calculate total duration from completed sessions
        $completedSessions = $pomodoroModel->where('user_id', $user_id)
                                         ->where('status', 'completed')
                                         ->findAll();
        
        $totalDuration = 0;
        $totalCompletedSessions = 0;
        
        foreach ($completedSessions as $session) {
            // Calculate actual duration from started_at and completed_at if available
            if (isset($session['started_at']) && isset($session['completed_at'])) {
                $startTime = strtotime($session['started_at']);
                $endTime = strtotime($session['completed_at']);
                $duration = ($endTime - $startTime) / 60; // Convert to minutes
                $totalDuration += $duration;
            } elseif (isset($session['elapsed_time'])) {
                // Use elapsed_time if available (in seconds, convert to minutes)
                $totalDuration += $session['elapsed_time'] / 60;
            } else {
                // Fallback to duration field or default 25 minutes
                $totalDuration += $session['duration'] ?? 25;
            }
            $totalCompletedSessions++;
        }
        
        // Calculate weekly and monthly stats
        $weekStart = date('Y-m-d', strtotime('monday this week'));
        $monthStart = date('Y-m-01');
        
        $weeklySessions = $pomodoroModel->where('user_id', $user_id)
                                      ->where('DATE(created_at) >=', $weekStart)
                                      ->countAllResults();
        
        $monthlySessions = $pomodoroModel->where('user_id', $user_id)
                                       ->where('DATE(created_at) >=', $monthStart)
                                       ->countAllResults();

        return [
            'total_sessions' => $totalSessions,
            'completed_sessions' => $totalCompletedSessions,
            'total_duration' => round($totalDuration, 1), // Total minutes
            'total_hours' => round($totalDuration / 60, 1), // Total hours
            'today_sessions' => $todaySessions,
            'weekly_sessions' => $weeklySessions,
            'monthly_sessions' => $monthlySessions,
            'avg_duration' => $totalCompletedSessions > 0 ? round($totalDuration / $totalCompletedSessions, 1) : 0,
            'completion_rate' => $totalSessions > 0 ? round(($totalCompletedSessions / $totalSessions) * 100, 1) : 0
        ];
    }

    private function getReminderStats($reminderModel, $user_id)
    {
        $total = $reminderModel->where('user_id', $user_id)->countAllResults();
        $sent = $reminderModel->where('user_id', $user_id)
                             ->where('is_sent', 1)
                             ->countAllResults();
        $pending = $reminderModel->where('user_id', $user_id)
                                ->where('is_sent', 0)
                                ->countAllResults();

        return [
            'total' => $total,
            'sent' => $sent,
            'pending' => $pending,
            'sent_rate' => $total > 0 ? round(($sent / $total) * 100, 1) : 0
        ];
    }

    // API endpoint untuk data real-time
    public function getStatsApi()
    {
        if (!session()->get('user_id')) {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(401);
        }

        $taskModel = new M_Task();
        $pomodoroModel = new M_Pomodoro();
        $reminderModel = new M_Reminder();
        $user_id = session()->get('user_id');

        $taskStats = $taskModel->getTaskStats($user_id);
        $pomodoroStats = $this->getPomodoroStats($pomodoroModel, $user_id);
        $reminderStats = $this->getReminderStats($reminderModel, $user_id);

        return $this->response->setJSON([
            'taskStats' => $taskStats,
            'pomodoroStats' => $pomodoroStats,
            'reminderStats' => $reminderStats,
            'timestamp' => date('Y-m-d H:i:s')
        ]);
    }

    // API endpoint untuk data chart spesifik
    public function getChartData()
    {
        if (!session()->get('user_id')) {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(401);
        }

        $taskModel = new M_Task();
        $pomodoroModel = new M_Pomodoro();
        $reminderModel = new M_Reminder();
        $user_id = session()->get('user_id');

        $taskStats = $taskModel->getTaskStats($user_id);
        $pomodoroStats = $this->getPomodoroStats($pomodoroModel, $user_id);
        $reminderStats = $this->getReminderStats($reminderModel, $user_id);

        // Data untuk pie chart - Task Completion
        $pieChartData = [
            'labels' => ['Tugas Selesai', 'Tugas Pending'],
            'data' => [ $taskStats['completed'] ?? 0, $taskStats['pending'] ?? 0 ],
            'colors' => ['#28a745', '#ffc107']
        ];

        // Data untuk donut chart - Task Status
        $donutChartData = [
            'labels' => ['Tugas Selesai', 'Tugas Pending'],
            'data' => [ $taskStats['completed'] ?? 0, $taskStats['pending'] ?? 0 ],
            'colors' => ['#28a745', '#ffc107']
        ];

        // Data untuk bar chart - Activity Summary dengan waktu pomodoro
        $barChartData = [
            'labels' => ['Total Tugas', 'Waktu Fokus (Jam)', 'Reminder Aktif'],
            'data' => [ 
                $taskStats['total'] ?? 0, 
                $pomodoroStats['total_hours'] ?? 0, 
                $reminderStats['total'] ?? 0 
            ],
            'colors' => ['#007bff', '#28a745', '#ffc107']
        ];

        // Data untuk line chart - Reminder Status
        $lineChartData = [
            'labels' => ['Reminder Terkirim', 'Reminder Pending'],
            'data' => [ $reminderStats['sent'] ?? 0, $reminderStats['pending'] ?? 0 ],
            'colors' => ['#28a745', '#ffc107']
        ];

        // Tambahan: Data untuk pomodoro completion rate
        $pomodoroCompletionData = [
            'labels' => ['Sesi Selesai', 'Sesi Pending'],
            'data' => [ 
                $pomodoroStats['completed_sessions'] ?? 0, 
                ($pomodoroStats['total_sessions'] ?? 0) - ($pomodoroStats['completed_sessions'] ?? 0)
            ],
            'colors' => ['#28a745', '#ffc107']
        ];

        return $this->response->setJSON([
            'pieChart' => $pieChartData,
            'donutChart' => $donutChartData,
            'barChart' => $barChartData,
            'lineChart' => $lineChartData,
            'pomodoroCompletionData' => $pomodoroCompletionData,
            'timestamp' => date('Y-m-d H:i:s')
        ]);
    }
}