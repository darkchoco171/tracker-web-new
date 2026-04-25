<?php

namespace App\Models;

use CodeIgniter\Model;

class M_Pomodoro extends Model
{
    protected $table            = 'tbl_pomodoro_sessions';
    protected $primaryKey       = 'pomodoro_id';
    protected $useAutoIncrement = false;
    protected $allowedFields    = [
        'pomodoro_id', 'title', 'user_id', 'task_id', 'status', 
        'session_start', 'session_end', 'started_at', 'completed_at', 
        'elapsed_time', 'duration', 'break_duration', 'completed'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function generatePomodoroId()
    {
        $date = date('Ymd');
        $last = $this->where('pomodoro_id LIKE', "POM-$date-%")
                     ->orderBy('pomodoro_id', 'DESC')
                     ->first();

        $newSeq = ($last) ? (int)substr($last['pomodoro_id'], -4) + 1 : 1;
        return "POM-$date-" . str_pad($newSeq, 4, '0', STR_PAD_LEFT);
    }
}