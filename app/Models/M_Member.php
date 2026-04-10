<?php
namespace App\Models;

use CodeIgniter\Model;

class M_Member extends Model
{
    protected $table = 'tbl_members';
    protected $primaryKey = 'user_id';
    protected $allowedFields = [
        'user_id', 'fullname', 'username', 'password', 'email', 'role', 'created_at', 'updated_at'
    ];

    protected $useAutoIncrement = false;
    protected $useSoftDeletes = false;

    // Generate unique user ID with role-based prefix
    public function generateUserId($role = 'user')
    {
        $prefix = ($role === 'admin') ? 'ADM' : 'FKS';
        $date = date('Ymd');
        
        // Get the last ID for today with this prefix
        $lastId = $this->where('user_id LIKE', $prefix . $date . '-%')
                      ->orderBy('user_id', 'DESC')
                      ->first();
        
        if ($lastId) {
            // Extract the sequence number and increment
            $lastSequence = (int)substr($lastId['user_id'], -4);
            $newSequence = $lastSequence + 1;
        } else {
            $newSequence = 1;
        }
        
        return $prefix . $date . '-' . str_pad($newSequence, 4, '0', STR_PAD_LEFT);
    }

    public function getByRole($role)
    {
        return $this->where('role', $role)->findAll();
    }

    public function getActiveUsers()
    {
        return $this->where('role !=', 'deleted')->findAll();
    }

    public function checkLogin($usernameOrEmail, $password)
    {
        $user = $this->where('username', $usernameOrEmail)
            ->orWhere('email', $usernameOrEmail)
            ->first();
        if ($user && password_verify($password, $user['password'])) {
            session()->set([
                'fullname' => $user['fullname'],
                'username' => $user['username'],
                'email' => $user['email'],
                'role' => $user['role'],
            ]);
            return $user;
        }
        return false;
    }

    public function isEmailUnique($email)
    {
        return $this->where('email', $email)->countAllResults() === 0;
    }

    public function isUsernameUnique($username)
    {
        return $this->where('username', $username)->countAllResults() === 0;
    }
} 