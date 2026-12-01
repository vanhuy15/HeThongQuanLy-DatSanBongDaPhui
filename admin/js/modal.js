/**
 * ADMIN MODAL MODULE
 * Manages custom confirmation dialogs for delete, cancel, and logout actions
 */

function openAdminModal(options) {
  let overlay = document.getElementById("adminConfirmModal");
  if (!overlay) {
    overlay = document.createElement("div");
    overlay.id = "adminConfirmModal";
    overlay.className = "admin-modal-overlay";
    overlay.innerHTML = `
      <div class="admin-modal-box">
        <div class="admin-modal-icon warning" id="adminModalIcon">
          <i class="fas fa-exclamation-triangle"></i>
        </div>
        <h3 class="admin-modal-title" id="adminModalTitle">Xác nhận</h3>
        <p class="admin-modal-text" id="adminModalText">Bạn có chắc muốn thực hiện thao tác này?</p>
        <div class="admin-modal-actions">
          <button type="button" class="admin-modal-btn-cancel" id="adminModalCancel">Hủy bỏ</button>
          <button type="button" class="admin-modal-btn-confirm" id="adminModalConfirm">Xác nhận</button>
        </div>
      </div>
    `;
    document.body.appendChild(overlay);

    document.getElementById("adminModalCancel").addEventListener("click", () => {
      overlay.classList.remove("show");
    });
    overlay.addEventListener("click", (e) => {
      if (e.target === overlay) overlay.classList.remove("show");
    });
  }

  const titleEl = document.getElementById("adminModalTitle");
  const textEl = document.getElementById("adminModalText");
  const iconEl = document.getElementById("adminModalIcon");
  const confirmBtn = document.getElementById("adminModalConfirm");

  titleEl.textContent = options.title || "Xác nhận hành động";
  textEl.textContent = options.message || "Bạn có chắc muốn tiếp tục?";
  
  iconEl.className = "admin-modal-icon " + (options.type || "warning");
  iconEl.innerHTML = options.type === "danger" 
    ? '<i class="fas fa-trash-alt"></i>' 
    : (options.type === "info" ? '<i class="fas fa-question-circle"></i>' : '<i class="fas fa-exclamation-triangle"></i>');

  // Clone confirm button to clean up previously bound listeners
  const newConfirmBtn = confirmBtn.cloneNode(true);
  confirmBtn.parentNode.replaceChild(newConfirmBtn, confirmBtn);

  newConfirmBtn.addEventListener("click", () => {
    overlay.classList.remove("show");
    if (typeof options.onConfirm === "function") {
      options.onConfirm();
    }
  });

  overlay.classList.add("show");
}

function setupConfirmActions() {
  document.querySelectorAll(".btn-delete, .btn-confirm").forEach((btn) => {
    btn.addEventListener("click", function (e) {
      e.preventDefault();
      const href = this.getAttribute("href");
      const msg = this.dataset.confirm || "Hành động này không thể hoàn tác. Bạn có chắc muốn tiếp tục?";
      const isDelete = this.classList.contains("btn-delete") || href?.includes("xoa");

      openAdminModal({
        title: isDelete ? "Xác nhận xóa" : "Xác nhận thay đổi",
        message: msg,
        type: isDelete ? "danger" : "warning",
        onConfirm: () => {
          if (href && href !== "#" && href !== "javascript:void(0)") {
            window.location.href = href;
          } else if (this.type === "submit" || this.closest("form")) {
            this.closest("form").submit();
          }
        }
      });
    });
  });
}

function setupLogoutConfirmAdmin() {
  // Handled directly via handleAdminLogout in main_admin.js
}

/**
 * Admin Refund VietQR Modal
 */
