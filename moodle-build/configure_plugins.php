<?php
// Cấu hình các plugin vừa cài cho khóa CANVA-EDTECH-01: Custom certificate, Level Up XP, Completion Progress, Checklist.
// Chỉ thêm mới vào khóa học này. Boost Union: chỉ đặt sẵn màu thương hiệu, KHÔNG kích hoạt theme (chờ bạn quyết định).
define('CLI_SCRIPT', true);
require('C:/wamp64/www/moodle/config.php');
require_once($CFG->dirroot . '/course/lib.php');
require_once($CFG->libdir . '/gradelib.php');
require_once(__DIR__ . '/content.php');
global $DB;
\core\session\manager::set_user(get_admin());
$gen = \core\test\phpunit\phpunit_util::get_data_generator();
$LOG = [];
function logx($m) { global $LOG; $LOG[] = $m; echo $m, "\n"; }
function step($n, callable $f) { try { $r = $f(); logx("[OK] $n"); return $r; } catch (\Throwable $e) { logx("[LỖI] $n: " . $e->getMessage() . ' @' . basename($e->getFile()) . ':' . $e->getLine()); return null; } }

$course = $DB->get_record('course', ['shortname' => 'CANVA-EDTECH-01'], '*', MUST_EXIST);
$CID = $course->id; $cctx = context_course::instance($CID);
$cmid = fn($idn) => (int) $DB->get_field('course_modules', 'id', ['course' => $CID, 'idnumber' => $idn]);
if ($DB->record_exists('customcert', ['course' => $CID])) { die("Đã cấu hình trước đó (có customcert trong khóa). Dừng để không trùng lặp.\n"); }
$finalcm = get_coursemodule_from_id('assign', $cmid('FINAL'), $CID, false, MUST_EXIST);
$finalgi = grade_item::fetch(['itemtype' => 'mod', 'itemmodule' => 'assign', 'iteminstance' => $finalcm->instance, 'courseid' => $CID]);

