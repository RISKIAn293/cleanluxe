<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User as UserModel;

class Users extends Controller
{
    private UserModel $model;

    public function __construct()
    {
        $this->requireAuth();
        $this->model = new UserModel();
    }

    public function index()
    {
        $keyword = $_GET['q'] ?? null;
        $data['title'] = 'Manajemen Pengguna & Petugas - CleanLuxe';
        $data['rows'] = $this->model->tampil($keyword);
        $data['keyword'] = $keyword;
        $this->dashboard('users/index', $data);
    }

    public function input()
    {
        $data['title'] = 'Tambah Petugas Baru - CleanLuxe';
        $this->dashboard('users/input', $data);
    }

    public function simpan()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = trim($_POST['user_namalengkap'] ?? '');
            $username = trim($_POST['user_name'] ?? '');
            $password = trim($_POST['user_password'] ?? '');
            $aktif = isset($_POST['user_aktif']) && (int)$_POST['user_aktif'] === 0 ? 0 : 1;

            if (empty($nama) || empty($username) || empty($password)) {
                set_flash('error', 'Nama lengkap, username, dan password wajib diisi.');
                $this->redirect('users/input');
            }

            if ($this->model->findByUsername($username)) {
                set_flash('error', 'Username "' . htmlspecialchars($username) . '" sudah digunakan. Pilih username lain.');
                $this->redirect('users/input');
            }

            $success = $this->model->simpan([
                'user_namalengkap' => $nama,
                'user_name' => $username,
                'user_password' => $password,
                'user_aktif' => $aktif
            ]);

            if ($success) {
                set_flash('success', 'Akun petugas berhasil ditambahkan!');
            } else {
                set_flash('error', 'Gagal menyimpan data petugas.');
            }
        }
        $this->redirect('users');
    }

    public function edit($id = 0)
    {
        $id = (int)$id;
        $data['title'] = 'Edit Data Petugas - CleanLuxe';
        $data['row'] = $id > 0 ? $this->model->getById($id) : null;

        if (!$data['row']) {
            set_flash('error', 'Data pengguna tidak ditemukan.');
            $this->redirect('users');
        }

        $this->dashboard('users/edit', $data);
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['user_id'] ?? 0);
            $nama = trim($_POST['user_namalengkap'] ?? '');
            $username = trim($_POST['user_name'] ?? '');
            $password = trim($_POST['user_password'] ?? '');
            $aktif = isset($_POST['user_aktif']) && (int)$_POST['user_aktif'] === 0 ? 0 : 1;

            if ($id <= 0 || empty($nama) || empty($username)) {
                set_flash('error', 'Data perubahan pengguna tidak valid.');
                $this->redirect('users');
            }

            if ($this->model->findByUsername($username, $id)) {
                set_flash('error', 'Username "' . htmlspecialchars($username) . '" sudah dipakai pengguna lain.');
                $this->redirect('users/edit/' . $id);
            }

            $currentUserId = (int)($_SESSION['user_id'] ?? 0);
            if ($id === $currentUserId && $aktif === 0) {
                set_flash('error', 'Anda tidak dapat menonaktifkan akun yang sedang digunakan untuk login.');
                $this->redirect('users/edit/' . $id);
            }

            $success = $this->model->update($id, [
                'user_namalengkap' => $nama,
                'user_name' => $username,
                'user_password' => $password,
                'user_aktif' => $aktif
            ]);

            if ($success) {
                if ($id === $currentUserId) {
                    $_SESSION['user_name'] = $username;
                    $_SESSION['user_namalengkap'] = $nama;
                }
                set_flash('success', 'Data pengguna berhasil diperbarui!');
            } else {
                set_flash('error', 'Gagal memperbarui data pengguna.');
            }
        }
        $this->redirect('users');
    }

    public function delete($id = 0)
    {
        $id = (int)$id;
        if ($id <= 0) {
            set_flash('error', 'ID pengguna tidak valid.');
            $this->redirect('users');
        }

        if ($id === (int)($_SESSION['user_id'] ?? 0)) {
            set_flash('error', 'Anda tidak dapat menghapus akun yang sedang aktif digunakan.');
            $this->redirect('users');
        }

        $this->model->delete($id);
        set_flash('success', 'Data pengguna berhasil dihapus.');
        $this->redirect('users');
    }
}
