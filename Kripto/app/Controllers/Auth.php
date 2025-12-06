<?php
namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected $userModel;
    
    public function __construct()
    {
        $this->userModel = new UserModel();
        helper(['form']);
    }
    
    /**
     * Halaman login
     */
    public function login()
    {
        // Jika sudah login, redirect ke dashboard
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        
        return view('auth/login');
    }
    
    /**
     * Proses login
     * Filter: login_throttle (maksimal 5 percobaan dalam 5 menit)
     */
    public function doLogin()
    {
        // Ambil input dari form
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        
        // Validasi input
        $validation = \Config\Services::validation();
        $validation->setRules([
            'email' => 'required|valid_email',
            'password' => 'required'
        ]);
        
        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()
                           ->withInput()
                           ->with('errors', $validation->getErrors());
        }
        
        // Cari user berdasarkan email (AMAN dari SQL Injection)
        $user = $this->userModel->getUserByEmail($email);
        
        // Cek apakah user ada dan password benar
        if ($user && password_verify($password, $user['password'])) {
            // Login berhasil - Set session
            session()->set([
                'user_id' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email'],
                'role' => $user['role'],
                'isLoggedIn' => true
            ]);
            
            // Reset throttle untuk IP ini karena login berhasil
            $throttle = \Config\Services::throttler();
            $key = 'login_attempt_' . $this->request->getIPAddress();
            $throttle->remove($key);
            
            // Redirect ke dashboard
            return redirect()->to('/dashboard')->with('success', 'Login berhasil! Selamat datang ' . $user['username']);
        }
        
        // Login gagal
        return redirect()->back()
                       ->withInput()
                       ->with('error', 'Email atau password salah');
    }
    
    /**
     * Halaman register
     */
    public function register()
    {
        // Jika sudah login, redirect ke dashboard
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        
        return view('auth/register');
    }
    
    /**
     * Proses registrasi
     * Filter: login_throttle (mencegah spam registrasi)
     */
    public function doRegister()
    {
        // Data dari form
        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'role' => 'user' // Default role adalah user
        ];
        
        // Validasi otomatis dari model
        if ($this->userModel->insert($data)) {
            return redirect()->to('/login')->with('success', 'Registrasi berhasil! Silakan login.');
        }
        
        // Jika gagal, kembalikan dengan error
        return redirect()->back()
                       ->withInput()
                       ->with('errors', $this->userModel->errors());
    }
    
    /**
     * Logout
     */
    public function logout()
    {
        // Hapus semua session
        session()->destroy();
        
        return redirect()->to('/login')->with('success', 'Logout berhasil');
    }
}