<?php

/**
 * Script untuk membuat data dummy untuk testing
 * Jalankan dengan: php create_test_data.php
 */

// Load CodeIgniter
require_once 'preload.php';

use CodeIgniter\CLI\CLI;

// Initialize CodeIgniter
$app = \Config\Services::codeigniter();
$app->initialize();

// Get database connection
$db = \Config\Database::connect();

echo "=== Membuat Data Dummy untuk Testing ===\n\n";

try {
    // 1. Create test members
    echo "1. Membuat test members...\n";
    $memberData = [
        [
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'phone' => '08123456789',
            'address' => 'Jl. Sudirman No. 123, Jakarta',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ],
        [
            'name' => 'Jane Smith',
            'email' => 'jane.smith@example.com',
            'phone' => '08123456790',
            'address' => 'Jl. Thamrin No. 456, Jakarta',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ],
        [
            'name' => 'Bob Johnson',
            'email' => 'bob.johnson@example.com',
            'phone' => '08123456791',
            'address' => 'Jl. Gatot Subroto No. 789, Jakarta',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]
    ];

    foreach ($memberData as $member) {
        $db->table('tbl_members')->insert($member);
    }
    echo "   ✓ 3 members berhasil dibuat\n\n";

    // 2. Create test tasks
    echo "2. Membuat test tasks...\n";
    $taskData = [
        [
            'title' => 'Complete Project Documentation',
            'description' => 'Write comprehensive documentation for the tracker web project',
            'priority' => 'High',
            'status' => 'Pending',
            'due_date' => date('Y-m-d', strtotime('+3 days')),
            'user_id' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ],
        [
            'title' => 'Review Code Changes',
            'description' => 'Review all recent code changes and provide feedback',
            'priority' => 'Medium',
            'status' => 'In Progress',
            'due_date' => date('Y-m-d', strtotime('+1 day')),
            'user_id' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ],
        [
            'title' => 'Database Optimization',
            'description' => 'Optimize database queries and add indexes',
            'priority' => 'Low',
            'status' => 'Completed',
            'due_date' => date('Y-m-d', strtotime('-1 day')),
            'user_id' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]
    ];

    foreach ($taskData as $task) {
        $db->table('tbl_tasks')->insert($task);
    }
    echo "   ✓ 3 tasks berhasil dibuat\n\n";

    // 3. Create test reminders
    echo "3. Membuat test reminders...\n";
    $reminderData = [
        [
            'title' => 'Team Meeting',
            'message' => 'Weekly team meeting at 10 AM',
            'reminder_date' => date('Y-m-d', strtotime('+1 day')),
            'reminder_time' => '10:00:00',
            'user_id' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ],
        [
            'title' => 'Project Deadline',
            'message' => 'Project submission deadline reminder',
            'reminder_date' => date('Y-m-d', strtotime('+5 days')),
            'reminder_time' => '17:00:00',
            'user_id' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]
    ];

    foreach ($reminderData as $reminder) {
        $db->table('tbl_reminders')->insert($reminder);
    }
    echo "   ✓ 2 reminders berhasil dibuat\n\n";

    // 4. Create test pomodoro sessions
    echo "4. Membuat test pomodoro sessions...\n";
    $pomodoroData = [
        [
            'task_id' => 1,
            'duration' => 25,
            'break_duration' => 5,
            'status' => 'Completed',
            'user_id' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ],
        [
            'task_id' => 2,
            'duration' => 30,
            'break_duration' => 10,
            'status' => 'In Progress',
            'user_id' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]
    ];

    foreach ($pomodoroData as $pomodoro) {
        $db->table('tbl_pomodoros')->insert($pomodoro);
    }
    echo "   ✓ 2 pomodoro sessions berhasil dibuat\n\n";

    // 5. Create test timers
    echo "5. Membuat test timers...\n";
    $timerData = [
        [
            'title' => 'Work Session',
            'duration' => 120,
            'description' => 'Focused work session',
            'status' => 'Completed',
            'user_id' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ],
        [
            'title' => 'Study Session',
            'duration' => 90,
            'description' => 'Study session for exam preparation',
            'status' => 'Paused',
            'user_id' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]
    ];

    foreach ($timerData as $timer) {
        $db->table('tbl_timers')->insert($timer);
    }
    echo "   ✓ 2 timers berhasil dibuat\n\n";

    // 6. Create test reports
    echo "6. Membuat test reports...\n";
    $reportData = [
        [
            'title' => 'Weekly Task Report',
            'report_type' => 'Task',
            'period' => 'Weekly',
            'content' => json_encode([
                'total_tasks' => 3,
                'completed_tasks' => 1,
                'pending_tasks' => 1,
                'in_progress_tasks' => 1
            ]),
            'user_id' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]
    ];

    foreach ($reportData as $report) {
        $db->table('tbl_reports')->insert($report);
    }
    echo "   ✓ 1 report berhasil dibuat\n\n";

    echo "=== Data Dummy Berhasil Dibuat! ===\n";
    echo "Sekarang Anda bisa melakukan testing dengan data yang sudah tersedia.\n";
    echo "Buka http://localhost:8080 untuk mulai testing.\n\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Pastikan database sudah ter-setup dengan benar.\n";
} 