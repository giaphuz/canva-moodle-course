# Canva Thực Chiến trên Moodle (BTL E-Learning · CLB EdTech Bách Khoa)

Khóa học Canva theo sản phẩm, dựng trên **Moodle 5.3** bằng script: 4 module, 10 bài học theo khung 4C, 10 quiz, 3 học liệu **SCORM 1.2** tự viết (bài tự kiểm tra đầu vào, phòng lab 4 nguyên tắc nhìn, game Thám tử thiết kế), lộ trình có điều kiện, rubric thử thách cuối khóa, huy hiệu, chứng nhận PDF tự cấp, Level Up XP.

## Cấu trúc

| Đường dẫn | Nội dung |
|---|---|
| `moodle-build/content.php` | **Nội dung khóa học**: 10 bài (mục tiêu, tình huống, khái niệm, phiếu hướng dẫn kỹ năng, quiz GIFT, bài nộp), video ngoài bài, từ điển, rubric |
| `moodle-build/templates.php`, `svg.php` | Giao diện trang bài học 4C và hình Trước/Sau |
| `moodle-build/scorm/` | Mã nguồn 3 gói SCORM (HTML/JS) |
| `moodle-build/make_assets.py` | Đóng gói SCORM, tạo ảnh huy hiệu, ảnh bìa |
| `moodle-build/build.php` | Dựng khóa học vào Moodle |
| `moodle-build/configure_plugins.php` | Cấu hình plugin (Custom certificate, Level Up XP, Completion Progress, Checklist) |
| `moodle-build/README.md` | Hướng dẫn chạy chi tiết |
| `docs/` | Báo cáo tìm hiểu, báo cáo triển khai (đã che mật khẩu) |

## Làm việc nhóm

- **Sửa nội dung bài học**: sửa `moodle-build/content.php` trên một nhánh riêng, mở Pull Request, người khác review.
- Quy ước nhánh: `noi-dung/bai-1.2`, `scorm/game`, `giao-dien/...`.
- Không commit mật khẩu, file `.sql`, `.mbz` có người dùng, `config.php` (đã chặn trong `.gitignore`).

## Dựng lại trên máy của bạn

Cần Moodle 5.3 (WampServer: PHP 8.3 hoặc 8.4, MariaDB 11.4). Sửa đường dẫn `config.php` ở đầu các script nếu Moodle không nằm ở `C:/wamp64/www/moodle`.

```powershell
python moodle-build\make_assets.py
php moodle-build\build.php
php moodle-build\configure_plugins.php
```

Plugin cần cài trước khi chạy `configure_plugins.php`: Boost Union, Custom certificate, Level Up XP, Completion Progress, Checklist, Interactive Video (bản hỗ trợ Moodle 5.3, từ kho plugin chính thức).
