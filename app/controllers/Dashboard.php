<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Transaksi;
use App\Models\Pelanggan;
use App\Models\Layanan;

class Dashboard extends Controller
{
    private Transaksi $transaksiModel;
    private Pelanggan $pelangganModel;
    private Layanan $layananModel;

    public function __construct()
    {
        $this->requireAuth();
        $this->transaksiModel = new Transaksi();
        $this->pelangganModel = new Pelanggan();
        $this->layananModel = new Layanan();
    }

    public function index()
    {
        $data['title'] = 'Dashboard Utama - CleanLuxe';
        $data['totalTransaksi'] = $this->transaksiModel->totalTransaksi();
        $data['totalPendapatan'] = $this->transaksiModel->totalPendapatan();
        $data['totalBerat'] = $this->transaksiModel->totalBerat();
        $data['totalPelanggan'] = $this->pelangganModel->totalPelanggan();
        $data['totalLayanan'] = $this->layananModel->totalLayanan();
        $data['recentOrders'] = $this->transaksiModel->getRecent(10);
        $trendData = $this->transaksiModel->getWeeklyTrends();
        $data['trendDays'] = $trendData['days'];
        $data['trendSummary'] = $trendData['summary'];
        $data['trendSvg'] = $trendData['svg_paths'];
        $data['trends'] = $trendData['days'];

        $this->dashboard('dashboard/index', $data);
    }
}
