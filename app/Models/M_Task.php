<?php
namespace App\Models;

use CodeIgniter\Model;

class M_Task extends Model
{
    protected $table = 'tbl_tasks';
    protected $primaryKey = 'task_id';
    protected $allowedFields = [
        'task_id', 'user_id', 'title', 'category', 'priority', 'deadline', 'created_at', 'completed'
    ];

    protected $useAutoIncrement = false;
    protected $useSoftDeletes = false;

    // Generate unique task ID with TASK prefix
    public function generateTaskId()
    {
        $prefix = 'TASK';
        $date = date('Ymd');
        
        // Get the last ID for today
        $lastId = $this->where('task_id LIKE', $prefix . $date . '-%')
                      ->orderBy('task_id', 'DESC')
                      ->first();
        
        if ($lastId) {
            // Extract the sequence number and increment
            $lastSequence = (int)substr($lastId['task_id'], -4);
            $newSequence = $lastSequence + 1;
        } else {
            $newSequence = 1;
        }
        
        return $prefix . $date . '-' . str_pad($newSequence, 4, '0', STR_PAD_LEFT);
    }

    public function getTasksByUser($user_id)
    {
        return $this->where('user_id', $user_id)->orderBy('created_at', 'DESC')->findAll();
    }

    public function getTasksByUserPaginated($user_id, $perPage = 10)
    {
        return $this->where('user_id', $user_id)->orderBy('created_at', 'DESC')->paginate($perPage);
    }

    // Get completed tasks for history/reports
    public function getCompletedTasks($user_id, $limit = null)
    {
        $query = $this->where('user_id', $user_id)
                     ->where('completed', 1)
                     ->orderBy('created_at', 'DESC');
        
        if ($limit) {
            $query->limit($limit);
        }
        
        return $query->findAll();
    }

    // Get task statistics
    public function getTaskStats($user_id)
    {
        $total = $this->where('user_id', $user_id)->countAllResults();
        $completed = $this->where('user_id', $user_id)->where('completed', 1)->countAllResults();
        $pending = $this->where('user_id', $user_id)->where('completed', 0)->countAllResults();
        
        return [
            'total' => $total,
            'completed' => $completed,
            'pending' => $pending,
            'completion_rate' => $total > 0 ? round(($completed / $total) * 100, 2) : 0
        ];
    }

    // Get tasks by priority
    public function getTasksByPriority($user_id, $priority)
    {
        return $this->where('user_id', $user_id)
                   ->where('priority', $priority)
                   ->orderBy('created_at', 'DESC')
                   ->findAll();
    }
} 