<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman tersebut.');
        }

        if (! empty($arguments)) {
            $userRole = (string) $session->get('role');

            if (! in_array($userRole, $arguments, true)) {
                $targetDashboard = $userRole === 'admin' ? '/admin/dashboard' : '/user/dashboard';

                return redirect()->to($targetDashboard)
                    ->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut.');
            }
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
