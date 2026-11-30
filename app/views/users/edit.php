<?php
$isSelf = ((int)$row['user_id'] === (int)($_SESSION['user_id'] ?? 0));
?>
<div style="max-width: 680px; margin: 0 auto;">

  <div style="margin-bottom: 25px;">
    <a href="<?= URL ?>/users" style="color: #94a3b8; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 8px; text-decoration: none;">
      <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
      <span>Kembali ke Daftar Petugas</span>
    </a>
    <h2 style="font-size: 1.9rem; margin-bottom: 4px; color: #ffffff;">
      Edit Data <span class="text-gradient-cyan">Petugas #USR-<?= str_pad($row['user_id'], 2, '0', STR_PAD_LEFT) ?></span>
    </h2>
    <p style="color: #94a3b8; font-size: 0.9rem;">
      Perbarui profil, username, password, atau status keaktifan akun petugas
    </p>
  </div>

  <div class="glass-card" style="padding: 32px 28px;">
    <form action="<?= URL ?>/users/update" method="POST">
      <input type="hidden" name="user_id" value="<?= (int)$row['user_id'] ?>">

      <div class="form-glass-group">
        <label class="form-glass-label" for="user_namalengkap" style="font-weight: 700; color: #f8fafc;">Nama Lengkap Petugas *</label>
        <div class="input-glass-wrap">
          <span class="input-glass-icon">
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
          </span>
          <input type="text" id="user_namalengkap" name="user_namalengkap" class="form-glass-control" value="<?= htmlspecialchars($row['user_namalengkap']) ?>" required style="background: rgba(15, 23, 42, 0.7); color: #ffffff; font-weight: 600;">
        </div>
      </div>

      <div class="form-glass-group">
        <label class="form-glass-label" for="user_name" style="font-weight: 700; color: #f8fafc;">Username Login *</label>
        <div class="input-glass-wrap">
          <span class="input-glass-icon">
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
          </span>
          <input type="text" id="user_name" name="user_name" class="form-glass-control" value="<?= htmlspecialchars($row['user_name']) ?>" required autocomplete="off" spellcheck="false" autocapitalize="none" style="background: rgba(15, 23, 42, 0.7); color: #ffffff; font-weight: 600;">
        </div>
      </div>

      <div class="form-glass-group">
        <label class="form-glass-label" for="input_user_password" style="font-weight: 700; color: #f8fafc;">Kata Sandi Baru (Opsional)</label>
        <div class="input-glass-wrap">
          <span class="input-glass-icon">
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
          </span>
          <input type="password" id="input_user_password" name="user_password" class="form-glass-control" placeholder="Kosongkan jika tidak ingin mengganti kata sandi" autocomplete="new-password" style="background: rgba(15, 23, 42, 0.7); color: #ffffff; font-weight: 600; padding-right: 50px;">
          <button type="button" onclick="togglePassword('input_user_password', 'icon_eye_user')" id="icon_eye_user" class="auth-eye-btn" title="Tampilkan/Sembunyikan Kata Sandi">
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>
          </button>
        </div>
      </div>

      <div class="form-glass-group">
        <label class="form-glass-label" for="user_aktif" style="font-weight: 700; color: #f8fafc;">Status Akun *</label>
        <div class="input-glass-wrap">
          <span class="input-glass-icon">
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          </span>
          <select id="user_aktif" name="user_aktif" class="form-glass-control" style="cursor: pointer; background: rgba(15, 23, 42, 0.7); color: #ffffff; font-weight: 600;">
            <option value="1" <?= ((int)$row['user_aktif'] === 1) ? 'selected' : '' ?> style="background: #0b1329; color: #ffffff;">Aktif (Dapat Login ke Sistem)</option>
            <option value="0" <?= ((int)$row['user_aktif'] === 0) ? 'selected' : '' ?> <?= $isSelf ? 'disabled' : '' ?> style="background: #0b1329; color: #ffffff;">Non-Aktif (Akses Ditangguhkan)</option>
          </select>
        </div>
        <?php if ($isSelf): ?>
          <div style="margin-top: 6px; font-size: 0.8rem; color: #38bdf8;">Akun yang sedang Anda gunakan tidak dapat dinonaktifkan.</div>
        <?php endif; ?>
      </div>

      <div style="display: flex; gap: 15px; margin-top: 28px;">
        <button type="submit" class="btn-liquid btn-liquid-primary" style="flex-grow: 1; padding: 14px;">
          <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
          <span>Perbarui Data Petugas</span>
        </button>
        <a href="<?= URL ?>/users" class="btn-liquid btn-liquid-secondary" style="padding: 14px 22px;">Batal</a>
      </div>

    </form>
  </div>

</div>
