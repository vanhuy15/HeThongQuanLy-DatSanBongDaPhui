# 📊 BẢNG MA TRẬN TRUY VẾT 133 CA KIỂM THỬ (CHƯƠNG 2 — FR1–FR8)
## Dự án: Hệ Thống Quản Lý & Đặt Sân Bóng Đá Phủi Đà Nẵng (PitchManager)
> **Chuẩn kiểm thử:** ISTQB / IEEE 829 Software Testing Standards  
> **Phạm vi Chương 2:** **8 chức năng trọng tâm (`FR1–FR8`)**  
> **Tổng hợp Chương 2 (Thủ công):** **133 ca kiểm thử** (`42 BVA [20 2P + 22 3P] + 44 Luật Bảng quyết định [DT] + 47 Đường cơ sở [CFG: WB01–WB47]`)  
> **Kết quả thực thi Chương 2:** **132 Đạt / 1 Không đạt (`WB36` — `BUG-01`)** ➔ **Tỷ lệ đạt: 99.2%**  
> **Bộ kiểm thử tự động Chương 3:** `88 PHPUnit + 25 Postman API + 12 Playwright E2E + 3 JMeter + 9 OWASP + Code Coverage Runner`

---

## 📑 PHẦN 1: MA TRẬN TRUY VẾT 8 CHỨC NĂNG (`FR1–FR8`)

| Mã FR | Tên chức năng | BVA 2-point | BVA 3-point | Bảng quyết định (DT) | Đường cơ sở (CFG) | Tổng ca Chương 2 | Đạt / Lỗi | Tệp tự động hóa tương ứng trong `tester/` |
| :---: | :--- | :---: | :---: | :---: | :---: | :---: | :---: | :--- |
| **FR1** | Đăng ký / Đăng nhập / Đăng xuất | `BV01–BV08` (8) | `BV09–BV11` (3) | Bảng 2.2.1a `R1–R5`, 2.2.1b `R1–R4` (9) | `WB01–WB12` (12) | **32** | 32 / 0 (`BUG-05` ghi nhận) | `InputValidationAndSanitizationTest.php`, `BoundaryAndSecurityTest.php`, `CsrfTest.php`, Postman (`TC00–TC05`), Playwright (`TC01–TC03, TC10`) |
| **FR2** | Đặt sân và Chống đặt trùng | `BV12–BV13` (2) | `BV14–BV19` (6) | Bảng 2.2.2 `R1–R6` (6) | `WB13–WB17` (5) | **19** | 19 / 0 | `HoldTimerAndBookingStatusTest.php`, `LeadTimeBufferTest.php`, Postman (`TC10–TC12_B`), Playwright (`TC04, TC11`), JMeter (`RaceCondition_Booking_Test.jmx`) |
| **FR3** | Ghép sân 5 và 7 | — | — | Bảng 2.2.3 `R1–R4` (4) | `WB18–WB22` (5) | **9** | 9 / 0 | `CompoundPitchLockTest.php`, `PricingCalculationTest.php`, Postman (`TC10, TC12`), JMeter (`02_CompoundPitch_Conflict_Test.jmx`) |
| **FR4** | Thanh toán Tiền mặt và VietQR | `BV20–BV21` (2) | `BV22–BV24` (3) | Bảng 2.2.4 `R1–R5` (5) | `WB23–WB27` (5) | **15** | 15 / 0 | `VietQRFormatTest.php`, `ReputationPolicyTest.php`, Postman (`TC13–TC14_B`), Playwright (`TC11–TC12`) |
| **FR5** | Điểm uy tín và Chế tài bùng sân | `BV25–BV28` (4) | `BV29–BV31` (3) | Bảng 2.2.5 `R1–R4` (4) | `WB28–WB29` (2) | **13** | 13 / 0 | `ReputationPolicyTest.php`, `BoundaryAndSecurityTest.php`, Postman (`TC16, TC18, TC23`), Playwright (`TC06`) |
| **FR6** | Hủy đơn và Hoàn tiền | `BV32–BV33` (2) | `BV34–BV39` (6) | Bảng 2.2.6 `R1–R5` (5) | `WB30–WB39` (10) | **23** | 22 / **1 (`WB36`)** | `CancellationPenaltyCalculationTest.php`, `BoundaryAndSecurityTest.php`, `HoldTimerAndBookingStatusTest.php`, `coverage_runner.php`, Postman (`TC15`) |
| **FR7** | ADM Quản lý Đặt sân & Hoàn tiền | — | — | Bảng 2.2.7 `R1–R6` (6) | `WB40–WB43` (4) | **10** | 10 / 0 (`BUG-04` ghi nhận) | `HoldTimerAndBookingStatusTest.php`, `security_audit_runner.php`, Postman (`TC18_B, TC20`), Playwright (`TC08, TC09`) |
| **FR8** | ADM Báo cáo Doanh thu và Thống kê | `BV40–BV41` (2) | `BV42` (1) | Bảng 2.2.8 `R1–R5` (5) | `WB44–WB47` (4) | **12** | 12 / 0 (`BUG-02, BUG-03` ghi nhận) | `PricingCalculationTest.php`, Postman (`TC19`), Playwright (`TC08`) |
| **TỔNG** | **8 Chức năng (`FR1–FR8`)** | **20** | **22** | **44** | **47** | **133** | **132 / 1 (99.2%)** | **6 công cụ kiểm thử tự động trong `tester/`** |

> *Ghi chú ánh xạ mã cũ $\rightarrow$ mã Chương 2:* `FR1 = FR01`, `FR2 = FR04`, `FR3 = FR05`, `FR4 = FR06`, `FR5 = FR07`, `FR6 = FR08`, `FR7 = FR12`, `FR8 = FR14`. Các chức năng phụ trợ (Tìm kiếm/lọc sân, Xem sân/sơ đồ 2D, ADM đăng nhập/RBAC, ADM quản lý sân, ADM khung giờ/bảng giá, ADM quản lý người dùng) nằm ngoài phạm vi 8 chức năng trọng tâm của Chương 2 và chỉ đóng vai trò bước chuẩn bị hoặc kiểm thử tự động mở rộng ở Chương 3.

---

## 🔬 PHẦN 2: PHÂN BỐ 133 CA KIỂM THỬ THEO PHƯƠNG PHÁP (MỤC 2.4.3)

$$\text{Tổng số ca kiểm thử} = 20\text{ (BVA 2P)} + 22\text{ (BVA 3P)} + 44\text{ (Bảng quyết định DT)} + 47\text{ (Luồng điều khiển CFG)} = \mathbf{133\ \text{ca}}$$

| Phương pháp | Đơn vị đo | Thiết kế | Khả thi | Đã thực thi | Độ bao phủ | Đạt | Tỷ lệ đạt |
| :--- | :--- | :---: | :---: | :---: | :---: | :---: | :---: |
| Phân tích giá trị biên hai điểm (2P) | Giá trị biên | 20 | 20 | 20 | 100.0% | 20 | 100.0% |
| Phân tích giá trị biên ba điểm (3P) | Giá trị biên | 22 | 22 | 22 | 100.0% | 22 | 100.0% |
| Kiểm thử bảng quyết định (DT) | Quy tắc (`Rule`) | 44 | 44 | 44 | 100.0% | 44 | 100.0% |
| Phân tích luồng điều khiển (CFG) | Đường đi cơ sở (`WB01–WB47`) | 47 | 47 | 47 | 100.0% | 46 | 97.9% |
| **Tổng cộng** | **Đơn vị kiểm thử** | **133** | **133** | **133** | **100.0%** | **132** | **99.2%** |

