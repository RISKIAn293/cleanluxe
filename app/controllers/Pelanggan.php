<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Pelanggan as PelangganModel;

class Pelanggan extends Controller
{
    private PelangganModel $model;

    public function __construct()
    {
        $this->requireAuth();
        $this->model = new PelangganModel();
    }

    public function index()
    {
        $keyword = $_GET['q'] ?? null;
        $data['title'] = 'Data Master Pelanggan - CleanLuxe';
        $data['rows'] = $this->model->tampil($keyword);
        $data['keyword'] = $keyword;
        $this->dashboard('pelanggan/index', $data);
    }

    public function input()
    {
        $data['title'] = 'Tambah Pelanggan Baru - CleanLuxe';
        $this->dashboard('pelanggan/input', $data);
    }

    public function simpan()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = trim($_POST['pel_nama'] ?? '');
            $alamat = trim($_POST['pel_alamat'] ?? '');
            $hp = trim($_POST['pel_hp'] ?? '');

            if (empty($nama) || empty($hp)) {
                set_flash('error', 'Nama dan No. WhatsApp/HP wajib diisi.');
                $this->redirect('pelanggan/input');
            }

            $success = $this->model->simpan([
                'pel_nama' => $nama,
                'pel_alamat' => $alamat,
                'pel_hp' => $hp
            ]);

            if ($success) {
                set_flash('success', 'Pelanggan berhasil ditambahkan!');
            } else {
                set_flash('error', 'Gagal menyimpan data pelanggan.');
            }
        }
        $this->redirect('pelanggan');
    }

    public function edit($id = 0)
    {
        $id = (int)$id;
        $data['title'] = 'Edit Data Pelanggan - CleanLuxe';
        $data['row'] = $id > 0 ? $this->model->getById($id) : null;

        if (!$data['row']) {
            set_flash('error', 'Data pelanggan tidak ditemukan.');
            $this->redirect('pelanggan');
        }

        $this->dashboard('pelanggan/edit', $data);
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['pel_id'] ?? 0);
            $nama = trim($_POST['pel_nama'] ?? '');
            $alamat = trim($_POST['pel_alamat'] ?? '');
            $hp = trim($_POST['pel_hp'] ?? '');

            if ($id <= 0 || empty($nama)) {
                set_flash('error', 'Data pelanggan tidak valid.');
                $this->redirect('pelanggan');
            }

            $this->model->update($id, [
                'pel_nama' => $nama,
                'pel_alamat' => $alamat,
                'pel_hp' => $hp
            ]);

            set_flash('success', 'Data pelanggan berhasil diperbarui!');
        }
        $this->redirect('pelanggan');
    }

    public function delete($id = 0)
    {
        $id = (int)$id;
        if ($id <= 0) {
            set_flash('error', 'ID pelanggan tidak valid.');
            $this->redirect('pelanggan');
        }
        $this->model->delete($id);
        set_flash('success', 'Data pelanggan berhasil dihapus.');
        $this->redirect('pelanggan');
    }
}
