# 🧪 Bộ Tài Liệu & Kịch Bản Kiểm Thử Phần Mềm Toàn Diện (Full Software Testing Suite)

> Hệ thống kiểm thử tự động, tải đồng thời, API và an ninh mạng bao phủ **100% chức năng & thuật toán cốt lõi** cho dự án **Quản Lý Đặt Sân Bóng Đá Phủi Đà Nẵng** (Mô hình Pure MVC Thuần - PHP 8.2 + MySQL + Vanilla JS + Modern Modular CSS).

---

## 📋 DANH SÁCH 8 CHỨC NĂNG TRỌNG TÂM (CHƯƠNG 2: FR1–FR8)

| Mã | Tên chức năng | Phạm vi kiểm thử Chương 2 |
| :---: | :--- | :--- |
| **FR1** | Đăng ký / Đăng nhập / Đăng xuất | BVA (11) + DT (9) + CFG `register()` (12) = **32 ca** |
| **FR2** | Đặt sân và Chống đặt trùng | BVA (8) + DT (6) + CFG `bookWithLock()` (5) = **19 ca** |
| **FR3** | Ghép sân 5 và 7 | DT (4) + CFG `checkCompoundPitchConflict()` (5) = **9 ca** |
| **FR4** | Thanh toán Tiền mặt và VietQR | BVA (5) + DT (5) + CFG chọn phương thức (5) = **15 ca** |
| **FR5** | Điểm uy tín và Chế tài bùng sân | BVA (7) + DT (4) + CFG `updateReputation()` (2) = **13 ca** |
| **FR6** | Hủy đơn và Hoàn tiền | BVA (8) + DT (5) + CFG `cancelBooking()` (10) = **23 ca** |
| **FR7** | ADM Quản lý Đặt sân & Hoàn tiền | DT (6) + CFG `capnhat.php` (4) = **10 ca** |
| **FR8** | ADM Báo cáo Doanh thu và Thống kê | BVA (3) + DT (5) + CFG báo cáo ngày (4) = **12 ca** |

> *(Tổng cộng Chương 2: **133 ca kiểm thử** = 42 BVA [20 2P + 22 3P] + 44 luật Bảng quyết định + 47 đường cơ sở `WB01–WB47`; kết quả thực thi thủ công: **132 Đạt / 1 Không đạt [`WB36` — `BUG-01`]**, tỷ lệ **99.2%**. Các chức năng phụ trợ như Tìm kiếm/lọc sân, Xem lịch sơ đồ 2D, Quản lý sân/khung giờ/người dùng đóng vai trò bước chuẩn bị hoặc kiểm thử tự động mở rộng trong bộ công cụ bên dưới).*

---

## 📝 KỊCH BẢN KIỂM THỬ 8 CHỨC NĂNG (FR1–FR8)