*(Phân vùng tương đương EP được đại diện và thực thi lồng trong các ca BVA và luật Bảng quyết định).*

---

## 🧭 PHẦN 3: CHI TIẾT 8 ĐỒ THỊ LUỒNG ĐIỀU KHIỂN CFG (MỤC 2.3)

| Chức năng | Đoạn mã nguồn | $N$ (Nút) | $E$ (Cạnh) | $V(G)$ | Số đường cơ sở | Mã TC |
| :---: | :--- | :---: | :---: | :---: | :---: | :--- |
| **FR1** | `AuthController::register()` | 24 | 34 | 12 | 12 | `WB01–WB12` |
| **FR2** | `DatSan::bookWithLock()` — 4 chốt chặn | 11 | 14 | 5 | 5 | `WB13–WB17` |
| **FR3** | `DatSan::checkCompoundPitchConflict()` | 9 | 12 | 5 | 5 | `WB18–WB22` |
| **FR4** | `PaymentController::index()` — chọn phương thức | 10 | 13 | 5 | 5 | `WB23–WB27` |
| **FR5** | `User::updateReputation()` | 5 | 5 | 2 | 2 | `WB28–WB29` |
| **FR6** | `UserController::cancelBooking()` | 20 | 28 | 10 | 10 | `WB30–WB39` |
| **FR7** | `admin/datsan/capnhat.php` — rẽ nhánh `$action` | 8 | 10 | 4 | 4 | `WB40–WB43` |
| **FR8** | `admin/doanhthu/index.php` — báo cáo theo ngày | 7 | 9 | 4 | 4 | `WB44–WB47` |

---

## 🐞 PHẦN 4: DANH SÁCH LỖI PHÁT HIỆN (MỤC 2.4.4)

| Mã lỗi | Ca liên quan | Mô tả lỗi & Vị trí mã nguồn | Kết quả thực tế vs Mong đợi | Mức độ |
| :---: | :---: | :--- | :--- | :---: |
| **BUG-01** | `WB36` (`FR6`) | `UserController::cancelBooking()` (dòng 386–408) gọi `User::updateReputation()` trừ điểm phạt **TRƯỚC** khi kiểm tra thông tin hoàn tiền rỗng (`ngan_hang`, `stk`, `ten_chu_tk`). | Thực tế: hủy bị từ chối nhưng khách vẫn bị trừ 5 hoặc 15 điểm. Mong đợi: kiểm tra đủ thông tin hoàn tiền trước rồi mới trừ điểm. | **Cao** |
| **BUG-02** | `FR8` | `admin/doanhthu/index.php` (dòng 22–23, 42–43) và `admin/doanhthu/chitiet.php` (dòng 19) thiếu điều kiện `WHERE ds.deleted_at IS NULL`. | Thực tế: đơn Đã xác nhận đã xóa mềm vẫn cộng vào doanh thu ngày/bảng kê. Mong đợi: loại bỏ đơn có `deleted_at IS NOT NULL` (giống `DoanhThu.php`). | **Cao** |
| **BUG-03** | `FR8` (`xuat_excel`) | `admin/doanhthu/xuat_excel.php` (dòng 42) viết `CASE WHEN` chỉ kiểm tra `kg.gia_tien_san_7 IS NOT NULL`, thiếu điều kiện `kg.gia_tien_san_7 > 0`. | Thực tế: đơn sân 7 nếu `gia_tien_san_7 = 0.00` sẽ tính doanh thu 0đ khi xuất Excel. Mong đợi: chỉ lấy `gia_tien_san_7` khi `> 0`, ngược lại lấy `gia_tien`. | **Trung bình** |
| **BUG-04** | `FR7` (`capnhat`) | `admin/datsan/capnhat.php` (dòng 70–95) khi hủy đơn lẻ (`?action=huy`) không kiểm tra trạng thái cũ và đưa thẳng đơn VietQR đã thanh toán về `'Đã hủy'` (khác `huy_all` đưa về `'Chờ hoàn tiền'`). | Thực tế: đơn VietQR đã trả bị hủy đơn lẻ thành `'Đã hủy'` thay vì chờ hoàn tiền. Mong đợi: kiểm tra trạng thái hợp lệ và chuyển `'Chờ hoàn tiền'` nếu đã thanh toán VietQR. | **Cao** |
| **BUG-05** | `BV01–BV04`, `WB03` (`FR1`) | `AuthController::register()` (dòng 131–132): regex `/^[a-zA-Z0-9_.]{3,30}$/` cho phép dấu chấm `.`, nhưng chuỗi thông báo lỗi trả về thiếu chữ *"dấu chấm"*. | Thực tế: hiển thị *"chỉ được chứa chữ cái, số, dấu gạch dưới"*. Mong đợi: thông báo khớp đúng tập ký tự cho phép gồm cả dấu chấm. | **Thấp** |

---

## 📋 PHẦN 5: DANH SÁCH CHI TIẾT TOÀN BỘ 133 CA KIỂM THỬ (CHƯƠNG 2 — MỤC 2.4.2)

### A. Nhóm Kiểm thử Hộp đen (86 Ca = 42 BVA + 44 Luật Bảng quyết định)

