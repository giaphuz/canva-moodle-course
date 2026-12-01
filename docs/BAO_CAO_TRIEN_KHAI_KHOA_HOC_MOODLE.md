# Báo cáo triển khai (bản trên GitHub: đã che mật khẩu): Khóa học "Canva Thực Chiến" trên Moodle 5.3.1

Người thực hiện: Claude (trợ lý AI), làm tự động trong đêm 28/11/2026 theo yêu cầu của bạn.

---

## 1. Kết quả nhanh (đọc phần này trước)

| Hạng mục | Kết quả |
|---|---|
| Đường dẫn khóa học | **http://moodle.local/course/view.php?id=5** |
| Tên khóa / mã | Canva Thực Chiến: Từ mẫu có sẵn đến sản phẩm của riêng bạn · `CANVA-EDTECH-01` |
| Danh mục | CLB EdTech Bách Khoa (danh mục mới) |
| Trạng thái | Đã dựng xong, chạy script không còn bước lỗi; đã kiểm tra bằng script và xem trước giao diện |
| Sao lưu trước khi làm | `moodle-build/backup/moodle_db_truoc_khi_dung_khoa_hoc.sql` (toàn bộ database lúc 04:32) |
| Sao lưu khóa học | `moodle-build/backup/sao_lưu-moodle2-course-5-CANVA-EDTECH-01-....mbz` (khôi phục được trên Moodle khác) |
| Dữ liệu có sẵn | Không xóa hay sửa khóa học, người dùng, cấu hình site, theme có sẵn |
| Thanh toán, phần mềm | Không thanh toán, không đổi cấu hình WampServer, PHP, MySQL |
| Plugin (cập nhật sau khi bạn cho phép) | Đã cài 6 plugin chính thức và cấu hình cho khóa học: xem **mục 10** |

---

## 2. Khóa học trông như thế nào

```
Canva Thực Chiến  (khối bên phải: Bảng xếp hạng game · Huy hiệu mới nhất · Tình trạng hoàn thành)
│
├─ BẮT ĐẦU TẠI ĐÂY (mở ngay)
│   ├─ Banner chào mừng + thứ tự bắt đầu
│   ├─ ① Hướng dẫn học tập và lộ trình (trang: mục tiêu chương trình, lộ trình, khung 4C, 6 bước học nghề)
│   ├─ ② V1. Video mở đầu khóa (khung chờ video)
│   ├─ ③ Khảo sát đầu khóa (Feedback, 5 câu: phân tích người học)
│   ├─ Diễn đàn Hỏi đáp · Phòng tranh (diễn đàn dạng blog để khoe sản phẩm, góp ý chéo)
│   └─ ④ Bài tự kiểm tra đầu vào (SCORM, chấm điểm, ngưỡng 70)
│
├─ MODULE 0 · Nền tảng (mở ngay; khuyên học nếu đầu vào < 70)
│   ├─ Bài 0.1 (subsection): Trang học · Kiểm tra nhanh · Nộp sản phẩm
│   └─ Bài 0.2: Trang học · Phòng lab 4 nguyên tắc nhìn (SCORM mô phỏng) · Kiểm tra nhanh · Nộp sản phẩm
│
├─ MODULE 1 · Poster và bài đăng   🔒 mở khi: đầu vào ≥ 70%  HOẶC  (xong kiểm tra 0.2 VÀ phòng lab)
│   └─ Bài 1.1 · 1.2 · 1.3 · 1.4 (mỗi bài: Trang học · Kiểm tra nhanh · Nộp sản phẩm)
│
├─ MODULE 2 · Slide thuyết trình   🔒 mở khi xong kiểm tra 1.4
│   └─ Bài 2.1 · 2.2
│
├─ MODULE 3 · CV và infographic    🔒 mở khi xong kiểm tra 2.2
│   ├─ Bài 3.1 · 3.2
│   └─ Game ôn tập: Thám tử thiết kế (SCORM, điểm lên Bảng xếp hạng)
│
├─ THỬ THÁCH CUỐI KHÓA             🔒 mở khi xong kiểm tra 3.2
│   ├─ V4. Hướng dẫn thử thách + đề bài + bảng tiêu chí + checklist
│   ├─ Nộp thử thách: infographic (Assignment, chấm bằng Rubric 4 tiêu chí, đạt từ 70, được nộp lại đến khi đạt)
│   └─ Khảo sát cuối khóa (Kirkpatrick mức 1, chuẩn bị mức 3)
│
└─ TÀI NGUYÊN VÀ VIDEO NGOÀI BÀI
    ├─ Từ điển Canva Việt – Anh (Glossary, 20 thuật ngữ, tự liên kết trong bài)
    ├─ V2. Chia sẻ và sao lưu · V3. Làm nhanh và làm hàng loạt
    ├─ Kho tài nguyên (Canva Creator Việt Nam, bảng màu, font, lưu ý bản quyền)
    └─ Liên kết Trung tâm trợ giúp Canva
```

