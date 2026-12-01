/**
 * ADMIN BOOKINGS BULK ACTIONS MODULE (admin/js/datsan.js)
 * Manages master/item selection checkboxes and bulk status updates.
 */

function toggleSelectAllBookings(master) {
  const checks = document.querySelectorAll(".booking-item-check");
  checks.forEach((c) => {
    c.checked = master.checked;
  });
  updateBulkActionUI();
}

function getBulkStats(checks) {
  let pendingCount = 0;
  let cancellableCount = 0;
  let vietqrRefundCount = 0;
  let deletableCount = 0;

  checks.forEach((c) => {
    const st = c.getAttribute("data-status") || "";
    const pm = c.getAttribute("data-payment") || "tien_mat";

    if (st === "Chờ xác nhận") pendingCount++;
    if (["Chờ thanh toán", "Chờ xác nhận", "Đã xác nhận"].includes(st)) {
      cancellableCount++;
      if (pm === "chuyen_khoan" && ["Chờ xác nhận", "Đã xác nhận"].includes(st)) {
        vietqrRefundCount++;
      }
    }
    if (["Đã hủy", "Đã hoàn tiền", "Đã từ chối"].includes(st)) {
      deletableCount++;
    }
  });

  return {
    pendingCount,
    cancellableCount,
    vietqrRefundCount,
    deletableCount,
    total: checks.length,
  };
}

function updateBulkActionUI() {
  const checks = document.querySelectorAll(".booking-item-check:checked");
  const bar = document.getElementById("bulkActionBar");
  if (!bar) return;

  const countSpan = document.getElementById("bulkSelectedCount");
  const btnApprove = document.getElementById("btnBulkApprove");
  const btnCancel = document.getElementById("btnBulkCancel");
  const btnDelete = document.getElementById("btnBulkDelete");
  const hintSpan = document.getElementById("bulkNoActionHint");

  if (checks.length === 0) {
    bar.classList.remove("is-visible");
    const master = document.getElementById("selectAllBookings");
    if (master) master.checked = false;
    return;
  }

  const stats = getBulkStats(checks);
  bar.classList.add("is-visible");
  if (countSpan) countSpan.textContent = stats.total;

  // 1. Nút Duyệt: Chỉ hiện khi có ít nhất 1 đơn 'Chờ xác nhận'
  if (btnApprove) {
    if (stats.pendingCount > 0) {
      btnApprove.classList.add("is-visible");
      btnApprove.textContent = "Duyệt (" + stats.pendingCount + " đơn chờ)";
    } else {
      btnApprove.classList.remove("is-visible");
    }
  }

  // 2. Nút Hủy / Chuyển hoàn: Chỉ hiện khi có đơn chưa kết thúc
  if (btnCancel) {
    if (stats.cancellableCount > 0) {
      btnCancel.classList.add("is-visible");
      btnCancel.textContent =
        stats.vietqrRefundCount > 0
          ? "Hủy / Chuyển hoàn (" + stats.cancellableCount + " đơn)"
          : "Hủy (" + stats.cancellableCount + " đơn)";
    } else {
      btnCancel.classList.remove("is-visible");
    }
  }

  // 3. Nút Xóa đơn cũ: Chỉ hiện khi TẤT CẢ các đơn chọn đều đã kết thúc
  if (btnDelete) {
    if (stats.deletableCount === stats.total) {
      btnDelete.classList.add("is-visible");
      btnDelete.innerHTML =
        '<i class="fas fa-trash-alt"></i> Xóa đơn cũ (' + stats.deletableCount + ")";
    } else {
      btnDelete.classList.remove("is-visible");
    }
  }

  // 4. Thông báo nếu không có thao tác hàng loạt nào hợp lệ
  const hasAnyAction =
    stats.pendingCount > 0 ||
    stats.cancellableCount > 0 ||
    stats.deletableCount === stats.total;
  if (hintSpan) {
    hintSpan.classList.toggle("is-visible", !hasAnyAction);
  }
}

function submitBulkAction(actionType) {
  const checks = document.querySelectorAll(".booking-item-check:checked");
  if (checks.length === 0) {
    alert("Vui lòng chọn ít nhất 1 đơn đặt sân!");
    return;
  }

  const stats = getBulkStats(checks);
  let msg = "";
  if (actionType === "xacnhan_all") {
    msg =
      "Bạn có chắc chắn muốn DUYỆT " +
      stats.pendingCount +
      " đơn đang chờ xác nhận?";
  } else if (actionType === "huy_all") {
    msg =
      "Bạn có chắc chắn muốn HỦY " +
      stats.cancellableCount +
      " đơn chưa hoàn tất và giải phóng slot?";
    if (stats.vietqrRefundCount > 0) {
      msg +=
        '\n(Lưu ý: ' +
        stats.vietqrRefundCount +
        ' đơn đã chuyển khoản VietQR sẽ tự động chuyển sang "Chờ hoàn tiền" để bảo lưu quyền lợi khách hàng).';
    }
  } else if (actionType === "xoa_all") {
    msg =
      "Bạn có chắc chắn muốn XÓA VĨNH VIỄN " +
      stats.deletableCount +
      " đơn đã kết thúc khỏi danh sách?";
  }

  if (!confirm(msg)) return;

  const form = document.getElementById("bulkActionForm");
  const container = document.getElementById("bulkIdsContainer");
  const actionInput = document.getElementById("bulkActionInput");
  if (!form || !container || !actionInput) return;

  actionInput.value = actionType;
  container.replaceChildren();
  checks.forEach((c) => {
    const inp = document.createElement("input");
    inp.type = "hidden";
    inp.name = "booking_ids[]";
    inp.value = c.value;
    container.appendChild(inp);
  });
  form.submit();
}

document.addEventListener("DOMContentLoaded", function () {
  const selectAll = document.getElementById("selectAllBookings");
  if (selectAll) {
    selectAll.addEventListener("change", function () {
      toggleSelectAllBookings(this);
    });
  }

  document.addEventListener("change", function (e) {
    if (e.target && e.target.classList && e.target.classList.contains("booking-item-check")) {
      updateBulkActionUI();
    }
  });

  document.querySelectorAll("[data-bulk-action]").forEach((btn) => {
    btn.addEventListener("click", function () {
      submitBulkAction(this.dataset.bulkAction);
    });
  });
});
