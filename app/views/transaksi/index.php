<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 22px; flex-wrap: wrap; gap: 15px;">
  <div>
    <h2 style="font-size: 1.85rem; margin-bottom: 4px; color: #ffffff;">
      <span class="text-gradient-animated">Riwayat Transaksi</span> Kasir
    </h2>
    <p style="color: #94a3b8; font-size: 0.88rem;">
      Daftar penerimaan cucian masuk, estimasi pengerjaan, dan status pembayaran dengan efek glassmorphism transparan
    </p>
  </div>
  <a href="<?= URL ?>/transaksi/input" class="gtake-btn-new-task" style="padding: 10px 22px; font-size: 0.88rem;">
    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
    </svg>
    <span>+ Input Transaksi Baru</span>
  </a>
</div>

<!-- Filter Tabs & Live Search Bar -->
<div class="glass-card" style="padding: 16px 20px; margin-bottom: 22px;">
  <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
    
    <!-- Filter Tabs -->
    <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
      <a href="<?= URL ?>/transaksi" class="gtake-filter-pill <?= empty($status) ? 'active' : '' ?>">
        <?= empty($status) ? '<span class="gtake-pill-dot-green"></span>' : '' ?>
        <span>Semua</span>
      </a>
      <a href="<?= URL ?>/transaksi?status=proses" class="gtake-filter-pill <?= ($status === 'proses') ? 'active' : '' ?>">
        <?= ($status === 'proses') ? '<span class="gtake-pill-dot-green"></span>' : '' ?>
        <span>Sedang Diproses</span>
      </a>
      <a href="<?= URL ?>/transaksi?status=selesai" class="gtake-filter-pill <?= ($status === 'selesai') ? 'active' : '' ?>">
        <?= ($status === 'selesai') ? '<span class="gtake-pill-dot-green"></span>' : '' ?>
        <span>Siap Diambil</span>
      </a>
    </div>

    <!-- Search Form -->
    <form action="<?= URL ?>/transaksi" method="GET" style="display: flex; gap: 8px; align-items: center; flex-grow: 1; max-width: 440px;">
      <?php if (!empty($status)): ?>
        <input type="hidden" name="status" value="<?= htmlspecialchars($status) ?>">
      <?php endif; ?>
      <div class="glass-search-wrap" style="flex-grow: 1;">
        <svg class="glass-search-icon" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <input type="text" name="q" class="glass-search-input" placeholder="Cari nama, no. nota, atau paket..." value="<?= htmlspecialchars($keyword ?? '') ?>" style="width: 100%; border-radius: 12px; padding: 10px 16px 10px 38px;">
      </div>
      <button type="submit" class="btn-glass-action" style="padding: 10px 18px; border-radius: 12px; font-weight: 700;">Cari</button>
      <?php if (!empty($keyword)): ?>
        <a href="<?= URL ?>/transaksi<?= !empty($status) ? '?status=' . $status : '' ?>" class="btn-glass-action" style="padding: 10px 14px; border-radius: 12px;">Reset</a>
      <?php endif; ?>
    </form>

  </div>
</div>

<!-- Contoured Shaped Transparent Glassmorphism Table -->
<div class="glass-table-shaped" style="margin-top: 0;">
  
  <div class="glass-table-header-bar">
    <div>
      <h3 class="table-section-title">
        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#38bdf8">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
        </svg>
        <span><span class="text-gradient-animated">Daftar Transaksi</span> Cucian</span>
      </h3>
      <div class="table-section-sub">
        Total <?= !empty($rows) ? count($rows) : 0 ?> transaksi ditampilkan dengan status otomatis
      </div>
    </div>
  </div>

  <div class="gtake-table-responsive" role="region" tabindex="0" aria-label="Tabel Riwayat Transaksi Cucian">
    <table class="gtake-glass-table">
      <thead>
        <tr>
          <th>Kode Nota</th>
          <th>Pelanggan</th>
          <th>Paket Layanan</th>
          <th>Dokumentasi</th>
          <th>Tgl Masuk</th>
          <th>Tgl Selesai</th>
          <th>Berat</th>
          <th>Total Biaya</th>
          <th>Status</th>
          <th style="text-align: right; width: 170px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($rows)): ?>
          <?php foreach ($rows as $row): ?>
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

              <!-- Tgl Masuk -->
              <td style="color: #cbd5e1; font-weight: 500; font-size: 0.85rem;">
                <?= tanggal_indo($row['trans_tgl_masuk']) ?>
              </td>

              <!-- Tgl Selesai -->
              <td style="color: #cbd5e1; font-weight: 500; font-size: 0.85rem;">
                <?= tanggal_indo($row['trans_tgl_selesai']) ?>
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

              <!-- Status Badge -->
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

                  <!-- Print Struk Nota -->
                  <a href="<?= URL ?>/transaksi/cetak/<?= $row['trans_id'] ?>" target="_blank" class="btn-glass-action btn-glass-action-print" title="Cetak Struk Nota">
                    <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    <span>Struk</span>
                  </a>

                  <!-- Edit -->
                  <a href="<?= URL ?>/transaksi/edit/<?= $row['trans_id'] ?>" class="btn-glass-action" title="Edit Transaksi">
                    <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                    </svg>
                  </a>

                  <!-- Delete dengan Native Dialog -->
                  <button type="button" onclick="confirmAction('<?= URL ?>/transaksi/delete/<?= $row['trans_id'] ?>', 'Hapus Transaksi #CL-<?= $row['trans_id'] ?>?', 'Seluruh rincian transaksi cucian ini akan dihapus secara permanen dari sistem.')" class="btn-glass-action" style="background:rgba(239,68,68,0.18);border-color:rgba(239,68,68,0.35);color:#fca5a5;" title="Hapus">
                    <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                  </button>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="10" style="text-align: center; padding: 40px; color: #94a3b8;">
              Data transaksi tidak ditemukan.
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

</div>\n