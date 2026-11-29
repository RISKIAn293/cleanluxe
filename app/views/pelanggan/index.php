<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 30px; flex-wrap: wrap; gap: 15px;">
  <div>
    <h2 style="font-size: 2rem; margin-bottom: 6px;">Data Master Pelanggan</h2>
    <p style="color: var(--slate-light); font-size: 0.92rem;">Kelola data pelanggan laundry terdaftar di sistem CleanLuxe</p>
  </div>
  <a href="<?= URL ?>/pelanggan/input" class="btn-liquid btn-liquid-primary">
    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="animate-float"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
    <span>+ Tambah Pelanggan</span>
  </a>
</div>

<!-- Search Bar (Liquid Glass Pill Input) -->
<div class="glass-card" style="padding: 18px 22px; margin-bottom: 25px;">
  <form action="<?= URL ?>/pelanggan" method="GET" style="display: flex; gap: 15px; align-items: center;">
    <div class="input-glass-wrap" style="flex-grow: 1;">
      <span class="input-glass-icon">
        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
      </span>
      <input type="text" name="q" class="form-glass-control" placeholder="Cari nama pelanggan, nomor WhatsApp, atau alamat..." value="<?= htmlspecialchars($keyword ?? '') ?>">
    </div>
    <button type="submit" class="btn-liquid btn-liquid-secondary">
      <span>Cari</span>
    </button>
    <?php if (!empty($keyword)): ?>
      <a href="<?= URL ?>/pelanggan" class="btn-liquid btn-liquid-secondary btn-liquid-sm">Reset</a>
    <?php endif; ?>
  </form>
</div>

<!-- Transparent Glassy Table Card -->
<div class="glass-table-card" style="padding: 24px;">
  <div class="glass-table-container">
    <table class="glass-table">
      <thead>
        <tr>
          <th style="width: 80px;">No.</th>
          <th>Nama Lengkap</th>
          <th>No. WhatsApp / HP</th>
          <th>Alamat Domisili</th>
          <th style="text-align: right; width: 180px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($rows)): $no = 1; ?>
          <?php foreach ($rows as $row): ?>
            <tr>
              <td>
                <span class="glass-badge badge-cyan" style="font-family:monospace;"><?= $no++ ?></span>
              </td>
              <td>
                <div style="font-weight: 700; color: var(--navy-text); font-size: 1rem;">
                  <?= htmlspecialchars($row['pel_nama']) ?>
                </div>
              </td>
              <td>
                <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $row['pel_hp']) ?>" target="_blank" style="display: inline-flex; align-items: center; gap: 6px; color: var(--cyan-deep); font-weight: 700;">
                  <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                  <span><?= htmlspecialchars($row['pel_hp']) ?></span>
                </a>
              </td>
              <td>
                <div style="color: var(--slate-medium); max-width: 360px; font-weight: 500;">
                  <?= nl2br(htmlspecialchars($row['pel_alamat'])) ?>
                </div>
              </td>
              <td style="text-align: right;">
                <div style="display: inline-flex; gap: 8px;">
                  <a href="<?= URL ?>/pelanggan/edit/<?= $row['pel_id'] ?>" class="btn-liquid btn-liquid-secondary btn-liquid-sm" title="Edit Pelanggan">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                    <span>Edit</span>
                  </a>
                  <button type="button" onclick="confirmAction('<?= URL ?>/pelanggan/delete/<?= $row['pel_id'] ?>', 'Hapus Pelanggan <?= htmlspecialchars($row['pel_nama']) ?>?', 'Seluruh riwayat cucian yang terhubung dengan pelanggan ini juga akan terhapus.')" class="btn-liquid btn-liquid-danger btn-liquid-sm" title="Hapus Pelanggan">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                  </button>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="5" style="text-align: center; padding: 45px; color: var(--slate-muted);">
              Data pelanggan tidak ditemukan. Klik tombol "+ Tambah Pelanggan" untuk mendaftarkan pelanggan baru.
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
