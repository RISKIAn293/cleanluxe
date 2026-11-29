<?php
/**
 * CleanLuxe - Edit Transaksi Cucian
 * High-Contrast Dark Glassmorphism, Status Selesai Updater & Clear Visibility
 */

$isSelesai = strtotime($row['trans_tgl_selesai']) <= strtotime(date('Y-m-d'));
$hasPhoto = !empty($row['trans_foto']) && file_exists(ROOT . 'layouts/assets/uploads/' . $row['trans_foto']);
?>

<div style="max-width: 860px; margin: 0 auto;">
  
  <div style="margin-bottom: 25px;">
    <a href="<?= URL ?>/transaksi" style="color: #94a3b8; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 8px; text-decoration: none;">
      <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
      <span>Kembali ke Riwayat Transaksi</span>
    </a>
    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
      <div>
        <h2 style="font-size: 2rem; margin-bottom: 4px; color: #ffffff;">
          Edit Transaksi <span class="text-gradient-cyan">#CL-<?= str_pad($row['trans_id'], 4, '0', STR_PAD_LEFT) ?></span>
        </h2>
        <p style="color: #94a3b8; font-size: 0.92rem;">
          Perbarui rincian pelanggan, paket layanan, berat cucian, tanggal pengerjaan, atau foto dokumentasi
        </p>
      </div>

      <!-- Current Status Pill -->
      <div>
        <?php if ($isSelesai): ?>
          <span class="badge-glass-emerald" style="padding: 6px 16px; font-size: 0.84rem;">
            <span style="width: 8px; height: 8px; border-radius: 50%; background: #34d399;"></span>
            <span>Status: Siap Diambil (Selesai)</span>
          </span>
        <?php else: ?>
          <span class="badge-glass-cyan" style="padding: 6px 16px; font-size: 0.84rem;">
            <span style="width: 8px; height: 8px; border-radius: 50%; background: #38bdf8;"></span>
            <span>Status: Dalam Proses</span>
          </span>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="glass-card" style="padding: 32px 28px;">
    <form action="<?= URL ?>/transaksi/update" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="trans_id" value="<?= htmlspecialchars($row['trans_id']) ?>">

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        
        <!-- 1. Pelanggan Selection (High-Contrast & Clearly Readable) -->
        <div class="form-glass-group" style="grid-column: 1 / -1;">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
            <label class="form-glass-label" style="margin-bottom: 0; font-weight: 700; color: #f8fafc;">
              Pilih Pelanggan *
            </label>
            <span style="font-size: 0.82rem; color: #38bdf8; font-weight: 700;">
              Pelanggan Saat Ini: <?= htmlspecialchars($row['pel_nama']) ?> (<?= htmlspecialchars($row['pel_hp']) ?>)
            </span>
          </div>
          <div class="input-glass-wrap">
            <span class="input-glass-icon">
              <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
              </svg>
            </span>
            <select name="trans_id_pelanggan" id="trans_id_pelanggan" class="form-glass-control" required style="cursor: pointer; background: rgba(15, 23, 42, 0.7); color: #ffffff; font-weight: 600;">
              <?php if (!empty($pelangganList)): ?>
                <?php foreach ($pelangganList as $p): ?>
                  <option value="<?= $p['pel_id'] ?>" <?= ($p['pel_id'] == $row['trans_id_pelanggan']) ? 'selected' : '' ?> style="background: #0b1329; color: #ffffff; padding: 10px;">
                    <?= htmlspecialchars($p['pel_nama']) ?> &bull; <?= htmlspecialchars($p['pel_hp']) ?> &bull; <?= htmlspecialchars($p['pel_alamat']) ?>
                  </option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>
        </div>

        <!-- 2. Garment Category Selector (Dark Glass Cards) -->
        <div class="form-glass-group" style="grid-column: 1 / -1; margin-bottom: 10px;">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
            <label class="form-glass-label" style="margin-bottom: 0; font-weight: 700; color: #f8fafc;">
              Pilih Paket Layanan (Klik Kartu Kategori) *
            </label>
            <span style="font-size: 0.82rem; color: #38bdf8; font-weight: 700;">
              Paket Aktif: <?= htmlspecialchars($row['lay_jenis']) ?>
            </span>
          </div>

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
                <div class="garment-card <?= ($lay['lay_id'] == $row['trans_id_layanan']) ? 'active' : '' ?>" id="garment-card-<?= $lay['lay_id'] ?>" onclick="selectGarmentCard(<?= $lay['lay_id'] ?>)">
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

          <div class="input-glass-wrap" style="margin-top: 12px;">
            <span class="input-glass-icon">
              <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
              </svg>
            </span>
            <select name="trans_id_layanan" id="trans_id_layanan" class="form-glass-control" required style="cursor: pointer; background: rgba(15, 23, 42, 0.7); color: #ffffff; font-weight: 600;">
              <?php if (!empty($layananList)): ?>
                <?php foreach ($layananList as $lay): ?>
                  <option value="<?= $lay['lay_id'] ?>" data-harga="<?= $lay['lay_harga'] ?>" <?= ($lay['lay_id'] == $row['trans_id_layanan']) ? 'selected' : '' ?> style="background: #0b1329; color: #ffffff; padding: 10px;">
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
          <label class="form-glass-label" style="font-weight: 700; color: #f8fafc;">Foto Dokumentasi Pakaian / Cucian</label>
          <input type="file" name="trans_foto" id="trans_foto" accept="image/*" style="display: none;" onchange="previewClothesPhoto(event)">
          
          <div class="photo-dropzone" onclick="document.getElementById('trans_foto').click()">
            <div id="clothes-placeholder" style="<?= $hasPhoto ? 'display:none;' : '' ?>">
              <div style="width: 48px; height: 48px; border-radius: 50%; background: rgba(14, 165, 233, 0.15); display: flex; align-items: center; justify-content: center; margin: 0 auto 10px; color: #38bdf8;">
                <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
              </div>
              <div style="font-weight: 700; color: #ffffff; font-size: 0.94rem; margin-bottom: 3px;">
                Klik atau Tarik Foto Cucian Baru
              </div>
              <div style="font-size: 0.8rem; color: #94a3b8;">
                Mendukung file JPG, PNG, WEBP untuk bukti kondisi pakaian
              </div>
            </div>

            <!-- Preview Image Box -->
            <div id="clothes-preview-container" style="<?= $hasPhoto ? 'display:block;' : 'display:none;' ?> text-align: center;">
              <img id="clothes-preview-img" src="<?= $hasPhoto ? AST . '/uploads/' . htmlspecialchars($row['trans_foto']) : '#' ?>" alt="Preview Pakaian" class="photo-preview-box" style="margin: 0 auto 12px; max-width: 320px; <?= $hasPhoto ? 'display:block;' : '' ?> border-radius: 12px; border: 1px solid rgba(56,189,248,0.4);">
              <div style="display: flex; align-items: center; justify-content: center; gap: 12px;">
                <span id="clothes-file-name" style="font-size: 0.82rem; font-weight: 600; color: #38bdf8;">
                  <?= $hasPhoto ? htmlspecialchars($row['trans_foto']) : '' ?>
                </span>
                <button type="button" onclick="event.stopPropagation(); removeClothesPhoto();" class="btn-glass-action" style="background: rgba(239,68,68,0.2); border-color: rgba(239,68,68,0.4); color: #fca5a5;">Hapus / Ganti</button>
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
            <input type="number" name="trans_berat" id="trans_berat" class="form-glass-control" value="<?= htmlspecialchars($row['trans_berat']) ?>" min="1" step="1" required style="background: rgba(15, 23, 42, 0.7); color: #ffffff; font-weight: 700;">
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
            <input type="date" name="trans_tgl_masuk" class="form-glass-control" value="<?= htmlspecialchars($row['trans_tgl_masuk']) ?>" required style="background: rgba(15, 23, 42, 0.7); color: #ffffff; color-scheme: dark; font-weight: 600;">
          </div>
        </div>

        <!-- 6. Tanggal Selesai & Quick Shortcut "Set Selesai Hari Ini" -->
        <div class="form-glass-group" style="grid-column: 1 / -1;">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; flex-wrap: wrap; gap: 8px;">
            <label class="form-glass-label" style="margin-bottom: 0; font-weight: 700; color: #f8fafc;">
              Estimasi Tanggal Selesai *
            </label>
            <div style="display: flex; align-items: center; gap: 8px;">
              <span style="font-size: 0.8rem; color: #94a3b8;">Cucian selesai lebih cepat?</span>
              <button type="button" onclick="setTglSelesaiHariIni()" class="btn-glass-action" style="padding: 4px 12px; font-size: 0.76rem; background: rgba(16, 185, 129, 0.2); border-color: rgba(16, 185, 129, 0.5); color: #34d399;" title="Ubah tanggal selesai ke hari ini untuk menandai proses selesai">
                <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                <span>✓ Set Selesai Hari Ini (<?= date('d M Y') ?>)</span>
              </button>
            </div>
          </div>
          <div class="input-glass-wrap">
            <span class="input-glass-icon">
              <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </span>
            <input type="date" name="trans_tgl_selesai" id="trans_tgl_selesai" class="form-glass-control" value="<?= htmlspecialchars($row['trans_tgl_selesai']) ?>" required style="background: rgba(15, 23, 42, 0.7); color: #ffffff; color-scheme: dark; font-weight: 600;">
          </div>
          <div id="tgl_selesai_hint" style="margin-top: 6px; font-size: 0.8rem; color: #94a3b8;">
            <?= $isSelesai ? '<span style="color:#34d399;font-weight:700;">✓ Tanggal selesai telah tercapai (Status: Siap Diambil).</span>' : 'Status cucian akan otomatis berubah menjadi "Siap Diambil" jika tanggal selesai <= hari ini.' ?>
          </div>
        </div>

      </div>

      <!-- 7. Glowing Total Biaya Box -->
      <div style="margin: 24px 0; padding: 22px 26px; border-radius: 20px; background: linear-gradient(135deg, rgba(14, 165, 233, 0.12) 0%, rgba(30, 64, 175, 0.22) 100%); border: 1.5px solid rgba(56, 189, 248, 0.35); box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 15px;">
        <div>
          <div style="font-size: 0.82rem; text-transform: uppercase; letter-spacing: 0.08em; color: #94a3b8; font-weight: 800; margin-bottom: 4px;">
            Total Biaya Transaksi
          </div>
          <div style="font-size: 0.82rem; color: #64748b;">
            Kalkulasi otomatis: <code>Berat Timbangan (Kg) &times; Tarif Layanan</code>
          </div>
        </div>
        <div>
          <div id="display_trans_total" class="text-gradient-gold-animated" style="font-size: 2.2rem; font-weight: 900; font-family: var(--font-heading);">
            <?= rupiah($row['trans_total']) ?>
          </div>
        </div>
      </div>

      <!-- 8. Submit & Actions Bar -->
      <div style="display: flex; gap: 14px; flex-wrap: wrap;">
        <button type="submit" class="btn-liquid btn-liquid-primary" style="flex-grow: 1; padding: 14px; font-size: 0.96rem;">
          <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
          </svg>
          <span>Simpan Perubahan Transaksi</span>
        </button>

        <?php if (!$isSelesai): ?>
          <!-- Direct 1-Click Complete Shortcut -->
          <a href="<?= URL ?>/transaksi/selesai/<?= $row['trans_id'] ?>" class="btn-glass-action" style="padding: 14px 22px; font-size: 0.92rem; background: rgba(16, 185, 129, 0.22); border-color: rgba(16, 185, 129, 0.5); color: #34d399;" title="Langsung tandai transaksi ini selesai">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            <span>Langsung Tandai Selesai</span>
          </a>
        <?php endif; ?>

        <a href="<?= URL ?>/transaksi" class="btn-liquid btn-liquid-secondary" style="padding: 14px 22px;">Batal</a>
      </div>

    </form>
  </div>

</div>

<!-- Script to set completion date to today -->
<script>
function setTglSelesaiHariIni() {
  const today = '<?= date('Y-m-d') ?>';
  const input = document.getElementById('trans_tgl_selesai');
  const hint = document.getElementById('tgl_selesai_hint');
  if (input) {
    input.value = today;
    input.style.borderColor = '#34d399';
    input.style.boxShadow = '0 0 16px rgba(16, 185, 129, 0.35)';
  }
  if (hint) {
    hint.innerHTML = '<span style="color:#34d399;font-weight:700;">✓ Tanggal selesai diatur ke HARI INI. Klik "Simpan Perubahan Transaksi" di bawah untuk mengonfirmasi status Siap Diambil.</span>';
  }
}
</script>\n