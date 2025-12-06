<?php
namespace App\Controllers;

use App\Models\UserModel;

class Admin extends BaseController
{
    protected $userModel;
    
    public function __construct()
    {
        $this->userModel = new UserModel();
    }
    
    /**
     * Dashboard Admin
     * Hanya bisa diakses oleh role: admin
     */
    public function index()
    {
        $data = [
            'title' => 'Admin Dashboard',
            'totalUsers' => $this->userModel->countAll(),
            'totalAdmins' => $this->userModel->where('role', 'admin')->countAllResults(),
            'totalModerators' => $this->userModel->where('role', 'moderator')->countAllResults(),
        ];
        
        return view('admin/dashboard', $data);
    }
    
    /**
     * Menampilkan daftar semua user
     */
    public function users()
    {
        $data = [
            'title' => 'User Management',
            'users' => $this->userModel->findAll()
        ];
        
        return view('admin/users', $data);
    }
    
    /**
     * Form create user baru
     */
    public function createUser()
    {
        $data = [
            'title' => 'Tambah User Baru'
        ];
        
        return view('admin/user_create', $data);
    }
    
    /**
     * Proses create user
     */
    public function storeUser()
    {
        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'role' => $this->request->getPost('role')
        ];
        
        if ($this->userModel->insert($data)) {
            return redirect()->to('/admin/users')->with('success', 'User berhasil ditambahkan');
        }
        
        return redirect()->back()
                       ->withInput()
                       ->with('errors', $this->userModel->errors());
    }
    
    /**
     * Form edit user
     */
    public function editUser($id)
    {
        $user = $this->userModel->find($id);
        
        if (!$user) {
            return redirect()->to('/admin/users')->with('error', 'User tidak ditemukan');
        }
        
        $data = [
            'title' => 'Edit User',
            'user' => $user
        ];
        
        return view('admin/user_edit', $data);
    }
    
    /**
     * Proses update user
     */
    public function updateUser($id)
    {
        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'role' => $this->request->getPost('role')
        ];
        
        // Jika password diisi, update juga password
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = $password;
        }
        
        if ($this->userModel->update($id, $data)) {
            return redirect()->to('/admin/users')->with('success', 'User berhasil diupdate');
        }
        
        return redirect()->back()
                       ->withInput()
                       ->with('errors', $this->userModel->errors());
    }
    
    /**
     * Hapus user
     */
    public function deleteUser($id)
    {
        // Jangan biarkan admin menghapus diri sendiri
        if ($id == session()->get('user_id')) {
            return redirect()->back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri');
        }
        
        if ($this->userModel->delete($id)) {
            return redirect()->to('/admin/users')->with('success', 'User berhasil dihapus');
        }
        
        return redirect()->back()->with('error', 'Gagal menghapus user');
    }
    
    /**
     * Halaman settings
     */
    public function settings()
    {
        $data = [
            'title' => 'Settings'
        ];
        
        return view('admin/settings', $data);
    }
}