<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        if (empty($arguments)) {
            return;
        }

        $userRole = session()->get('user_role');
        if (! in_array($userRole, $arguments, true)) {
            $redirectTarget = in_array($userRole, ['admin', 'kasir'], true) ? '/admin/dashboard' : '/';
            return redirect()->to($redirectTarget)
                ->with('error', 'Akses ditolak: peran Anda (' . ucfirst((string) $userRole) . ') tidak memiliki izin untuk halaman tersebut.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
