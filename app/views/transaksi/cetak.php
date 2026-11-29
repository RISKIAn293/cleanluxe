<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nota Pembayaran CleanLuxe #CL-<?= str_pad($trans['trans_id'], 4, '0', STR_PAD_LEFT) ?></title>
  <link rel="icon" type="image/png" href="<?= AST ?>/img/logo_transparent.png">
  <link rel="stylesheet" href="<?= AST ?>/css/liquid-glass.css">
  <style>
    body {
      background: #f4f8fc;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      padding: 30px 15px;
    }
    .receipt-box {
      width: 100%;
      max-width: 480px;
      background: #ffffff;
      color: #1e293b;
      border-radius: 28px;
      padding: 38px 32px;
      box-shadow: 0 25px 60px -10px rgba(14, 165, 233, 0.2), 0 4px 15px rgba(0, 0, 0, 0.03);
      position: relative;
      border: 1.5px solid rgba(255, 255, 255, 0.95);
    }
    @media print {
      body {
        background: transparent !important;
        padding: 0 !important;
      }
      .no-print {
        display: none !important;
      }
      .receipt-box {
        box-shadow: none !important;
        border: none !important;
        border-radius: 0 !important;
        max-width: 100% !important;
        padding: 10px !important;
      }
    }
  </style>
