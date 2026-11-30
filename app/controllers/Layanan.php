<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Layanan as LayananModel;

class Layanan extends Controller
{
    private LayananModel $model;

    public function __construct()
    {
        $this->requireAuth();
        $this->model = new LayananModel();
    }

    public function index()
    {
        $keyword = $_GET['q'] ?? null;
        $data['title'] = 'Master Layanan & Tarif - CleanLuxe';
        $data['rows'] = $this->model->tampil($keyword);
        $data['keyword'] = $keyword;
        $this->dashboard('layanan/index', $data);
    }

    public function input()
    {
        $data['title'] = 'Tambah Paket Layanan Baru - CleanLuxe';
        $this->dashboard('layanan/input', $data);
    }

    public function simpan()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $jenis = trim($_POST['lay_jenis'] ?? '');
            $harga = (int)($_POST['lay_harga'] ?? 0);

            if (empty($jenis) || $harga <= 0) {
                set_flash('error', 'Jenis layanan dan tarif harga harus valid.');
                $this->redirect('layanan/input');
            }

            $success = $this->model->simpan([
                'lay_jenis' => $jenis,
                'lay_harga' => $harga
            ]);

            if ($success) {
                set_flash('success', 'Paket layanan baru berhasil ditambahkan!');
            } else {
                set_flash('error', 'Gagal menyimpan paket layanan.');
            }
        }
        $this->redirect('layanan');
    }

    public function edit($id = 0)
    {
        $id = (int)$id;
        $data['title'] = 'Edit Paket Layanan - CleanLuxe';
        $data['row'] = $id > 0 ? $this->model->getById($id) : null;

        if (!$data['row']) {
            set_flash('error', 'Paket layanan tidak ditemukan.');
            $this->redirect('layanan');
        }

        $this->dashboard('layanan/edit', $data);
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['lay_id'] ?? 0);
            $jenis = trim($_POST['lay_jenis'] ?? '');
            $harga = (int)($_POST['lay_harga'] ?? 0);

            if ($id <= 0 || empty($jenis) || $harga <= 0) {
                set_flash('error', 'Data input layanan tidak valid.');
                $this->redirect('layanan');
            }

            $this->model->update($id, [
                'lay_jenis' => $jenis,
                'lay_harga' => $harga
            ]);

            set_flash('success', 'Paket layanan berhasil diperbarui!');
        }
        $this->redirect('layanan');
    }

    public function delete($id = 0)
    {
        $id = (int)$id;
        if ($id <= 0) {
            set_flash('error', 'ID layanan tidak valid.');
            $this->redirect('layanan');
        }
        $this->model->delete($id);
        set_flash('success', 'Paket layanan berhasil dihapus.');
        $this->redirect('layanan');
    }
}
