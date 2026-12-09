<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class OfficerFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Silakan login menggunakan akun Ticket Officer (Petugas Lapangan).');
        }

        $role = session()->get('user_role');
        if ($role !== 'officer' && $role !== 'admin') {
            return redirect()->to('/')->with('error', 'Akses ditolak. Halaman ini khusus untuk Ticket Officer.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
