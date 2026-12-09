<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class OrganizerFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Silakan masuk menggunakan akun Organizer.');
        }

        $role = session()->get('user_role');
        if ($role !== 'organizer' && $role !== 'admin') {
            return redirect()->to('/')->with('error', 'Akses ditolak. Halaman ini khusus untuk Event Organizer TIKETIN.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
