<?php
/**
 * CleanLuxe - G.take Liquid Glassmorphism Dashboard
 * Make Laundry Simple !
 * Dilengkapi Shaped Transparent Glassmorphism Table & Animated Gradient Typography
 */

$orders = $recentOrders ?? [];
$order1 = $orders[0] ?? null;
$order2 = $orders[1] ?? ($orders[0] ?? null);
$order3 = $orders[2] ?? null;

$order2IsSelesai = false;
if ($order2) {
    $order2IsSelesai = strtotime($order2['trans_tgl_selesai']) <= strtotime(date('Y-m-d'));
}
?>

<div class="gtake-container">

  <!-- 1. Hero Section -->
  <div class="gtake-hero">
    <h1 class="gtake-hero-title">
      Make <span class="text-gradient-animated">Laundry Simple !</span>
    </h1>
    <p class="gtake-hero-sub">
      Sistem Manajemen Kasir & Monitoring Cuci Kering Setrika CleanLuxe
    </p>
  </div>

  <!-- 2. Filter Pills Bar & Quick Action -->
  <div class="gtake-filter-bar">
    <div class="gtake-filters-left">
      <a href="<?= URL ?>/dashboard" class="gtake-filter-pill active">
        <span class="gtake-pill-dot-green"></span>
        <span>Semua Cucian (<?= $totalTransaksi ?? 0 ?>)</span>
      </a>
      <a href="<?= URL ?>/transaksi?status=proses" class="gtake-filter-pill">
        <span>Sedang Diproses</span>
      </a>
      <a href="<?= URL ?>/transaksi?status=selesai" class="gtake-filter-pill">
        <span>Siap Diambil</span>
      </a>
      <span class="gtake-pill-filter-icon" title="Filter Pencarian">
        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
        </svg>
      </span>
    </div>

    <a href="<?= URL ?>/transaksi/input" class="gtake-btn-new-task">
      <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
      </svg>
      <span>+ Transaksi Baru</span>
    </a>
  </div>

  <!-- 3. The 2-Column Content Grid -->
  <div class="gtake-grid">

    <!-- Left Column: Order Cards Feed -->
    <div class="gtake-orders-feed">

      <!-- Card 1: Normal Order Card -->
      <?php if ($order1): ?>
        <?php $order1Selesai = strtotime($order1['trans_tgl_selesai']) <= strtotime(date('Y-m-d')); ?>
        <div class="gtake-card-normal">
          <div class="gtake-card-top-info">
            <div class="gtake-card-today-badge">
              <span class="<?= $order1Selesai ? 'gtake-dot-green' : 'gtake-dot-blue' ?>"></span>
              <span><?= $order1Selesai ? 'Siap Diambil' : 'Sedang Diproses' ?> &bull; <?= tanggal_indo($order1['trans_tgl_masuk']) ?></span>
            </div>
            <div class="gtake-card-actions">
              <span class="badge-glass-cyan">#CL-<?= str_pad($order1['trans_id'], 4, '0', STR_PAD_LEFT) ?></span>
            </div>
          </div>

          <h4 class="gtake-card-title"><?= htmlspecialchars($order1['pel_nama']) ?></h4>
          <p class="gtake-card-desc">
            Paket <strong><?= htmlspecialchars($order1['lay_jenis']) ?></strong> &bull; <?= number_format($order1['trans_berat']) ?> Kg &bull; Estimasi Selesai <?= tanggal_indo($order1['trans_tgl_selesai']) ?>
          </p>

          <div class="gtake-card-bottom">
            <div class="gtake-card-time">
              <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
              </svg>
              <span><?= htmlspecialchars($order1['pel_hp']) ?></span>
            </div>
            <div style="display:flex;align-items:center;gap:12px;">
              <span class="text-gradient-gold-animated" style="font-size:1.05rem;font-weight:800;">
                <?= rupiah($order1['trans_total']) ?>
              </span>
              <a href="<?= URL ?>/transaksi/cetak/<?= $order1['trans_id'] ?>" target="_blank" class="btn-glass-action btn-glass-action-print" title="Cetak Struk Nota">
                <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Struk</span>
              </a>
            </div>
          </div>
        </div>
      <?php else: ?>
        <div class="gtake-card-normal">
          <div class="gtake-card-title">Belum Ada Transaksi</div>
          <p class="gtake-card-desc">Silakan klik tombol '+ Transaksi Baru' di atas untuk memulai penerimaan cucian pelanggan.</p>
        </div>
      <?php endif; ?>

      <!-- Card 2: Luminous Royal Blue Hero Card -->
      <?php if ($order2): ?>
        <div class="gtake-card-hero">
          <div class="gtake-hero-body">
            <div class="gtake-hero-logo-box">
              <img src="<?= AST ?>/img/logo_transparent.png" alt="CleanLuxe" style="width:36px;height:36px;object-fit:contain;">
            </div>
            <div style="flex-grow: 1;">
              <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:4px;">
                <span style="font-size:0.75rem;letter-spacing:0.08em;font-weight:800;color:rgba(255,255,255,0.82);text-transform:uppercase;">
                  PRIORITAS EKSPRES &bull; #CL-<?= str_pad($order2['trans_id'], 4, '0', STR_PAD_LEFT) ?>
                </span>
                <span style="background:rgba(255,255,255,0.2);padding:2px 10px;border-radius:12px;font-size:0.72rem;font-weight:700;">
                  <?= $order2IsSelesai ? '100% Selesai' : '70% Tahap Akhir' ?>
                </span>
              </div>
              <h3 style="font-size:1.25rem;font-weight:800;margin-bottom:3px;color:#ffffff;">
                <?= htmlspecialchars($order2['pel_nama']) ?>
              </h3>
              <p style="font-size:0.84rem;color:rgba(255,255,255,0.85);margin:0;">
                Paket <strong><?= htmlspecialchars($order2['lay_jenis']) ?></strong> &bull; <?= number_format($order2['trans_berat']) ?> Kg
              </p>
            </div>
          </div>

          <!-- Feature Tag Pills -->
          <div class="gtake-hero-tags">
            <span class="gtake-hero-tag">Express 24 Jam</span>
            <span class="gtake-hero-tag">Cuci Kering Setrika</span>
            <span class="gtake-hero-tag">Aroma: Lavender Soft</span>
          </div>

          <!-- Animated Striped Progress Bar -->
          <div style="margin-bottom: 16px;">
            <div style="display:flex;justify-content:space-between;font-size:0.78rem;font-weight:700;margin-bottom:6px;color:rgba(255,255,255,0.92);">
              <span>Progres Pengerjaan</span>
              <span><?= $order2IsSelesai ? '100% Siap Diambil' : '70% Sedang Disetrika Uap' ?></span>
            </div>
            <div class="gtake-progress-track">
              <div class="gtake-progress-bar" style="width: <?= $order2IsSelesai ? '100%' : '70%' ?>;"></div>
            </div>
          </div>

          <div class="gtake-card-bottom" style="border-top-color: rgba(255, 255, 255, 0.18);">
            <div style="display:flex;align-items:center;gap:6px;font-size:0.84rem;color:rgba(255,255,255,0.92);">
              <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
              </svg>
              <span>Selesai: <?= tanggal_indo($order2['trans_tgl_selesai']) ?></span>
            </div>
            <div style="display:flex;align-items:center;gap:12px;">
              <span class="text-gradient-shimmer" style="font-size:1.15rem;font-weight:800;">
                <?= rupiah($order2['trans_total']) ?>
              </span>
              <a href="<?= URL ?>/transaksi/cetak/<?= $order2['trans_id'] ?>" target="_blank" class="btn-glass-action" style="background:rgba(255,255,255,0.22);border-color:rgba(255,255,255,0.4);color:#ffffff;">
                <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Cetak Nota</span>
              </a>
            </div>
          </div>
        </div>
      <?php endif; ?>

      <!-- Card 3: Normal Order Card -->
      <?php if ($order3): ?>
        <?php $order3Selesai = strtotime($order3['trans_tgl_selesai']) <= strtotime(date('Y-m-d')); ?>
        <div class="gtake-card-normal">
          <div class="gtake-card-top-info">
            <div class="gtake-card-today-badge">
              <span class="<?= $order3Selesai ? 'gtake-dot-green' : 'gtake-dot-blue' ?>"></span>
              <span><?= $order3Selesai ? 'Siap Diambil' : 'Sedang Diproses' ?> &bull; <?= tanggal_indo($order3['trans_tgl_masuk']) ?></span>
            </div>
            <div class="gtake-card-actions">
              <span class="badge-glass-cyan">#CL-<?= str_pad($order3['trans_id'], 4, '0', STR_PAD_LEFT) ?></span>
            </div>
          </div>

          <h4 class="gtake-card-title"><?= htmlspecialchars($order3['pel_nama']) ?></h4>
          <p class="gtake-card-desc">
            Paket <strong><?= htmlspecialchars($order3['lay_jenis']) ?></strong> &bull; <?= number_format($order3['trans_berat']) ?> Kg &bull; Estimasi Selesai <?= tanggal_indo($order3['trans_tgl_selesai']) ?>
          </p>

          <div class="gtake-card-bottom">
            <div class="gtake-card-time">
              <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
              </svg>
              <span><?= htmlspecialchars($order3['pel_hp']) ?></span>
            </div>
            <div style="display:flex;align-items:center;gap:12px;">
              <span class="text-gradient-gold-animated" style="font-size:1.05rem;font-weight:800;">
                <?= rupiah($order3['trans_total']) ?>
              </span>
              <a href="<?= URL ?>/transaksi/cetak/<?= $order3['trans_id'] ?>" target="_blank" class="btn-glass-action btn-glass-action-print" title="Cetak Struk Nota">
                <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Struk</span>
              </a>
            </div>
          </div>
        </div>
      <?php endif; ?>

    </div>

    <!-- Right Column: Operational Widgets -->
    <div class="gtake-widgets-col">

      <!-- Widget 1: Today Note Checklist -->
      <div class="gtake-widget-note">
        <div class="gtake-note-header">
          <div class="gtake-note-title">Today note</div>
          <button type="button" class="gtake-note-edit-btn" title="Edit Catatan">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
            </svg>
          </button>
        </div>
        <div class="gtake-note-text">
          <div style="margin-bottom:6px;">&bull; Prioritas Express: Baju Pesta & Bedcover selesai sebelum jam 17:00.</div>
          <div style="margin-bottom:6px;">&bull; Mesin Cuci 01 & Pengering 02 beroperasi normal.</div>
          <div>&bull; Cek stok deterjen hypoallergenic & softener lavender.</div>
        </div>
        <div class="gtake-note-footer">
          <div class="gtake-note-time">
            <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>Diperbarui 10m lalu</span>
          </div>
          <a href="<?= URL ?>/transaksi/input" class="gtake-note-action-pill">+ Buat Transaksi</a>
        </div>
      </div>

      <!-- Widget 2: Paket Layanan CleanLuxe -->
      <div class="gtake-widget-files">
        <div class="gtake-files-header">
          <div style="font-weight:700;color:#ffffff;font-size:0.95rem;">Paket Layanan CleanLuxe</div>
          <a href="<?= URL ?>/layanan" style="color:#64748b;text-decoration:none;" title="Kelola Layanan">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/>
            </svg>
          </a>
        </div>

        <div class="gtake-files-center">
          <div class="gtake-files-icon-wrap">
            <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
            </svg>
          </div>
          <div style="font-size:0.86rem;font-weight:700;color:#ffffff;margin-bottom:2px;">
            <?= $totalLayanan ?? 0 ?> Jenis Paket Tersedia
          </div>
          <div style="font-size:0.75rem;color:#94a3b8;">
            Tarif terintegrasi otomatis dengan berat cucian
          </div>
        </div>

        <div class="gtake-format-icons">
          <span class="gtake-format-badge">Cuci Komplit</span>
          <span class="gtake-format-badge">Dry Clean</span>
          <span class="gtake-format-badge">Bedcover</span>
          <span class="gtake-format-badge">Setrika Uap</span>
        </div>

        <a href="<?= URL ?>/layanan/input" class="gtake-btn-add-file">
          <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
          </svg>
          <span>Tambah Layanan Baru</span>
        </a>
      </div>

      <!-- Widget 3: Aktivitas Kasir & Telemetri Omset -->
      <div class="gtake-widget-activity">
        <div class="gtake-activity-header">
          <div style="font-weight:700;color:#ffffff;font-size:0.95rem;">Aktivitas Kasir Mingguan</div>
          <a href="<?= URL ?>/laporan" class="gtake-btn-report">
            <span>Laporan &rarr;</span>
          </a>
        </div>
        <div style="font-size:0.78rem;color:#94a3b8;margin-bottom:8px;">
          Akumulasi Omset: <strong class="text-gradient-cyan"><?= rupiah($totalPendapatan ?? 0) ?></strong> &bull; Total <?= number_format($totalBerat ?? 0) ?> Kg
        </div>

        <!-- Smooth Radiant Wave Telemetry Chart -->
        <svg viewBox="0 0 400 110" style="width:100%;height:95px;overflow:visible;margin:10px 0;">
          <defs>
            <linearGradient id="gtakeChartGrad" x1="0" y1="0" x2="0" y2="1">
              <stop offset="0%" stop-color="#38bdf8" stop-opacity="0.45"/>
              <stop offset="100%" stop-color="#38bdf8" stop-opacity="0.0"/>
            </linearGradient>
          </defs>
          <path d="M 0 85 Q 60 35 130 65 T 250 25 T 340 45 T 400 15 L 400 110 L 0 110 Z" fill="url(#gtakeChartGrad)" />
          <path d="M 0 85 Q 60 35 130 65 T 250 25 T 340 45 T 400 15" fill="none" stroke="#38bdf8" stroke-width="3" stroke-linecap="round" />
          <circle cx="340" cy="45" r="5" fill="#ffffff" stroke="#0ea5e9" stroke-width="3" style="filter:drop-shadow(0 0 8px #38bdf8);" />
        </svg>

        <div style="display:flex;align-items:center;justify-content:space-between;background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);padding:9px 14px;border-radius:12px;font-size:0.82rem;">
          <span style="color:#cbd5e1;font-weight:500;">Kapasitas Mesin Cuci Terpakai</span>
          <strong class="text-gradient-animated" style="font-size:0.9rem;">82% Optimal</strong>
        </div>
      </div>

    </div>

  </div>

  <!-- ==========================================================================
       4. NEW: Shaped Transparent Glassmorphism Data Table (.glass-table-shaped)
       Dilengkapi Sticky Header, Baris Transparan, dan Animated Gradient Typography
       ========================================================================== -->
  <div class="glass-table-shaped">

    <!-- Table Action Header Bar -->
    <div class="glass-table-header-bar">
      <div>
        <h3 class="table-section-title">
          <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#38bdf8">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
          </svg>
          <span><span class="text-gradient-animated">Live Monitoring</span> Transaksi Kasir</span>
        </h3>
        <div class="table-section-sub">
          Daftar 10 transaksi realtime dengan efek glassmorphism transparan dan animasi gradasi
        </div>
      </div>

      <div class="glass-table-actions">
        <!-- Live Instant Search Capsule -->
        <div class="glass-search-wrap">
          <svg class="glass-search-icon" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
          <input type="text" id="dashSearchInput" class="glass-search-input" placeholder="Cari nota, pelanggan..." onkeyup="filterDashTable()">
        </div>

        <!-- Shortcut Links -->
        <a href="<?= URL ?>/transaksi" class="btn-glass-action">
          <span>Semua Transaksi &rarr;</span>
        </a>
        <a href="<?= URL ?>/transaksi/input" class="btn-glass-action" style="background:rgba(37,99,235,0.25);border-color:rgba(59,130,246,0.5);color:#93c5fd;">
          <span>+ Input Baru</span>
        </a>
      </div>
    </div>

    <!-- Responsive Table Container -->
    <div class="gtake-table-responsive" role="region" tabindex="0" aria-label="Tabel Live Monitoring Transaksi">
      <table class="gtake-glass-table" id="dashGlassTable">
        <thead>
          <tr>
            <th>Kode Nota</th>
            <th>Pelanggan</th>
            <th>Paket Layanan</th>
            <th>Dokumentasi</th>
            <th>Berat</th>
            <th>Total Biaya</th>
            <th>Tgl Masuk</th>
            <th>Tgl Selesai</th>
            <th>Status</th>
            <th style="text-align: right;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($orders)): ?>
            <?php foreach ($orders as $row): ?>
              <?php 
                $isSelesai = strtotime($row['trans_tgl_selesai']) <= strtotime(date('Y-m-d'));
                $hasPhoto = !empty($row['trans_foto']) && file_exists(ROOT . 'layouts/assets/uploads/' . $row['trans_foto']);
              ?>
              <tr>
                <!-- Kode Nota -->
                <td>
                  <span class="badge-glass-cyan" style="font-family: monospace; letter-spacing: 0.05em;">
                    #CL-<?= str_pad($row['trans_id'], 4, '0', STR_PAD_LEFT) ?>
                  </span>
                </td>

                <!-- Pelanggan -->
                <td>
                  <div class="table-customer-name"><?= htmlspecialchars($row['pel_nama']) ?></div>
                  <div class="table-customer-sub"><?= htmlspecialchars($row['pel_hp']) ?></div>
                </td>

                <!-- Paket Layanan -->
                <td>
                  <div style="font-weight: 700; color: #f8fafc; font-size: 0.88rem;"><?= htmlspecialchars($row['lay_jenis']) ?></div>
                  <div style="font-size: 0.76rem; color: #38bdf8; font-weight: 700;"><?= rupiah($row['lay_harga']) ?> / Kg</div>
                </td>

                <!-- Dokumentasi Foto -->
                <td>
                  <?php if ($hasPhoto): ?>
                    <a href="<?= AST ?>/uploads/<?= htmlspecialchars($row['trans_foto']) ?>" target="_blank" title="Lihat Foto Dokumentasi Pakaian" style="display:inline-flex;align-items:center;gap:6px;text-decoration:none;">
                      <img src="<?= AST ?>/uploads/<?= htmlspecialchars($row['trans_foto']) ?>" alt="Foto" style="width:34px;height:34px;border-radius:8px;object-fit:cover;box-shadow:0 0 10px rgba(56,189,248,0.3);border:1px solid rgba(56,189,248,0.4);">
                      <span style="font-size:0.75rem;color:#38bdf8;font-weight:700;">Lihat</span>
                    </a>
                  <?php else: ?>
                    <span style="font-size: 0.8rem; color: #64748b;">-</span>
                  <?php endif; ?>
                </td>

                <!-- Berat -->
                <td>
                  <strong style="color: #ffffff; font-size: 0.95rem;"><?= number_format($row['trans_berat']) ?></strong>
                  <span style="color: #94a3b8; font-size: 0.78rem;">Kg</span>
                </td>

                <!-- Total Biaya (Animated Gold Gradient) -->
                <td>
                  <span class="text-gradient-gold-animated" style="font-size: 0.98rem; font-weight: 800;">
                    <?= rupiah($row['trans_total']) ?>
                  </span>
                </td>

                <!-- Tgl Masuk -->
                <td style="color: #cbd5e1; font-weight: 500; font-size: 0.84rem;">
                  <?= tanggal_indo($row['trans_tgl_masuk']) ?>
                </td>

                <!-- Tgl Selesai -->
                <td style="color: #cbd5e1; font-weight: 500; font-size: 0.84rem;">
                  <?= tanggal_indo($row['trans_tgl_selesai']) ?>
                </td>

                <!-- Luminous Glowing Status Badge -->
                <td>
                  <?php if ($isSelesai): ?>
                    <span class="badge-glass-emerald">
                      <span style="width: 6px; height: 6px; border-radius: 50%; background: #34d399;"></span>
                      <span>Siap Diambil</span>
                    </span>
                  <?php else: ?>
                    <span class="badge-glass-cyan">
                      <span style="width: 6px; height: 6px; border-radius: 50%; background: #38bdf8;"></span>
                      <span>Dalam Proses</span>
                    </span>
                  <?php endif; ?>
                </td>

                <!-- Aksi -->
                <td style="text-align: right;">
                  <div style="display: inline-flex; gap: 6px; align-items: center;">
                    <?php if (!$isSelesai): ?>
                      <!-- Quick 1-Click Tandai Selesai -->
                      <a href="<?= URL ?>/transaksi/selesai/<?= $row['trans_id'] ?>" class="btn-glass-action" style="background: rgba(16, 185, 129, 0.2); border-color: rgba(16, 185, 129, 0.5); color: #34d399;" title="Tandai Cucian Selesai (Siap Diambil)">
                        <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Selesai</span>
                      </a>
                    <?php endif; ?>

                    <a href="<?= URL ?>/transaksi/cetak/<?= $row['trans_id'] ?>" target="_blank" class="btn-glass-action btn-glass-action-print" title="Cetak Struk Nota">
                      <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                      </svg>
                      <span>Struk</span>
                    </a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="10" style="text-align: center; padding: 40px; color: #94a3b8;">
                Belum ada data transaksi kasir yang tercatat.
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

  </div>

</div>

<!-- Client-side Instant Filter Table Script -->
<script>
function filterDashTable() {
  const input = document.getElementById('dashSearchInput');
  const filter = input.value.toLowerCase();
  const table = document.getElementById('dashGlassTable');
  if (!table) return;
  const tbody = table.querySelector('tbody');
  if (!tbody) return;
  const tr = tbody.getElementsByTagName('tr');

  for (let i = 0; i < tr.length; i++) {
    // If it's the empty state row, skip
    if (tr[i].children.length === 1 && tr[i].children[0].hasAttribute('colspan')) {
      continue;
    }
    const text = tr[i].textContent || tr[i].innerText;
    if (text.toLowerCase().indexOf(filter) > -1) {
      tr[i].style.display = '';
    } else {
      tr[i].style.display = 'none';
    }
  }
}
</script>\n