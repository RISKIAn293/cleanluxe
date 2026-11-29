/**
 * CleanLuxe - Interactive Logic & Modern Animation Engine
 * Features: Typewriter subtitle, dynamic counter animations, 3D card tilt, realtime calculator, photo preview, garment cards
 */

document.addEventListener('DOMContentLoaded', function () {
  
  // 1. Text Typewriter Effect on Hero Subtitle
  const typewriterElement = document.getElementById('typewriter-text');
  if (typewriterElement) {
    const phrases = [
      'Smart Laundry & Fabric Care Management',
      'Kalkulasi Transaksi Otomatis & Presisi Tinggi',
      'Efisiensi Kasir dengan Sentuhan Liquid Glass',
      'Standar Perawatan Pakaian Mewah & Higienis'
    ];
    let phraseIndex = 0;
    let charIndex = 0;
    let isDeleting = false;
    let typeSpeed = 80;

    function typeLoop() {
      const currentPhrase = phrases[phraseIndex];
      if (isDeleting) {
        typewriterElement.textContent = currentPhrase.substring(0, charIndex - 1);
        charIndex--;
        typeSpeed = 40;
      } else {
        typewriterElement.textContent = currentPhrase.substring(0, charIndex + 1);
        charIndex++;
        typeSpeed = 80;
      }

      if (!isDeleting && charIndex === currentPhrase.length) {
        isDeleting = true;
        typeSpeed = 2200;
      } else if (isDeleting && charIndex === 0) {
        isDeleting = false;
        phraseIndex = (phraseIndex + 1) % phrases.length;
        typeSpeed = 500;
      }

      setTimeout(typeLoop, typeSpeed);
    }
    typeLoop();
  }

  // 2. Animated Number Counters on Metric Cards
  const counterElements = document.querySelectorAll('.animate-counter');
  counterElements.forEach(el => {
    const target = parseInt(el.getAttribute('data-target')) || 0;
    const isCurrency = el.getAttribute('data-currency') === 'true';
    const duration = 1600;
    const startTime = performance.now();

    function updateCounter(currentTime) {
      const elapsed = currentTime - startTime;
      const progress = Math.min(elapsed / duration, 1);
      const easeProgress = 1 - Math.pow(1 - progress, 3);
      const currentVal = Math.floor(easeProgress * target);

      if (isCurrency) {
        el.textContent = 'Rp ' + currentVal.toLocaleString('id-ID');
      } else {
        el.textContent = currentVal.toLocaleString('id-ID');
      }

      if (progress < 1) {
        requestAnimationFrame(updateCounter);
      } else {
        if (isCurrency) {
          el.textContent = 'Rp ' + target.toLocaleString('id-ID');
        } else {
          el.textContent = target.toLocaleString('id-ID');
        }
      }
    }
    requestAnimationFrame(updateCounter);
  });

  // 3. Realtime Price Calculator on Transaction Input/Edit
  const layananSelect = document.getElementById('trans_id_layanan');
  const beratInput = document.getElementById('trans_berat');
  const displayHarga = document.getElementById('display_harga_layanan');
  const displayTotal = document.getElementById('display_trans_total');
  const inputTotal = document.getElementById('trans_total_input');

  function calculateTotal() {
    if (!layananSelect || !beratInput) return;

    const selectedOption = layananSelect.options[layananSelect.selectedIndex];
    const harga = parseInt(selectedOption ? selectedOption.getAttribute('data-harga') : 0) || 0;
    const berat = parseInt(beratInput.value) || 0;
    const total = harga * berat;

    if (displayHarga) {
      displayHarga.textContent = 'Rp ' + harga.toLocaleString('id-ID') + ' / Kg';
      displayHarga.style.transform = 'scale(1.08)';
      setTimeout(() => displayHarga.style.transform = 'scale(1)', 180);
    }
    if (displayTotal) {
      displayTotal.textContent = 'Rp ' + total.toLocaleString('id-ID');
      displayTotal.style.transform = 'scale(1.04)';
      setTimeout(() => displayTotal.style.transform = 'scale(1)', 180);
    }
    if (inputTotal) {
      inputTotal.value = total;
    }

    // Sync visual garment card
    const layId = selectedOption ? selectedOption.value : '';
    document.querySelectorAll('.garment-card').forEach(c => c.classList.remove('active'));
    if (layId) {
      const activeCard = document.getElementById('garment-card-' + layId);
      if (activeCard) activeCard.classList.add('active');
    }
  }

  if (layananSelect && beratInput) {
    layananSelect.addEventListener('change', calculateTotal);
    beratInput.addEventListener('input', calculateTotal);
    calculateTotal();
  }

  // 4. Auto Dismiss Toast Notifications
  const toasts = document.querySelectorAll('.flash-toast');
  toasts.forEach(toast => {
    setTimeout(() => {
      dismissToast(toast);
    }, 4500);
  });

  // 5. Interactive 3D Card Hover Motion
  const cards = document.querySelectorAll('.glass-card-hover');
  cards.forEach(card => {
    card.addEventListener('mousemove', e => {
      const rect = card.getBoundingClientRect();
      const x = e.clientX - rect.left - rect.width / 2;
      const y = e.clientY - rect.top - rect.height / 2;
      card.style.transform = `perspective(1000px) translateY(-5px) rotateX(${-y * 0.02}deg) rotateY(${x * 0.02}deg)`;
    });
    card.addEventListener('mouseleave', () => {
      card.style.transform = 'perspective(1000px) translateY(0) rotateX(0) rotateY(0)';
    });
  });

});

