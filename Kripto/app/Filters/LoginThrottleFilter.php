<?php
namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class LoginThrottleFilter implements FilterInterface
{
    /**
     * Filter khusus untuk membatasi percobaan login
     * Rate limit lebih ketat untuk mencegah Brute Force Attack
     */
    
    public function before(RequestInterface $request, $arguments = null)
    {
        // Inisialisasi throttler service
        $throttle = \Config\Services::throttler();
        
        // Gunakan IP address untuk tracking
        $ipAddress = $request->getIPAddress();
        $key = 'login_attempt_' . $ipAddress;
        
        // Setting khusus untuk login
        $limit = 5;    // Maksimal 5 percobaan login
        $period = 300; // Dalam 300 detik (5 menit)
        
        // Cek apakah sudah melebihi batas percobaan
        if ($throttle->check($key, $limit, $period) === false) {
            // Hitung waktu tunggu
            $retryAfter = $throttle->getTokentime();
            $minutesLeft = ceil($retryAfter / 60);
            
            // Kembalikan response error
            return service('response')
                ->setStatusCode(429)
                ->setJSON([
                    'status' => 'error',
                    'message' => "Terlalu banyak percobaan login. Coba lagi dalam {$minutesLeft} menit.",
                    'retry_after' => $retryAfter
                ]);
        }
        
        // Jika masih dalam batas, lanjutkan request
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada aksi setelah request
    }
}