// ---------- 1. Chứng nhận PDF tự cấp ----------
function make_cert($title, $kicker, $line, $mingrade, $colour) {
    global $gen, $CID, $DB, $finalgi;
    $c = $gen->create_module('customcert', ['course' => $CID, 'section' => 5, 'name' => $title,
        'intro' => "<p>Chứng nhận PDF được <b>cấp tự động</b> và gửi email khi điểm thử thách cuối khóa đạt từ <b>$mingrade/100</b>. Có mã xác minh duy nhất.</p>",
        'emailstudents' => 1, 'issueautomatically' => 1, 'verifyany' => 1, 'deliveryoption' => 'I'],
        ['completion' => COMPLETION_TRACKING_AUTOMATIC, 'completionview' => 1]);
    $rec = $DB->get_record('customcert', ['id' => $c->id]);
    $tpl = \mod_customcert\template::from_record($DB->get_record('customcert_templates', ['id' => $rec->templateid]));
    $pageid = $DB->get_field('customcert_pages', 'id', ['templateid' => $rec->templateid], IGNORE_MULTIPLE) ?: $tpl->add_page(false);
    $DB->update_record('customcert_pages', (object) ['id' => $pageid, 'width' => 297, 'height' => 210, 'leftmargin' => 0, 'rightmargin' => 0]);
    $seq = 0;
    $el = function ($name, $type, $data, $x, $y, $ref = 1) use ($pageid, $DB, &$seq) {
        $DB->insert_record('customcert_elements', (object) ['pageid' => $pageid, 'name' => $name, 'element' => $type, 'data' => json_encode($data, JSON_UNESCAPED_UNICODE),
            'posx' => $x, 'posy' => $y, 'refpoint' => $ref, 'alignment' => 'C', 'sequence' => ++$seq, 'timecreated' => time(), 'timemodified' => time()]);
    };
    $st = fn($font, $size, $col, $w = 0) => ['font' => $font, 'fontsize' => $size, 'colour' => $col, 'width' => $w];
    $el('Viền', 'border', ['colour' => $colour, 'width' => 4], 0, 0, 0);
    $el('CLB', 'text', ['text' => 'CLB EDTECH BÁCH KHOA · EDTECH HUST CLUB'] + $st('freesansb', 12, '#f2a541', 260), 148, 24);
    $el('Tiêu đề', 'text', ['text' => $kicker] + $st('freesansb', 30, $colour, 260), 148, 40);
    $el('Dẫn', 'text', ['text' => 'Chứng nhận'] + $st('freesans', 14, '#555555', 200), 148, 66);
    $el('Họ tên', 'studentname', $st('freesansb', 32, '#1d2b36', 260), 148, 80);
    $el('Nội dung', 'text', ['text' => $line] + $st('freesans', 14, '#333333', 240), 148, 104);
    $el('Khóa học', 'coursename', ['coursenamedisplay' => 2] + $st('freesansb', 16, $colour, 260), 148, 116);
    $el('Nhãn điểm', 'text', ['text' => 'Điểm thử thách cuối khóa (thang 100)'] + $st('freesans', 11, '#777777', 200), 148, 134);
    $el('Điểm', 'grade', ['gradeitem' => 'gradeitem:' . $finalgi->id, 'gradeformat' => '1'] + $st('freesans', 13, '#333333', 200), 148, 142);
    $el('Ngày', 'date', ['dateitem' => '-1', 'dateformat' => '5'] + $st('freesans', 11, '#555555', 80), 60, 170);
    $el('Ký', 'text', ['text' => 'Ban chuyên môn CLB EdTech Bách Khoa'] + $st('freesansb', 11, $colour, 100), 236, 170);
    $el('Mã', 'code', $st('freesans', 9, '#777777', 120), 148, 188);
    // Chỉ hiện và cấp khi đạt điểm
    $avail = json_encode(['op' => '&', 'showc' => [true], 'c' => [['type' => 'grade', 'id' => (int) $finalgi->id, 'min' => $mingrade]]]);
    $DB->set_field('course_modules', 'availability', $avail, ['id' => $c->cmid]);
    return $c;
}
step('Chứng nhận Hoàn thành (≥70) và Xuất sắc (≥85)', function () {
    make_cert('🏆 Chứng nhận hoàn thành khóa học (PDF)', 'CHỨNG NHẬN HOÀN THÀNH', 'đã hoàn thành khóa học và thử thách cuối khóa', 70, '#1f3a5f');
    make_cert('🌟 Chứng nhận hoàn thành xuất sắc (PDF)', 'HOÀN THÀNH XUẤT SẮC', 'đã hoàn thành xuất sắc (từ 85 điểm) khóa học', 85, '#b8860b');
});

// ---------- 2. Phiếu hướng dẫn kỹ năng (Checklist) ----------
step('Checklist: phiếu hướng dẫn kỹ năng cho 10 bài + checklist trước khi nộp', function () use ($LESSONS, $CID, $DB, $gen) {
    $add = function ($section, $name, $idn, $intro, array $items) use ($gen, $CID, $DB) {
        $c = $gen->create_module('checklist', ['course' => $CID, 'section' => $section, 'name' => $name, 'idnumber' => $idn, 'intro' => $intro, 'useritemsallowed' => 0, 'teacheredit' => 0, 'maxgrade' => 0, 'completionpercent' => 100, 'completionpercenttype' => 'percent'],
            ['completion' => COMPLETION_TRACKING_AUTOMATIC]);
        foreach ($items as $i => $t) { $DB->insert_record('checklist_item', (object) ['checklist' => $c->id, 'userid' => 0, 'displaytext' => core_text::substr($t, 0, 255), 'position' => $i + 1, 'indent' => 0, 'itemoptional' => 0, 'duetime' => 0, 'colour' => 'black', 'moduleid' => 0, 'hidden' => 0]); }
        return $c;
    };
    foreach ($LESSONS as $id => $L) {
        $p = $DB->get_record('course_modules', ['course' => $CID, 'idnumber' => "P$id"]);
        $secnum = $DB->get_field('course_sections', 'section', ['id' => $p->section]);
        $items = array_map(fn($s) => $s[0] . ' → đạt khi: ' . $s[1], $L['steps']);
        $add($secnum, "Bài $id · Phiếu hướng dẫn kỹ năng (tự đánh dấu)", "CL$id", '<p>Đánh dấu từng bước khi bạn làm xong <b>và</b> đạt tiêu chuẩn. Đây là phiếu của phương pháp trình diễn mẫu, dùng để tự kiểm tra trước khi nộp sản phẩm.</p>', $items);
    }
    $add(5, 'Checklist trước khi nộp thử thách', 'CLFINAL', '<p>Rà 5 nhóm trước khi nộp infographic.</p>',
        ['Nội dung: số liệu đúng, có nguồn, đã soát chính tả và dấu tiếng Việt', 'Bố cục: căn lề thẳng, chữ không sát mép, đọc từ trên xuống, rõ khi thu nhỏ trên điện thoại', 'Màu và chữ: 3–4 màu, tối đa 2 font, đủ tương phản', 'Kỹ thuật: đúng kích thước và định dạng (PDF hoặc PNG)', 'Bản quyền: ảnh, thành phần, font được phép dùng', 'Đã tự chấm theo bảng tiêu chí và đối chiếu bài mẫu']);
});