// Interactive Clothes Photo Preview
function previewClothesPhoto(event) {
  const file = event.target.files[0];
  if (!file) return;

  const reader = new FileReader();
  reader.onload = function (e) {
    const preview = document.getElementById('clothes-preview-img');
    const placeholder = document.getElementById('clothes-placeholder');
    const previewContainer = document.getElementById('clothes-preview-container');
    const fileName = document.getElementById('clothes-file-name');

    if (preview && placeholder && previewContainer) {
      preview.src = e.target.result;
      preview.style.display = 'block';
      placeholder.style.display = 'none';
      previewContainer.style.display = 'block';
      if (fileName) {
        fileName.textContent = file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
      }
    }
  };
  reader.readAsDataURL(file);
}

function removeClothesPhoto() {
  const input = document.getElementById('trans_foto');
  const preview = document.getElementById('clothes-preview-img');
  const placeholder = document.getElementById('clothes-placeholder');
  const previewContainer = document.getElementById('clothes-preview-container');
  if (input) input.value = '';
  if (preview) { preview.src = ''; preview.style.display = 'none'; }
  if (placeholder) placeholder.style.display = 'block';
  if (previewContainer) previewContainer.style.display = 'none';
}

// Click garment card to auto-select service
function selectGarmentCard(layId) {
  const select = document.getElementById('trans_id_layanan');
  if (!select) return;
  select.value = layId;
  select.dispatchEvent(new Event('change'));
}

document.addEventListener('DOMContentLoaded', function() {
  const urlParams = new URLSearchParams(window.location.search);
  const layParam = urlParams.get('layanan') || urlParams.get('lay_id');
  if (layParam) selectGarmentCard(layParam);
});

// Password Toggle Functionality
function togglePassword(inputId, iconId) {
  const input = document.getElementById(inputId);
  const icon = document.getElementById(iconId);
  if (!input) return;

  if (input.type === 'password') {
    input.type = 'text';
    if (icon) {
      icon.innerHTML = `<svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>`;
      icon.style.transform = 'scale(1.15)';
      setTimeout(() => icon.style.transform = 'scale(1)', 150);
    }
  } else {
    input.type = 'password';
    if (icon) {
      icon.innerHTML = `<svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>`;
      icon.style.transform = 'scale(1.15)';
      setTimeout(() => icon.style.transform = 'scale(1)', 150);
    }
  }
}

