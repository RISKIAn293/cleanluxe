<?php
/**
 * CleanLuxe - One-Click Database Installer & Health Check
 * Menginisialisasi Database dbcleanluxe & Data Seed
 */

$host = 'localhost';
$user = 'root';
$pass = '';
$dbName = 'dbcleanluxe';

$status = [];
$error = null;

try {
    // 1. Connect without DB
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $status[] = "Koneksi ke MySQL XAMPP (root@localhost) berhasil.";

    // 2. Create Database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $status[] = "Database `$dbName` siap digunakan.";

    // 3. Connect to dbcleanluxe
    $pdo = new PDO("mysql:host=$host;dbname=$dbName;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 4. Run database.sql
    $sqlFile = __DIR__ . '/database.sql';
    if (file_exists($sqlFile)) {
        $sql = file_get_contents($sqlFile);
        $pdo->exec($sql);
        $status[] = "Seluruh tabel (tb_users, tb_pelanggan, tb_layanan, tb_transaksi) dan data awal berhasil diimpor.";
    } else {
        throw new Exception("File database.sql tidak ditemukan.");
    }

    // 5. Query Check
    $countUsers = $pdo->query("SELECT COUNT(*) FROM tb_users")->fetchColumn();
    $countPel = $pdo->query("SELECT COUNT(*) FROM tb_pelanggan")->fetchColumn();
    $countLay = $pdo->query("SELECT COUNT(*) FROM tb_layanan")->fetchColumn();
    $countTrans = $pdo->query("SELECT COUNT(*) FROM tb_transaksi")->fetchColumn();

    $status[] = "Verifikasi Data: {$countUsers} User, {$countPel} Pelanggan, {$countLay} Layanan, {$countTrans} Transaksi.";

} catch (Exception $e) {
    $error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Setup Database - CleanLuxe</title>
  <link rel="icon" type="image/jpeg" href="layouts/assets/img/logo.jpg">
  <link rel="stylesheet" href="layouts/assets/css/liquid-glass.css">
</head>
<body style="display:flex;align-items:center;justify-content:center;min-height:100vh;padding:20px;background:#f4f8fc;">
  <div class="ambient-glow-1"></div>
  <div class="ambient-glow-2"></div>
  <div class="ambient-glow-3"></div>

  <div class="glass-card" style="max-width:540px;width:100%;padding:44px 38px;position:relative;z-index:10;background:rgba(255,255,255,0.88);box-shadow:0 25px 60px -10px rgba(14,165,233,0.18);border:1.5px solid rgba(255,255,255,0.95);border-radius:32px;">
    <div style="text-align:center;margin-bottom:28px;">
      <div class="animate-float" style="margin:0 auto 16px;width:76px;height:76px;border-radius:22px;background:#ffffff;padding:8px;box-shadow:0 12px 28px rgba(14,165,233,0.22);display:inline-flex;align-items:center;justify-content:center;border:1px solid rgba(14,165,233,0.15);">
        <img src="layouts/assets/img/logo.jpg" alt="Logo" style="width:100%;height:100%;border-radius:16px;object-fit:cover;">
      </div>
      <h2 style="font-size:1.85rem;margin-bottom:6px;color:var(--navy-text);">CleanLuxe Database Setup</h2>
      <p style="color:var(--slate-light);font-size:0.92rem;font-weight:500;">Inisialisasi Otomatis Database & Akun Petugas</p>
    </div>

    <?php if ($error): ?>
      <div style="background:rgba(239,68,68,0.08);border:1.5px solid rgba(239,68,68,0.3);border-radius:20px;padding:22px;margin-bottom:25px;color:#991b1b;">
        <h4 style="color:#dc2626;margin-bottom:8px;font-size:1.05rem;">Terjadi Kendala Koneksi:</h4>
        <p style="font-size:0.9rem;line-height:1.5;margin-bottom:14px;"><?= htmlspecialchars($error) ?></p>
        <p style="font-size:0.84rem;color:var(--slate-medium);line-height:1.5;">
          <strong>Solusi:</strong> Pastikan Anda telah membuka <strong>XAMPP Control Panel</strong> dan menekan tombol <strong>Start</strong> pada modul <strong>MySQL</strong>.
        </p>
      </div>
      <a href="setup.php" class="btn-liquid btn-liquid-primary" style="width:100%;padding:15px;">Coba Lagi</a>
    <?php else: ?>
      <div style="background:rgba(16,185,129,0.08);border:1.5px solid rgba(16,185,129,0.3);border-radius:20px;padding:22px;margin-bottom:25px;">
        <h4 style="color:#059669;margin-bottom:14px;display:flex;align-items:center;gap:10px;font-size:1.05rem;">
          <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
          Inisialisasi Berhasil!
        </h4>
        <ul style="list-style:none;font-size:0.88rem;color:var(--slate-medium);display:flex;flex-direction:column;gap:10px;font-weight:500;">
          <?php foreach ($status as $s): ?>
            <li style="display:flex;align-items:center;gap:10px;">
              <span style="color:#10b981;font-weight:800;">✔</span> <?= htmlspecialchars($s) ?>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div style="background:rgba(14,165,233,0.08);border:1px dashed rgba(56,189,248,0.4);border-radius:18px;padding:16px;margin-bottom:25px;font-size:0.86rem;color:var(--slate-medium);text-align:center;">
        <div><strong>Login Default Petugas:</strong></div>
        <div>User: <code style="color:var(--cyan-deep);font-weight:800;">admin</code> &bull; Password: <code style="color:var(--cyan-deep);font-weight:800;">admin123</code></div>
      </div>

      <a href="index.php" class="btn-liquid btn-liquid-primary" style="width:100%;padding:16px;font-size:1rem;">
        <span>Buka Aplikasi CleanLuxe &rarr;</span>
      </a>
    <?php endif; ?>
  </div>
</body>
</html>
