<?php
/**
 * CleanLuxe - Input Transaksi Baru
 * High-Contrast Dark Glassmorphism, Garment Selector & Realtime Calculation
 */
?>

<div style="max-width: 860px; margin: 0 auto;">
  
  <div style="margin-bottom: 25px;">
    <a href="<?= URL ?>/transaksi" style="color: #94a3b8; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 8px; text-decoration: none;">
      <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
      <span>Kembali ke Riwayat Transaksi</span>
    </a>
    <h2 style="font-size: 2rem; margin-bottom: 4px; color: #ffffff;">
      Input Transaksi <span class="text-gradient-cyan">Kasir Laundry</span>
    </h2>
    <p style="color: #94a3b8; font-size: 0.92rem;">
      Pencatatan cucian baru, dokumentasi foto pakaian, dan kalkulasi total otomatis
    </p>
  </div>

  <div class="glass-card" style="padding: 32px 28px;">
    <!-- Enctype multipart/form-data untuk upload foto pakaian -->
    <form action="<?= URL ?>/transaksi/simpan" method="POST" enctype="multipart/form-data">

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        
        <!-- 1. Pelanggan (High Contrast Dark Glass) -->
        <div class="form-glass-group" style="grid-column: 1 / -1;">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
            <label class="form-glass-label" style="margin-bottom: 0; font-weight: 700; color: #f8fafc;">
              Pilih Pelanggan *
            </label>
            <a href="<?= URL ?>/pelanggan/input" target="_blank" style="font-size: 0.82rem; color: #38bdf8; font-weight: 700; text-decoration: none;">
              + Tambah Pelanggan Baru?
            </a>
          </div>
          <div class="input-glass-wrap">
            <span class="input-glass-icon">
              <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
              </svg>
            </span>
            <select name="trans_id_pelanggan" id="trans_id_pelanggan" class="form-glass-control" required style="cursor: pointer; background: rgba(15, 23, 42, 0.7); color: #ffffff; font-weight: 600;">
              <option value="" style="background: #0b1329; color: #94a3b8;">-- Pilih Nama Pelanggan --</option>
              <?php if (!empty($pelangganList)): ?>
                <?php foreach ($pelangganList as $p): ?>
                  <option value="<?= $p['pel_id'] ?>" style="background: #0b1329; color: #ffffff; padding: 10px;">
                    <?= htmlspecialchars($p['pel_nama']) ?> &bull; <?= htmlspecialchars($p['pel_hp']) ?> &bull; <?= htmlspecialchars($p['pel_alamat']) ?>
                  </option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>
        </div>

        <!-- 2. Interactive Garment Category Selector -->
        <div class="form-glass-group" style="grid-column: 1 / -1; margin-bottom: 10px;">
          <label class="form-glass-label" style="font-weight: 700; color: #f8fafc;">Pilih Paket Layanan (Klik Kartu Kategori) *</label>
          <div class="garment-grid">
            <?php 
              $svgIcons = [
                1 => ['svg' => '<svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 4h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>', 'label' => 'Cuci Komplit'],
                2 => ['svg' => '<svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>', 'label' => 'Kering Lipat'],
                3 => ['svg' => '<svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>', 'label' => 'Setrika Uap'],
                4 => ['svg' => '<svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>', 'label' => 'Bed Cover'],
                5 => ['svg' => '<svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>', 'label' => 'Jas & Gaun'],
                6 => ['svg' => '<svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>', 'label' => 'Sepatu & Tas']
              ];
            ?>
            <?php if (!empty($layananList)): ?>
              <?php foreach ($layananList as $lay): ?>
                <?php $meta = $svgIcons[$lay['lay_id']] ?? ['svg' => '<svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>', 'label' => 'Layanan']; ?>
                <div class="garment-card" id="garment-card-<?= $lay['lay_id'] ?>" onclick="selectGarmentCard(<?= $lay['lay_id'] ?>)">
                  <span class="garment-icon" style="color: #38bdf8; display: inline-flex; align-items: center; justify-content: center;"><?= $meta['svg'] ?></span>
                  <div style="font-size: 0.84rem; font-weight: 700; color: #ffffff; margin-bottom: 3px;">
                    <?= $meta['label'] ?>
                  </div>
                  <div style="font-size: 0.76rem; color: #38bdf8; font-weight: 800;">
                    <?= rupiah($lay['lay_harga']) ?>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>

          <!-- Hidden/Select Box Layanan untuk Sync Form -->
          <div class="input-glass-wrap" style="margin-top: 12px;">
            <span class="input-glass-icon">
              <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
              </svg>
            </span>
            <select name="trans_id_layanan" id="trans_id_layanan" class="form-glass-control" required style="cursor: pointer; background: rgba(15, 23, 42, 0.7); color: #ffffff; font-weight: 600;">
              <option value="" data-harga="0" style="background: #0b1329; color: #94a3b8;">-- Atau Pilih Dari Dropdown --</option>
              <?php if (!empty($layananList)): ?>
                <?php foreach ($layananList as $lay): ?>
                  <option value="<?= $lay['lay_id'] ?>" data-harga="<?= $lay['lay_harga'] ?>" style="background: #0b1329; color: #ffffff; padding: 10px;">
                    <?= htmlspecialchars($lay['lay_jenis']) ?> &mdash; <?= rupiah($lay['lay_harga']) ?> / Kg
                  </option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>
          <div style="margin-top: 6px; font-size: 0.85rem; color: #94a3b8; display: flex; align-items: center; gap: 8px;">
            <span>Tarif Unit Layanan:</span>
            <span id="display_harga_layanan" class="glass-badge badge-cyan" style="font-weight: 800;">Rp 0</span>
          </div>
        </div>

        <!-- 3. Foto Dokumentasi Cucian -->
        <div class="form-glass-group" style="grid-column: 1 / -1;">
          <label class="form-glass-label" style="font-weight: 700; color: #f8fafc;">Foto Dokumentasi Pakaian / Cucian Masuk</label>
          
          <input type="file" name="trans_foto" id="trans_foto" accept="image/*" style="display: none;" onchange="previewClothesPhoto(event)">
          
          <div class="photo-dropzone" onclick="document.getElementById('trans_foto').click()">
            <div id="clothes-placeholder">
              <div style="width: 48px; height: 48px; border-radius: 50%; background: rgba(14, 165, 233, 0.15); display: flex; align-items: center; justify-content: center; margin: 0 auto 10px; color: #38bdf8;">
                <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
              </div>
              <div style="font-weight: 700; color: #ffffff; font-size: 0.94rem; margin-bottom: 3px;">
                Klik atau Tarik Foto Cucian ke Sini
              </div>
              <div style="font-size: 0.8rem; color: #94a3b8;">
                Mendukung file JPG, PNG, WEBP (Maks 5MB) untuk bukti kondisi pakaian saat diterima
              </div>
            </div>

            <!-- Preview Image Box -->
            <div id="clothes-preview-container" style="display: none; text-align: center;">
              <img id="clothes-preview-img" src="#" alt="Preview Pakaian" class="photo-preview-box" style="margin: 0 auto 12px; max-width: 320px; border-radius: 12px; border: 1px solid rgba(56,189,248,0.4);">
              <div style="display: flex; align-items: center; justify-content: center; gap: 12px;">
                <span id="clothes-file-name" style="font-size: 0.82rem; font-weight: 600; color: #38bdf8;"></span>
                <button type="button" onclick="event.stopPropagation(); removeClothesPhoto();" class="btn-glass-action" style="background: rgba(239,68,68,0.2); border-color: rgba(239,68,68,0.4); color: #fca5a5;">Hapus Foto</button>
              </div>
            </div>
          </div>
        </div>

        <!-- 4. Berat (Kg) -->
        <div class="form-glass-group">
          <label class="form-glass-label" style="font-weight: 700; color: #f8fafc;">Berat Timbangan Cucian (Kg) *</label>
          <div class="input-glass-wrap">
            <span class="input-glass-icon">
              <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/>
              </svg>
            </span>
            <input type="number" name="trans_berat" id="trans_berat" class="form-glass-control" placeholder="Contoh: 5" min="1" step="1" value="1" required style="background: rgba(15, 23, 42, 0.7); color: #ffffff; font-weight: 700;">
          </div>
        </div>

        <!-- 5. Tanggal Masuk -->
        <div class="form-glass-group">
          <label class="form-glass-label" style="font-weight: 700; color: #f8fafc;">Tanggal Masuk Cucian *</label>
          <div class="input-glass-wrap">
            <span class="input-glass-icon">
              <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
              </svg>
            </span>
            <input type="date" name="trans_tgl_masuk" class="form-glass-control" value="<?= $defaultTglMasuk ?>" required style="background: rgba(15, 23, 42, 0.7); color: #ffffff; color-scheme: dark; font-weight: 600;">
          </div>
        </div>

        <!-- 6. Tanggal Selesai -->
        <div class="form-glass-group" style="grid-column: 1 / -1;">
          <label class="form-glass-label" style="font-weight: 700; color: #f8fafc;">Estimasi Tanggal Selesai Cucian *</label>
          <div class="input-glass-wrap">
            <span class="input-glass-icon">
              <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </span>
            <input type="date" name="trans_tgl_selesai" class="form-glass-control" value="<?= $defaultTglSelesai ?>" required style="background: rgba(15, 23, 42, 0.7); color: #ffffff; color-scheme: dark; font-weight: 600;">
          </div>
          <div style="margin-top: 6px; font-size: 0.8rem; color: #94a3b8;">
            Estimasi pengerjaan standar kasir: 2 hari. Sistem otomatis menandai selesai bila tanggal ini tercapai.
          </div>
        </div>

      </div>

      <!-- 7. Glowing Total Biaya Box (Liquid FinTech Calculation) -->
      <div style="margin: 24px 0; padding: 22px 26px; border-radius: 20px; background: linear-gradient(135deg, rgba(14, 165, 233, 0.12) 0%, rgba(30, 64, 175, 0.22) 100%); border: 1.5px solid rgba(56, 189, 248, 0.35); box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 15px;">
        <div>
          <div style="font-size: 0.82rem; text-transform: uppercase; letter-spacing: 0.08em; color: #94a3b8; font-weight: 800; margin-bottom: 4px;">
            Total Estimasi Biaya
          </div>
          <div style="font-size: 0.82rem; color: #64748b;">
            Kalkulasi otomatis: <code>Berat Timbangan (Kg) &times; Tarif Layanan</code>
          </div>
        </div>
        <div>
          <div id="display_trans_total" class="text-gradient-gold-animated" style="font-size: 2.2rem; font-weight: 900; font-family: var(--font-heading);">
            Rp 0
          </div>
        </div>
      </div>

      <div style="display: flex; gap: 14px;">
        <button type="submit" class="btn-liquid btn-liquid-primary" style="flex-grow: 1; padding: 14px; font-size: 0.96rem;">
          <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
          </svg>
          <span>Simpan Transaksi Kasir</span>
        </button>
        <a href="<?= URL ?>/transaksi" class="btn-liquid btn-liquid-secondary" style="padding: 14px 22px;">Batal</a>
      </div>

    </form>
  </div>

</div>\n