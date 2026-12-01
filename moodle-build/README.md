# moodle-build: dựng khóa học Canva Thực Chiến vào Moodle 5.3

Dùng PHP CLI của WampServer: `C:\wamp64\bin\php\php8.4.15\php.exe` (gọi tắt là `php`).

| Lệnh | Việc |
|---|---|
| `python make_assets.py` | Đóng gói 3 gói SCORM (`out/scorm_*.zip`), tạo ảnh huy hiệu và ảnh bìa |
| `php build.php` | Dựng khóa học `CANVA-EDTECH-01`. Tự dừng nếu khóa học đã tồn tại (không ghi đè) |
| `php cleanup.php` | Chỉ xóa khóa học `CANVA-EDTECH-01` và 5 tài khoản demo `@example.invalid` do script tạo |
| `php verify.php` | In cấu trúc khóa học để kiểm tra |
| `php test_paths.php` | Kiểm tra lộ trình có điều kiện bằng điểm giả lập rồi hoàn tác |
| `php make_preview.php` | Xuất bản xem trước tĩnh vào `preview/` |

Sửa nội dung: `content.php` (bài học, quiz GIFT, rubric, từ điển), giao diện trang: `templates.php`, hình Trước/Sau: `svg.php`, SCORM: `scorm/`.
Quy trình cập nhật: sửa → `python make_assets.py` → `php cleanup.php` → `php build.php`.
Lưu ý: dựng lại sẽ tạo khóa học mới (id mới) và tài khoản demo mới (mật khẩu mới trong `out/build_result.json`); dữ liệu học viên trong khóa cũ sẽ mất, nên chỉ làm khi chưa có học viên thật.

Không đưa lên GitHub: `out/build_result.json` (chứa mật khẩu test), `backup/*.sql`.

## Plugin (đã cài 28/11/2026)

| Lệnh | Việc |
|---|---|
| `php configure_plugins.php` | Tạo 2 chứng nhận PDF, 11 checklist, khối Level Up XP (5 cấp Dreyfus) và Completion Progress; đặt sẵn màu Boost Union (không kích hoạt). Tự dừng nếu khóa đã có chứng nhận |
| `php check_plugins.php` | Kiểm tra cấu hình plugin và xuất PDF chứng nhận xem trước vào `out/` |

Sau khi dựng lại khóa học bằng `build.php`, chạy tiếp `configure_plugins.php`.
Zip plugin gốc nằm trong `plugins_dl/` (đã kiểm tra MD5).