- **FR1 — Đăng ký / Đăng nhập / Đăng xuất:** Kiểm tra dữ liệu đầu vào (tên đăng nhập 3–30 ký tự, mật khẩu $\ge 6$ ký tự, họ tên $\le 100$ ký tự, SĐT 10 chữ số đầu `03/05/07/08/09`, email hợp lệ), chống trùng tên/email/SĐT; đăng nhập phân biệt chính xác hoa/thường (`testuser` khác `TESTUSER`), chặn tài khoản `banned`, khóa tạm sau 5 lần sai trong 15 phút (`RateLimiter`), và hủy phiên hoàn toàn khi đăng xuất.
- **FR2 — Đặt sân và Chống đặt trùng:** Kiểm tra 4 chốt chặn trong `DatSan::bookWithLock()` (điểm uy tín $\ge 40$, ngày đặt $\ge$ hôm nay và $\ge$ `2025-01-01`, khung giờ tồn tại, khoảng đệm chuẩn bị sân $> 300$ giây); cơ chế giữ chỗ 10 phút (`600` giây) tự hủy khi quá hạn và giải phóng `dat_san_slots` (`released`); khóa dòng `SELECT ... FOR UPDATE` + `UNIQUE KEY unique_active_slot (active_key)` khi 2 phiên đặt trùng slot.
- **FR3 — Ghép sân 5 và 7:** Kiểm thử trên sân ghép đa năng (vd: `KING SPORT`, `san_id=9`, `quy_tac_ghep=2`, sân 7 hiển thị `Sân 7.1 (A+B)`): đặt sân 7 thành công khi cả hai sân con `A` và `B` trống và khóa chéo cả hai; từ chối nếu 1 trong 2 sân con bận, hoặc nếu sân 7 đã đặt thì chặn đặt lẻ `A`/`B`.
- **FR4 — Thanh toán Tiền mặt và VietQR:** Điểm $\ge 60$ được chọn tiền mặt hoặc VietQR, điểm `40–59` khóa tiền mặt chỉ cho VietQR; kiểm tra sinh QR nội dung `DATSAN <id>` bằng đúng giá 1 slot (100% giá slot theo `khung_gio`), webhook chỉ xác nhận khi số tiền chuyển $\ge$ giá slot và xử lý lũy đẳng nếu gửi lại.
- **FR5 — Điểm uy tín và Chế tài bùng sân:** Thang điểm `[0, 100]` (trần `LEAST(100, ...)`, sàn `GREATEST(0, ...)`): hoàn thành trận `+5` (qua `capnhat.php` khi trận đã kết thúc hoặc tự động qua `User::syncCompletedMatches()`), đánh giá 1–5 sao `+2` (chỉ lần đầu), bùng sân `-25` (admin ghi thủ công); điểm `< 40` chặn đặt sân, `< 60` khóa tiền mặt.
- **FR6 — Hủy đơn và Hoàn tiền:** Kiểm tra mức phạt theo mốc giờ trước trận (`> 24h`: `0đ`; `12h–24h` kể cả đúng `12:00:00` và `24:00:00`: `-5đ`; `< 12h`: `-15đ`); đơn VietQR đã trả chuyển `Chờ hoàn tiền` (từ chối nếu thiếu thông tin STK hoàn tiền), đơn tiền mặt chuyển `Đã hủy`, giải phóng slot `released`; cron 2 phút (`scripts/cron_cleanup_slots.php`) tự chuyển đơn VietQR `Chờ xác nhận` quá giờ đá sang `Chờ hoàn tiền`. Ghi nhận `BUG-01` tại `WB36` (`cancelBooking()` trừ điểm trước khi kiểm tra thiếu STK).
- **FR7 — ADM Quản lý Đặt sân & Hoàn tiền:** Kiểm tra phân quyền admin (khách thường bị chuyển hướng về trang chủ), rẽ nhánh `$action` trong `admin/datsan/capnhat.php` (`xacnhan`, `thutien_mat`, `hoantien_xong`, `huy`, `khach_bung_san`) và duyệt/hủy hàng loạt; ghi nhận `BUG-04` khi hủy đơn lẻ `?action=huy` đưa thẳng đơn VietQR đã trả về `Đã hủy` thay vì `Chờ hoàn tiền`.
- **FR8 — ADM Báo cáo Doanh thu và Thống kê:** Kiểm tra Trang Tổng quan (biểu đồ 7 ngày gần nhất `today - 6` đến `today` từ `DoanhThu.php`, chỉ tính đơn `Đã xác nhận` và `deleted_at IS NULL`), trang Báo cáo Doanh thu lọc theo 1 ngày (`min="2025-01-01"`), nhánh giá sân 7 (`gia_tien_san_7 > 0` thì lấy giá sân 7, ngược lại lấy `gia_tien`), và xuất Excel `.xls`; ghi nhận `BUG-02` (`admin/doanhthu/index.php` và `chitiet.php` thiếu `deleted_at IS NULL`) và `BUG-03` (`xuat_excel.php` thiếu `> 0` cho `gia_tien_san_7`).

---

## 🏗️ Tổng Quan 6 Công Cụ Kiểm Thử Trong Thư Mục `tester/`