function openAdminRefundQR(datSanId, bank, stk, name, amount, statusReturn) {
  if (!stk || stk === '') {
    alert('Khách hàng chưa cung cấp số tài khoản!');
    return;
  }
  
  const memo = "HOANTIEN DATSAN " + datSanId;
  const qrUrl = `https://img.vietqr.io/image/${bank}-${stk}-compact2.png?amount=${amount}&addInfo=${encodeURIComponent(memo)}&accountName=${encodeURIComponent(name)}`;
  
  const qrImg = document.getElementById('admin_qr_img');
  const qrBank = document.getElementById('admin_qr_bank');
  const qrStk = document.getElementById('admin_qr_stk');
  const qrName = document.getElementById('admin_qr_name');
  const qrAmt = document.getElementById('admin_qr_amt');
  const confirmLink = document.getElementById('admin_confirm_refund_link');

  if (qrImg) qrImg.src = qrUrl;
  if (qrBank) qrBank.textContent = bank;
  if (qrStk) qrStk.textContent = stk;
  if (qrName) qrName.textContent = name;
  if (qrAmt) qrAmt.textContent = Number(amount).toLocaleString('vi-VN') + ' VNĐ';
  if (confirmLink) {
    confirmLink.href = `capnhat.php?id=${datSanId}&action=hoantien_xong&status_return=${statusReturn}`;
  }
  
  const modal = document.getElementById('adminRefundModal');
  if (modal) modal.classList.add('is-open');
}

function closeAdminRefundQR() {
  const modal = document.getElementById('adminRefundModal');
  if (modal) modal.classList.remove('is-open');
}

/**
 * Admin Reputation History Modal & Pagination
 */
function initReputationPagination(container) {
  if (!container) return;
  const rows = container.querySelectorAll('.admin-rep-row');
  const pageSize = 5;
  const totalRows = rows.length;
  const totalPages = Math.ceil(totalRows / pageSize);
  let currentPage = 1;

  function renderAdminPage(page) {
    currentPage = page;
    const start = (page - 1) * pageSize + 1;
    const end = Math.min(page * pageSize, totalRows);

    rows.forEach(function (r) {
      const idx = parseInt(r.getAttribute('data-index'));
      r.classList.toggle('is-hidden', !(idx >= start && idx <= end));
    });

    const info = container.querySelector('#adminRepPaginationInfo');
    if (info) {
      info.innerText = 'Hiển thị ' + start + ' - ' + end + ' / ' + totalRows + ' bản ghi';
    }

    renderAdminPaginationBtns();
  }

  function renderAdminPaginationBtns() {
    const btnContainer = container.querySelector('#adminRepPaginationBtns');
    if (!btnContainer) return;
    btnContainer.replaceChildren();

    if (totalPages <= 1) return;

    // Prev Button
    const prevBtn = document.createElement('button');
    prevBtn.type = 'button';
    prevBtn.innerHTML = '<i class="fas fa-chevron-left"></i>';
    prevBtn.title = 'Trang trước';
    prevBtn.disabled = currentPage === 1;
    prevBtn.className = 'admin-rep-pagi-btn is-nav';
    prevBtn.addEventListener('click', function () {
      if (currentPage > 1) renderAdminPage(currentPage - 1);
    });
    btnContainer.appendChild(prevBtn);

    // Page Number Buttons (Sliding Window Pagination: 1, 2, ... 6)
    function getAdminPagiRange(current, total, delta) {
      if (total <= 4) {
        const arr = [];
        for (let i = 1; i <= total; i++) arr.push(i);
        return arr;
      }
      const res = [1];
      const left = Math.max(2, current - delta);
      const right = Math.min(total - 1, current + delta);
      if (left > 2) res.push('...');
      for (let j = left; j <= right; j++) res.push(j);
      if (right < total - 1) res.push('...');
      res.push(total);
      return res;
    }

    const pagiRange = getAdminPagiRange(currentPage, totalPages, 1);
    pagiRange.forEach(function (item) {
      if (item === '...') {
        const dot = document.createElement('span');
        dot.innerText = '...';
        dot.className = 'admin-page-ellipsis';
        btnContainer.appendChild(dot);
      } else {
        const p = item;
        const pageBtn = document.createElement('button');
        pageBtn.type = 'button';
        pageBtn.innerText = p;
        const isActive = p === currentPage;
        pageBtn.className = 'admin-rep-pagi-btn' + (isActive ? ' is-active' : '');
        pageBtn.addEventListener('click', function () {
          renderAdminPage(p);
        });
        btnContainer.appendChild(pageBtn);
      }
    });

    // Next Button
    const nextBtn = document.createElement('button');
    nextBtn.type = 'button';
    nextBtn.innerHTML = '<i class="fas fa-chevron-right"></i>';
    nextBtn.title = 'Trang sau';
    nextBtn.disabled = currentPage === totalPages;
    nextBtn.className = 'admin-rep-pagi-btn is-nav';
    nextBtn.addEventListener('click', function () {
      if (currentPage < totalPages) renderAdminPage(currentPage + 1);
    });
    btnContainer.appendChild(nextBtn);
  }

  renderAdminPage(1);
}