Số lượng: 16 trang (Page), 10 quiz (30 câu hỏi), 11 bài nộp (Assignment), 3 gói SCORM 1.2, 10 subsection, 2 khảo sát (Feedback), 2 diễn đàn, 1 từ điển, 1 liên kết, 6 huy hiệu, 3 khối bên.

**Mỗi trang bài học** gồm: banner (module, thời lượng, mức Bloom, mức kỹ năng Dave, sản phẩm của bài) → mục tiêu viết theo cấu trúc *Sự thực hiện + Bối cảnh + Tiêu chuẩn* → **1 Kết nối** (tình huống neo + câu hỏi dừng 30 giây) → khung video có mục lục đoạn → **2 Khái niệm** (1–4 nguyên tắc + hình Trước/Sau vẽ bằng SVG) → **3 Thực hành** (phiếu hướng dẫn kỹ năng: Bước, Tiêu chuẩn, Lưu ý, ✓) → **4 Kết luận** (3 ý ghi nhớ, lỗi thường gặp, cam kết hành động, bài tiếp theo) → bảng Lesson Mapping INFO–DEMO–APPO thu gọn cho đội sản xuất.

Xem trước nội dung không cần đăng nhập: mở các file trong `moodle-build/preview/` (ví dụ `bai_1.2.html`, `scorm_game/index.html`).

---

## 3. Kiến thức sư phạm đã vận dụng như thế nào

| Khung (nguồn trong tài liệu của bạn) | Thể hiện trong khóa học trên Moodle |
|---|---|
| 3 tầng thiết kế: ID, PD, LP (TKDH tuần 12–13) | Toàn khóa theo ADDIE (cấu trúc, điều kiện, đánh giá); mỗi bài là kịch bản 4C kèm Lesson Mapping; mỗi trang có mục lục đoạn video sẵn để viết script |
| Thiết kế ngược, căn chỉnh kiến tạo (Biggs) | Mục tiêu từng bài → kiểm tra nhanh và bài nộp đúng sản phẩm đó → thử thách cuối khóa chấm bằng rubric khớp mục tiêu chương trình |
| Mục tiêu "Sự thực hiện + Bối cảnh + Tiêu chuẩn" (ED3130) | Mọi bài có mục tiêu đo được (ví dụ "đọc rõ khi thu nhỏ bằng màn hình điện thoại, đạt 3/4 tiêu chí, trong 20 phút") |
| 4C (Bowman) | 4 khối có đánh số trên mọi trang bài học; Connect có câu hỏi tương tác, Conclusion có cam kết hành động |
| Phương pháp Trình diễn + phiếu hướng dẫn (ED3130, phiếu nhóm 7) | Phiếu hướng dẫn kỹ năng Bước–Tiêu chuẩn–Lưu ý–✓ trong mọi bài |
| Học nghề nhận thức 6 bước (TKDH) | Video làm mẫu → file mẫu → Diễn đàn Hỏi đáp → câu "giải thích lựa chọn" bắt buộc khi nộp → tự chấm theo rubric → thử thách thật |
| Phân tích người học, GAP (TKDH tuần 4–5) | Khảo sát đầu khóa (vai trò, nhu cầu sản phẩm, tự đánh giá mức, nỗi lo, tài khoản Pro) |
| Chẩn đoán đầu vào, ZPD, cá nhân hóa | SCORM tự kiểm tra: ≥ 70 điểm mở thẳng Module 1, < 70 đi qua Module 0; kết quả chỉ ra nguyên tắc yếu và thao tác cần xem |
| Dreyfus | Đích Competent ghi trong mục tiêu chương trình; danh hiệu cuối game theo 5 bậc Dreyfus |
| Đánh giá đóng / nửa mở / mở (ED3130) | Đóng: quiz; nửa mở: bài nộp 0.2 sửa poster lỗi; mở: infographic chủ đề tự chọn |
| Hiệu ứng kiểm tra, phản hồi tức thì | Quiz chế độ phản hồi ngay, có giải thích cho từng đáp án, làm lại không giới hạn |
| Thuyết học tập → EdTech (TKDH tuần 2–3) | Hành vi: huy hiệu, bảng xếp hạng, thanh hoàn thành; Nhận thức: chia đoạn, ví dụ Trước/Sau, mô phỏng; Kiến tạo: Phòng tranh góp ý chéo; Nhân văn: bỏ qua Module 0, chủ đề tự chọn |
| Triết lý CTGDPT: thực học, khai phóng, dân chủ, thích ứng | Sản phẩm thật mỗi bài; chủ đề tự chọn; góp ý chéo ở Phòng tranh; bài 1.4 đổi cỡ nhiều nền tảng |
| "Tắt não, bật ChatGPT" (Phạm Hồng Quang) | Bài 2.1 yêu cầu làm tay một slide trước rồi mới dùng Magic Design, giải thích ngay trong trang |
| Kirkpatrick | Mức 1: khảo sát cuối khóa; mức 2: sổ điểm + rubric; mức 3: câu "tháng tới bạn sẽ dùng kỹ năng nào"; mức 4: báo cáo hoàn thành của Moodle |

