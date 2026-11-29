<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class Auth extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function index()
    {
        if ($this->isAuth()) {
            $this->redirect('dashboard');
        }

        $data['title'] = 'Login Petugas - CleanLuxe';
        $this->guest('auth/login', $data);
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['user_name'] ?? '');
            $password = trim($_POST['user_password'] ?? '');

            if (empty($username) || empty($password)) {
                set_flash('error', 'Username dan Password wajib diisi.');
                $this->redirect('auth');
            }

            $user = $this->userModel->login($username, $password);

            if ($user) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['user_name'] = $user['user_name'];
                $_SESSION['user_namalengkap'] = $user['user_namalengkap'];
                $_SESSION['user_login_time'] = time();

                set_flash('success', 'Selamat datang kembali, ' . htmlspecialchars($user['user_namalengkap']) . '!');
                $this->redirect('dashboard');
            } else {
                set_flash('error', 'Username atau Password salah, atau akun Anda non-aktif.');
                $this->redirect('auth');
            }
        } else {
            $this->redirect('auth');
        }
    }

    public function logout()
    {
        unset($_SESSION['user_id']);
        unset($_SESSION['user_name']);
        unset($_SESSION['user_namalengkap']);
        session_destroy();

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        set_flash('success', 'Anda telah berhasil logout dari CleanLuxe.');
        $this->redirect('auth');
    }
}
