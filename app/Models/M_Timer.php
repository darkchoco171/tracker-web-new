<?php
namespace App\Models;

use CodeIgniter\Model;

class M_Timer extends Model
{
    protected $table = 'tbl_timers';
    protected $primaryKey = 'timer_id';
    protected $allowedFields = [
        'timer_id', 'user_id', 'task_id', 'title', 'start_time', 'end_time', 'duration', 'method', 'status', 'created_at', 'pomodoro_id'
    ];

    protected $useAutoIncrement = false;
    protected $useSoftDeletes = false;

    // Generate unique timer ID with TIM prefix
    public function generateTimerId()
    {
        $prefix = 'TIM';
        $date = date('Ymd');
        
        // Get the last ID for today
        $lastId = $this->where('timer_id LIKE', $prefix . $date . '-%')
                      ->orderBy('timer_id', 'DESC')
                      ->first();
        
        if ($lastId) {
            // Extract the sequence number and increment
            $lastSequence = (int)substr($lastId['timer_id'], -4);
            $newSequence = $lastSequence + 1;
        } else {
            $newSequence = 1;
        }
        
        return $prefix . $date . '-' . str_pad($newSequence, 4, '0', STR_PAD_LEFT);
    }

    public function getByTask($task_id)
    {
        return $this->where('task_id', $task_id)->orderBy('created_at', 'DESC')->findAll();
    }

    public function getByUser($user_id)
    {
        return $this->where('user_id', $user_id)->orderBy('created_at', 'DESC')->findAll();
    }

    public function getByUserAndTask($user_id, $task_id = null)
    {
        $query = $this->where('user_id', $user_id);
        if ($task_id) {
            $query = $query->where('task_id', $task_id);
        }
        return $query->orderBy('created_at', 'DESC')->findAll();
    }
} 