### Đối chiếu với rubric BTL E-Learning

| Tiêu chí rubric | Đã có | Còn thiếu để đạt mức 3 |
|---|---|---|
| 1. LMS (35%) | Moodle 5.3.1 chạy ổn định, danh mục, khóa học, ảnh bìa, nhận diện màu thống nhất, điều hướng tuyến tính; **6 plugin nâng cao, theme Boost Union đã bật** (mục 10) | Tùy biến thêm Boost Union: logo, ảnh nền đăng nhập, footer |
| 2. Học liệu (35%) | 3 gói **SCORM 1.2** tự viết (chẩn đoán, mô phỏng, quiz game), 10 quiz phản hồi ngay, lộ trình có điều kiện HOẶC/VÀ, ví dụ Trước/Sau | Video thật (đang sản xuất); video tương tác H5P cần tải thư viện H5P (xem mục 6) |
| 3. Quản trị, đánh giá, tương tác (20%) | 5 vai trò demo, rubric 4 tiêu chí, gradebook, **tự ghi danh**, hoàn thành khóa học, **6 huy hiệu tự động/thủ công**, **bảng xếp hạng** (khối Kết quả hoạt động) | ~~Chứng nhận PDF~~ đã có (mục 10); email thật vẫn cần SMTP và cron |
| 4. Thuyết trình, demo (10%) | Có tài khoản theo vai và kịch bản demo (mục 5) | Slide thuyết trình |

---

## 4. Tài khoản test (chỉ dùng trên máy bạn, không phải tài khoản thật)

| Tên đăng nhập | Mật khẩu | Vai trò | Dùng để |
|---|---|---|---|
| `hv_moi` | `(đã che, xem file trên máy)` | student | Học viên mới bắt đầu: sẽ làm bài tự kiểm tra dưới 70 điểm để thấy lộ trình Module 0. |
| `hv_kha` | `(đã che, xem file trên máy)` | student | Học viên khá: làm bài tự kiểm tra từ 70 điểm để thấy Module 1 tự mở. |
| `nguoi_cham` | `(đã che, xem file trên máy)` | teacher | Giáo viên không chỉnh sửa: chấm rubric, cấp huy hiệu Xuất sắc. |
| `giang_vien` | `(đã che, xem file trên máy)` | editingteacher | Giáo viên: sửa nội dung khóa học. |
| `quan_ly` | `(đã che, xem file trên máy)` | manager | Quản lý ở cấp danh mục CLB EdTech Bách Khoa. |

Mật khẩu được tạo ngẫu nhiên khi dựng khóa học. Đổi được trong Quản trị site → Người dùng. Email là địa chỉ giả `@example.invalid`.

