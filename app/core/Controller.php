<?php

namespace App\Core;

class Controller
{
    /**
     * Render view dengan layout Guest (Login, Auth)
     */
    public function guest($view, $data = [])
    {
        extract($data);
        require_once ROOT . "layouts/guest.php";
    }

    /**
     * Render view dengan layout Dashboard (Admin, Kasir)
     */
    public function dashboard($view, $data = [])
    {
        $this->requireAuth();
        extract($data);
        require_once ROOT . "layouts/dashboard.php";
    }

    /**
     * Render raw view tanpa layout (misal cetak struk nota langsung)
     */
    public function raw($view, $data = [])
    {
        $this->requireAuth();
        extract($data);
        require_once ROOT . "app/views/" . $view . ".php";
    }

    /**
     * Redirect ke URL aplikasi
     */
    public function redirect($path)
    {
        header("Location: " . URL . "/" . ltrim($path, '/'));
        exit;
    }

    /**
     * Cek apakah user sedang login
     */
    public function isAuth()
    {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }

    /**
     * Wajibkan autentikasi login
     */
    public function requireAuth()
    {
        if (!$this->isAuth()) {
            set_flash('error', 'Sesi Anda telah berakhir, silakan login kembali.');
            $this->redirect('auth');
        }
    }
}
