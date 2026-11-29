<div style="max-width: 650px; margin: 0 auto;">
  
  <div style="margin-bottom: 25px;">
    <a href="<?= URL ?>/layanan" style="color: var(--text-muted); font-size: 0.9rem; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 10px;">
      <span>&larr; Kembali ke Master Layanan</span>
    </a>
    <h2 style="font-size: 1.85rem; margin-bottom: 6px;">Tambah Paket Layanan</h2>
    <p style="color: var(--text-secondary); font-size: 0.9rem;">Tetapkan nama paket pencucian dan tarif per kilogram atau satuan</p>
  </div>

  <div class="glass-card" style="padding: 35px 30px;">
    <form action="<?= URL ?>/layanan/simpan" method="POST">

      <div class="form-glass-group">
        <label class="form-glass-label">Jenis Layanan / Paket Cucian *</label>
        <div class="input-glass-wrap">
          <span class="input-glass-icon">
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
          </span>
          <input type="text" name="lay_jenis" class="form-glass-control" placeholder="Contoh: Cuci Komplit Reguler" required autofocus>
        </div>
      </div>

      <div class="form-glass-group">
        <label class="form-glass-label">Tarif Harga (Rupiah per Kg/Satuan) *</label>
        <div class="input-glass-wrap">
          <span class="input-glass-icon" style="font-weight: 700; color: var(--cyan-glow);">Rp</span>
          <input type="number" name="lay_harga" class="form-glass-control" placeholder="Contoh: 8000" min="1000" step="500" required>
        </div>
        <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 6px;">Masukkan nominal angka tanpa titik, contoh: 8000</div>
      </div>

      <div style="display: flex; gap: 15px; margin-top: 30px;">
        <button type="submit" class="btn-liquid btn-liquid-primary" style="flex-grow: 1;">
          <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
          <span>Simpan Paket Layanan</span>
        </button>
        <a href="<?= URL ?>/layanan" class="btn-liquid btn-liquid-secondary">Batal</a>
      </div>

    </form>
  </div>

</div>
