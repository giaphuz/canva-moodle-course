<?php
// Xuất bản xem trước tĩnh của nội dung trang (không cần Moodle) để kiểm tra giao diện.
require __DIR__ . '/content.php'; require __DIR__ . '/templates.php';
$MODNAMES = [0 => 'Nền tảng: thao tác và con mắt thiết kế', 1 => 'Poster và bài đăng: một trang, thu hút ngay', 2 => 'Slide thuyết trình: rõ ý, gọn mắt', 3 => 'CV và infographic: trình bày thông tin gọn, dễ đọc'];
$wrap = fn($t, $b) => "<!DOCTYPE html><html lang='vi'><head><meta charset='utf-8'><title>$t</title></head><body style='font-family:Segoe UI,Roboto,Arial;background:#fff;padding:24px'>$b</body></html>";
$links = '';
foreach ($LESSONS as $id => $L) { file_put_contents(__DIR__ . "/preview/bai_$id.html", $wrap("Bài $id", cv_lesson_html($id, $L, $MODNAMES))); $links .= "<li><a href='bai_$id.html'>Bài $id. {$L['title']}</a></li>"; }
file_put_contents(__DIR__ . '/preview/huong_dan.html', $wrap('Hướng dẫn', cv_guide_html()));
file_put_contents(__DIR__ . '/preview/thu_thach.html', $wrap('Thử thách', cv_final_html($RUBRIC)));
file_put_contents(__DIR__ . '/preview/index.html', $wrap('Xem trước', "<h1>Xem trước nội dung khóa Canva</h1><ul><li><a href='huong_dan.html'>Hướng dẫn học tập</a></li>$links<li><a href='thu_thach.html'>Thử thách cuối khóa</a></li><li><a href='scorm_tkdv/index.html'>SCORM: Bài tự kiểm tra đầu vào</a></li><li><a href='scorm_lab/index.html'>SCORM: Phòng lab 4 nguyên tắc</a></li><li><a href='scorm_game/index.html'>SCORM: Thám tử thiết kế</a></li></ul>"));
foreach (['tkdv', 'lab', 'game'] as $k) { @mkdir(__DIR__ . "/preview/scorm_$k"); copy(__DIR__ . "/scorm/$k/index.html", __DIR__ . "/preview/scorm_$k/index.html"); foreach (['scorm12.js', 'designs.js', 'style.css'] as $f) copy(__DIR__ . "/scorm/common/$f", __DIR__ . "/preview/scorm_$k/$f"); }
echo "ok\n";
