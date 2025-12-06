<?php
namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class ThrottleFilter implements FilterInterface
{
    /**
     * Filter ini membatasi jumlah request per IP address
     * Mencegah serangan DDoS dan Brute Force
     */
    
    protected $limit = 60;  // Maksimal 60 request
    protected $period = 60; // Dalam 60 detik (1 menit)
    
    public function before(RequestInterface $request, $arguments = null)
    {
        // Inisialisasi throttler service
        $throttle = \Config\Services::throttler();
        
        // Gunakan IP address sebagai identifier unik
        $ipAddress = $request->getIPAddress();
        $key = 'throttle_' . $ipAddress;
        
        // Cek apakah IP ini sudah melebihi batas
        if ($throttle->check($key, $this->limit, $this->period) === false) {
            // Jika melebihi batas, kembalikan response 429 (Too Many Requests)
            return service('response')
                ->setStatusCode(429) // HTTP 429 Too Many Requests
                ->setJSON([
                    'status' => 'error',
                    'message' => 'Terlalu banyak permintaan. Silakan coba lagi nanti.',
                    'retry_after' => $this->period . ' detik'
                ]);
        }
        
        // Jika masih dalam batas, lanjutkan request
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada aksi setelah request
    }
}