```text
tester/
├── README.md                                  # Hướng dẫn tổng hợp & quy trình thực thi
├── MA_TRAN_133_TEST_CASES.md                  # 📊 Bảng ma trận truy vết 133 ca kiểm thử Chương 2 (FR1–FR8)
├── 01_unit_test/                              # 🟢 TOOL 1: PHPUnit (88 Tests - 232 Assertions - 100% Pass)
│   ├── BoundaryAndSecurityTest.php            # 10 Tests: Giá trị biên BVA, BCRYPT, đăng nhập phân biệt hoa/thường BINARY
│   ├── CancellationPenaltyCalculationTest.php # 8 Tests: Thuật toán phạt điểm uy tín, hoàn tiền, format thông báo phạt
│   ├── CompoundPitchLockTest.php              # 8 Tests: Thuật toán ghép sân 5 & 7, khóa chéo đa năng hai chiều (san_con_khoa)
│   ├── CsrfTest.php                           # 8 Tests: Sinh & xác thực Anti-CSRF Token 64-hex, ngoại lệ Webhook SePAY
│   ├── HoldTimerAndBookingStatusTest.php      # 10 Tests: Bộ đếm 10 phút, tự động giải phóng slot CSDL dat_san_slots, stale refund
│   ├── InputValidationAndSanitizationTest.php # 8 Tests: SĐT VN, Email, ngày >= 2025, lọc XSS, validate đuôi ảnh upload
│   ├── PricingCalculationTest.php             # 6 Tests: Quy tắc tính giá sân 5, sân 7 ghép, định dạng VND, fallback 1.6x
│   ├── ReputationPolicyTest.php               # 8 Tests: Điểm uy tín [0, 100], khóa tiền mặt (<60đ), khóa đặt (<40đ), VIP tier
│   ├── VietQRFormatTest.php                   # 8 Tests: Chuẩn hóa VietQR MB Bank, SePAY Webhook regex DATSAN <id>, Bearer Token
│   ├── NotificationSystemTest.php             # 7 Tests: Hệ thống chuông thông báo, time-ago thân thiện, sanitize nội dung
│   ├── LeadTimeBufferTest.php                 # 7 Tests: Khoảng đệm 5 phút chuẩn bị sân (slot_start_time <= time() + 300)
│   └── phpunit.phar                           # File thực thi độc lập PHPUnit 10.5
├── 02_api_test/                               # 🟠 TOOL 2: Postman & Newman (25 Requests - 34 Assertions - 100% Pass)
│   ├── QuanLySanBong_API.postman_collection.json # 6 Phân hệ: Auth, Discovery, Booking, Checkout, User, Admin
│   ├── QuanLySanBong.postman_environment.json    # Môi trường cấu hình Local host, user, admin credentials
│   └── README.md                              # Hướng dẫn chạy CLI qua Newman hoặc Postman Desktop
├── 03_e2e_ui_test/                            # 🔵 TOOL 3: Playwright E2E UI (12 Flow Scenarios - 100% Pass)
│   ├── booking.spec.js                        # Kịch bản E2E kiểm tra toàn bộ luồng Client & Admin, đặt sân & copy STK
│   └── playwright-report/                     # Báo cáo HTML trực quan, screenshots và traces
├── 04_load_concurrency_test/                  # 🟣 TOOL 4: Apache JMeter (3 Load & Concurrency Plans)
│   ├── RaceCondition_Booking_Test.jmx         # 50 users tranh đặt cùng 1 slot (SELECT ... FOR UPDATE)
│   ├── 02_CompoundPitch_Conflict_Test.jmx     # Tranh chấp đồng thời Sân 7 ghép vs Sân con lẻ A
│   ├── 03_HighConcurrency_ReadSearch_Test.jmx # Tải đọc cao độ 200 CCU tìm kiếm debounce & bảng giá
│   ├── run_jmeter_test.bat                    # Script chạy 1 chạm tự động tạo báo cáo HTML Dashboard
│   ├── test_users_data.csv                    # Dữ liệu tài khoản tham số hóa (Parameterized Data)
│   └── README.md                              # Hướng dẫn chạy JMeter Non-GUI mode & phân tích biểu đồ
└── 05_security_test/                          # 🔴 TOOL 5: OWASP ZAP & Automated Auditor (9 Chốt Chặn - 100% Pass)
    ├── security_audit_runner.php              # Script PHP kiểm thử tự động 9/9 lỗ hổng an ninh mạng (OWASP Top 10)
    ├── quanlysanbong.context                  # File cấu hình Context nhập sẵn cho phần mềm OWASP ZAP GUI
    └── README.md                              # Báo cáo phân tích DAST, CVE và hướng dẫn quét bảo mật
└── 06_code_coverage/                          # 🟡 TOOL 6: Code Coverage Runner (ISTQB Statement & Branch Coverage)
    ├── coverage_runner.php                    # Đo độ bao phủ dòng lệnh & nhánh rẽ (4 nhánh phạt hủy FR6 + 6 mô-đun lõi)
    └── report/index.html                      # Báo cáo HTML trực quan tỷ lệ bao phủ mã nguồn (92.9% tổng hệ thống)
```