// Mobile Sidebar Toggle
function toggleSidebar() {
  const sidebar = document.querySelector('.glass-sidebar');
  if (sidebar) {
    sidebar.classList.toggle('show');
  }
}

// Quick Search Filter in Tables
function filterTable(inputId, tableId) {
  const input = document.getElementById(inputId);
  const filter = input.value.toLowerCase();
  const table = document.getElementById(tableId);
  if (!table) return;

  const trs = table.getElementsByTagName('tr');
  for (let i = 1; i < trs.length; i++) {
    const text = trs[i].textContent || trs[i].innerText;
    if (text.toLowerCase().indexOf(filter) > -1) {
      trs[i].style.display = '';
    } else {
      trs[i].style.display = 'none';
    }
  }
}

/**
 * ==========================================================
 * CleanLuxe - Modern FinTech Kinetic Curve Engine
 * ==========================================================
 */
let cleanluxeTrendInstance = null;

// SVG Vector Kinetic Spline Engine is active in dashboard/index.php

// Fallback hook for HTML metric switcher if needed
if (typeof window.switchTrendMetric === 'undefined') {
  window.switchTrendMetric = function(metric, btn) {
    if (cleanluxeTrendInstance) {
      cleanluxeTrendInstance.setMetric(metric);
    }
  };
}

/**
 * Modern Native <dialog> Confirmation Controller
 * Guidance: modern-web-guidance (dialog & light-dismiss-a-dialog)
 */
window.confirmAction = function(url, title = 'Konfirmasi Tindakan', message = 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dipulihkan.') {
  const dialog = document.getElementById('cleanluxeConfirmDialog');
  const titleEl = document.getElementById('dialogTitle');
  const descEl = document.getElementById('dialogDesc');
  const confirmBtn = document.getElementById('btnDialogConfirm');
  const cancelBtn = document.getElementById('btnDialogCancel');

  if (!dialog || typeof dialog.showModal !== 'function') {
    if (confirm(message)) {
      window.location.href = url;
    }
    return false;
  }

  if (titleEl) titleEl.textContent = title;
  if (descEl) descEl.textContent = message;
  if (confirmBtn) confirmBtn.href = url;

  dialog.showModal();

  if (cancelBtn) {
    cancelBtn.onclick = function() {
      dialog.close();
    };
  }

  // Light-dismiss: click outside dialog closes it
  dialog.onclick = function(e) {
    const rect = dialog.getBoundingClientRect();
    const inDialog = (
      rect.top <= e.clientY && e.clientY <= rect.top + rect.height &&
      rect.left <= e.clientX && e.clientX <= rect.left + rect.width
    );
    if (!inDialog) {
      dialog.close();
    }
  };

  return false;
};

// Toast Notifications Controller
function dismissToast(toast) {
  if (!toast) return;
  toast.style.transition = 'opacity 0.35s cubic-bezier(0.16, 1, 0.3, 1), transform 0.35s cubic-bezier(0.16, 1, 0.3, 1)';
  toast.style.opacity = '0';
  toast.style.transform = 'translate(-50%, -25px) scale(0.92)';
  setTimeout(() => {
    if (toast.parentElement) toast.remove();
  }, 380);
}

function closeToast(btn) {
  const toast = btn.closest('.flash-toast') || btn.parentElement;
  dismissToast(toast);
}

// Help Modal / Info for Forgot Password
function openHelpModal() {
  const dialog = document.getElementById('authHelpDialog');
  if (dialog && typeof dialog.showModal === 'function') {
    dialog.showModal();
  } else {
    alert('Bantuan Akses CleanLuxe:\n\nDemi menjaga keamanan dan integritas data kasir, pengaturan ulang kata sandi dilakukan secara terverifikasi melalui Supervisor Operasional atau Administrator IT CleanLuxe.');
  }
}
