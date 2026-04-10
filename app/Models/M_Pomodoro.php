<?php
namespace App\Models;

use CodeIgniter\Model;

class M_Pomodoro extends Model
{
    protected $table = 'tbl_pomodoro_sessions';
    protected $primaryKey = 'pomodoro_id';
    protected $allowedFields = [
        'pomodoro_id',
        'title',
        'duration',
        'break_duration',
        'task_id',
        'status',
        'user_id',
        'started_at',
        'completed_at',
        'elapsed_time',
        'created_at',
        'updated_at'
    ];

    protected $useAutoIncrement = false;
    protected $useSoftDeletes = false;

    // Generate unique pomodoro ID with POMO prefix
    public function generatePomodoroId()
    {
        $prefix = 'POM';
        $date = date('Ymd');
        $sequence = $this->where('DATE(created_at)', date('Y-m-d'))->countAllResults() + 1;
        return $prefix . '-' . $date . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    public function getByUser($user_id)
    {
        return $this->where('user_id', $user_id)->orderBy('created_at', 'DESC')->findAll();
    }
    public function getByTask($task_id)
    {
        return $this->where('task_id', $task_id)->orderBy('created_at', 'DESC')->findAll();
    }
} 