---

## 5. Kịch bản demo gợi ý (10 phút)

1. **Admin**: giới thiệu cấu trúc khóa học, lộ trình có khóa, khối bên, sổ điểm, huy hiệu (Quản trị khóa học → Huy hiệu).
2. **hv_moi**: vào khóa → làm Bài tự kiểm tra cố ý sai nhiều → Module 1 vẫn khóa, màn hình kết quả gợi ý học Module 0 → làm Phòng lab 4 nguyên tắc và kiểm tra nhanh 0.2 → Module 1 mở.
3. **hv_kha**: làm Bài tự kiểm tra đúng → Module 1 mở ngay (đã kiểm tra bằng script: 55 điểm thì khóa, 85 điểm thì mở).
4. **hv_kha** chơi game Thám tử thiết kế → tên lên Bảng xếp hạng.
5. **nguoi_cham**: chấm bài thử thách bằng rubric (cần học viên nộp trước) → đạt 70 thì khóa học hoàn thành, huy hiệu tự cấp; cấp thủ công huy hiệu "Thiết kế xuất sắc" khi ≥ 85.

Muốn demo được bước 5, cần một học viên đi hết các module (hoặc tạm bỏ điều kiện của section Thử thách trong lúc demo).

---

## 6. Các bước đã bỏ qua (cần bạn quyết định hoặc tự làm)

| Bước | Lý do bỏ qua | Cách làm khi bạn đồng ý |
|---|---|---|
| ~~Cài plugin~~ | **Đã làm sau khi bạn cho phép**, xem mục 10 | |
| Thư viện H5P (video tương tác, kéo thả, Image Juxtaposition) | Moodle phải tải các content type từ h5p.org | Quản trị site → H5P → Quản lý loại nội dung H5P, hoặc chạy tác vụ "Tải các loại nội dung H5P"; sau đó thêm hoạt động H5P vào từng bài |
| Đổi giao diện toàn site (tên site, màu thương hiệu, logo) | Là thay đổi cấu hình chung đang có; bạn dặn không ghi đè dữ liệu có sẵn | Quản trị site → Giao diện → Theme Boost → màu thương hiệu `#1f3a5f`; Logo; hoặc dùng Boost Union |
| Khách vào học thử bài đầu (Guest access) | Site đang bật "bắt buộc đăng nhập" (forcelogin) và tắt nút khách; đổi là đổi cấu hình bảo mật site | Bỏ forcelogin, bật nút khách, bật phương thức Khách trong khóa học |
| Email thật (thông báo huy hiệu, hoàn thành) | Chưa có SMTP; cần thông tin tài khoản email của bạn | Quản trị site → Máy chủ → Email → SMTP (ví dụ Gmail App Password) |
| Cron | Chưa thấy cron chạy (lastcronstart trống). Không tạo Task Scheduler vì là thay đổi hệ thống | Task Scheduler chạy mỗi phút: `C:\wamp64\bin\php\php8.4.15\php.exe C:\wamp64\www\moodle\admin\cli\cron.php` |
| Video bài học, link file Canva mẫu | Chưa được sản xuất | Nhúng video vào khung "Video bài học" của từng trang; thêm URL file Canva mẫu vào từng subsection |
| Đánh giá đồng đẳng bằng Workshop | Cấu hình phức tạp, cần thống nhất với nhóm; đã thay bằng Phòng tranh góp ý chéo | Thêm hoạt động Workshop vào section Thử thách, dùng 3 bài mẫu làm "example submissions" |
| Xem khóa học khi đã đăng nhập bằng trình duyệt | Quy tắc an toàn không cho mình nhập mật khẩu trên tên miền `moodle.local` | Bạn tự đăng nhập kiểm tra (mục 7) |

---

## 7. Lỗi còn tồn tại và điều chưa kiểm chứng

