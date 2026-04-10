<?php
namespace App\Models;

use CodeIgniter\Model;

class M_Reminder extends Model
{
    protected $table = 'tbl_reminders';
    protected $primaryKey = 'reminder_id';
    protected $allowedFields = [
        'reminder_id', 'title', 'message', 'reminder_date', 'reminder_time', 'user_id', 'created_at', 'updated_at'
    ];

    protected $useAutoIncrement = false;
    protected $useSoftDeletes = false;

    // Generate unique reminder ID with REM prefix
    public function generateReminderId()
    {
        $prefix = 'REM';
        $date = date('Ymd');
        
        // Get the last ID for today
        $lastId = $this->where('reminder_id LIKE', $prefix . $date . '-%')
                      ->orderBy('reminder_id', 'DESC')
                      ->first();
        
        if ($lastId) {
            // Extract the sequence number and increment
            $lastSequence = (int)substr($lastId['reminder_id'], -4);
            $newSequence = $lastSequence + 1;
        } else {
            $newSequence = 1;
        }
        
        return $prefix . $date . '-' . str_pad($newSequence, 4, '0', STR_PAD_LEFT);
    }

    public function getByUser($user_id)
    {
        return $this->where('user_id', $user_id)->orderBy('created_at', 'DESC')->findAll();
    }

    /**
     * Ambil semua reminder yang waktunya sudah lewat dan belum dikirim
     */
    public function getDueReminders()
    {
        return $this->where('reminder_date <=', date('Y-m-d'))
            ->where('reminder_time <=', date('H:i:s'))
            ->findAll();
    }
} 