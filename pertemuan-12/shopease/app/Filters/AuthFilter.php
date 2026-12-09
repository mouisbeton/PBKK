<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Membatasi halaman berdasarkan status login dan role.
 * 'auth' cukup login, sedangkan 'auth:admin' atau 'auth:operator' membatasi role tertentu.
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if (! $session->get('isLoggedIn')) {
            $session->setFlashdata('error', 'Silakan login terlebih dahulu.');

            return redirect()->to('/login');
        }

        if (! empty($arguments) && ! in_array($session->get('role'), $arguments, true)) {
            $session->setFlashdata('error', 'Anda tidak memiliki akses ke halaman tersebut.');

            return redirect()->to('/');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada proses tambahan
    }
}