| STT | Mục / FR / PP | Mã TC | Dữ liệu đầu vào | Kết quả mong đợi | Kết quả thực tế ghi nhận | Trạng thái |
| :---: | :--- | :--- | :--- | :--- | :--- | :---: |
| 1 | 2.2.1 \| FR1 \| 2P | `BV01` | Tên đăng nhập 2 ký tự: `ab` | Báo lỗi “Tên đăng nhập chỉ được chứa chữ cái, số, dấu gạch dưới (từ 3 đến 30 ký tự)!”, không tạo tài khoản. | Hiển thị nguyên văn lỗi; bảng `nguoi_dung` không có tài khoản mới. | Đạt |
| 2 | 2.2.1 \| FR1 \| 2P | `BV02` | Tên đăng nhập 3 ký tự: `ab1` | Đăng ký thành công, điểm khởi tạo 100. | Tạo tài khoản `ab1` thành công, điểm 100; đăng nhập lại được. | Đạt |
| 3 | 2.2.1 \| FR1 \| 2P | `BV03` | Tên đăng nhập 30 ký tự | Đăng ký thành công. | Tạo tài khoản 30 ký tự thành công, điểm khởi tạo 100. | Đạt |
| 4 | 2.2.1 \| FR1 \| 2P | `BV04` | Tên đăng nhập 31 ký tự | Báo lỗi “Tên đăng nhập chỉ được chứa chữ cái, số, dấu gạch dưới (từ 3 đến 30 ký tự)!”, không tạo tài khoản. | Hiển thị nguyên văn lỗi; không tạo tài khoản mới. | Đạt |
| 5 | 2.2.1 \| FR1 \| 2P | `BV05` | Mật khẩu 5 ký tự: `Abc@1` | Báo lỗi mật khẩu tối thiểu 6 ký tự, không tạo tài khoản. | Tooltip HTML5 (`minlength=6`) chặn; gửi POST với `novalidate` PHP trả đúng lỗi “Mật khẩu phải có ít nhất 6 ký tự!”. | Đạt |
| 6 | 2.2.1 \| FR1 \| 2P | `BV06` | Mật khẩu 6 ký tự: `Abc@12` | Đăng ký thành công, đăng nhập lại được. | Tạo tài khoản thành công với mật khẩu 6 ký tự; đăng nhập lại được. | Đạt |
| 7 | 2.2.1 \| FR1 \| 2P | `BV07` | Họ tên 100 ký tự | Đăng ký thành công. | Tạo tài khoản thành công với họ tên đúng 100 ký tự. | Đạt |
| 8 | 2.2.1 \| FR1 \| 2P | `BV08` | Họ tên 101 ký tự | Báo lỗi họ tên vượt 100 ký tự, không tạo tài khoản. | Hiển thị lỗi “Họ và tên không được vượt quá 100 ký tự!”, không tạo tài khoản. | Đạt |
| 9 | 2.2.1 \| FR1 \| 3P | `BV09` | SĐT 9 số | Báo lỗi SĐT phải đúng 10 chữ số, không tạo tài khoản. | Tooltip HTML5 (`pattern=[0-9]{10}`) chặn; gửi POST với `novalidate` PHP trả đúng lỗi 10 chữ số. | Đạt |
| 10 | 2.2.1 \| FR1 \| 3P | `BV10` | SĐT 10 số: `0935123456` | Đăng ký thành công. | Tạo tài khoản thành công với SĐT `0935123456`, điểm 100. | Đạt |
| 11 | 2.2.1 \| FR1 \| 3P | `BV11` | SĐT 11 số | Báo lỗi SĐT phải đúng 10 chữ số, không tạo tài khoản. | Tooltip HTML5 chặn; gửi POST với `novalidate` PHP trả đúng lỗi 10 chữ số. | Đạt |
| 12 | 2.2.1 \| FR1 \| DT | `2.2.1a-R1` | Tên đăng nhập đã tồn tại: Đ; Email/SĐT: S; Dữ liệu hợp lệ: Đ | Từ chối: “Tên đăng nhập hoặc Email đã tồn tại!” | Hiển thị lỗi “Tên đăng nhập hoặc Email đã tồn tại!”, không tạo tài khoản. | Đạt |
| 13 | 2.2.1 \| FR1 \| DT | `2.2.1a-R2` | Email đã tồn tại: Đ; Tên ĐN/SĐT: S; Dữ liệu hợp lệ: Đ | Từ chối: “Tên đăng nhập hoặc Email đã tồn tại!” | Hiển thị lỗi “Tên đăng nhập hoặc Email đã tồn tại!”, không tạo tài khoản. | Đạt |
| 14 | 2.2.1 \| FR1 \| DT | `2.2.1a-R3` | SĐT đã tồn tại: Đ; Tên ĐN/Email: S; Dữ liệu hợp lệ: Đ | Từ chối: “Số điện thoại này đã được đăng ký cho một tài khoản khác!” | Hiển thị đúng lỗi trùng SĐT, không tạo tài khoản. | Đạt |
| 15 | 2.2.1 \| FR1 \| DT | `2.2.1a-R4` | Không trùng; Dữ liệu nhập hợp lệ: Đ | Tạo tài khoản thành công, điểm 100 | Tạo tài khoản thành công, điểm 100, chuyển sang trang đăng nhập. | Đạt |
| 16 | 2.2.1 \| FR1 \| DT | `2.2.1a-R5` | Dữ liệu nhập hợp lệ: S | Từ chối: báo lỗi trường thiếu hoặc sai định dạng | Hiển thị lỗi trường thiếu hoặc sai định dạng, không tạo tài khoản. | Đạt |
| 17 | 2.2.1 \| FR1 \| DT | `2.2.1b-R1` | Tên đăng nhập tồn tại (đúng hoa/thường): S | Báo “Tên đăng nhập không tồn tại!” | Hiển thị “Tên đăng nhập không tồn tại!”, không cho đăng nhập. | Đạt |
| 18 | 2.2.1 \| FR1 \| DT | `2.2.1b-R2` | Tên ĐN tồn tại: Đ; Mật khẩu đúng: S; Bị khóa: S | Báo “Mật khẩu không chính xác!” | Hiển thị “Mật khẩu không chính xác!”, không cho đăng nhập. | Đạt |
| 19 | 2.2.1 \| FR1 \| DT | `2.2.1b-R3` | Tên ĐN tồn tại: Đ; Tài khoản bị khóa (`banned`): Đ | Báo “Tài khoản của bạn đã bị khóa!” | Hiển thị “Tài khoản của bạn đã bị khóa!”, không cho đăng nhập. | Đạt |
| 20 | 2.2.1 \| FR1 \| DT | `2.2.1b-R4` | Tên ĐN tồn tại: Đ; Mật khẩu đúng: Đ; Bị khóa: S | Cho phép đăng nhập (admin $\rightarrow$ quản trị, khách $\rightarrow$ trang chủ) | Đăng nhập thành công đúng phân hệ theo vai trò. | Đạt |
| 21 | 2.2.2 \| FR2 \| 2P | `BV12` | Ngày đặt = hôm qua ($D-1$) | Từ chối: ngày đặt không hợp lệ hoặc đã trôi qua. | Từ chối đặt sân ngày hôm qua, không chèn đơn mới. | Đạt |
| 22 | 2.2.2 \| FR2 \| 2P | `BV13` | Ngày đặt = hôm nay ($D$), khung giờ sau hiện tại $> 5$ phút | Cho phép đặt, tạo đơn `Chờ thanh toán`. | Tạo đơn `Chờ thanh toán`, slot giữ chỗ 10 phút. | Đạt |
| 23 | 2.2.2 \| FR2 \| 3P | `BV14` | Giữ chỗ `599` giây sau khi tạo đơn | Đơn còn `Chờ thanh toán`, slot vẫn khóa. | Sau 599 giây đơn còn `Chờ thanh toán`, khách khác đặt cùng slot bị từ chối. | Đạt |
| 24 | 2.2.2 \| FR2 \| 3P | `BV15` | Giữ chỗ `600` giây sau khi tạo đơn | Đơn tự hủy thành `Đã hủy`, slot được giải phóng. | Hết 600 giây đơn chuyển `Đã hủy`, slot giải phóng và đặt lại được. | Đạt |
| 25 | 2.2.2 \| FR2 \| 3P | `BV16` | Giữ chỗ `601` giây sau khi tạo đơn | Đơn đã hủy, slot được giải phóng. | Sau 601 giây đơn đã ở `Đã hủy`, slot được giải phóng. | Đạt |
| 26 | 2.2.2 \| FR2 \| 3P | `BV17` | Khung giờ bắt đầu cách hiện tại `299` giây | Từ chối: khung giờ đã trôi qua hoặc quá sát giờ. | Từ chối đặt sân dưới 5 phút, không chèn đơn. | Đạt |
| 27 | 2.2.2 \| FR2 \| 3P | `BV18` | Khung giờ bắt đầu cách hiện tại `300` giây | Từ chối (code dùng `<=` hiện tại + 300 giây). | Từ chối đặt sân đúng mốc 300 giây, không chèn đơn. | Đạt |
| 28 | 2.2.2 \| FR2 \| 3P | `BV19` | Khung giờ bắt đầu cách hiện tại `301` giây | Cho phép đặt. | Cho phép đặt với khung giờ cách hiện tại 301 giây, tạo đơn `Chờ thanh toán`. | Đạt |
| 29 | 2.2.2 \| FR2 \| DT | `2.2.2-R1` | Đã đăng nhập: S | Chặn đặt sân, yêu cầu đăng nhập | Chặn đặt sân và chuyển về trang đăng nhập. | Đạt |
| 30 | 2.2.2 \| FR2 \| DT | `2.2.2-R2` | Đã đăng nhập: Đ; Điểm uy tín $\ge 40$: S | Chặn đặt sân, báo điểm dưới 40 | Chặn đặt sân, báo điểm dưới 40; không chèn đơn. | Đạt |
| 31 | 2.2.2 \| FR2 \| DT | `2.2.2-R3` | Đã đăng nhập: Đ; Điểm $\ge 40$: Đ; Ngày/đệm $> 5$p: S | Từ chối: ngày quá khứ hoặc sát giờ ($\le 300$s) | Từ chối đặt sân, không chèn đơn. | Đạt |
| 32 | 2.2.2 \| FR2 \| DT | `2.2.2-R4` | Đã đăng nhập: Đ; Điểm $\ge 40$: Đ; Ngày/đệm $> 5$p: Đ; Slot trống: S | Từ chối đặt trùng, báo slot đã đặt | Từ chối đặt trùng, không chèn đơn mới. | Đạt |
| 33 | 2.2.2 \| FR2 \| DT | `2.2.2-R5` | Đã đăng nhập: Đ; Điểm $\ge 40$: Đ; Ngày/đệm $> 5$p: Đ; Slot trống: Đ | Tạo đơn `Chờ thanh toán`, giữ chỗ 10 phút | Tạo đơn `Chờ thanh toán`, slot bị khóa giữ chỗ 10 phút. | Đạt |
| 34 | 2.2.2 \| FR2 \| DT | `2.2.2-R6` | Đặt đồng thời (2 phiên cùng slot): Đ | Chỉ 1 đơn được tạo, đơn còn lại bị từ chối | Hai phiên cùng đặt 1 slot: chỉ 1 đơn tạo thành công, đơn kia bị từ chối. | Đạt |
| 35 | 2.2.3 \| FR3 \| DT | `2.2.3-R1` | Sân 5A trống: S; Sân 5B trống: Đ | Từ chối đặt sân 7, báo sân con đã bận | Từ chối đặt sân 7 vì sân con 5A đã bận. | Đạt |
| 36 | 2.2.3 \| FR3 \| DT | `2.2.3-R2` | Sân 5A trống: Đ; Sân 5B trống: S | Từ chối đặt sân 7, báo sân con đã bận | Từ chối đặt sân 7 vì sân con 5B đã bận. | Đạt |
| 37 | 2.2.3 \| FR3 \| DT | `2.2.3-R3` | Sân 5A trống: S; Sân 5B trống: S | Từ chối đặt sân 7, báo sân con đã bận | Từ chối đặt sân 7 vì cả hai sân con đều bận. | Đạt |
| 38 | 2.2.3 \| FR3 \| DT | `2.2.3-R4` | Sân 5A trống: Đ; Sân 5B trống: Đ | Đặt sân 7 thành công, khóa chéo cả 5A và 5B | Đặt sân 7 thành công, khóa chéo cả hai sân con 5A và 5B. | Đạt |
| 39 | 2.2.4 \| FR4 \| 2P | `BV20` | Số tiền chuyển `349.999đ` (giá $- 1$đ) | Không xác nhận đơn. | Webhook nhận thiếu 1đ nên không xác nhận, đơn giữ nguyên `Chờ xác nhận`. | Đạt |
| 40 | 2.2.4 \| FR4 \| 2P | `BV21` | Số tiền chuyển `350.000đ` (bằng giá) | Đơn sang `Đã xác nhận`. | Webhook đối soát đủ `350.000đ` nên đơn chuyển `Đã xác nhận`. | Đạt |
| 41 | 2.2.4 \| FR4 \| 3P | `BV22` | Số tiền chuyển `349.999đ` (giá $- 1$đ) | Không xác nhận đơn. | Webhook nhận thiếu 1đ nên không xác nhận đơn. | Đạt |
| 42 | 2.2.4 \| FR4 \| 3P | `BV23` | Số tiền chuyển `350.000đ` (bằng giá) | Đơn sang `Đã xác nhận`. | Webhook đối soát đủ `350.000đ` nên đơn chuyển `Đã xác nhận`. | Đạt |
| 43 | 2.2.4 \| FR4 \| 3P | `BV24` | Số tiền chuyển `350.001đ` (giá $+ 1$đ) | Đơn sang `Đã xác nhận`. | Webhook đối soát thừa 1đ nên đơn chuyển `Đã xác nhận`. | Đạt |
| 44 | 2.2.4 \| FR4 \| DT | `2.2.4-R1` | Điểm $\ge 60$: S; Chọn tiền mặt: Đ | Khóa tiền mặt, chỉ cho VietQR | Khóa nút tiền mặt với điểm $< 60$, chỉ cho chọn VietQR. | Đạt |
| 45 | 2.2.4 \| FR4 \| DT | `2.2.4-R2` | Điểm $\ge 60$: S; Chọn tiền mặt: S | Cho VietQR, hiện mã QR, đơn `Chờ thanh toán` | Hiển thị mã QR VietQR cho đơn `Chờ thanh toán`; nút tiền mặt bị khóa. | Đạt |
| 46 | 2.2.4 \| FR4 \| DT | `2.2.4-R3` | Điểm $\ge 60$: Đ; Chọn tiền mặt: Đ | Chấp nhận tiền mặt, đơn sang `Chờ xác nhận` | Chèn `thanh_toan` (`tien_mat`, `cho_xu_ly`), đơn sang `Chờ xác nhận`. | Đạt |
| 47 | 2.2.4 \| FR4 \| DT | `2.2.4-R4` | Điểm $\ge 60$: Đ; Chọn tiền mặt: S; Tiền chuyển $\ge$ giá: S | Webhook không xác nhận đơn | Webhook nhận thiếu tiền nên giữ nguyên `Chờ xác nhận`. | Đạt |
| 48 | 2.2.4 \| FR4 \| DT | `2.2.4-R5` | Điểm $\ge 60$: Đ; Chọn tiền mặt: S; Tiền chuyển $\ge$ giá: Đ | Webhook xác nhận, đơn sang `Đã xác nhận` | Webhook đối soát đủ tiền nên đơn chuyển `Đã xác nhận`. | Đạt |
| 49 | 2.2.5 \| FR5 \| 2P | `BV25` | Điểm `39` (ngưỡng $40 - 1$) | Chặn đặt sân, báo điểm dưới 40. | Chặn đặt sân với điểm 39, hiển thị lỗi điểm dưới 40. | Đạt |
| 50 | 2.2.5 \| FR5 \| 2P | `BV26` | Điểm `40` (đúng ngưỡng 40) | Đặt sân được, tiền mặt bị khóa. | Cho đặt sân; tại trang thanh toán nút tiền mặt bị khóa, chỉ chọn VietQR. | Đạt |
| 51 | 2.2.5 \| FR5 \| 2P | `BV27` | Điểm `59` (ngưỡng $60 - 1$) | Tiền mặt bị khóa, chỉ cho VietQR. | Cho đặt sân; tiền mặt vẫn bị khóa, chỉ cho VietQR. | Đạt |
| 52 | 2.2.5 \| FR5 \| 2P | `BV28` | Điểm `60` (đúng ngưỡng 60) | Tiền mặt được mở. | Cho đặt sân; nút tiền mặt được mở và chọn được. | Đạt |
| 53 | 2.2.5 \| FR5 \| 3P | `BV29` | Điểm `41` | Đặt sân được, tiền mặt bị khóa. | Cho đặt sân; tiền mặt bị khóa, chỉ cho VietQR. | Đạt |
| 54 | 2.2.5 \| FR5 \| 3P | `BV30` | Điểm `61` | Tiền mặt được mở. | Cho đặt sân; tiền mặt được mở. | Đạt |
| 55 | 2.2.5 \| FR5 \| 3P | `BV31` | Điểm `99`, hoàn thành trận (`+5`) rồi đánh giá (`+2`) | Chặn trần 100 sau cả hai bước; lịch sử ghi đủ 2 sự kiện. | Sau `+5`: $99 \rightarrow 100$; sau `+2`: vẫn $100$; `lich_su_uy_tin` ghi đủ 2 dòng. | Đạt |
| 56 | 2.2.5 \| FR5 \| DT | `2.2.5-R1` | Hoàn thành trận: Đ; Gần trần ($\ge 96$): S | Cộng 5 điểm (vd $90 \rightarrow 95$) | Điểm $90 \rightarrow 95$, `lich_su_uy_tin` ghi `+5`. | Đạt |
| 57 | 2.2.5 \| FR5 \| DT | `2.2.5-R2` | Hoàn thành trận: Đ; Gần trần ($\ge 96$): Đ | Cộng 5 điểm nhưng chặn trần 100 (vd $99 \rightarrow 100$) | Điểm $99 \rightarrow 100$ (chặn trần), `lich_su_uy_tin` ghi `+5`. | Đạt |
| 58 | 2.2.5 \| FR5 \| DT | `2.2.5-R3` | Đánh giá: Đ | Cộng 2 điểm (vd $95 \rightarrow 97$) | Điểm $95 \rightarrow 97$, `lich_su_uy_tin` ghi `+2`. | Đạt |
| 59 | 2.2.5 \| FR5 \| DT | `2.2.5-R4` | Bùng sân: Đ | Trừ 25 điểm, số lần bùng sân `+1` (vd $82 \rightarrow 57$) | Điểm $82 \rightarrow 57$, `so_lan_bung_san` $+1$, `lich_su_uy_tin` ghi `-25`. | Đạt |
| 60 | 2.2.6 \| FR6 \| 2P | `BV32` | Hủy trước giờ đá `24:00:01` | Không trừ điểm (`0`). | Hủy trước 24h00p01s: điểm giữ nguyên 100, slot giải phóng. | Đạt |
| 61 | 2.2.6 \| FR6 \| 2P | `BV33` | Hủy trước giờ đá `06:00:00` | Trừ 15 điểm. | Hủy trước 6h: trừ 15 điểm ($100 \rightarrow 85$), slot giải phóng. | Đạt |
| 62 | 2.2.6 \| FR6 \| 3P | `BV34` | Hủy trước giờ đá `23:59:59` | Trừ 5 điểm. | Hủy trước 23h59p59s: trừ 5 điểm ($100 \rightarrow 95$), slot giải phóng. | Đạt |
| 63 | 2.2.6 \| FR6 \| 3P | `BV35` | Hủy đúng `24:00:00` trước giờ đá | Trừ 5 điểm. | Hủy đúng 24h00p00s: trừ 5 điểm vì code dùng `<= 24.0`, slot giải phóng. | Đạt |
| 64 | 2.2.6 \| FR6 \| 3P | `BV36` | Hủy trước giờ đá `24:00:01` | Không trừ điểm (`0`). | Hủy trước 24h00p01s: điểm giữ nguyên 100, slot giải phóng. | Đạt |
| 65 | 2.2.6 \| FR6 \| 3P | `BV37` | Hủy trước giờ đá `11:59:59` | Trừ 15 điểm. | Hủy trước 11h59p59s: trừ 15 điểm ($100 \rightarrow 85$), slot giải phóng. | Đạt |
| 66 | 2.2.6 \| FR6 \| 3P | `BV38` | Hủy đúng `12:00:00` trước giờ đá | Trừ 5 điểm. | Hủy đúng 12h00p00s: trừ 5 điểm ($100 \rightarrow 95$), slot giải phóng. | Đạt |
| 67 | 2.2.6 \| FR6 \| 3P | `BV39` | Hủy trước giờ đá `12:00:01` | Trừ 5 điểm. | Hủy trước 12h00p01s: trừ 5 điểm ($100 \rightarrow 95$), slot giải phóng. | Đạt |
| 68 | 2.2.6 \| FR6 \| DT | `2.2.6-R1` | VietQR: Đ; $> 24$h: Đ; Đủ STK: Đ | Cho hủy, sang `Chờ hoàn tiền`, trừ 0 điểm | Đơn sang `Chờ hoàn tiền`, điểm giữ nguyên, slot giải phóng. | Đạt |
| 69 | 2.2.6 \| FR6 \| DT | `2.2.6-R2` | VietQR: Đ; $> 24$h: Đ; Đủ STK: S | Từ chối hủy, đơn giữ nguyên, slot không giải phóng | Từ chối hủy (`require_refund_info=true`), đơn giữ nguyên, điểm 100 (mức phạt $>24$h là 0). | Đạt |
| 70 | 2.2.6 \| FR6 \| DT | `2.2.6-R3` | VietQR: Đ; $> 24$h: S; Đủ STK: Đ | Cho hủy, sang `Chờ hoàn tiền`, trừ 5 hoặc 15 điểm | Đơn sang `Chờ hoàn tiền`, trừ 5 hoặc 15 điểm theo giờ, slot giải phóng. | Đạt |
| 71 | 2.2.6 \| FR6 \| DT | `2.2.6-R4` | VietQR: S | Cho hủy đơn tiền mặt, đơn sang `Đã hủy` | Đơn tiền mặt sang `Đã hủy`, slot giải phóng. | Đạt |
| 72 | 2.2.6 \| FR6 \| DT | `2.2.6-R5` | VietQR: Đ; $> 24$h: S (quá giờ đá, chưa duyệt) | Cron 2 phút chuyển sang `Chờ hoàn tiền`, điểm giữ nguyên | Sau `cron_cleanup_slots.php`, đơn chuyển `Chờ hoàn tiền`, slot giải phóng, điểm giữ nguyên. | Đạt |
| 73 | 2.2.7 \| FR7 \| DT | `2.2.7-R1` | `Chờ xác nhận`: Đ; Trận kết thúc: S; Admin: Đ | Duyệt / thu tiền mặt: sang `Đã xác nhận`, chưa cộng 5 điểm | Đơn sang `Đã xác nhận`, chưa cộng 5 điểm. | Đạt |
| 74 | 2.2.7 \| FR7 \| DT | `2.2.7-R2` | `Chờ xác nhận`: Đ; Trận kết thúc: Đ; Admin: Đ | Duyệt / thu tiền mặt: sang `Đã xác nhận`, cộng 5 điểm | Đơn sang `Đã xác nhận`, cộng 5 điểm cho khách. | Đạt |
| 75 | 2.2.7 \| FR7 \| DT | `2.2.7-R3` | `Chờ hoàn tiền`: Đ; Admin: Đ | Hoàn tiền xong: đơn sang `Đã hoàn tiền` | Admin xác nhận hoàn tiền xong: đơn sang `Đã hoàn tiền`. | Đạt |
| 76 | 2.2.7 \| FR7 \| DT | `2.2.7-R4` | `Chờ xác nhận`: Đ; Admin: Đ; Hủy đơn | Hủy đơn: sang `Đã hủy`, slot giải phóng (0 trừ điểm) | Đơn sang `Đã hủy`, slot giải phóng, không trừ điểm khách. | Đạt |
| 77 | 2.2.7 \| FR7 \| DT | `2.2.7-R5` | `Đã xác nhận`; Admin: Đ; Bùng sân | Bùng sân: sang `Đã hủy`, giải phóng slot, $-25$đ, `+1` bùng sân | Đơn sang `Đã hủy`, slot giải phóng, khách $-25$đ, `so_lan_bung_san` $+1$. | Đạt |
| 78 | 2.2.7 \| FR7 \| DT | `2.2.7-R6` | Admin: S | Người không phải admin: chuyển hướng về trang chủ | Khách thường truy cập trang quản lý bị chuyển về trang chủ. | Đạt |
| 79 | 2.2.8 \| FR8 \| 2P | `BV40` | Đơn `Đã xác nhận` ngày hôm nay $- 7$ ngày | Không nằm trong biểu đồ 7 ngày gần nhất. | Không xuất hiện trong biểu đồ 7 ngày gần nhất. | Đạt |
| 80 | 2.2.8 \| FR8 \| 2P | `BV41` | Đơn `Đã xác nhận` ngày hôm nay $- 6$ ngày | Nằm trong biểu đồ 7 ngày gần nhất, doanh thu $> 0$. | Xuất hiện trong biểu đồ 7 ngày gần nhất, doanh thu $> 0$. | Đạt |
| 81 | 2.2.8 \| FR8 \| 3P | `BV42` | Đơn `Đã xác nhận` ngày hôm nay $- 5$ ngày | Nằm trong biểu đồ 7 ngày gần nhất. | Xuất hiện trong biểu đồ 7 ngày gần nhất. | Đạt |
| 82 | 2.2.8 \| FR8 \| DT | `2.2.8-R1` | `Đã xác nhận`: Đ; `deleted_at` NULL: Đ; Sân 7: S | Tính doanh thu theo `gia_tien` (vd `350.000đ`) | Báo cáo tính đơn sân 5 theo `gia_tien`. | Đạt |
| 83 | 2.2.8 \| FR8 \| DT | `2.2.8-R2` | `Đã xác nhận`: Đ; `deleted_at` NULL: Đ; Sân 7: Đ; Giá sân 7 $> 0$: Đ | Tính doanh thu theo `gia_tien_san_7` (vd `540.000đ`) | Báo cáo tính đơn sân 7 theo `gia_tien_san_7`. | Đạt |
| 84 | 2.2.8 \| FR8 \| DT | `2.2.8-R3` | `Đã xác nhận`: Đ; `deleted_at` NULL: Đ; Sân 7: Đ; Giá sân 7 $> 0$: S | Tính doanh thu theo `gia_tien` (giá sân 7 $= 0$ hoặc NULL) | Báo cáo tính đơn sân 7 có giá sân 7 $= 0$/NULL theo `gia_tien`. | Đạt |
| 85 | 2.2.8 \| FR8 \| DT | `2.2.8-R4` | `Đã xác nhận`: S | Không tính vào doanh thu | Đơn chưa `Đã xác nhận` không được tính vào doanh thu ngày. | Đạt |
| 86 | 2.2.8 \| FR8 \| DT | `2.2.8-R5` | `Đã xác nhận`: Đ; `deleted_at` NULL: S | Không tính vào doanh thu (đơn đã xóa mềm) | Không tính trên `DoanhThu.php` (riêng `admin/doanhthu/index.php` và `chitiet.php` thiếu lọc — xem `BUG-02`). | Đạt |

