<?php
namespace App\Models;

use CodeIgniter\Model;

class M_Report extends Model
{
    protected $table = 'tbl_reports';
    protected $primaryKey = 'report_id';
    protected $allowedFields = [
        'report_id', 'title', 'report_type', 'period', 'content', 'user_id', 'file_name', 'description', 'generated_at', 'created_at', 'updated_at'
    ];

    protected $useAutoIncrement = false;
    protected $useSoftDeletes = false;

    // Generate unique report ID with REP prefix
    public function generateReportId()
    {
        $prefix = 'REP';
        $date = date('Ymd');
        
        // Get the last ID for today
        $lastId = $this->where('report_id LIKE', $prefix . $date . '-%')
                      ->orderBy('report_id', 'DESC')
                      ->first();
        
        if ($lastId) {
            // Extract the sequence number and increment
            $lastSequence = (int)substr($lastId['report_id'], -4);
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
} 