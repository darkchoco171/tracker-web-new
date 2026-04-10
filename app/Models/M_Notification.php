<?php
namespace App\Models;

use CodeIgniter\Model;

class M_Notification extends Model
{
    protected $table = 'tbl_notifications';
    protected $primaryKey = 'notifications_id';
    protected $allowedFields = [
        'user_id', 'message', 'is_read', 'created_at'
    ];
} 