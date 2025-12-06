<?php
namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['username', 'email', 'password', 'role'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    // Validasi otomatis
    protected $validationRules = [
        'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
        'email' => 'required|valid_email|is_unique[users.email]',
        'password' => 'required|min_length[8]',
        'role' => 'required|in_list[admin,user,moderator]'
    ];
    
    protected $validationMessages = [
        'username' => [
            'required' => 'Username wajib diisi',
            'is_unique' => 'Username sudah digunakan'
        ],
        'email' => [
            'required' => 'Email wajib diisi',
            'valid_email' => 'Format email tidak valid',
            'is_unique' => 'Email sudah terdaftar'
        ],
        'password' => [
            'required' => 'Password wajib diisi',
            'min_length' => 'Password minimal 8 karakter'
        ]
    ];
    
    // Hash password otomatis sebelum insert dan update
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];
    
    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }
    
    // Method untuk mencari user berdasarkan email (AMAN dari SQL Injection)
    public function getUserByEmail($email)
    {
        return $this->where('email', $email)->first();
    }
    
    // Method untuk mencari user berdasarkan role
    public function getUsersByRole($role)
    {
        return $this->where('role', $role)->findAll();
    }
    
    // Method untuk search users (AMAN dari SQL Injection)
    public function searchUsers($keyword)
    {
        return $this->like('username', $keyword)
                    ->orLike('email', $keyword)
                    ->findAll();
    }
}