</head>
<body>

  <div class="ambient-glow-1"></div>
  <div class="ambient-glow-2"></div>

  <!-- Action Bar (Hidden on Print) -->
  <div class="no-print" style="margin-bottom: 24px; display: flex; gap: 12px; position: relative; z-index: 10;">
    <button type="button" onclick="window.print()" class="btn-liquid btn-liquid-primary" style="padding: 12px 28px;">
      <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
      <span>Cetak Nota Struk Sekarang</span>
    </button>
    <a href="<?= URL ?>/transaksi" class="btn-liquid btn-liquid-secondary" style="padding: 12px 20px;">
      <span>&larr; Kembali</span>
    </a>
  </div>

  <!-- Printable Receipt Card -->
  <div class="receipt-box" style="position: relative; z-index: 10;">
    
    <!-- Brand Header -->
    <div style="text-align: center; border-bottom: 2px dashed #e2e8f0; padding-bottom: 20px; margin-bottom: 20px;">
      <img src="<?= AST ?>/img/logo_transparent.png" alt="Logo CleanLuxe" class="brand-logo-img" style="width: 58px; height: 58px; margin-bottom: 6px;">
      <h2 style="color: #0f172a; font-size: 1.5rem; font-weight: 800; margin-bottom: 2px;">CleanLuxe</h2>
      <div style="font-size: 0.72rem; letter-spacing: 0.12em; color: #0284c7; font-weight: 800; margin-bottom: 6px;">
        SMART LAUNDRY & FABRIC CARE
      </div>
      <div style="font-size: 0.8rem; color: #64748b;">
        Jl. Setia Budi No. 100, Medan &bull; WA: 0812-9988-7766
      </div>
    </div>

    <!-- Transaction Meta -->
    <div style="display: flex; justify-content: space-between; font-size: 0.86rem; margin-bottom: 16px; color: #475569;">
      <div>
        <div>No. Nota: <strong style="color:#0f172a;">#CL-<?= str_pad($trans['trans_id'], 4, '0', STR_PAD_LEFT) ?></strong></div>
        <div>Petugas: <strong style="color:#0f172a;"><?= htmlspecialchars($_SESSION['user_namalengkap'] ?? 'Admin') ?></strong></div>
      </div>
      <div style="text-align: right;">
        <div>Tgl Masuk: <?= tanggal_indo($trans['trans_tgl_masuk']) ?></div>
        <div>Estimasi: <strong style="color:#0284c7;"><?= tanggal_indo($trans['trans_tgl_selesai']) ?></strong></div>
      </div>
    </div>

    <!-- Customer Info -->
    <div style="background: #f8fafc; border-radius: 16px; padding: 14px 18px; margin-bottom: 20px; border: 1px solid #e2e8f0; font-size: 0.88rem;">
      <div style="font-size: 0.72rem; color: #94a3b8; font-weight: 800; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 4px;">Data Pelanggan</div>
      <div style="font-weight: 800; color: #0f172a; font-size: 0.98rem;"><?= htmlspecialchars($trans['pel_nama']) ?></div>
      <div style="color: #0284c7; font-size: 0.84rem; font-weight: 600;"><?= htmlspecialchars($trans['pel_hp']) ?></div>
      <div style="color: #64748b; font-size: 0.82rem; margin-top: 2px;"><?= htmlspecialchars($trans['pel_alamat']) ?></div>
    </div>

    <!-- Items Breakdown -->
    <div style="border-bottom: 2px dashed #e2e8f0; padding-bottom: 16px; margin-bottom: 16px;">
      <div style="display: flex; justify-content: space-between; font-weight: 700; font-size: 0.96rem; color: #0f172a; margin-bottom: 4px;">
        <div><?= htmlspecialchars($trans['lay_jenis']) ?></div>
        <div><?= rupiah($trans['trans_total']) ?></div>
      </div>
      <div style="display: flex; justify-content: space-between; font-size: 0.85rem; color: #64748b;">
        <div><?= number_format($trans['trans_berat']) ?> Kg &times; <?= rupiah($trans['lay_harga']) ?></div>
        <div>Subtotal</div>
      </div>

      <?php if (!empty($trans['trans_foto']) && file_exists(ROOT . 'layouts/assets/uploads/' . $trans['trans_foto'])): ?>
        <div style="margin-top: 12px; padding: 10px; background: #f8fafc; border-radius: 12px; display: flex; align-items: center; gap: 12px;">
          <img src="<?= AST ?>/uploads/<?= htmlspecialchars($trans['trans_foto']) ?>" alt="Foto Cucian" style="width: 52px; height: 52px; object-fit: cover; border-radius: 8px;">
          <div style="font-size: 0.78rem; color: #64748b;">
            <strong style="color: #0f172a;">Dokumentasi Pakaian Terlampir</strong><br>
            Foto kondisi fisik saat diterima di kasir
          </div>
        </div>
      <?php endif; ?>
    </div>

    <!-- Grand Total -->
    <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 25px;">
      <div style="font-size: 1.05rem; font-weight: 800; color: #0f172a;">TOTAL TAGIHAN</div>
      <div style="font-size: 1.7rem; font-weight: 900; color: #0284c7; font-family: var(--font-heading);">
        <?= rupiah($trans['trans_total']) ?>
      </div>
    </div>

    <!-- Footer Notice & QR Visual -->
    <div style="text-align: center; font-size: 0.78rem; color: #64748b; border-top: 1px solid #e2e8f0; padding-top: 18px;">
      <div style="margin-bottom: 10px;">
        <svg width="140" height="32" viewBox="0 0 140 32" style="margin: 0 auto; display: block;">
          <rect x="5" y="4" width="3" height="24" fill="#334155"/>
          <rect x="12" y="4" width="7" height="24" fill="#334155"/>
          <rect x="23" y="4" width="2" height="24" fill="#334155"/>
          <rect x="29" y="4" width="5" height="24" fill="#334155"/>
          <rect x="38" y="4" width="8" height="24" fill="#334155"/>
          <rect x="50" y="4" width="3" height="24" fill="#334155"/>
          <rect x="58" y="4" width="6" height="24" fill="#334155"/>
          <rect x="68" y="4" width="2" height="24" fill="#334155"/>
          <rect x="75" y="4" width="7" height="24" fill="#334155"/>
          <rect x="86" y="4" width="4" height="24" fill="#334155"/>
          <rect x="94" y="4" width="8" height="24" fill="#334155"/>
          <rect x="106" y="4" width="3" height="24" fill="#334155"/>
          <rect x="113" y="4" width="5" height="24" fill="#334155"/>
          <rect x="122" y="4" width="8" height="24" fill="#334155"/>
        </svg>
      </div>
      <div>Terima kasih telah mempercayakan pakaian Anda pada <strong>CleanLuxe</strong>.</div>
      <div>Harap membawa struk fisik ini saat pengambilan pakaian.</div>
    </div>

  </div>

</body>
</html>
