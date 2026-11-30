<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($title ?? 'CleanLuxe Dashboard') ?></title>
  <link rel="icon" type="image/png" href="<?= AST ?>/img/logo_transparent.png">
  <link rel="stylesheet" href="<?= AST ?>/css/liquid-glass.css?v=<?= time() ?>">
</head>
<body>

  <!-- Ambient Radiant Cyan Glow Blobs -->
  <div class="ambient-glow-1"></div>
  <div class="ambient-glow-2"></div>

  <!-- Animated Floating Laundry Glass Bubbles -->
  <div class="bg-bubbles-wrap">
    <div class="glass-bubble" style="width:25px;height:25px;left:8%;animation-duration:14s;animation-delay:0s;"></div>
    <div class="glass-bubble" style="width:45px;height:45px;left:22%;animation-duration:18s;animation-delay:3s;"></div>
    <div class="glass-bubble" style="width:18px;height:18px;left:45%;animation-duration:12s;animation-delay:1s;"></div>
    <div class="glass-bubble" style="width:55px;height:55px;left:68%;animation-duration:22s;animation-delay:5s;"></div>
    <div class="glass-bubble" style="width:30px;height:30px;left:85%;animation-duration:16s;animation-delay:2s;"></div>
    <div class="glass-bubble" style="width:22px;height:22px;left:92%;animation-duration:15s;animation-delay:7s;"></div>
  </div>

  <!-- Flash Toast Notifications -->
  <?php $flash = get_flash(); if ($flash): ?>
    <div class="flash-toast <?= htmlspecialchars($flash['type']) ?>" role="alert">
      <div style="display:flex;align-items:center;gap:12px;">
        <?php if ($flash['type'] === 'success'): ?>
          <div class="flash-toast-icon success">
            <svg width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
          </div>
        <?php else: ?>
          <div class="flash-toast-icon error">
            <svg width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
        <?php endif; ?>
        <div class="flash-toast-text"><?= $flash['message'] ?></div>
      </div>
      <button type="button" class="flash-toast-close" onclick="closeToast(this)" aria-label="Tutup Notifikasi">&times;</button>
    </div>
  <?php endif; ?>

  <div class="app-layout">
    <!-- Compact Ergonomic Glass Sidebar -->
    <aside class="glass-sidebar">
      <!-- Brand Logo without rectangular container (Floating 3D Liquid + Shimmer Sheen) -->
      <div class="sidebar-brand">
        <div class="brand-logo-wrapper">
          <div class="logo-ambient-aura"></div>
          <img src="<?= AST ?>/img/logo_transparent.png" alt="CleanLuxe Logo" class="brand-logo-img">
          <div class="logo-sheen-sweep"></div>
        </div>
        <div>
          <div class="sidebar-brand-name">CleanLuxe</div>
          <div style="font-size:0.68rem;letter-spacing:0.12em;color:var(--cyan-deep);font-weight:800;">FABRIC CARE &bull; 2.4</div>
        </div>
      </div>

      <?php 
        $currentUri = $_GET['page'] ?? 'dashboard';
        $currentController = strtolower(explode('/', $currentUri)[0]);
      ?>

      <ul class="sidebar-nav">
        <li>
          <a href="<?= URL ?>/dashboard" class="sidebar-link <?= ($currentController === 'dashboard' || empty($currentController)) ? 'active' : '' ?>">
            <span class="sidebar-link-icon">
              <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            </span>
            <span>Dashboard</span>
          </a>
        </li>
        <li>
          <a href="<?= URL ?>/transaksi" class="sidebar-link <?= ($currentController === 'transaksi') ? 'active' : '' ?>">
            <span class="sidebar-link-icon">
              <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
            </span>
            <span>Transaksi Kasir</span>
          </a>
        </li>
        <li>
          <a href="<?= URL ?>/pelanggan" class="sidebar-link <?= ($currentController === 'pelanggan') ? 'active' : '' ?>">
            <span class="sidebar-link-icon">
              <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </span>
            <span>Pelanggan</span>
          </a>
        </li>
        <li>
          <a href="<?= URL ?>/layanan" class="sidebar-link <?= ($currentController === 'layanan') ? 'active' : '' ?>">
            <span class="sidebar-link-icon">
              <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            </span>
            <span>Paket Layanan</span>
          </a>
        </li>
        <li>
          <a href="<?= URL ?>/users" class="sidebar-link <?= ($currentController === 'users') ? 'active' : '' ?>">
            <span class="sidebar-link-icon">
              <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </span>
            <span>Data Petugas</span>
          </a>
        </li>
      </ul>

      <!-- User Profile & Logout -->
      <div class="sidebar-user">
        <div class="sidebar-user-info">
          <div class="sidebar-user-avatar">
            <?= strtoupper(substr($_SESSION['user_namalengkap'] ?? 'A', 0, 1)) ?>
          </div>
          <div>
            <div style="font-weight:700;font-size:0.88rem;color:var(--navy-text);line-height:1.2;">
              <?= htmlspecialchars($_SESSION['user_namalengkap'] ?? 'Admin') ?>
            </div>
            <div style="font-size:0.72rem;color:var(--accent-success);font-weight:700;display:flex;align-items:center;gap:4px;">
              <span style="width:6px;height:6px;border-radius:50%;background:#10b981;display:inline-block;" class="animate-pulse-glow"></span>
              Petugas Aktif
            </div>
          </div>
        </div>
        <a href="<?= URL ?>/auth/logout" title="Logout" style="color:var(--slate-muted);display:flex;align-items:center;padding:6px;border-radius:10px;transition:all 0.2s;" onmouseover="this.style.color='#ef4444';this.style.background='rgba(239,68,68,0.1)'" onmouseout="this.style.color='var(--slate-muted)';this.style.background='transparent'">
          <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
        </a>
      </div>
    </aside>

    <!-- Main Content Body -->
    <div class="app-main">
      <!-- Compact Topbar -->
      <header class="app-topbar">
        <div style="display:flex;align-items:center;gap:12px;">
          <button type="button" class="btn-liquid btn-liquid-secondary btn-liquid-sm d-lg-none" onclick="toggleSidebar()" id="btnMobileNav">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
          </button>
          
          <div class="topbar-breadcrumb">
            <a href="<?= URL ?>/dashboard" style="color:#38bdf8;font-weight:700;">Home</a>
            <span style="color:var(--slate-muted);">&bull;</span>
            <span style="color:#ffffff;font-weight:700;text-transform:capitalize;"><?= htmlspecialchars($currentController ?? 'Dashboard') ?></span>
            <span style="color:var(--slate-muted);">&bull;</span>
            <span class="gtake-date-badge">
              <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
              <?= tanggal_indo(date('Y-m-d')) ?>
            </span>
          </div>
        </div>

        <div class="gtake-top-right">
          <!-- Tim Kasir Online Avatar Stack -->
          <div class="gtake-avatar-stack" title="Tim Kasir Aktif">
            <div class="gtake-avatar-stack-item" style="background: linear-gradient(135deg, #0284c7, #0369a1);">AL</div>
            <div class="gtake-avatar-stack-item" style="background: linear-gradient(135deg, #4f46e5, #4338ca);">RK</div>
            <div class="gtake-avatar-stack-item" style="background: linear-gradient(135deg, #059669, #047857);">CL</div>
          </div>

          <!-- Shortcut + Pelanggan -->
          <a href="<?= URL ?>/pelanggan/input" class="gtake-btn-add-member" title="Tambah Pelanggan Baru">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            <span>+ Pelanggan</span>
          </a>

          <!-- Notifikasi Bell -->
          <a href="<?= URL ?>/transaksi" class="gtake-icon-btn" title="Notifikasi Transaksi">
            <svg width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
            <span class="gtake-badge-dot"></span>
          </a>

          <!-- User Avatar Kasir -->
          <div class="gtake-user-avatar" title="<?= htmlspecialchars($_SESSION['user_namalengkap'] ?? 'Kasir') ?>">
            <?= strtoupper(substr($_SESSION['user_namalengkap'] ?? 'K', 0, 1)) ?>
          </div>
        </div>
      </header>

      <!-- Content View -->
      <?php require_once ROOT . "app/views/" . $view . ".php"; ?>
    </div>
  </div>

  <!-- Modern Native <dialog> Modal for Destructive Action Confirmation -->
  <dialog id="cleanluxeConfirmDialog" aria-labelledby="dialogTitle" aria-describedby="dialogDesc">
    <div style="display:flex;align-items:flex-start;gap:16px;margin-bottom:18px;">
      <div style="width:44px;height:44px;border-radius:14px;background:rgba(239,68,68,0.12);color:#ef4444;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
      </div>
      <div>
        <h3 id="dialogTitle" style="font-size:1.15rem;margin-bottom:6px;color:var(--navy-text);line-height:1.2;">Konfirmasi Tindakan</h3>
        <p id="dialogDesc" style="font-size:0.88rem;color:var(--slate-medium);line-height:1.5;">Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.</p>
      </div>
    </div>
    <div style="display:flex;gap:12px;justify-content:flex-end;">
      <button type="button" class="btn-liquid btn-liquid-secondary btn-liquid-sm" id="btnDialogCancel" autofocus style="padding:10px 20px;">
        <span>Batal</span>
      </button>
      <a href="#" id="btnDialogConfirm" class="btn-liquid btn-liquid-danger btn-liquid-sm" style="padding:10px 22px;">
        <span>Ya, Hapus Data</span>
      </a>
    </div>
  </dialog>

  <script src="<?= AST ?>/js/app.js?v=<?= time() ?>"></script>
</body>
</html>