---

## ⚡ Bảng Lệnh Terminal Chạy Nhanh Toàn Bộ Test Suite (NPM Scripts)

Toàn bộ các công cụ đã được tích hợp thành lệnh npm một chạm trong file `package.json`:

| Lệnh Terminal | Công cụ kiểm thử | Số ca kiểm thử | Kết quả bảo đảm |
| :--- | :--- | :---: | :---: |
| `npm run test:unit` | **PHPUnit 10.5** (Unit Test / Hộp trắng) | 88 tests / 232 assertions | ✅ **100% Passed (0.3s)** |
| `npm run test:api` | **Newman CLI** (API & Tích hợp) | 25 requests / 34 assertions | ✅ **100% Passed (8.3s)** |
| `npm run test:e2e` | **Playwright** (E2E UI Headless) | 12 kịch bản luồng | ✅ **100% Passed (34.3s)** |
| `npm run test:e2e:headed` | **Playwright** (Giao diện trực quan Chromium) | 12 kịch bản luồng | ✅ **100% Passed** |
| `npm run test:report` | **Playwright Report** (Xem báo cáo HTML & Trace) | - | 📊 **Mở trình duyệt báo cáo** |
| `npm run test:security` | **Automated Auditor** (9 Chốt bảo mật OWASP) | 9 chốt an toàn | ✅ **9/9 Passed (100% An toàn)** |
| `npm run test:coverage` | **Code Coverage Runner** (Độ bao phủ nhánh/lệnh) | 6 mô-đun cốt lõi | 📊 **92.9% Tổng / 100% FR6 Penalty** |
| `npm run test:all` | **Chạy liên hoàn cả 4 bộ test tự động** | Toàn bộ hệ thống | ✅ **Bảo đảm 100% Pass** |

---

## 📋 Hướng Dẫn Chi Tiết Từng Công Cụ

### 1️⃣ Tool 1: Unit Test (Kiểm thử Hộp Trắng - PHPUnit)
Bao phủ toàn bộ các thuật toán cốt lõi, công thức giá, phân tích giá trị biên (BVA) và bảo mật mật khẩu:
```bash
npm run test:unit
```
*11 Nhóm Kiểm Thử Hộp Trắng Bao Phủ Các Chức Năng Cốt Lõi (FR1–FR8 & Mở rộng):*
1. **Khóa chéo ghép sân 5 và 7:** Thuật toán chống xung đột hai chiều (`CompoundPitchLockTest.php`, 8 tests).
2. **Bộ đếm giữ chỗ 10 phút & Tự động hủy:** Giải phóng slot CSDL `dat_san_slots` sang `released` (`HoldTimerAndBookingStatusTest.php`, 10 tests).
3. **Bảng phạt điểm uy tín & Hoàn tiền:** Thuật toán phạt $>24$h, $12-24$h, $<12$h, bùng sân (`CancellationPenaltyCalculationTest.php`, 8 tests).
4. **Phân tích giá trị biên BVA & An toàn:** Mốc 24h, 12h, ca đá tối muộn, đăng nhập phân biệt hoa/thường BINARY (`BoundaryAndSecurityTest.php`, 10 tests).
5. **Khoảng đệm 5 phút chuẩn bị sân:** Chặn đặt khung giờ trong quá khứ hoặc dưới 5 phút (`LeadTimeBufferTest.php`, 7 tests).
6. **Hệ thống Chuông thông báo đồng bộ:** Unread badge, định dạng time-ago, sanitize HTML (`NotificationSystemTest.php`, 7 tests).
7. **Chính sách Điểm uy tín:** Kẹp biên $[0, 100]$, khóa tiền mặt ($<60$đ), khóa đặt sân ($<40$đ), VIP tier (`ReputationPolicyTest.php`, 8 tests).
8. **Thanh toán VietQR & Webhook SePAY:** Chuẩn hóa Napas 247, regex mã đơn `DATSAN <id>`, xác thực Token (`VietQRFormatTest.php`, 8 tests).
9. **Quy tắc tính giá linh hoạt:** Đơn giá sân 5, sân 7 ghép, hệ số 1.6x fallback, định dạng VNĐ (`PricingCalculationTest.php`, 6 tests).
10. **Lọc dữ liệu đầu vào & Anti-CSRF:** Token 64-hex, ngoại lệ Webhook SePAY, regex SĐT/Email, ngày $\ge$ 2025, đuôi ảnh upload (`CsrfTest.php` 8 tests, `InputValidationAndSanitizationTest.php` 8 tests).

