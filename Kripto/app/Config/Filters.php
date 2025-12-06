<?php
namespace Config;

use CodeIgniter\Config\Filters as BaseFilters;
use CodeIgniter\Filters\Cors;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\ForceHTTPS;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\PageCache;
use CodeIgniter\Filters\PerformanceMetrics;
use CodeIgniter\Filters\SecureHeaders;

class Filters extends BaseConfig
{
    /**
     * Daftar alias untuk filter
     * Memudahkan pemanggilan filter di routes
     */
    public array $aliases = [
        'csrf'           => \CodeIgniter\Filters\CSRF::class,
        'toolbar'        => \CodeIgniter\Filters\DebugToolbar::class,
        'honeypot'       => \CodeIgniter\Filters\Honeypot::class,
        'invalidchars'   => \CodeIgniter\Filters\InvalidChars::class,
        'secureheaders'  => \CodeIgniter\Filters\SecureHeaders::class,
        
        // Custom filters untuk keamanan
        'auth'           => AuthFilter::class,
        'role'           => RoleFilter::class,
        'throttle'       => ThrottleFilter::class,
        'login_throttle' => LoginThrottleFilter::class,
    ];

    /**
     * Filter global yang diterapkan ke semua request
     */
    public array $globals = [
        'before' => [
            // 'honeypot',
            'csrf' => ['except' => ['api/*']], // CSRF kecuali untuk API
            // 'invalidchars',
        ],
        'after' => [
            'toolbar',
            // 'honeypot',
            // 'secureheaders',
        ],
    ];

    /**
     * Filter berdasarkan HTTP method
     */
    public array $methods = [];

    /**
     * Filter untuk URI tertentu
     */
    public array $filters = [];
}