<div style="max-width: 680px; margin: 0 auto;">
  
  <div style="margin-bottom: 25px;">
    <a href="<?= URL ?>/pelanggan" style="color: var(--text-muted); font-size: 0.9rem; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 10px;">
      <span>&larr; Kembali ke Daftar Pelanggan</span>
    </a>
    <h2 style="font-size: 1.85rem; margin-bottom: 6px;">Edit Data Pelanggan</h2>
    <p style="color: var(--text-secondary); font-size: 0.9rem;">Perbarui rincian informasi pelanggan terdaftar</p>
  </div>

  <div class="glass-card" style="padding: 35px 30px;">
    <form action="<?= URL ?>/pelanggan/update" method="POST">
      <input type="hidden" name="pel_id" value="<?= htmlspecialchars($row['pel_id']) ?>">

      <div class="form-glass-group">
        <label class="form-glass-label">Nama Lengkap Pelanggan *</label>
        <div class="input-glass-wrap">
          <span class="input-glass-icon">
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
          </span>
          <input type="text" name="pel_nama" class="form-glass-control" value="<?= htmlspecialchars($row['pel_nama']) ?>" required>
        </div>
      </div>

      <div class="form-glass-group">
        <label class="form-glass-label">Nomor WhatsApp / HP Aktif *</label>
        <div class="input-glass-wrap">
          <span class="input-glass-icon">
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
          </span>
          <input type="text" name="pel_hp" class="form-glass-control" value="<?= htmlspecialchars($row['pel_hp']) ?>" required>
        </div>
      </div>

      <div class="form-glass-group">
        <label class="form-glass-label">Alamat Domisili Lengkap</label>
        <textarea name="pel_alamat" class="form-glass-control form-glass-control-no-icon" rows="3" style="border-radius: 20px; resize: vertical;"><?= htmlspecialchars($row['pel_alamat']) ?></textarea>
      </div>

      <div style="display: flex; gap: 15px; margin-top: 30px;">
        <button type="submit" class="btn-liquid btn-liquid-primary" style="flex-grow: 1;">
          <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
          <span>Perbarui Data</span>
        </button>
        <a href="<?= URL ?>/pelanggan" class="btn-liquid btn-liquid-secondary">Batal</a>
      </div>

    </form>
  </div>

</div>
