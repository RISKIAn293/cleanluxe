<?php
/**
 * CleanLuxe - Manajemen Pengguna & Petugas (CRUD tb_users)
 * High-Contrast Dark Glassmorphism Table
 */
$currentUserId = (int)($_SESSION['user_id'] ?? 0);
?>

<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 22px; flex-wrap: wrap; gap: 15px;">
  <div>
    <h2 style="font-size: 1.85rem; margin-bottom: 4px; color: #ffffff;">
      <span class="text-gradient-animated">Manajemen Petugas</span> &amp; Admin
    </h2>
    <p style="color: #94a3b8; font-size: 0.88rem;">
      Kelola akun staf operasional, hak akses login, dan status keaktifan petugas CleanLuxe
    </p>
  </div>
  <a href="<?= URL ?>/users/input" class="gtake-btn-new-task" style="padding: 10px 22px; font-size: 0.88rem;">
    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
    </svg>
    <span>+ Tambah Petugas</span>
  </a>
</div>

<!-- Search Bar -->
<div class="glass-card" style="padding: 16px 20px; margin-bottom: 22px;">
  <form action="<?= URL ?>/users" method="GET" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
    <div class="glass-search-wrap" style="flex-grow: 1;">
      <svg class="glass-search-icon" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
      </svg>
      <input type="text" name="q" class="glass-search-input" placeholder="Cari nama lengkap atau username petugas..." value="<?= htmlspecialchars($keyword ?? '') ?>" style="width: 100%; border-radius: 12px; padding: 10px 16px 10px 38px;">
    </div>
    <button type="submit" class="btn-glass-action" style="padding: 10px 18px; border-radius: 12px; font-weight: 700;">Cari</button>
    <?php if (!empty($keyword)): ?>
      <a href="<?= URL ?>/users" class="btn-glass-action" style="padding: 10px 14px; border-radius: 12px;">Reset</a>
    <?php endif; ?>
  </form>
</div>

<!-- Contoured Shaped Transparent Glassmorphism Table -->
<div class="glass-table-shaped" style="margin-top: 0;">

  <div class="glass-table-header-bar">
    <div>
      <h3 class="table-section-title">
        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#38bdf8">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
        </svg>
        <span><span class="text-gradient-animated">Daftar Akun</span> Petugas</span>
      </h3>
      <div class="table-section-sub">
        Total <?= !empty($rows) ? count($rows) : 0 ?> akun terdaftar pada tabel tb_users
      </div>
    </div>
  </div>

  <div class="gtake-table-responsive" role="region" tabindex="0" aria-label="Tabel Daftar Petugas">
    <table class="gtake-glass-table">
      <thead>
        <tr>
          <th style="width: 80px;">ID</th>
          <th>Nama Lengkap</th>
          <th>Username</th>
          <th>Status Akun</th>
          <th style="text-align: right; width: 170px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($rows)): ?>
          <?php foreach ($rows as $row): ?>
            <?php
              $isSelf = ((int)$row['user_id'] === $currentUserId);
              $isAktif = ((int)$row['user_aktif'] === 1);
              $deleteUrl = URL . '/users/delete/' . (int)$row['user_id'];
              $deleteTitle = 'Hapus Petugas ' . $row['user_namalengkap'] . '?';
              $deleteDesc = 'Akun username "' . $row['user_name'] . '" akan dihapus secara permanen dan tidak lagi dapat digunakan untuk login.';
            ?>
            <tr>
              <td>
                <span class="badge-glass-cyan" style="font-family: monospace; letter-spacing: 0.05em;">
                  #USR-<?= str_pad($row['user_id'], 2, '0', STR_PAD_LEFT) ?>
                </span>
              </td>
              <td>
                <div style="display: flex; align-items: center; gap: 10px;">
                  <div class="gtake-user-avatar" style="width: 34px; height: 34px; font-size: 0.85rem; flex-shrink: 0;">
                    <?= strtoupper(substr($row['user_namalengkap'], 0, 1)) ?>
                  </div>
                  <div>
                    <div class="table-customer-name">
                      <?= htmlspecialchars($row['user_namalengkap']) ?>
                      <?php if ($isSelf): ?>
                        <span class="glass-badge badge-cyan" style="margin-left: 6px; font-size: 0.7rem; padding: 2px 8px;">Sedang Login</span>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              </td>
              <td>
                <code style="color: #38bdf8; font-weight: 700; font-size: 0.9rem; background: rgba(56, 189, 248, 0.1); padding: 4px 10px; border-radius: 8px;">
                  @<?= htmlspecialchars($row['user_name']) ?>
                </code>
              </td>
              <td>
                <?php if ($isAktif): ?>
                  <span class="badge-glass-emerald">
                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #34d399;"></span>
                    <span>Aktif</span>
                  </span>
                <?php else: ?>
                  <span class="glass-badge" style="background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.35); color: #fca5a5;">
                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #ef4444; display: inline-block; margin-right: 4px;"></span>
                    <span>Non-Aktif</span>
                  </span>
                <?php endif; ?>
              </td>
              <td style="text-align: right;">
                <div style="display: inline-flex; gap: 6px; align-items: center;">
                  <a href="<?= URL ?>/users/edit/<?= (int)$row['user_id'] ?>" class="btn-glass-action" title="Edit Akun Petugas">
                    <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                    </svg>
                    <span>Edit</span>
                  </a>
                  <?php if (!$isSelf): ?>
                    <button type="button"
                      onclick='confirmAction(<?= json_encode($deleteUrl, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) ?>, <?= json_encode($deleteTitle, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) ?>, <?= json_encode($deleteDesc, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) ?>)'
                      class="btn-glass-action"
                      style="background:rgba(239,68,68,0.18);border-color:rgba(239,68,68,0.35);color:#fca5a5;"
                      title="Hapus Petugas">
                      <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                      </svg>
                    </button>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="5" style="text-align: center; padding: 40px; color: #94a3b8;">
              Data petugas tidak ditemukan.
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

</div>
