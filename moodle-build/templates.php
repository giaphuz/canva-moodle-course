<?php
// HTML templates for Moodle Page content (Page uses noclean=true so <style> and inline SVG are kept).

function cv_style() {
    return <<<CSS
<style>
.cv{font-family:inherit;line-height:1.6;color:#1d2b36;max-width:980px}
.cv h2,.cv h3{margin-top:1.2em}
.cv-hero{background:linear-gradient(120deg,#1f3a5f,#2a6f97);color:#fff;border-radius:16px;padding:22px 26px;margin-bottom:18px}
.cv-hero .cv-kicker{color:#f2c14e;font-weight:700;letter-spacing:.12em;font-size:.8rem;text-transform:uppercase}
.cv-hero h2{color:#fff;margin:.2em 0 .3em;font-size:1.6rem}
.cv-chips span{display:inline-block;background:rgba(255,255,255,.15);border-radius:999px;padding:2px 12px;margin:4px 6px 0 0;font-size:.85rem}
.cv-goal{border-left:6px solid #f2a541;background:#fff8ec;border-radius:10px;padding:14px 18px;margin:14px 0}
.cv-step{display:flex;align-items:center;gap:10px;margin:26px 0 8px}
.cv-step b{display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;border-radius:50%;background:#1f3a5f;color:#fff;font-size:1rem}
.cv-step h3{margin:0}
.cv-step small{color:#6b7c8a;font-weight:600;margin-left:6px}
.cv-card{background:#f5f8fb;border:1px solid #e1e8ef;border-radius:12px;padding:14px 18px;margin:10px 0}
.cv-scn{background:#eef7f6;border-color:#cfe8e5}
.cv-ask{background:#fff;border:2px dashed #2a9d8f;border-radius:12px;padding:12px 16px;margin:10px 0}
.cv-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:12px}
.cv-grid .cv-card h4{margin:0 0 6px;color:#1f3a5f;font-size:1rem}
.cv-pair{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:18px;margin:14px 0}
.cv-pair figure{margin:0;text-align:center}
.cv-pair figcaption{font-size:.9rem;color:#4a5b68;margin-top:6px}
.cv-tag{display:inline-block;font-weight:700;font-size:.78rem;letter-spacing:.06em;padding:3px 12px;border-radius:999px;margin-bottom:8px}
.cv-tag-bad{background:#fde2e1;color:#b42318}.cv-tag-good{background:#dcfae6;color:#067647}
.cv-video{background:#0f1c2b;color:#dfe8f1;border-radius:14px;padding:18px 20px;margin:12px 0}
.cv-video .cv-play{display:inline-flex;width:46px;height:46px;border-radius:50%;background:#f2a541;color:#0f1c2b;align-items:center;justify-content:center;font-size:20px;margin-right:12px;vertical-align:middle}
.cv-video ol{margin:.6em 0 0 1.2em}
.cv-table{width:100%;border-collapse:collapse;margin:10px 0;font-size:.95rem}
.cv-table th{background:#1f3a5f;color:#fff;text-align:left;padding:8px}
.cv-table td{border:1px solid #dfe6ec;padding:8px;vertical-align:top}
.cv-table tr:nth-child(even) td{background:#fafcfd}
.cv-memo{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:10px}
.cv-memo div{background:#1f3a5f;color:#fff;border-radius:12px;padding:14px;font-weight:600}
.cv-memo div span{display:block;color:#f2c14e;font-size:1.4rem;font-weight:800}
.cv-warn{background:#fff4f2;border:1px solid #f6c5bd;border-radius:10px;padding:10px 14px}
.cv-pro{background:#f3edff;border:1px solid #d9c9ff;border-radius:10px;padding:10px 14px;font-size:.92rem}
.cv-map{font-size:.88rem;color:#4a5b68}
.cv-map td{width:33%}
.cv-next{background:#f2a541;color:#1f3a5f;border-radius:12px;padding:12px 16px;font-weight:700;margin-top:16px}
.cv-muted{color:#6b7c8a;font-size:.9rem}
</style>
CSS;
}

function cv_e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

function cv_lesson_html($id, $L, $modnames) {
    $mod = $modnames[$L['module']];
    $h = cv_style() . "<div class='cv'>";
    $h .= "<div class='cv-hero'><div class='cv-kicker'>Module {$L['module']} · $mod</div><h2>Bài $id. " . cv_e($L['title']) . "</h2>"
        . "<div class='cv-chips'><span>⏱ Video {$L['minutes']} phút + tự làm 15–30 phút</span><span>🎯 Bloom: {$L['bloom']}</span><span>🛠 Kỹ năng: {$L['dave']}</span></div>"
        . "<p style='margin:.8em 0 0'>Sản phẩm của bài: <strong>" . cv_e($L['product']) . "</strong></p></div>";
    $h .= "<div class='cv-goal'><strong>Sau bài này, bạn làm được:</strong> {$L['objective']}</div>";

    // 1. KẾT NỐI
    $h .= "<div class='cv-step'><b>1</b><h3>Kết nối</h3><small>Connect · khoảng 1 phút</small></div>";
    $h .= "<div class='cv-card cv-scn'><strong>Tình huống:</strong> " . cv_e($L['connect']) . "</div>";
    $h .= "<div class='cv-ask'>💬 <strong>Dừng 30 giây:</strong> " . cv_e($L['poll']) . "</div>";

    // VIDEO
    $h .= "<div class='cv-video'><span class='cv-play'>▶</span><strong>Video bài học ({$L['minutes']} phút)</strong> <span class='cv-muted' style='color:#9fb3c8'>đang sản xuất theo quy trình 7 khâu; sẽ được nhúng vào đây (Interactive Video có câu hỏi xen giữa)</span>"
        . "<ol>" . implode('', array_map(fn($s) => '<li>' . cv_e($s) . '</li>', $L['segments'])) . "</ol></div>";

    // 2. KHÁI NIỆM
    $h .= "<div class='cv-step'><b>2</b><h3>Khái niệm</h3><small>Concept · 1–3 nguyên tắc, đúng lúc cần</small></div><div class='cv-grid'>";
    foreach ($L['concepts'] as $c) { $h .= "<div class='cv-card'><h4>" . cv_e($c[0]) . "</h4>" . cv_e($c[1]) . "</div>"; }
    $h .= "</div>";
    [$bad, $good, $bn, $gn] = $L['pair'];
    if ($good) { $h .= cv_pair($bad(), $good(), cv_e($bn), cv_e($gn)); }
    else { $h .= "<div style='margin:14px 0;text-align:center'>" . $bad() . "<p class='cv-muted'>" . cv_e($bn) . "</p></div>"; }
    $h .= "<p class='cv-muted'><strong>Công cụ Canva dạy trong bài:</strong> " . cv_e($L['tools']) . "</p>";

    // 3. THỰC HÀNH
    $h .= "<div class='cv-step'><b>3</b><h3>Thực hành</h3><small>Concrete · làm theo mẫu rồi thay nội dung của bạn</small></div>";
    $h .= "<p>Mở <strong>file Canva mẫu</strong> của bài (link đặt ở mục Tài nguyên của bài, chế độ “Sao chép”), làm theo video, sau đó thay bằng nội dung của bạn. Dùng <strong>phiếu hướng dẫn kỹ năng</strong> dưới đây để tự kiểm tra, giống cách giảng viên dùng phiếu khi trình diễn mẫu.</p>";
    $h .= "<table class='cv-table'><tr><th style='width:6%'>TT</th><th>Bước</th><th>Tiêu chuẩn đạt</th><th>Lưu ý</th><th style='width:6%'>✓</th></tr>";
    foreach ($L['steps'] as $i => $s) { $h .= "<tr><td>" . ($i + 1) . "</td><td>" . cv_e($s[0]) . "</td><td>" . cv_e($s[1]) . "</td><td>" . cv_e($s[2]) . "</td><td>☐</td></tr>"; }
    $h .= "</table>";
    $h .= "<div class='cv-pro'>👑 <strong>Ghi chú tài khoản:</strong> " . cv_e($L['pro']) . "</div>";

    // 4. KẾT LUẬN
    $h .= "<div class='cv-step'><b>4</b><h3>Kết luận</h3><small>Conclusion · nhớ, tránh lỗi, cam kết</small></div><div class='cv-memo'>";
    foreach ($L['memo'] as $i => $m) { $h .= "<div><span>" . ($i + 1) . "</span>" . cv_e($m) . "</div>"; }
    $h .= "</div><p></p><div class='cv-warn'>⚠️ <strong>Lỗi thường gặp:</strong> " . cv_e($L['mistake']) . "</div>";
    $h .= "<div class='cv-ask'>✍️ <strong>Cam kết hành động:</strong> " . cv_e($L['action']) . "</div>";
    $h .= "<p><strong>Tiếp theo trong bài:</strong> làm <em>Kiểm tra nhanh</em> (3 câu, phản hồi ngay) rồi nộp <em>Sản phẩm</em> kèm 1 câu giải thích lựa chọn của bạn.</p>";
    $h .= "<div class='cv-next'>➜ Bài tiếp theo: " . cv_e($L['next']) . "</div>";

    // Lesson map (cho giảng viên / người review)
    $h .= "<details style='margin-top:18px'><summary class='cv-muted'>Bản đồ bài học (Lesson Mapping, dành cho đội sản xuất)</summary><table class='cv-table cv-map'><tr><th>INFO (thông tin cần có)</th><th>DEMO (làm mẫu)</th><th>APPO (hành vi đầu ra)</th></tr><tr><td>"
        . cv_e($L['info']) . "</td><td>" . cv_e($L['demo']) . "</td><td>" . cv_e($L['appo']) . "</td></tr></table></details>";
    $h .= "</div>";
    return $h;
}

function cv_extra_html($key, $E) {
    $h = cv_style() . "<div class='cv'><div class='cv-hero'><div class='cv-kicker'>Video ngoài bài · $key</div><h2>" . cv_e($E['title']) . "</h2><div class='cv-chips'><span>⏱ {$E['minutes']} phút</span><span>🎞 Làm bằng slide minh họa + giọng AI</span></div></div>";
    $h .= "<div class='cv-video'><span class='cv-play'>▶</span><strong>Video {$E['minutes']} phút</strong> <span style='color:#9fb3c8'>(đang sản xuất, sẽ nhúng vào đây)</span></div>";
    $h .= "<h3>Nội dung chính</h3><div class='cv-grid'>";
    foreach ($E['points'] as $i => $p) { $h .= "<div class='cv-card'><h4>Ý " . ($i + 1) . "</h4>" . cv_e($p) . "</div>"; }
    return $h . "</div></div>";
}

function cv_guide_html() {
    $h = cv_style() . "<div class='cv'>";
    $h .= "<div class='cv-hero'><div class='cv-kicker'>CLB EdTech Bách Khoa · Hướng dẫn học tập</div><h2>Bắt đầu ở đây: lộ trình của bạn</h2><p style='margin:0'>Khóa học dạy bạn làm sản phẩm Canva <strong>gọn, rõ, đẹp và nhanh hơn</strong> cho học tập, CLB và xin việc. Bạn học theo sản phẩm, không học từng nút.</p></div>";
    $h .= "<h3>Bạn sẽ làm được gì sau khóa học?</h3><p>Chương trình này cung cấp <strong>nguyên tắc bố cục, chữ, màu và quy trình làm việc trong Canva</strong> cho <strong>học sinh, sinh viên đã dùng Canva với mẫu có sẵn</strong> để họ <strong>làm được slide, poster, bài đăng, CV và infographic</strong> trong bối cảnh <strong>bài tập, hoạt động CLB và xin việc</strong>, ở mức <strong>Có năng lực (Competent, thang Dreyfus)</strong>.</p>";
    $h .= "<h3>Lộ trình</h3><table class='cv-table'><tr><th>Chặng</th><th>Nội dung</th><th>Điều kiện mở</th><th>Huy hiệu</th></tr>
    <tr><td>Bắt đầu</td><td>Video mở đầu, khảo sát đầu khóa, <strong>Bài tự kiểm tra đầu vào</strong> (SCORM)</td><td>Mở ngay</td><td></td></tr>
    <tr><td>Module 0</td><td>Nền tảng: thao tác và con mắt thiết kế (0.1, 0.2) + Phòng lab 4 nguyên tắc (SCORM)</td><td>Mở ngay (khuyên học nếu đầu vào dưới 70 điểm)</td><td>🏅 Con mắt thiết kế</td></tr>
    <tr><td>Module 1</td><td>Poster và bài đăng (1.1–1.4)</td><td>Đầu vào ≥ 70 điểm <em>hoặc</em> hoàn thành Module 0</td><td>🏅 Poster Maker</td></tr>
    <tr><td>Module 2</td><td>Slide thuyết trình (2.1, 2.2)</td><td>Hoàn thành Module 1</td><td>🏅 Slide gọn mắt</td></tr>
    <tr><td>Module 3</td><td>CV và infographic (3.1, 3.2) + game Thám tử thiết kế (SCORM)</td><td>Hoàn thành Module 2</td><td>🏅 Kể chuyện bằng số liệu</td></tr>
    <tr><td>Thử thách</td><td>Một infographic chủ đề tự chọn, chấm theo rubric 100 điểm</td><td>Hoàn thành bài 3.2</td><td>🏆 Hoàn thành khóa học (≥ 70) · 🌟 Thiết kế xuất sắc (≥ 85)</td></tr></table>";
    $h .= "<h3>Mỗi bài học diễn ra thế nào? (khung 4C)</h3><div class='cv-grid'>
    <div class='cv-card'><h4>1 · Kết nối</h4>Một tình huống quen thuộc và một câu hỏi để bạn nhớ lại trải nghiệm của mình.</div>
    <div class='cv-card'><h4>2 · Khái niệm</h4>1–3 nguyên tắc kèm ví dụ Trước/Sau, dạy đúng lúc bạn cần quyết định.</div>
    <div class='cv-card'><h4>3 · Thực hành</h4>Xem làm mẫu → làm theo file mẫu → thay nội dung của bạn → tự kiểm tra bằng phiếu hướng dẫn.</div>
    <div class='cv-card'><h4>4 · Kết luận</h4>3 ý ghi nhớ, lỗi thường gặp, một cam kết áp dụng, kiểm tra nhanh và nộp sản phẩm.</div></div>";
    $h .= "<h3>Bạn học như người học nghề</h3><ol><li>Xem người dạy làm mẫu và giải thích (video).</li><li>Làm theo trên file mẫu, có kết quả mẫu để đối chiếu.</li><li>Tự làm, hỏi khi vướng ở <em>Diễn đàn Hỏi đáp</em>.</li><li>Viết một câu giải thích lựa chọn khi nộp sản phẩm.</li><li>Tự chấm, đối chiếu với bài mẫu đã chấm sẵn.</li><li>Áp dụng vào việc thật: thử thách cuối khóa.</li></ol>";
    $h .= "<div class='cv-pro'>👑 <strong>Tài khoản Canva:</strong> khóa học dùng Canva Pro cho một số công cụ (được ghi rõ trong từng bài). Nếu bạn chưa có Pro, mỗi bài đều có ghi chú cách thay thế bằng tính năng miễn phí.</div>";
    $h .= "<h3>Mẹo học hiệu quả</h3><ul><li>Xem video trên điện thoại, thực hành trên laptop.</li><li>Học theo thứ tự mã bài; mỗi bài đứng riêng được nên có thể xem lại bất kỳ lúc nào.</li><li>Đăng sản phẩm lên <em>Phòng tranh</em> để nhận góp ý và cộng thêm động lực.</li></ul></div>";
    return $h;
}

function cv_final_html($rubric) {
    $h = cv_style() . "<div class='cv'><div class='cv-hero'><div class='cv-kicker'>Thử thách cuối khóa</div><h2>Một infographic về chủ đề tự chọn</h2><div class='cv-chips'><span>Cá nhân</span><span>Bloom: Sáng tạo</span><span>Kỹ năng: Phối hợp</span></div></div>";
    $h .= "<div class='cv-goal'><strong>Đề bài:</strong> Chọn một chủ đề (báo cáo môn học, hoạt động CLB, nội dung bạn quan tâm), tự tìm số liệu và làm <strong>một infographic một trang</strong>: chia thông tin thành các khối đọc từ trên xuống; có ít nhất một biểu đồ hoặc cấu trúc (quy trình, mốc thời gian, so sánh, sơ đồ tư duy); số liệu có nguồn; 3–4 màu và tối đa 2 font.</div>";
    $h .= "<h3>Bảng tiêu chí (chấm trên 85 điểm, Moodle tự quy đổi sang thang 100)</h3><table class='cv-table'><tr><th>Tiêu chí</th><th>Điểm tối đa</th></tr>";
    foreach ($rubric as $r) { $h .= "<tr><td>" . cv_e($r[0]) . "</td><td>" . end($r[1])[0] . "</td></tr>"; }
    $h .= "<tr><td><em>Nhất quán (15 điểm): không áp dụng cho bài một trang</em></td><td>—</td></tr></table>";
    $h .= "<p><strong>Mức đánh giá:</strong> từ 70 điểm: hoàn thành khóa học và nhận huy hiệu 🏆; từ 85 điểm: hoàn thành xuất sắc 🌟; dưới 70 điểm: chỉnh sửa và nộp lại (được phép nộp lại).</p>";
    $h .= "<h3>Checklist trước khi nộp</h3><table class='cv-table'><tr><th>Nhóm</th><th>Nội dung kiểm tra</th><th>✓</th></tr>
    <tr><td>Nội dung</td><td>Thông tin, số liệu đúng, có nguồn, đã soát chính tả và dấu tiếng Việt</td><td>☐</td></tr>
    <tr><td>Bố cục</td><td>Căn lề thẳng, chữ không sát mép, luồng đọc từ trên xuống, đọc rõ khi thu nhỏ trên điện thoại</td><td>☐</td></tr>
    <tr><td>Màu và chữ</td><td>3–4 màu, tối đa 2 font, đủ tương phản</td><td>☐</td></tr>
    <tr><td>Kỹ thuật</td><td>Đúng kích thước và định dạng cho nơi dùng (PDF hoặc PNG)</td><td>☐</td></tr>
    <tr><td>Bản quyền</td><td>Ảnh, thành phần và font được phép dùng</td><td>☐</td></tr></table>";
    $h .= "<h3>Tự chấm trước khi nộp</h3><p>Dùng đúng bảng tiêu chí trên để tự chấm, rồi ghi điểm tự chấm vào ô nộp bài. Người chấm của CLB sẽ chấm chính thức bằng rubric trên Moodle; điểm và nhận xét hiện trong Sổ điểm của bạn.</p></div>";
    return $h;
}

function cv_module_label($n, $title, $goal, $note = '') {
    return "<div style='background:linear-gradient(120deg,#1f3a5f,#2a6f97);color:#fff;border-radius:14px;padding:16px 20px'>"
        . "<div style='color:#f2c14e;font-weight:700;letter-spacing:.12em;font-size:.78rem'>MODULE $n</div>"
        . "<div style='font-size:1.3rem;font-weight:800;margin:.2em 0'>" . cv_e($title) . "</div><div>" . $goal . "</div>"
        . ($note ? "<div style='margin-top:8px;background:rgba(255,255,255,.14);border-radius:8px;padding:6px 10px;font-size:.92rem'>$note</div>" : '') . "</div>";
}