rebuild_course_cache($CID, true);

// ---------- 3. Khối Level Up XP + Completion Progress ----------
step('Thêm khối Level Up XP và Completion Progress', function () use ($course, $CID) {
    $page = new moodle_page(); $page->set_course($course); $page->set_context(context_course::instance($CID)); $page->set_pagelayout('course'); $page->set_pagetype('course-view-topics');
    $page->blocks->add_region('side-pre', false);
    $page->blocks->add_block('xp', 'side-pre', -2, false, 'course-view-*');
    $page->blocks->add_block('completion_progress', 'side-pre', -1, false, 'course-view-*');
});
step('Level Up XP: 5 cấp độ theo thang Dreyfus', function () use ($CID, $cctx) {
    $names = ['Mới bắt đầu', 'Làm theo mẫu', 'Tự dựng sản phẩm', 'Có gu thiết kế', 'Người truyền cảm hứng'];
    $desc = ['Novice: làm được khi có hướng dẫn', 'Advanced Beginner: áp dụng quy tắc trong tình huống quen', 'Competent: tự quyết phần lớn nhiệm vụ', 'Proficient: nhìn được bức tranh toàn cảnh', 'Expert: sáng tạo chuẩn mực của riêng mình'];
    $xp = [0, 120, 300, 600, 1000]; $levels = [];
    foreach ($names as $i => $n) { $levels[] = ['level' => $i + 1, 'xprequired' => $xp[$i], 'metadata' => [['name' => 'name', 'value' => $n], ['name' => 'description', 'value' => $desc[$i]]]]; }
    \block_xp\external\set_levels_info::execute($cctx->id, 0, $levels, ['method' => 'flat', 'base' => 120, 'incr' => 0, 'coef' => 1]);
    $cfg = \block_xp\di::get('course_world_factory')->get_world($CID)->get_config();
    $cfg->set('enabled', 1); $cfg->set('levels', 5);
    $cfg->set('blocktitle', 'Cấp độ thiết kế của bạn');
    $cfg->set('instructions', '<p>Nhận điểm kinh nghiệm (XP) khi xem bài, làm kiểm tra nhanh, nộp sản phẩm và góp ý ở Phòng tranh. Lên cấp theo hành trình thiết kế: Mới bắt đầu → Người truyền cảm hứng.</p>');
    $cfg->set('instructions_format', FORMAT_HTML);
    $cfg->set('identitymode', 1); // hiện tên trên bảng xếp hạng (đổi sang ẩn danh trong cài đặt khối nếu muốn)
});

// ---------- 4. Boost Union: đặt sẵn màu, không kích hoạt ----------
step('Boost Union: đặt sẵn màu thương hiệu (chưa kích hoạt theme)', function () {
    set_config('brandcolor', '#1f3a5f', 'theme_boost_union');
});

rebuild_course_cache($CID, true);
file_put_contents(__DIR__ . '/out/configure_plugins_log.json', json_encode($LOG, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "Xong.\n";