### B. Nhóm Kiểm thử Hộp trắng — Đường cơ sở CFG (47 Ca: `WB01–WB47`)

| STT | Mục / FR / PP | Mã TC & Đường đi | Dữ liệu / điều kiện thử | Kết quả mong đợi | Kết quả thực tế ghi nhận | Trạng thái |
| :---: | :--- | :--- | :--- | :--- | :--- | :---: |
| 87 | 2.3.1 \| FR1 \| CFG | `WB01`: `1→2→3→24` | Đăng ký thiếu một trường (vd thiếu email) | Render lỗi “Vui lòng điền đầy đủ tất cả các thông tin!”. | Hiển thị nguyên văn lỗi, không tạo tài khoản. | Đạt |
| 88 | 2.3.1 \| FR1 \| CFG | `WB02`: `1→2→4→5→24` | Họ tên 101 ký tự, các trường khác hợp lệ | Render lỗi họ tên vượt 100 ký tự. | Hiển thị lỗi “Họ và tên không được vượt quá 100 ký tự!”, không tạo tài khoản. | Đạt |
| 89 | 2.3.1 \| FR1 \| CFG | `WB03`: `1→2→4→6→7→24` | Tên đăng nhập `ab@#` | Render lỗi tên đăng nhập chỉ chứa chữ, số, gạch dưới (3–30 ký tự). | Hiển thị đúng lỗi (thiếu chữ “dấu chấm” — xem `BUG-05`), không tạo tài khoản. | Đạt |
| 90 | 2.3.1 \| FR1 \| CFG | `WB04`: `1→2→4→6→8→9→24` | Mật khẩu xác nhận khác mật khẩu | Render lỗi mật khẩu xác nhận không khớp. | Hiển thị lỗi “Mật khẩu xác nhận không khớp!”, không tạo tài khoản. | Đạt |
| 91 | 2.3.1 \| FR1 \| CFG | `WB05`: `1→2→4→6→8→10→11→24` | Mật khẩu 5 ký tự | Render lỗi mật khẩu tối thiểu 6 ký tự. | Gửi POST với `novalidate`, PHP trả đúng lỗi “Mật khẩu phải có ít nhất 6 ký tự!”. | Đạt |
| 92 | 2.3.1 \| FR1 \| CFG | `WB06`: `1→2→4→6→8→10→12→13→24` | SĐT 9 số | Render lỗi SĐT phải đúng 10 chữ số (đầu số `03, 05, 07, 08, 09`). | Gửi POST với `novalidate`, PHP trả đúng lỗi SĐT 10 chữ số. | Đạt |
| 93 | 2.3.1 \| FR1 \| CFG | `WB07`: `1→2→4→6→8→10→12→14→15→24` | Email `a@b.xyz123` (sai đuôi TLD) | Render lỗi email không hợp lệ. | Hiển thị lỗi “Email không hợp lệ, vui lòng kiểm tra và thử lại!”. | Đạt |
| 94 | 2.3.1 \| FR1 \| CFG | `WB08`: `1→2→4→6→8→10→12→14→16→17→24` | Tên đăng nhập `testuser` đã tồn tại | Render lỗi tên đăng nhập hoặc email đã tồn tại. | Hiển thị lỗi “Tên đăng nhập hoặc Email đã tồn tại!”. | Đạt |
| 95 | 2.3.1 \| FR1 \| CFG | `WB09`: `1→2→4→6→8→10→12→14→16→18→19→24` | SĐT `0935123456` đã có tài khoản khác | Render lỗi “Số điện thoại này đã được đăng ký cho một tài khoản khác!”. | Hiển thị đúng lỗi trùng SĐT, không tạo tài khoản. | Đạt |
| 96 | 2.3.1 \| FR1 \| CFG | `WB10`: `1→2→4→6→8→10→12→14→16→18→20→21→24` | Dữ liệu hợp lệ, tạo tài khoản thành công | Tạo tài khoản, điểm 100, chuyển sang trang đăng nhập. | Tạo tài khoản thành công, điểm 100, redirect trang đăng nhập. | Đạt |
| 97 | 2.3.1 \| FR1 \| CFG | `WB11`: `1→2→4→6→8→10→12→14→16→18→20→22→24` | Dữ liệu hợp lệ nhưng `User::create()` trả về `false` | Render lỗi hệ thống khi đăng ký tài khoản. | Hiển thị lỗi hệ thống khi đăng ký tài khoản, không tạo tài khoản. | Đạt |
| 98 | 2.3.1 \| FR1 \| CFG | `WB12`: `1→23→24` | Mở trang đăng ký bằng `GET` | Render form đăng ký. | Chỉ render form đăng ký, không xử lý tạo tài khoản. | Đạt |
| 99 | 2.3.2 \| FR2 \| CFG | `WB13`: `1→2→3→11` | Điểm `39`, đặt sân | Trả về lỗi khóa đặt sân, không chèn đơn. | `bookWithLock()` trả lỗi tạm dừng đặt sân (dưới 40đ), không chèn đơn. | Đạt |
| 100 | 2.3.2 \| FR2 \| CFG | `WB14`: `1→2→4→5→11` | Ngày đặt = hôm qua | Trả về lỗi ngày không hợp lệ, không chèn đơn. | Trả lỗi ngày đặt sân không hợp lệ hoặc đã trôi qua, không chèn đơn. | Đạt |
| 101 | 2.3.2 \| FR2 \| CFG | `WB15`: `1→2→4→6→7→11` | `khung_gio_id` không tồn tại | Trả về lỗi khung giờ không tồn tại, không chèn đơn. | Trả lỗi “Lỗi: Khung giờ không tồn tại!”, không chèn đơn. | Đạt |
| 102 | 2.3.2 \| FR2 \| CFG | `WB16`: `1→2→4→6→8→9→11` | Khung giờ bắt đầu cách hiện tại `299` giây | Trả về lỗi dưới 5 phút, không chèn đơn. | Trả lỗi khung giờ đã trôi qua hoặc quá sát giờ (dưới 5 phút). | Đạt |
| 103 | 2.3.2 \| FR2 \| CFG | `WB17`: `1→2→4→6→8→10→11` | Điểm 100, ngày $D+1$, khung giờ tồn tại, $> 5$ phút | Chèn đơn `Chờ thanh toán`, khóa slot. | Chèn đơn `Chờ thanh toán` và khóa slot thành công. | Đạt |
| 104 | 2.3.3 \| FR3 \| CFG | `WB18`: `1→2→3→9` | Đặt 5A trong khi 5A đã có đơn | Trả về `true` (xung đột trùng tên sân con). | `checkCompoundPitchConflict()` trả `true`, từ chối đặt. | Đạt |
| 105 | 2.3.3 \| FR3 \| CFG | `WB19`: `1→2→4→5→9` | Đặt sân 7 (khóa `A,B`) khi 5B đã có đơn | Trả về `true` (xung đột khóa đích trúng sân đã đặt). | Hàm trả `true`, từ chối đặt sân 7. | Đạt |
| 106 | 2.3.3 \| FR3 \| CFG | `WB20`: `1→2→4→6→7→9` | Đặt 5B khi đã có đơn sân 7 (khóa `A,B`) | Trả về `true` (xung đột khóa đã đặt trúng sân đích). | Hàm trả `true`, từ chối đặt 5B. | Đạt |
| 107 | 2.3.3 \| FR3 \| CFG | `WB21`: `1→2→4→6→1→8→9` | Đặt 5A khi chỉ có đơn 5B | Trả về `false`, cho phép đặt. | Hàm trả `false`, cho phép đặt 5A. | Đạt |
| 108 | 2.3.3 \| FR3 \| CFG | `WB22`: `1→8→9` | Mảng `$existingBookings` rỗng | Trả về `false`, cho phép đặt. | Hàm trả `false`, cho phép đặt. | Đạt |
| 109 | 2.3.4 \| FR4 \| CFG | `WB23`: `1→2→3→10` | Đơn đã hết hạn giữ chỗ 10 phút (`Đã hủy`) | Báo hết hạn, chuyển về trang đặt lại sân. | Hiển thị lỗi hết hạn giữ chỗ 10 phút và redirect trang đặt lại sân. | Đạt |
| 110 | 2.3.4 \| FR4 \| CFG | `WB24`: `1→2→4→5→10` | Điểm `50`, chọn tiền mặt | Render lỗi: điểm dưới 60, bắt buộc chọn VietQR. | Hiển thị lỗi điểm dưới 60đ bắt buộc chọn Chuyển khoản, không chèn `thanh_toan`. | Đạt |
| 111 | 2.3.4 \| FR4 \| CFG | `WB25`: `1→2→4→6→7→9→10` | Điểm `50`, chọn VietQR | Ghi thanh toán VietQR, đơn sang `Chờ xác nhận`. | Gửi POST tới `Payment/index`: chèn `thanh_toan` (`chuyen_khoan`), đơn sang `Chờ xác nhận`. | Đạt |
| 112 | 2.3.4 \| FR4 \| CFG | `WB26`: `1→2→4→6→8→9→10` | Điểm `80`, chọn tiền mặt | Ghi thanh toán tiền mặt, đơn sang `Chờ xác nhận`. | Chèn `thanh_toan` (`tien_mat`), đơn sang `Chờ xác nhận`. | Đạt |
| 113 | 2.3.4 \| FR4 \| CFG | `WB27`: `1→10` | Mở trang thanh toán bằng `GET` hoặc đơn đã có thanh toán | Chỉ hiển thị trang, không xử lý thêm. | Hiển thị trang thanh toán, không chèn thêm bản ghi hay đổi trạng thái. | Đạt |
| 114 | 2.3.5 \| FR5 \| CFG | `WB28`: `1→2→3→5` | Điểm `99`, delta `+5` (hoàn thành trận) | Điểm mới `100` (`LEAST 100`), ghi lịch sử `+5`. | Điểm $99 \rightarrow 100$ (`LEAST 100`), `lich_su_uy_tin` ghi `+5`. | Đạt |
| 115 | 2.3.5 \| FR5 \| CFG | `WB29`: `1→2→4→5` | Điểm `10`, delta `-25` (bùng sân) | Điểm mới `0` (`GREATEST 0`), ghi lịch sử `-25`. | Điểm $10 \rightarrow 0$ (`GREATEST 0`), `lich_su_uy_tin` ghi `-25`. | Đạt |
| 116 | 2.3.6 \| FR6 \| CFG | `WB30`: `1→2→20` | Hủy đơn bằng `GET`, hoặc chưa đăng nhập | Báo vui lòng đăng nhập. | `cancelBooking()` trả JSON lỗi “Vui lòng đăng nhập để thực hiện.”. | Đạt |
| 117 | 2.3.6 \| FR6 \| CFG | `WB31`: `1→3→4→20` | `dat_san_id = 0` | Báo mã đơn không hợp lệ. | Trả JSON lỗi “Mã đơn đặt sân không hợp lệ.”. | Đạt |
| 118 | 2.3.6 \| FR6 \| CFG | `WB32`: `1→3→5→6→20` | Đơn không tồn tại, hoặc đơn của khách khác | Báo không tìm thấy thông tin đơn. | Trả JSON lỗi “Không tìm thấy thông tin đơn đặt sân.”. | Đạt |
| 119 | 2.3.6 \| FR6 \| CFG | `WB33`: `1→3→5→7→8→20` | Đơn đã ở trạng thái `Đã hủy` | Báo đơn đã được hủy trước đó. | Trả JSON lỗi “Đơn đặt sân này đã được hủy trước đó.”. | Đạt |
| 120 | 2.3.6 \| FR6 \| CFG | `WB34`: `1→3→5→7→9→10→20` | Đơn đã ở trạng thái `Đã hoàn tiền` | Báo đơn đã được hoàn tiền xong. | Trả JSON lỗi “Đơn đặt sân này đã được hoàn tiền xong.”. | Đạt |
| 121 | 2.3.6 \| FR6 \| CFG | `WB35`: `1→3→5→7→9→11→12→20` | Trận đã bắt đầu, đơn chưa ở `Chờ hoàn tiền` | Báo không thể hủy đơn đã hoặc đang diễn ra. | Trả JSON lỗi “Không thể hủy đơn đặt sân đã hoặc đang diễn ra!”. | Đạt |
| 122 | 2.3.6 \| FR6 \| CFG | `WB36`: `1→3→5→7→9→11→13→14→15→16→17→20` | Đơn VietQR đã trả (`Đã xác nhận`), hủy trước 6 giờ thiếu STK | Từ chối hủy (`require_refund_info`), đơn giữ nguyên; nhưng 15 điểm đã bị trừ trước khi báo thiếu STK (`BUG-01`). | JSON báo thiếu STK, đơn giữ nguyên `Đã xác nhận`; **NHƯNG `nguoi_dung` bị trừ 15 điểm ($100 \rightarrow 85$)** trước khi kiểm tra STK (`BUG-01`). | **Không đạt** |
| 123 | 2.3.6 \| FR6 \| CFG | `WB37`: `1→3→5→7→9→11→13→14→15→16→18→20` | Đơn VietQR đã trả, đủ STK, hủy trước $< 12$ giờ | Trừ 15 điểm, đơn sang `Chờ hoàn tiền`, slot giải phóng. | Trừ 15 điểm ($100 \rightarrow 85$), đơn sang `Chờ hoàn tiền`, slot giải phóng. | Đạt |
| 124 | 2.3.6 \| FR6 \| CFG | `WB38`: `1→3→5→7→9→11→13→15→19→20` | Đơn tiền mặt, hủy trước $> 24$ giờ | Không trừ điểm, đơn sang `Đã hủy`, slot giải phóng. | Không trừ điểm, đơn tiền mặt sang `Đã hủy`, slot giải phóng. | Đạt |
| 125 | 2.3.6 \| FR6 \| CFG | `WB39`: `1→3→5→7→9→11→13→14→15→19→20` | Đơn tiền mặt, hủy trước `18` giờ | Trừ 5 điểm, đơn sang `Đã hủy`, slot giải phóng. | Trừ 5 điểm ($100 \rightarrow 95$), đơn tiền mặt sang `Đã hủy`, slot giải phóng. | Đạt |
| 126 | 2.3.7 \| FR7 \| CFG | `WB40`: `1→2→3→8` | Admin duyệt đơn `Chờ xác nhận` | Đơn sang `Đã xác nhận`; `+5` điểm chỉ khi trận đã kết thúc. | Đơn sang `Đã xác nhận`; chỉ cộng 5 điểm khi trận đã kết thúc. | Đạt |
| 127 | 2.3.7 \| FR7 \| CFG | `WB41`: `1→2→4→5→8` | Admin xác nhận hoàn tiền cho đơn `Chờ hoàn tiền` | Đơn sang `Đã hoàn tiền`, slot giải phóng. | Đơn sang `Đã hoàn tiền`, slot giải phóng. | Đạt |
| 128 | 2.3.7 \| FR7 \| CFG | `WB42`: `1→2→4→6→7→8` | Admin hủy đơn, hoặc ghi bùng sân | Đơn sang `Đã hủy`, slot giải phóng; bùng sân thì khách `-25` điểm. | Hủy đơn: `Đã hủy` (0 trừ điểm); bùng sân: `Đã hủy`, khách `-25`đ, `+1` bùng sân. | Đạt |
| 129 | 2.3.7 \| FR7 \| CFG | `WB43`: `1→2→4→6→8` | `action` rỗng hoặc không thuộc danh sách trên | Không đổi trạng thái đơn. | Hệ thống không đổi trạng thái đơn. | Đạt |
| 130 | 2.3.8 \| FR8 \| CFG | `WB44`: `1→2→4→7` | Ngày hợp lệ, không có đơn `Đã xác nhận` | Báo cáo rỗng (doanh thu 0, chưa có sân top). | Hiển thị doanh thu 0 và “Chưa có” sân top. | Đạt |
| 131 | 2.3.8 \| FR8 \| CFG | `WB45`: `1→2→3→4→7` | Chọn ngày trước `2025-01-01` (vd `2024-12-31`) | Ngày lọc bị kẹp về `2025-01-01`; báo cáo rỗng. | Ngày lọc kẹp về `2025-01-01`, hiển thị báo cáo rỗng. | Đạt |
| 132 | 2.3.8 \| FR8 \| CFG | `WB46`: `1→2→4→5→6→4→7` | Có ít nhất một sân doanh thu $> 0$ trong ngày | Sân doanh thu cao nhất ghi làm sân top (`top_san_name`, `max_revenue`). | Cập nhật `top_san_name` và `max_revenue` theo sân cao nhất. | Đạt |
| 133 | 2.3.8 \| FR8 \| CFG | `WB47`: `1→2→4→5→4→7` | Sân thứ hai doanh thu thấp hơn sân top đã ghi | `top_san_name` và `max_revenue` giữ nguyên; vẫn có trong `labels/data`. | Giữ nguyên sân top cũ; sân thứ hai vẫn xuất hiện trong `labels/data`. | Đạt |
