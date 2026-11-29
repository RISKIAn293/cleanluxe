<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($title ?? 'CleanLuxe - Smart Laundry') ?></title>
  <link rel="icon" type="image/png" href="<?= AST ?>/img/logo_transparent.png">
  <link rel="stylesheet" href="<?= AST ?>/css/liquid-glass.css?v=<?= time() ?>">
</head>
<body class="guest-body">

  <!-- Ambient Radiant Cyan, Indigo & Sapphire Glow Auroras -->
  <div class="ambient-glow-1"></div>
  <div class="ambient-glow-2"></div>
  <div class="ambient-glow-3"></div>

  <!-- Animated Floating Laundry Glass Bubbles -->
  <div class="bg-bubbles-wrap" aria-hidden="true">
    <div class="glass-bubble" style="width:24px;height:24px;left:8%;animation-duration:15s;animation-delay:0s;"></div>
    <div class="glass-bubble" style="width:46px;height:46px;left:22%;animation-duration:20s;animation-delay:2.5s;"></div>
    <div class="glass-bubble" style="width:18px;height:18px;left:48%;animation-duration:13s;animation-delay:1s;"></div>
    <div class="glass-bubble" style="width:58px;height:58px;left:72%;animation-duration:23s;animation-delay:4s;"></div>
    <div class="glass-bubble" style="width:32px;height:32px;left:86%;animation-duration:17s;animation-delay:2s;"></div>
    <div class="glass-bubble" style="width:22px;height:22px;left:94%;animation-duration:16s;animation-delay:6s;"></div>
  </div>

  <!-- Floating Dynamic Island Toast Notification (Non-obstructive) -->
  <?php $flash = get_flash(); if ($flash): ?>
    <div class="flash-toast <?= htmlspecialchars($flash['type']) ?>" role="alert" id="systemFlashToast">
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

  <!-- Main Guest View (Login Card) -->
  <main class="auth-card-wrap">
    <?php require_once ROOT . "app/views/" . $view . ".php"; ?>
  </main>

  <script src="<?= AST ?>/js/app.js?v=<?= time() ?>"></script>
</body>
</html>
