<?php
namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    /**
     * Filter ini akan memeriksa role/peran user
     * Hanya role yang sesuai yang bisa mengakses route tertentu
     * Ini mencegah Broken Access Control
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        // Ambil role dari session
        $userRole = session()->get('role');
        
        // Jika tidak ada role, redirect ke login
        if (!$userRole) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }
        
        // $arguments berisi daftar role yang diizinkan
        // Contoh: ['admin', 'moderator']
        if (!empty($arguments)) {
            // Cek apakah role user ada dalam daftar yang diizinkan
            if (!in_array($userRole, $arguments)) {
                // Jika tidak punya akses, redirect back dengan pesan error
                return redirect()->back()->with('error', 'Anda tidak memiliki akses ke halaman ini');
            }
        }
        
        // Jika role sesuai, lanjutkan request
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada aksi setelah request
    }
}