- **Chưa chạy SCORM bên trong Moodle bằng tài khoản học viên.** Mình đã chạy thử cả 3 gói ở chế độ xem trước (giao diện, luồng, chấm điểm đều đúng) và Moodle đã giải nén thành công cả 3 gói (SCORM_1.2, mỗi gói 1 SCO). Việc ghi điểm qua SCORM API vào sổ điểm cần bạn làm thử một lần.
- **Giao diện trang khi hiển thị trong theme Boost** chưa được xem trực tiếp (chỉ xem bản tĩnh). Trang dùng khối `<style>` riêng; Page của Moodle giữ nguyên HTML (noclean). Nếu có chỗ vỡ, sửa trong `moodle-build/templates.php` rồi dựng lại.
- **Tên nút và tính năng Canva** trong nội dung lấy theo file kế hoạch và hiểu biết của mình; đội nội dung cần kiểm tra lại trên giao diện Canva tiếng Việt hiện tại (đặc biệt phím tắt Shift + R, tên các app Typecraft, DepthText, Light Lab...).
- **Số liệu trong hình minh họa là số liệu giả** (đã ghi "số liệu minh họa").
- Sau khi kiểm tra lộ trình bằng điểm giả lập cho `hv_kha`, mình đã xóa điểm; Moodle để lại vài dòng điểm rỗng (không có giá trị), không ảnh hưởng.
- Hai lần chạy đầu bị lỗi (thiếu khai báo hằng số; sai tên hàm nhập câu hỏi GIFT ở Moodle 5.3). Mình đã sửa và xóa các khóa học dở dang do chính script tạo (id 2, 3, 4) cùng tài khoản demo đi kèm, rồi dựng lại sạch thành id 5. Vì vậy id khóa học bắt đầu từ 5.

---

## 8. Việc bạn cần làm khi thức dậy

1. Đăng nhập admin, mở **http://moodle.local/course/view.php?id=5** và lướt qua từng section.
2. Đăng nhập `hv_kha` (cửa sổ ẩn danh) và làm thử **Bài tự kiểm tra đầu vào**, kiểm tra điểm có vào Sổ điểm và Module 1 có mở không.
3. Quyết định cài plugin nào (gợi ý theo thứ tự: Boost Union → Custom certificate → Level Up XP → Completion Progress), rồi báo mình để cấu hình tiếp.
4. Bật cron (mục 6) để huy hiệu và hoàn thành khóa học xử lý đúng giờ.
5. Nhờ đội nội dung rà tên công cụ Canva trong 10 trang bài học.
6. Nếu muốn đổi nội dung: sửa `moodle-build/content.php`, chạy `cleanup.php` rồi `build.php` (xem `moodle-build/README.md`).

---

## 9. Các file đã tạo

| Đường dẫn | Nội dung |
|---|---|
| `moodle-build/content.php` | Toàn bộ nội dung khóa học (10 bài, video ngoài bài, từ điển, rubric) |
| `moodle-build/templates.php`, `svg.php` | Khuôn trang 4C và hình Trước/Sau |
| `moodle-build/scorm/` | Mã nguồn 3 gói SCORM (HTML/JS tự viết, wrapper SCORM 1.2) |
| `moodle-build/make_assets.py` | Đóng gói SCORM, tạo ảnh huy hiệu và ảnh bìa |
| `moodle-build/build.php` | Script dựng khóa học (tự dừng nếu khóa học đã tồn tại) |
| `moodle-build/cleanup.php` | Chỉ xóa khóa học `CANVA-EDTECH-01` và 5 tài khoản demo do script tạo |
| `moodle-build/verify.php`, `test_paths.php` | Kiểm tra cấu trúc và lộ trình |
| `moodle-build/out/` | Gói SCORM .zip, ảnh huy hiệu, `build_result.json` (nhật ký, id, tài khoản) |
| `moodle-build/preview/` | Bản xem trước tĩnh của trang và SCORM |
| `moodle-build/backup/` | Sao lưu database trước khi làm và file .mbz của khóa học |

---

## 10. Cập nhật: cài và cấu hình plugin (sau khi bạn cho phép)

### 10.1 Plugin đã cài

Nguồn: marketplace.moodle.com (kho plugin chính thức của Moodle). Chỉ chọn bản ghi hỗ trợ Moodle 5.3, mức stable. Mọi file đều được kiểm tra MD5 khớp với danh mục trước khi giải nén. Database đã được sao lưu trước khi cài: `moodle-build/backup/moodle_db_truoc_khi_cai_plugin.sql`.

