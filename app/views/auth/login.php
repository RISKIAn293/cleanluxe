<div class="auth-glass-card">
  
  <!-- 3D Brand Logo Identity with Ambient Cyan Aura & Shimmer Sheen -->
  <div style="margin: 0 auto 16px; display: flex; justify-content: center;">
    <div class="brand-logo-wrapper brand-logo-wrapper-lg">
      <div class="logo-ambient-aura-lg"></div>
      <img src="<?= AST ?>/img/logo_transparent.png" alt="CleanLuxe 3D Brandmark" class="brand-logo-img-lg">
      <div class="logo-sheen-sweep"></div>
    </div>
  </div>

  <h1 class="auth-title">
    Clean<span class="text-gradient-animated">Luxe</span>
  </h1>
  <div class="auth-badge-sub">
    PORTAL OPERASIONAL RESMI
  </div>
  <p class="auth-desc">
    Silakan autentikasi untuk mengakses sistem manajemen kasir &amp; fabric care
  </p>

  <form action="<?= URL ?>/auth/login" method="POST" style="text-align: left;">
    
    <!-- Input Username -->
    <div class="form-glass-group" style="margin-bottom: 20px;">
      <label class="auth-input-label" for="user_name">Username Petugas / Staff</label>
      <div class="input-glass-wrap">
        <span class="input-glass-icon">
          <svg width="19" height="19" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
          </svg>
        </span>
        <input type="text" id="user_name" name="user_name" class="form-glass-control" placeholder="Masukkan username terdaftar" required autofocus autocomplete="username" spellcheck="false" autocapitalize="none">
      </div>
    </div>

    <!-- Input Password -->
    <div class="form-glass-group" style="margin-bottom: 22px;">
      <label class="auth-input-label" for="input_password">Kata Sandi (Password)</label>
      <div class="input-glass-wrap">
        <span class="input-glass-icon">
          <svg width="19" height="19" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
          </svg>
        </span>
        <input type="password" id="input_password" name="user_password" class="form-glass-control" placeholder="Masukkan kata sandi akun" required autocomplete="current-password" style="padding-right: 50px;">
        <button type="button" onclick="togglePassword('input_password', 'icon_eye')" id="icon_eye" class="auth-eye-btn" title="Tampilkan/Sembunyikan Kata Sandi">
          <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
          </svg>
        </button>
      </div>
    </div>

    <!-- Options (Remember Me & Forgot Password) -->
    <div class="auth-remember-row">
      <label class="auth-checkbox-label">
        <input type="checkbox" checked class="auth-checkbox">
        <span>Ingat sesi perangkat ini</span>
      </label>
      <a href="javascript:void(0)" onclick="openHelpModal()" class="auth-forgot-link">Lupa Kata Sandi?</a>
    </div>

    <!-- Glowing Action Button -->
    <button type="submit" class="auth-submit-btn">
      <span class="auth-submit-text">Masuk ke Sistem</span>
      <span class="auth-submit-arrow">
        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
        </svg>
      </span>
    </button>

    <!-- Professional Security Footer -->
    <div class="auth-footer-info">
      <div class="auth-status-online">
        <span class="auth-pulse-dot"></span>
        <span>Server Operasional Terhubung &bull; Enkripsi TLS 256-Bit</span>
      </div>
      <div class="auth-copyright">
        &copy; <?= date('Y') ?> CleanLuxe Fabric Care Management System
      </div>
    </div>

  </form>

</div>

<!-- Modern Native <dialog> Modal for Credential Recovery / Help -->
<dialog id="authHelpDialog" style="border:none;border-radius:24px;padding:28px;background:linear-gradient(145deg,rgba(15,23,42,0.96) 0%,rgba(10,16,31,0.98) 100%);color:#f8fafc;box-shadow:0 25px 70px rgba(0,0,0,0.85),0 0 35px rgba(14,165,233,0.25);border:1px solid rgba(255,255,255,0.14);max-width:440px;width:90%;backdrop-filter:blur(25px);">
  <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px;">
    <div style="width:38px;height:38px;border-radius:12px;background:rgba(14,165,233,0.18);border:1px solid rgba(56,189,248,0.35);color:#38bdf8;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
      <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
    </div>
    <div>
      <h3 style="font-size:1.1rem;font-weight:700;color:#ffffff;margin:0;">Bantuan Akses Akun</h3>
      <div style="font-size:0.78rem;color:#94a3b8;">Pemulihan Kredensial Resmi CleanLuxe</div>
    </div>
  </div>
  
  <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:14px;padding:16px;margin-bottom:20px;font-size:0.86rem;line-height:1.65;color:#cbd5e1;">
    <p style="margin-top:0;margin-bottom:10px;">
      Demi menjaga integritas dan keamanan data transaksi kasir, pengaturan ulang kata sandi dilakukan secara langsung oleh <strong>Supervisor Operasional</strong> atau <strong>Administrator Sistem CleanLuxe</strong>.
    </p>
    <p style="margin:0;font-size:0.82rem;color:#94a3b8;">
      Silakan hubungi penanggung jawab outlet untuk verifikasi identitas petugas dan reset kata sandi akun Anda.
    </p>
  </div>
  
  <div style="display:flex;justify-content:flex-end;">
    <button type="button" onclick="document.getElementById('authHelpDialog').close()" class="btn-glass-action" style="padding:9px 24px;font-weight:700;border-radius:50px;color:#ffffff;background:rgba(56,189,248,0.2);border-color:rgba(56,189,248,0.45);">
      <span>Saya Mengerti</span>
    </button>
  </div>
</dialog>