---

### 2️⃣ Tool 2: API & Integration Test (Postman / Newman)
Kiểm thử 25 endpoints xuyên suốt 6 phân hệ Client & Admin có kèm trích xuất biến động (Chained State Flow) và kiểm thử âm tính (Negative Testing):
```bash
npm run test:api
```
*Các nội dung đã kiểm thử:*
1. Khởi tạo phiên, trích xuất CSRF Token từ thẻ meta.
2. Chặn truy cập trang đặt sân khi chưa đăng nhập (Redirect 302).
3. Đăng nhập tài khoản Khách hàng (`testuser`) và xác lập cookie `PHPSESSID`.
4. Đăng nhập thất bại khi sai mật khẩu và hiển thị cảnh báo.
5. Chặn request POST khi thiếu hoặc sai CSRF Token (Trả về mã HTTP 403 Forbidden).
6. Tải trang chủ danh sách sân bóng (`san-bong-container`).
7. Tìm kiếm thời gian thực Debounce theo từ khóa ("Nam Cao").
8. Lọc sân theo quy mô (Sân 5 / Sân 7) và khoảng giá.
9. Lấy ma trận lịch sân bóng qua AJAX (`getSchedule`).
10. Kiểm tra slot sân 7 ghép (`mode=san_7`).
11. Gửi đơn đặt sân tạo booking mới và trích xuất động `latest_booking_id`.
12. Xem trang thanh toán kèm bộ đếm giữ chỗ 10 phút với `latest_booking_id`.
13. Xác nhận chọn phương thức thanh toán VietQR.
14. Kiểm thử âm tính: Truyền `dat_san_id = -1` xử lý an toàn không gây crash 500.
15. Xem lịch sử đặt sân của người dùng.
16. Xem hồ sơ cá nhân và bảng Điểm Uy Tín.
17. Lấy danh sách thông báo qua AJAX (`getLatest`).
18. Gửi đánh giá sao sân bóng và cộng điểm uy tín (`Review/submit`).
19. Đăng nhập Quản trị viên (`admin15`).
20. KPI Dashboard và biểu đồ doanh thu Admin.
21. Quản lý đặt sân: Lọc đơn theo trạng thái (Chờ xác nhận, Đã duyệt).
22. Danh sách sân bóng và cấu hình ghép sân 5 và 7.
23. Quản lý khung giờ và bảng giá sân.
24. Quản lý khách hàng và can thiệp điểm uy tín (`admin/user/index.php`).

---

### 3️⃣ Tool 3: E2E UI Test (Playwright)
Mô phỏng 100% thao tác thực tế của người dùng trên trình duyệt Chromium:
```bash
npm run test:e2e
```
*12 Kịch bản kiểm thử luồng giao diện:*
- `TC01`: Trang chủ tải thành công, hiển thị header, menu điều hướng và danh sách sân bóng.
- `TC02`: Đăng nhập thất bại khi nhập sai mật khẩu (Báo lỗi đỏ).
- `TC03`: Đăng nhập thành công với tài khoản khách hàng `testuser`.
- `TC04`: Xem ma trận lịch đặt sân bóng, chọn ngày và kiểm tra ô giờ.
- `TC05`: Tìm kiếm thời gian thực (Debounce Search) & mở drawer bộ lọc giá/loại sân.
- `TC06`: Kiểm tra trang Hồ sơ cá nhân (Profile) & Thang đo Điểm Uy Tín.
- `TC07`: Kiểm tra trang Lịch sử đặt sân & Phân loại trạng thái (Tất cả / Chờ duyệt / Đã hủy).
- `TC08`: Đăng nhập Quản trị viên & kiểm tra KPI Dashboard, sidebar admin.
- `TC09`: Quản lý đặt sân phía Admin & duyệt đơn trực quan.
- `TC10`: Đăng xuất an toàn và làm mới phiên làm việc (Session Invalidation).
- `TC11`: **Luồng Đặt Sân Trực Tuyến & Chuyển Sang Trang Thanh Toán Giữ Chỗ (Click sơ đồ 2D -> Chọn sân con A -> Đặt ngay -> Mở trang thanh toán giữ chỗ 10 phút)**.
- `TC12`: **Kiểm tra tương tác chọn phương thức thanh toán QR chuyển khoản & Phản hồi nút sao chép STK VietQR (Icon đổi thành checkmark)**.