| Plugin | Phiên bản | Dung lượng zip | Thư mục |
|---|---|---|---|
| Boost Union (theme) | v5.3-r3 | 2,1 MB | `public/theme/boost_union` |
| Custom certificate | 5.3.5 | 3,7 MB | `public/mod/customcert` |
| Level Up XP | 21.0 | 1,8 MB | `public/blocks/xp` |
| Completion Progress | 2026101200 | 0,1 MB | `public/blocks/completion_progress` |
| Checklist | 4.1.0.9 | 0,2 MB | `public/mod/checklist` |
| Interactive Video | 2.4 | 4,5 MB | `public/mod/interactivevideo` |

Cài bằng `admin/cli/upgrade.php`. PHP CLI có `max_input_vars = 2500` (bản Apache đã là 5000), nên lệnh nâng cấp được chạy kèm `-d max_input_vars=5000` cho riêng lần đó. **Không sửa file php.ini.**

### 10.2 Đã cấu hình trong khóa học

| Hạng mục | Chi tiết |
|---|---|
| 🏆 Chứng nhận hoàn thành (PDF) | Mục Thử thách. Chỉ hiện khi điểm thử thách ≥ 70; **tự cấp và tự gửi email**; có mã xác minh. Mẫu A4 ngang: tên CLB, tiêu đề, họ tên học viên, tên khóa học đầy đủ, điểm thử thách, ngày cấp, chữ ký Ban chuyên môn, mã. Bản xem trước: `moodle-build/out/cert_preview_2.pdf` |
| 🌟 Chứng nhận xuất sắc (PDF) | Tương tự, điều kiện ≥ 85, màu vàng. Bản xem trước: `moodle-build/out/cert_preview_3.pdf` |
| Level Up XP | Khối "Cấp độ thiết kế của bạn" trên trang khóa học, đã bật, **5 cấp theo thang Dreyfus**: Mới bắt đầu (0 XP) → Làm theo mẫu (120) → Tự dựng sản phẩm (300) → Có gu thiết kế (600) → Người truyền cảm hứng (1000); bảng xếp hạng bật, hiện tên |
| Completion Progress | Khối thanh tiến độ màu trên trang khóa học (tự lấy mọi hoạt động có theo dõi hoàn thành) |
| Checklist | 10 "Phiếu hướng dẫn kỹ năng" (mỗi bài một phiếu, bước → tiêu chuẩn đạt, 50 mục) + "Checklist trước khi nộp thử thách" (6 mục); hoàn thành khi đánh dấu 100% |
| Boost Union | **Đã kích hoạt cho toàn site** theo yêu cầu của bạn (theme cũ: Boost, ghi trong `moodle-build/out/theme_truoc_khi_doi.txt`). Màu thương hiệu `#1f3a5f`; trang đăng nhập bố cục hai cột đã hiển thị đúng |
| Interactive Video | **Đã cài, chưa tạo nội dung** vì chưa có video bài học |

Khối bên phải trang khóa học giờ có: Level Up XP, Completion Progress, Bảng xếp hạng game (Kết quả hoạt động), Huy hiệu mới nhất, Tình trạng hoàn thành.

### 10.3 Lỗi gặp khi cấu hình và cách xử lý

- Bước tạo chứng nhận lỗi một lần (gọi sai hàm khởi tạo template của Custom certificate bản 5.3.5). Mình đã xóa đúng hoạt động chứng nhận dở dang do lỗi đó tạo ra, sửa script và chạy lại riêng bước này: OK.
- Level Up XP lúc đầu chưa bật (enabled = 0) dù đã đặt cấp độ; đã bật và đặt 5 cấp.
- Bản xem trước chứng nhận lúc đầu hiện tên khóa học dạng viết tắt; đã đổi sang tên đầy đủ và thêm nhãn điểm.

### 10.4 Việc còn lại cần bạn

1. **Boost Union đã bật.** Có thể tùy biến thêm ở Quản trị site → Giao diện → Boost Union: logo CLB, ảnh nền trang đăng nhập, footer, thông tin liên hệ, thẻ khóa học. Muốn quay lại: Quản trị site → Giao diện → Chọn theme → Boost.
2. **Video tương tác:** khi có video bài học (hoặc link YouTube không công khai), thêm hoạt động Interactive Video vào từng bài, chèn 3–5 câu hỏi theo các đoạn D01, D02...
3. **Cron và SMTP** vẫn cần, để chứng nhận và huy hiệu tự gửi email (xem mục 6).
4. Vào khóa bằng `hv_kha` để thấy khối XP, thanh tiến độ và phiếu hướng dẫn kỹ năng.

