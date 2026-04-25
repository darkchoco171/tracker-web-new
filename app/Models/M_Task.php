<?php

namespace App\Models;

use CodeIgniter\Model;

class M_Task extends Model
{
    protected $table            = 'tbl_tasks';
    protected $primaryKey       = 'task_id';
    protected $useAutoIncrement = false;
    protected $allowedFields    = [
        'task_id', 
        'user_id', 
        'title', 
        'description', 
        'category', 
        'priority', 
        'deadline', 
        'completed', 
        'completed_at', 
        'created_at', 
        'updated_at'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Method ini WAJIB ada untuk Dashboard/Login
     */
    public function getTaskStatsOptimized($userId)
    {
        $query = $this->db->table($this->table)
            ->select("COUNT(*) as total")
            ->select("SUM(CASE WHEN completed = 1 THEN 1 ELSE 0 END) as completed")
            ->select("SUM(CASE WHEN completed = 0 THEN 1 ELSE 0 END) as pending")
            ->where('user_id', $userId)
            ->get();

        $result = $query->getRow();

        $total = (int)($result->total ?? 0);
        $completed = (int)($result->completed ?? 0);
        $pending = (int)($result->pending ?? 0);
        
        return [
            'total'           => $total,
            'completed'       => $completed,
            'pending'         => $pending,
            'completion_rate' => $total > 0 ? round(($completed / $total) * 100) : 0
        ];
    }

    /**
     * Alias agar fitur Report tidak error
     */
    public function getTaskStats($userId)
    {
        return $this->getTaskStatsOptimized($userId);
    }

    /**
     * Untuk fitur Timer Standalone
     */
    public function getTasksByUser($userId)
    {
        return $this->where('user_id', $userId)
                    ->orderBy('completed', 'ASC')
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Untuk fitur Report Riwayat Tugas
     */
    public function getCompletedTasks($userId)
    {
        return $this->where(['user_id' => $userId, 'completed' => 1])
                    ->orderBy('completed_at', 'DESC')
                    ->findAll();
    }

    /**
     * Generate ID unik (TSK-YYYYMMDD-XXXX)
     */
    public function generateTaskId()
    {
        $prefix = 'TSK';
        $date = date('Ymd');
        $lastId = $this->where('task_id LIKE', $prefix . $date . '-%')
                      ->orderBy('task_id', 'DESC')
                      ->first();
        
        $newSequence = ($lastId) ? (int)substr($lastId['task_id'], -4) + 1 : 1;
        return $prefix . $date . '-' . str_pad($newSequence, 4, '0', STR_PAD_LEFT);
    }
}