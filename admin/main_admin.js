/**
 * ADMIN MASTER JAVASCRIPT
 * Modular entry point and bootstrap coordinator
 */

document.addEventListener("DOMContentLoaded", function () {
  // 1. Table animations
  if (typeof animateTables === "function") {
    animateTables();
  }

  // 2. Custom confirmation modals
  if (typeof setupConfirmActions === "function") {
    setupConfirmActions();
  }
  if (typeof setupLogoutConfirmAdmin === "function") {
    setupLogoutConfirmAdmin();
  }

  // 3. Floating messages / alerts
  if (typeof autoHideAdminMessages === "function") {
    autoHideAdminMessages();
  }

  // 4. Analytics & Charts
  if (typeof setupDashboardChart === "function") {
    setupDashboardChart();
  }
  if (typeof setupRevenueReportChart === "function") {
    setupRevenueReportChart();
  }

  // 5. Khung gio auto end time
  setupKhungGioAutoCalc();

  // 6. Header & shared helpers (CSP-safe bindings without inline handlers)
  initAdminHeaderActions();
  initAdminImageFallbacks();
  initAdminDynamicWidths();
  initAdminConfirmNative();
  initAdminFormHelpers();

  // 7. Global outside click handler for dropdowns
  document.addEventListener("click", function (e) {
    const notifMenu = document.getElementById("notifDropdownMenu");
    if (notifMenu && !notifMenu.contains(e.target) && !e.target.closest("#notifBellBtn")) {
      notifMenu.classList.remove("show");
    }
  });
});

function initAdminHeaderActions() {
  const logoutBtn = document.getElementById("adminLogoutBtn");
  if (logoutBtn) {
    logoutBtn.addEventListener("click", function (e) {
      handleAdminLogout(e, this.href);
    });
  }

  const bellBtn = document.getElementById("notifBellBtn");
  if (bellBtn) {
    bellBtn.addEventListener("click", toggleNotifDropdown);
  }

  const markAllBtn = document.getElementById("markAllAdminNotifsBtn");
  if (markAllBtn) {
    markAllBtn.addEventListener("click", markAllAdminNotificationsRead);
  }
}

function initAdminImageFallbacks() {
  document.addEventListener(
    "error",
    function (e) {
      const target = e.target;
      if (!target || target.tagName !== "IMG") return;

      if (target.dataset.hideOnError === "1") {
        target.classList.add("is-hidden");
        if (target.nextElementSibling) {
          target.nextElementSibling.classList.remove("is-hidden");
        }
        return;
      }

      if (target.dataset.fallbackSrc) {
        const fallback = target.dataset.fallbackSrc;
        if (target.dataset.fallbackApplied !== "1") {
          target.dataset.fallbackApplied = "1";
          target.src = fallback;
        }
      }
    },
    true
  );
}

function initAdminFormHelpers() {
  document.querySelectorAll("[data-toggle-add-pitch]").forEach(function (btn) {
    btn.addEventListener("click", toggleAddForm);
  });

  const loaiSanSelect = document.getElementById("loai_san");
  if (loaiSanSelect && document.getElementById("quyTacGhepBox")) {
    loaiSanSelect.addEventListener("change", function () {
      toggleQuyTacGhep(this.value);
    });
  }

  document.querySelectorAll("select[data-auto-submit]").forEach(function (sel) {
    sel.addEventListener("change", function () {
      if (this.form) this.form.submit();
    });
  });
}

function initAdminDynamicWidths() {
  document.querySelectorAll("[data-width-pct]").forEach(function (el) {
    const pct = parseFloat(el.dataset.widthPct);
    if (!isNaN(pct)) {
      el.style.width = Math.max(0, Math.min(100, pct)) + "%";
    }
  });
}

function initAdminConfirmNative() {
  document.addEventListener("click", function (e) {
    const el = e.target.closest("a[data-confirm-native], button[data-confirm-native]");
    if (!el) return;
    if (!confirm(el.dataset.confirmNative)) {
      e.preventDefault();
    }
  });

  document.addEventListener("submit", function (e) {
    const form = e.target;
    if (form && form.matches && form.matches("form[data-confirm-native]")) {
      if (!confirm(form.dataset.confirmNative)) {
        e.preventDefault();
      }
    }
  });
}

/**
 * Admin Logout confirmation
 */
function handleAdminLogout(e, url) {
  if (e) e.preventDefault();
  if (confirm("Bạn có chắc chắn muốn đăng xuất khỏi hệ thống quản trị?")) {
    window.location.href = url || "/quanlysanbong/admin/logout.php";
  }
}

/**
 * Notifications dropdown toggle
 */
function toggleNotifDropdown(e) {
  if (e) e.stopPropagation();
  const menu = document.getElementById("notifDropdownMenu");
  if (menu) {
    menu.classList.toggle("show");
  }
}

/**
 * Mark all admin notifications read
 */
function markAllAdminNotificationsRead(e) {
  if (e) e.stopPropagation();
  const badge = document.getElementById("adminNotifBadge");
  if (badge) badge.classList.add("is-hidden");
  document.querySelectorAll(".notification-item.unread").forEach(function (item) {
    item.classList.remove("unread");
  });
}

/**
 * Toggle Add Pitch Form (Sân bóng)
 */
function toggleAddForm() {
  const container = document.getElementById("addPitchFormContainer");
  if (!container) return;
  const shouldOpen = container.classList.contains("is-hidden");
  container.classList.toggle("is-hidden", !shouldOpen);
  if (shouldOpen) {
    container.scrollIntoView({ behavior: "smooth" });
  }
}

/**
 * Toggle ghép sân quy tắc box
 */
function toggleQuyTacGhep(val) {
  const box = document.getElementById("quyTacGhepBox");
  if (box) {
    box.classList.toggle("is-hidden", val !== "san_5_7");
  }
}

/**
 * Khung giờ auto calc end time (+1h)
 */
function setupKhungGioAutoCalc() {
  const startTimeInput = document.getElementById("gio_bat_dau");
  const endTimeInput = document.getElementById("gio_ket_thuc");

  if (startTimeInput && endTimeInput) {
    startTimeInput.addEventListener("change", function () {
      if (this.value) {
        let [hours, minutes] = this.value.split(":").map(Number);
        hours = (hours + 1) % 24;
        let newHours = hours.toString().padStart(2, "0");
        let newMinutes = minutes.toString().padStart(2, "0");
        endTimeInput.value = `${newHours}:${newMinutes}`;
      }
    });
  }
}
