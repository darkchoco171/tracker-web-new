<?php
namespace App\Models;

use CodeIgniter\Model;

class M_Report extends Model
{
    protected $table = 'tbl_reports';
    protected $primaryKey = 'report_id';
    protected $allowedFields = [
        'report_id', 'title', 'report_type', 'period', 'content', 
        'user_id', 'file_name', 'description', 'generated_at', 
        'created_at', 'updated_at'
    ];

    protected $useAutoIncrement = false;
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function generateReportId()
    {
        $prefix = 'REP';
        $date = date('Ymd');
        $lastId = $this->where('report_id LIKE', $prefix . $date . '-%')
                      ->orderBy('report_id', 'DESC')
                      ->first();
        
        $newSequence = ($lastId) ? (int)substr($lastId['report_id'], -4) + 1 : 1;
        return $prefix . $date . '-' . str_pad($newSequence, 4, '0', STR_PAD_LEFT);
    }

    public function getByUser($user_id)
    {
        return $this->where('user_id', $user_id)->orderBy('created_at', 'DESC')->findAll();
    }
}