function openReputationModal(userId) {
  const modal = document.getElementById('reputationHistoryModal');
  const body = document.getElementById('reputationModalBody');
  if (!modal || !body) return;

  modal.classList.add('is-open');
  body.innerHTML = '<div class="rep-loading-box"><i class="fas fa-spinner fa-spin"></i><p>Đang tải dữ liệu lịch sử tín dụng...</p></div>';
  
  fetch('get_reputation_history.php?id=' + encodeURIComponent(userId))
    .then(response => response.text())
    .then(html => {
      body.innerHTML = html;
      initReputationPagination(body);
    })
    .catch(err => {
      body.innerHTML = '<p class="rep-error-msg">Lỗi khi tải lịch sử: ' + err + '</p>';
    });
}

function closeReputationModal() {
  const modal = document.getElementById('reputationHistoryModal');
  if (modal) modal.classList.remove('is-open');
}

/**
 * Admin Adjust Reputation Modal
 */
function getAdminCsrfToken() {
  const input = document.getElementById('adjustCsrfToken');
  if (input && input.value) return input.value;
  const meta = document.querySelector('meta[name="csrf-token"]');
  return meta ? meta.getAttribute('content') : '';
}

function quickResetFromModal() {
  const userIdEl = document.getElementById('adjustUserId');
  const userNameEl = document.getElementById('adjustUserName');
  const userId = userIdEl ? userIdEl.value : '';
  const userName = userNameEl ? userNameEl.textContent : '';
  if (!userId) return;

  if (!confirm('Khôi phục điểm uy tín của khách hàng "' + userName + '" về mức tối đa 100 điểm?')) {
    return;
  }
  const csrfToken = getAdminCsrfToken();
  const formData = new FormData();
  formData.append('user_id', userId);
  formData.append('action_type', 'reset_100');
  formData.append('csrf_token', csrfToken);

  fetch('capnhat_uytin.php', {
    method: 'POST',
    body: formData
  })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        alert(data.message);
        location.reload();
      } else {
        alert(data.message || 'Có lỗi xảy ra khi khôi phục điểm!');
      }
    })
    .catch(err => {
      alert('Lỗi kết nối máy chủ: ' + err);
    });
}

function openAdjustReputationModal(userId, userName, currentScore) {
  const modal = document.getElementById('adjustReputationModal');
  if (!modal) return;
  document.getElementById('adjustUserId').value = userId;
  document.getElementById('adjustUserName').textContent = userName;
  document.getElementById('adjustCurrentScore').textContent = currentScore + ' điểm';
  document.getElementById('adjustNewScore').value = currentScore;
  document.getElementById('adjustReason').value = '';
  modal.classList.add('is-open');
}

function closeAdjustReputationModal() {
  const modal = document.getElementById('adjustReputationModal');
  if (modal) modal.classList.remove('is-open');
}

function handleAdjustReputationSubmit(e) {
  e.preventDefault();
  const btn = document.getElementById('btnSubmitAdjustRep');
  const originalText = btn ? btn.textContent : '';
  if (btn) {
    btn.disabled = true;
    btn.textContent = 'Đang lưu...';
  }

  const form = document.getElementById('adjustReputationForm');
  const formData = new FormData(form);
  formData.append('action_type', 'adjust');

  fetch('capnhat_uytin.php', {
    method: 'POST',
    body: formData
  })
    .then(res => res.json())
    .then(data => {
      if (btn) {
        btn.disabled = false;
        btn.textContent = originalText;
      }
      if (data.success) {
        alert(data.message);
        closeAdjustReputationModal();
        location.reload();
      } else {
        alert(data.message || 'Có lỗi xảy ra khi điều chỉnh điểm!');
      }
    })
    .catch(err => {
      if (btn) {
        btn.disabled = false;
        btn.textContent = originalText;
      }
      alert('Lỗi kết nối máy chủ: ' + err);
    });
}