---

## 11. Chia sẻ khóa học qua Tailscale Funnel (28/11/2026)

### 11.1 Link gửi cho bạn bè

**https://desktop-9kv485n.tail02f60b.ts.net/course/view.php?id=5**

Điều kiện để link hoạt động: máy bạn bật, WampServer chạy (biểu tượng xanh), Tailscale đã kết nối. Funnel đã đặt chạy nền nên tự bật lại cùng Tailscale khi khởi động máy.

Bạn bè cần tài khoản (site đang bắt buộc đăng nhập, chưa cho tự đăng ký): admin tạo tài khoản ở Quản trị site → Người dùng → Thêm người dùng mới. Sau khi đăng nhập, bạn bè vào link khóa học và bấm "Ghi danh cho tôi" (tự ghi danh đã bật).

### 11.2 Đã thay đổi gì

| Thay đổi | Chi tiết | Sao lưu / hoàn tác |
|---|---|---|
| Cài Tailscale 1.104.7 | Qua winget, bộ cài MSI chính thức của Tailscale Inc., mã băm hợp lệ | Gỡ ở Settings → Apps |
| Funnel | `https://desktop-9kv485n.tail02f60b.ts.net` → `http://127.0.0.1:8081` | Tắt: `"C:\Program Files\Tailscale\tailscale.exe" funnel --https=443 off` |
| Apache: virtual host mới | Chỉ nghe `127.0.0.1:8081`, chỉ phục vụ Moodle, **chặn `/phpmyadmin`, `/adminer`, `/phpsysinfo`** (đã thử: 403) | `moodle-build/backup/httpd-vhosts.conf.truoc_tailscale` |
| Moodle `config.php` | `wwwroot` = `https://desktop-9kv485n.tail02f60b.ts.net`, `sslproxy = true` | `moodle-build/backup/config.php.truoc_tailscale` (bản cũ: `http://moodle.local`) |
| Huy hiệu | Địa chỉ đơn vị cấp đổi sang địa chỉ mới | |

Chính bạn giờ cũng vào Moodle bằng link mới; `moodle.local` sẽ tự chuyển sang đó.

### 11.3 Sự cố bảo mật đã xảy ra và đã xử lý

Lần bật Funnel đầu tiên trỏ thẳng vào cổng 80. Apache chưa biết tên miền mới nên trả trang chủ WampServer, và các công cụ quản trị (phpMyAdmin với root không mật khẩu) có thể vào được, vì yêu cầu qua Funnel đến từ 127.0.0.1 nên lọt qua `Require local`. Mình phát hiện và tắt Funnel sau khoảng 2 phút.

Kiểm tra log Apache trong khoảng thời gian đó:
- Có máy quét tự động dò khoảng 28 file nhạy cảm (`.env`, `wp-config.php`, `backup.sql`, `.ssh/id_rsa`...), tất cả đều 404.
- Có người xem trang chủ WampServer (lộ thông tin phiên bản phần mềm).
- **Không có lượt nào vào phpMyAdmin, Adminer, phpSysInfo hay Moodle.**

Sau đó mình chuyển Funnel sang virtual host riêng có chặn các công cụ trên.

### 11.4 Nên làm ngay vì site đã công khai trên internet

1. Đặt **mật khẩu admin Moodle thật mạnh**.
2. **Đổi mật khẩu hoặc khóa 5 tài khoản test** (mật khẩu đang nằm trong báo cáo này), hoặc chỉ mở chúng khi demo.
3. Đặt **mật khẩu cho root MySQL** (cần sửa cả `$CFG->dbpass` trong `config.php`).
4. Khi không cần chia sẻ, tắt Funnel bằng lệnh ở bảng trên.
5. Chưa kiểm chứng: mình chỉ xem được trang đăng nhập qua link công khai (trình duyệt tích hợp chặn tải CSS nên trông trơn, còn curl xác nhận CSS và JS trả về 200). Bạn mở thử link bằng điện thoại dùng 4G để chắc chắn.
