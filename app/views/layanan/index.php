<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 30px; flex-wrap: wrap; gap: 15px;">
  <div>
    <h2 style="font-size: 2rem; margin-bottom: 6px;">Master Paket Layanan Laundry</h2>
    <p style="color: var(--slate-light); font-size: 0.92rem;">Kelola jenis layanan cucian dan tarif harga per kilogram atau satuan</p>
  </div>
  <a href="<?= URL ?>/layanan/input" class="btn-liquid btn-liquid-primary">
    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="animate-float"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
    <span>+ Tambah Paket Baru</span>
  </a>
</div>

<!-- Grid Cards of Packages (Liquid Glass Feature) -->
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(290px, 1fr)); gap: 24px; margin-bottom: 35px;">
  <?php if (!empty($rows)): ?>
    <?php foreach ($rows as $lay): ?>
      <div class="glass-card glass-card-hover" style="padding: 26px; display: flex; flex-direction: column; justify-content: space-between;">
        <div>
          <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; margin-bottom: 16px;">
            <div class="animate-float" style="width: 48px; height: 48px; border-radius: 16px; background: linear-gradient(135deg, rgba(14, 165, 233, 0.15), rgba(56, 189, 248, 0.25)); display: flex; align-items: center; justify-content: center; color: var(--cyan-deep); box-shadow: 0 4px 15px rgba(14, 165, 233, 0.12);">
              <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            </div>
            <span class="glass-badge badge-cyan" style="font-weight: 700;">#<?= $lay['lay_id'] ?></span>
          </div>

          <h3 style="font-size: 1.25rem; margin-bottom: 10px; line-height: 1.35; color: var(--navy-text);">
            <?= htmlspecialchars($lay['lay_jenis']) ?>
          </h3>
        </div>

        <div style="margin-top: 24px; border-top: 1px solid rgba(14, 165, 233, 0.12); padding-top: 18px;">
          <div style="font-size: 0.82rem; color: var(--slate-light); margin-bottom: 4px; font-weight: 600;">Tarif Biaya Layanan</div>
          <div style="display: flex; align-items: baseline; justify-content: space-between;">
            <div style="font-size: 1.65rem; font-weight: 900; color: var(--cyan-deep); font-family: var(--font-heading); letter-spacing: -0.02em;">
              <?= rupiah($lay['lay_harga']) ?>
              <span style="font-size: 0.85rem; font-weight: 600; color: var(--slate-light);">/ Kg</span>
            </div>
            <div style="display: flex; gap: 6px;">
              <a href="<?= URL ?>/layanan/edit/<?= $lay['lay_id'] ?>" class="btn-liquid btn-liquid-secondary btn-liquid-sm" title="Edit">
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
              </a>
              <button type="button" onclick="confirmAction('<?= URL ?>/layanan/delete/<?= $lay['lay_id'] ?>', 'Hapus Paket <?= htmlspecialchars($lay['lay_jenis']) ?>?', 'Paket layanan dan tarif ini tidak akan dapat dipilih kembali pada kasir.')" class="btn-liquid btn-liquid-danger btn-liquid-sm" title="Hapus">
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
              </button>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <div class="glass-card" style="grid-column: 1 / -1; padding: 45px; text-align: center; color: var(--slate-muted);">
      Belum ada paket layanan. Silakan tambah paket layanan baru.
    </div>
  <?php endif; ?>
</div>
