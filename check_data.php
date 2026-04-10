<?php

// Load CodeIgniter
require_once 'preload.php';

// Initialize CodeIgniter
$app = \Config\Services::codeigniter();
$app->initialize();

// Get database connection
$db = \Config\Database::connect();

echo "=== Cek Data di Database ===\n\n";

try {
    // Check members
    $members = $db->table('tbl_members')->countAllResults();
    echo "Members: $members records\n";
    
    // Check tasks
    $tasks = $db->table('tbl_tasks')->countAllResults();
    echo "Tasks: $tasks records\n";
    
    // Check reminders
    $reminders = $db->table('tbl_reminders')->countAllResults();
    echo "Reminders: $reminders records\n";
    
    // Check pomodoros
    $pomodoros = $db->table('tbl_pomodoros')->countAllResults();
    echo "Pomodoros: $pomodoros records\n";
    
    // Check timers
    $timers = $db->table('tbl_timers')->countAllResults();
    echo "Timers: $timers records\n";
    
    // Check reports
    $reports = $db->table('tbl_reports')->countAllResults();
    echo "Reports: $reports records\n";
    
    echo "\n=== Status Database ===\n";
    if ($members > 0 && $tasks > 0) {
        echo "✓ Data dummy berhasil dibuat!\n";
        echo "Sekarang Anda bisa melakukan testing.\n";
    } else {
        echo "✗ Data dummy belum terbuat atau ada masalah.\n";
        echo "Coba jalankan: php create_test_data.php\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
} 