---

### 4️⃣ Tool 4: Concurrency & Load Test (Apache JMeter)
Kiểm tra khả năng chịu tải và triệt tiêu Race Condition:
- Kịch bản 1 (`RaceCondition_Booking_Test.jmx`): 50 users tranh đặt cùng 1 slot sân con trong cùng 1 tích tắc. Kết quả: Duy nhất 1 đơn thành công, 49 đơn nhận thông báo xung đột.
- Kịch bản 2 (`02_CompoundPitch_Conflict_Test.jmx`): Tranh chấp giữa Sân 7 ghép và Sân 5 thành phần lẻ A. Kết quả: Khi sân 7 đặt thành công, toàn bộ sân 5 thành phần tự động bị khóa chéo.
- Kịch bản 3 (`03_HighConcurrency_ReadSearch_Test.jmx`): 200 CCU tải đọc tìm kiếm debounce và xem lịch AJAX liên tục. Kết quả: 0% lỗi, phản hồi trung bình $< 200$ms.

*Cách chạy:* Chạy file `run_jmeter_test.bat` bằng cách nhấp đúp chuột, hoặc chạy lệnh:
```bash
jmeter -n -t tester/04_load_concurrency_test/RaceCondition_Booking_Test.jmx -l tester/04_load_concurrency_test/results_race.jtl
```

---

### 5️⃣ Tool 5: Security Testing (OWASP ZAP & Automated Auditor)
Kiểm tra an toàn thông tin chuyên sâu theo danh mục OWASP Top 10:
```bash
npm run test:security
```
*9 Chốt chặn an ninh mạng được kiểm thử tự động:*
1. **[SEC-01] SQL Injection**: Prepared Statements tham số hóa 100%, triệt tiêu SQLi trên mọi trường form và query string.
2. **[SEC-02] Cross-Site Scripting (XSS)**: Hàm `htmlspecialchars()` và bộ lọc Router loại bỏ payload script nguy hiểm.
3. **[SEC-03] Anti-CSRF Token**: Toàn bộ form POST bắt buộc token 64-hex hợp lệ; từ chối với HTTP 403 Forbidden nếu thiếu.
4. **[SEC-04] Broken Authentication & RBAC**: Chặn khách vãng lai và tài khoản người dùng thường truy cập trái phép phân hệ Quản trị (`admin/`).
5. **[SEC-05] Security Response Headers**: Thiết lập đầy đủ `X-Frame-Options: SAMEORIGIN` (Chống Clickjacking), `X-Content-Type-Options: nosniff`, `Referrer-Policy` và `Content-Security-Policy`.
6. **[SEC-06] Session Security**: Cờ `HttpOnly: true` và `SameSite: Lax` bảo vệ cookie phiên `PHPSESSID` khỏi tấn công đánh cắp phiên qua JavaScript.
7. **[SEC-07] Information Disclosure**: Ẩn header `X-Powered-By` che giấu phiên bản PHP của máy chủ.
8. **[SEC-08] Insecure Direct Object Reference (IDOR)**: Kiểm tra quyền sở hữu `WHERE dat_san_id = ? AND nguoi_dung_id = ?`, chặn truy cập trái phép hóa đơn/đơn đặt sân của người dùng khác.
9. **[SEC-09] Malicious File Upload Prevention**: Chặn tải lên file webshell PHP giả danh ảnh đại diện (`webshell.php.png`), kiểm tra nghiêm ngặt phần mở rộng, MIME type và hàm `getimagesize`.

*File cấu hình OWASP ZAP GUI:* Nhập file `tester/05_security_test/quanlysanbong.context` vào OWASP ZAP để tự động nhận diện URL đăng nhập và loại trừ các endpoint đăng xuất khi quét tự động.
