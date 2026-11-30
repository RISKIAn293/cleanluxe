<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Transaksi as TransaksiModel;
use App\Models\Pelanggan;
use App\Models\Layanan;

class Transaksi extends Controller
{
    private TransaksiModel $model;
    private Pelanggan $pelangganModel;
    private Layanan $layananModel;

    public function __construct()
    {
        $this->requireAuth();
        $this->model = new TransaksiModel();
        $this->pelangganModel = new Pelanggan();
        $this->layananModel = new Layanan();
    }

    public function index()
    {
        $keyword = $_GET['q'] ?? null;
        $status = $_GET['status'] ?? null;
        
        $data['title'] = 'Riwayat Transaksi Cucian - CleanLuxe';
        $data['rows'] = $this->model->tampil($keyword, $status);
        $data['keyword'] = $keyword;
        $data['status'] = $status;
        $this->dashboard('transaksi/index', $data);
    }

    public function input()
    {
        $data['title'] = 'Kasir Transaksi Baru - CleanLuxe';
        $data['pelangganList'] = $this->pelangganModel->tampil();
        $data['layananList'] = $this->layananModel->tampil();
        $data['defaultTglMasuk'] = date('Y-m-d');
        $data['defaultTglSelesai'] = date('Y-m-d', strtotime('+2 days'));

        $this->dashboard('transaksi/input', $data);
    }

    public function simpan()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $pelId = (int)($_POST['trans_id_pelanggan'] ?? 0);
            $layId = (int)($_POST['trans_id_layanan'] ?? 0);
            $tglMasuk = $_POST['trans_tgl_masuk'] ?? date('Y-m-d');
            $tglSelesai = $_POST['trans_tgl_selesai'] ?? date('Y-m-d', strtotime('+2 days'));
            $berat = (int)($_POST['trans_berat'] ?? 1);

            if ($pelId <= 0 || $layId <= 0 || $berat <= 0) {
                set_flash('error', 'Semua bidang data transaksi wajib diisi dengan benar.');
                $this->redirect('transaksi/input');
            }

            // Handle Photo Upload Cucian
            $fotoNama = null;
            if (isset($_FILES['trans_foto']) && $_FILES['trans_foto']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['trans_foto']['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'webp'];
                if (in_array($ext, $allowed)) {
                    $fotoNama = 'cucian_' . time() . '_' . rand(100, 999) . '.' . $ext;
                    $uploadDir = ROOT . 'layouts/assets/uploads/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0777, true);
                    }
                    move_uploaded_file($_FILES['trans_foto']['tmp_name'], $uploadDir . $fotoNama);
                }
            }

            $newId = $this->model->simpan([
                'trans_id_pelanggan' => $pelId,
                'trans_id_layanan' => $layId,
                'trans_tgl_masuk' => $tglMasuk,
                'trans_tgl_selesai' => $tglSelesai,
                'trans_berat' => $berat,
                'trans_foto' => $fotoNama
            ]);

            if ($newId) {
                set_flash('success', "Transaksi #CL-{$newId} berhasil disimpan! <a href='" . URL . "/transaksi/cetak/{$newId}' target='_blank' style='text-decoration:underline;font-weight:700;margin-left:8px;color:#0284c7;'>Cetak Struk Nota &rarr;</a>");
            } else {
                set_flash('error', 'Gagal memproses transaksi.');
            }
        }
        $this->redirect('transaksi');
    }

    public function edit($id = 0)
    {
        $id = (int)$id;
        $data['title'] = 'Edit Transaksi #' . $id . ' - CleanLuxe';
        $data['row'] = $id > 0 ? $this->model->getById($id) : null;

        if (!$data['row']) {
            set_flash('error', 'Data transaksi tidak ditemukan.');
            $this->redirect('transaksi');
        }

        $data['pelangganList'] = $this->pelangganModel->tampil();
        $data['layananList'] = $this->layananModel->tampil();
        $this->dashboard('transaksi/edit', $data);
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['trans_id'] ?? 0);
            $pelId = (int)($_POST['trans_id_pelanggan'] ?? 0);
            $layId = (int)($_POST['trans_id_layanan'] ?? 0);
            $tglMasuk = $_POST['trans_tgl_masuk'] ?? '';
            $tglSelesai = $_POST['trans_tgl_selesai'] ?? '';
            $berat = (int)($_POST['trans_berat'] ?? 1);

            if ($id <= 0 || $pelId <= 0 || $layId <= 0 || $berat <= 0) {
                set_flash('error', 'Data perubahan transaksi tidak valid.');
                $this->redirect('transaksi');
            }

            $fotoNama = null;
            if (isset($_FILES['trans_foto']) && $_FILES['trans_foto']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['trans_foto']['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'webp'];
                if (in_array($ext, $allowed)) {
                    $fotoNama = 'cucian_' . time() . '_' . rand(100, 999) . '.' . $ext;
                    $uploadDir = ROOT . 'layouts/assets/uploads/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0777, true);
                    }
                    move_uploaded_file($_FILES['trans_foto']['tmp_name'], $uploadDir . $fotoNama);
                }
            }

            $this->model->update($id, [
                'trans_id_pelanggan' => $pelId,
                'trans_id_layanan' => $layId,
                'trans_tgl_masuk' => $tglMasuk,
                'trans_tgl_selesai' => $tglSelesai,
                'trans_berat' => $berat,
                'trans_foto' => $fotoNama
            ]);

            set_flash('success', "Transaksi #CL-{$id} berhasil diperbarui!");
        }
        $this->redirect('transaksi');
    }

    public function selesai($id = 0)
    {
        $id = (int)$id;
        if ($id > 0) {
            $this->model->setSelesai($id);
            set_flash('success', "Transaksi #CL-{$id} berhasil ditandai Selesai (Siap Diambil)!");
        }
        $referer = $_SERVER['HTTP_REFERER'] ?? URL . '/transaksi';
        header('Location: ' . $referer);
        exit;
    }

    public function delete($id = 0)
    {
        $id = (int)$id;
        if ($id <= 0) {
            set_flash('error', 'ID transaksi tidak valid.');
            $this->redirect('transaksi');
        }
        $this->model->delete($id);
        set_flash('success', 'Transaksi berhasil dihapus.');
        $this->redirect('transaksi');
    }

    public function cetak($id = 0)
    {
        $id = (int)$id;
        $data['title'] = 'Nota Pembayaran CleanLuxe #' . $id;
        $data['trans'] = $id > 0 ? $this->model->getById($id) : null;

        if (!$data['trans']) {
            set_flash('error', 'Data struk transaksi tidak ditemukan.');
            $this->redirect('transaksi');
        }

        $this->raw('transaksi/cetak', $data);
    }
}