/**
 * Shared Excel Export Confirmation Modal (doanhthu/index.php & doanhthu/chitiet.php)
 */
function openExportModal(url, dateStr, methodStr) {
  const modal = document.getElementById('exportExcelModal');
  const link = document.getElementById('btnConfirmExport');
  const dateSpan = document.getElementById('modalExportDate');
  const methodSpan = document.getElementById('modalExportMethod');
  if (link && url) link.href = url;
  if (dateSpan && dateStr) dateSpan.textContent = 'Ngày ' + dateStr;
  if (methodSpan && methodStr) methodSpan.textContent = methodStr;
  if (modal) modal.classList.add('is-open');
}

function closeExportModal() {
  const modal = document.getElementById('exportExcelModal');
  if (modal) modal.classList.remove('is-open');
}

document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('[data-open-refund-qr]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      openAdminRefundQR(
        parseInt(this.dataset.bookingId, 10),
        this.dataset.bank || 'MB',
        this.dataset.stk || '',
        this.dataset.name || '',
        parseInt(this.dataset.amount || '0', 10),
        this.dataset.statusReturn || 'tat_ca'
      );
    });
  });

  document.querySelectorAll('[data-close-refund-qr]').forEach(function (btn) {
    btn.addEventListener('click', closeAdminRefundQR);
  });

  document.querySelectorAll('[data-open-export]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      openExportModal(
        this.dataset.exportUrl || '',
        this.dataset.exportDate || '',
        this.dataset.exportMethod || ''
      );
    });
  });

  document.querySelectorAll('[data-close-export]').forEach(function (btn) {
    btn.addEventListener('click', closeExportModal);
  });

  const confirmExportBtn = document.getElementById('btnConfirmExport');
  if (confirmExportBtn) {
    confirmExportBtn.addEventListener('click', function () {
      setTimeout(closeExportModal, 800);
    });
  }

  document.querySelectorAll('[data-open-rep-history]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      openReputationModal(parseInt(this.dataset.userId, 10));
    });
  });

  document.querySelectorAll('[data-close-rep-modal]').forEach(function (btn) {
    btn.addEventListener('click', closeReputationModal);
  });

  document.querySelectorAll('[data-open-adj-rep]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      openAdjustReputationModal(
        parseInt(this.dataset.userId, 10),
        this.dataset.userName || '',
        parseInt(this.dataset.userScore || '100', 10)
      );
    });
  });

  document.querySelectorAll('[data-close-adj-rep]').forEach(function (btn) {
    btn.addEventListener('click', closeAdjustReputationModal);
  });

  const quickResetBtn = document.getElementById('btnQuickResetRep');
  if (quickResetBtn) {
    quickResetBtn.addEventListener('click', quickResetFromModal);
  }

  const adjForm = document.getElementById('adjustReputationForm');
  if (adjForm) {
    adjForm.addEventListener('submit', handleAdjustReputationSubmit);
  }
});

// Global modal backdrop close handlers
window.addEventListener('click', function(e) {
  const repModal = document.getElementById('reputationHistoryModal');
  if (repModal && e.target === repModal) {
    closeReputationModal();
  }
  const refundModal = document.getElementById('adminRefundModal');
  if (refundModal && e.target === refundModal) {
    closeAdminRefundQR();
  }
  const exportModal = document.getElementById('exportExcelModal');
  if (exportModal && e.target === exportModal) {
    closeExportModal();
  }
  const adjModal = document.getElementById('adjustReputationModal');
  if (adjModal && e.target === adjModal) {
    closeAdjustReputationModal();
  }
});

