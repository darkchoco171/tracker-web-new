<?php
namespace App\Models;

use CodeIgniter\Model;

class M_Reminder extends Model
{
    protected $table = 'tbl_reminders';
    protected $primaryKey = 'reminder_id';
    protected $allowedFields = [
        'reminder_id', 'user_id', 'title', 'message', 'reminder_date', 
        'reminder_time', 'remind_at', 'is_sent', 'created_at', 'updated_at'
    ];

    protected $useAutoIncrement = false;
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function generateReminderId()
    {
        $prefix = 'REM';
        $date = date('Ymd');
        $lastId = $this->where('reminder_id LIKE', $prefix . $date . '-%')
                      ->orderBy('reminder_id', 'DESC')
                      ->first();
        
        $newSequence = ($lastId) ? (int)substr($lastId['reminder_id'], -4) + 1 : 1;
        return $prefix . $date . '-' . str_pad($newSequence, 4, '0', STR_PAD_LEFT);
    }
}