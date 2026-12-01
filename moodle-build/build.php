<?php
// Dựng khóa học "Canva Thực Chiến" vào Moodle 5.3 bằng API lõi + bộ sinh dữ liệu mà tool_generator của Moodle cũng dùng.
// Chạy: php build.php  (an toàn: dừng nếu shortname đã tồn tại; không sửa khóa học/cấu hình site có sẵn)
define('CLI_SCRIPT', true);
require('C:/wamp64/www/moodle/config.php');
require_once($CFG->dirroot . '/course/lib.php');
require_once($CFG->dirroot . '/course/modlib.php');
require_once($CFG->libdir . '/questionlib.php');
require_once($CFG->dirroot . '/question/format.php');
require_once($CFG->dirroot . '/question/format/gift/format.php');
require_once($CFG->dirroot . '/mod/quiz/locallib.php');
require_once($CFG->libdir . '/badgeslib.php');
require_once($CFG->libdir . '/gradelib.php');
require_once($CFG->dirroot . '/completion/criteria/completion_criteria_activity.php');
require_once($CFG->dirroot . '/completion/completion_aggregation.php');
require_once($CFG->dirroot . '/enrol/locallib.php');
require_once($CFG->dirroot . '/mod/scorm/locallib.php');
require_once($CFG->libdir . '/resourcelib.php');
require_once(__DIR__ . '/content.php');
require_once(__DIR__ . '/templates.php');

global $DB, $USER;
\core\session\manager::set_user(get_admin());
$OUTDIR = __DIR__ . '/out';
$LOG = [];
function logx($m) { global $LOG; $LOG[] = $m; echo $m, "\n"; }
function step($name, callable $fn) {
    try { $r = $fn(); logx("[OK] $name"); return $r; }
    catch (\Throwable $e) { logx("[LỖI] $name: " . $e->getMessage() . ' @' . basename($e->getFile()) . ':' . $e->getLine()); return null; }
}

if ($DB->record_exists('course', ['shortname' => $COURSE_INFO['shortname']])) {
    die("Khóa học {$COURSE_INFO['shortname']} đã tồn tại. Dừng để không ghi đè.\n");
}
$gen = \core\test\phpunit\phpunit_util::get_data_generator();
$R = ['cm' => [], 'inst' => [], 'grade' => []];
$MODNAMES = [0 => 'Nền tảng: thao tác và con mắt thiết kế', 1 => 'Poster và bài đăng: một trang, thu hút ngay', 2 => 'Slide thuyết trình: rõ ý, gọn mắt', 3 => 'CV và infographic: trình bày thông tin gọn, dễ đọc'];

// ---------- 1. Danh mục + khóa học ----------
$cat = $DB->get_record('course_categories', ['name' => $COURSE_INFO['category']]);
if (!$cat) { $cat = core_course_category::create(['name' => $COURSE_INFO['category'], 'idnumber' => 'EDTECH-HUST', 'description' => 'Các khóa học do CLB EdTech Bách Khoa (EdTech HUST Club) xây dựng.']); }
$course = $gen->create_course([
    'fullname' => $COURSE_INFO['fullname'], 'shortname' => $COURSE_INFO['shortname'], 'category' => $cat->id,
    'summary' => $COURSE_INFO['summary'], 'summaryformat' => FORMAT_HTML, 'format' => 'topics', 'numsections' => 6,
    'enablecompletion' => 1, 'showcompletionconditions' => 1, 'showgrades' => 1, 'startdate' => usergetmidnight(time()), 'lang' => 'vi',
], ['createsections' => true]);
$CID = $course->id; $R['courseid'] = $CID;
logx("[OK] Khóa học id=$CID");
$cctx = context_course::instance($CID);

step('Ảnh bìa khóa học', function () use ($cctx, $OUTDIR) {
    get_file_storage()->create_file_from_pathname(['contextid' => $cctx->id, 'component' => 'course', 'filearea' => 'overviewfiles', 'itemid' => 0, 'filepath' => '/', 'filename' => 'course_image.png'], "$OUTDIR/course_image.png");
});

$SECTIONS = [
    0 => ['Bắt đầu tại đây', ''],
    1 => ['Module 0 · Nền tảng: thao tác và con mắt thiết kế', cv_module_label(0, $MODNAMES[0], 'Biết mình ở mức nào; thao tác nền; bốn nguyên tắc nhìn (phân cấp, căn lề, khoảng trắng, màu và font). Khoảng 36 phút video + thực hành.', 'Đạt từ 70 điểm ở <b>Bài tự kiểm tra đầu vào</b>? Bạn có thể vào thẳng Module 1, nhưng vẫn xem lại module này bất cứ lúc nào.')],
    2 => ['Module 1 · Poster và bài đăng', cv_module_label(1, $MODNAMES[1], 'Biến mẫu thành poster riêng; xử lý ảnh; chữ làm điểm nhấn; xuất đúng chuẩn in và đăng, đổi cỡ thành bài đăng, story, avatar. Khoảng 48 phút.')],
    3 => ['Module 2 · Slide thuyết trình', cv_module_label(2, $MODNAMES[2], 'Biến đề cương thành bộ 8 slide mỗi slide một ý; biểu đồ và sơ đồ đọc được trong 5 giây. Khoảng 24 phút.')],
    4 => ['Module 3 · CV và infographic', cv_module_label(3, $MODNAMES[3], 'CV một trang; infographic đọc từ trên xuống. Bài vận dụng, dùng lại công cụ đã học. Khoảng 24 phút + game ôn tập.')],
    5 => ['Thử thách cuối khóa', cv_module_label('★', 'Thử thách: một infographic chủ đề tự chọn', 'Phối hợp bố cục, chữ, màu, biểu đồ và xuất file. Chấm theo rubric 100 điểm. Từ 70 điểm: Hoàn thành khóa học; từ 85: Xuất sắc.')],
    6 => ['Tài nguyên và video ngoài bài', '<p>Từ điển thuật ngữ, video chia sẻ và sao lưu, làm nhanh và hàng loạt, kho tài nguyên Canva Creator Việt Nam.</p>'],
];
step('Đặt tên và mô tả các section', function () use ($SECTIONS, $course, $DB, $CID) {
    foreach ($SECTIONS as $n => [$name, $sum]) {
        $sec = $DB->get_record('course_sections', ['course' => $CID, 'section' => $n]);
        course_update_section($course, $sec, ['name' => $name, 'summary' => $sum, 'summaryformat' => FORMAT_HTML]);
    }
});

// ---------- helpers ----------
function addmod($type, $section, $rec, $opt = []) {
    global $gen, $CID, $R;
    $rec = array_merge(['course' => $CID, 'section' => $section, 'introformat' => FORMAT_HTML, 'intro' => ''], $rec);
    $inst = $gen->create_module($type, $rec, $opt);
    $R['cm'][$rec['idnumber'] ?? $rec['name']] = $inst->cmid;
    return $inst;
}
function subsection($section, $name) {
    global $DB;
    $inst = addmod('subsection', $section, ['name' => $name]);
    return (int) $DB->get_field('course_sections', 'section', ['component' => 'mod_subsection', 'itemid' => $inst->id]);
}
function gradeitem($mod, $instid) {
    global $CID;
    $gi = grade_item::fetch(['itemtype' => 'mod', 'itemmodule' => $mod, 'iteminstance' => $instid, 'courseid' => $CID, 'itemnumber' => 0]);
    return $gi;
}
function draft_from_path($path) {
    global $USER;
    $itemid = file_get_unused_draft_itemid();
    get_file_storage()->create_file_from_pathname(['contextid' => context_user::instance($USER->id)->id, 'component' => 'user', 'filearea' => 'draft', 'itemid' => $itemid, 'filepath' => '/', 'filename' => basename($path)], $path);
    return $itemid;
}
function add_quiz($section, $name, $idnumber, array $gifts) {
    global $DB;
    $quiz = addmod('quiz', $section, ['name' => $name, 'idnumber' => $idnumber, 'intro' => '<p>3 câu hỏi ngắn, phản hồi ngay sau mỗi câu. Làm lại không giới hạn; điểm cao nhất được giữ.</p>',
        'preferredbehaviour' => 'immediatefeedback', 'grade' => 10, 'attempts' => 0, 'grademethod' => QUIZ_GRADEHIGHEST],
        ['completion' => COMPLETION_TRACKING_AUTOMATIC, 'completionusegrade' => 1]);
    $qctx = context_module::instance($quiz->cmid);
    $cat = question_get_default_category($qctx->id, true);
    $tmp = make_request_directory() . '/q.txt';
    file_put_contents($tmp, implode("\n\n", $gifts));
    $fmt = new qformat_gift();
    $fmt->setCategory($cat); $fmt->setContexts([$qctx]); $fmt->setFilename($tmp); $fmt->setRealfilename('q.txt');
    $fmt->setMatchgrades('error'); $fmt->setCatfromfile(false); $fmt->setContextfromfile(false); $fmt->setStoponerror(true); $fmt->set_display_progress(false); $fmt->setCourse(get_course($GLOBALS["CID"]));
    ob_start(); $ok = $fmt->importpreprocess() && $fmt->importprocess() && $fmt->importpostprocess(); ob_end_clean();
    if (!$ok) throw new moodle_exception('GIFT import failed for ' . $idnumber);
    $quizrec = $DB->get_record('quiz', ['id' => $quiz->id]);
    foreach ($fmt->questionids as $qid) { quiz_add_quiz_question($qid, $quizrec, 0); }
    \mod_quiz\quiz_settings::create($quiz->id)->get_grade_calculator()->recompute_quiz_sumgrades();
    return $quiz;
}
function add_assign($section, $name, $idnumber, $intro, $graded = false, $opt = []) {
    $rec = ['name' => $name, 'idnumber' => $idnumber, 'intro' => $intro,
        'assignsubmission_onlinetext_enabled' => 1, 'assignsubmission_file_enabled' => 1, 'assignsubmission_file_maxfiles' => 5,
        'assignsubmission_file_maxsizebytes' => 0, 'assignfeedback_comments_enabled' => 1, 'submissiondrafts' => 0, 'sendnotifications' => 0,
        'grade' => $graded ? 100 : 0, 'attemptreopenmethod' => $graded ? 'untilpass' : 'none', 'maxattempts' => -1];
    $o = $opt ?: ['completion' => COMPLETION_TRACKING_AUTOMATIC, 'completionsubmit' => 1];
    return addmod('assign', $section, $rec, $o);
}

// ---------- 2. Section 0: Bắt đầu tại đây ----------
step('Section 0: chào mừng, hướng dẫn, diễn đàn, khảo sát, TKĐV', function () use ($EXTRAS, $OUTDIR, &$R, $DB, $CID) {
    addmod('label', 0, ['name' => 'Chào mừng', 'intro' => "<div style='background:linear-gradient(120deg,#1f3a5f,#2a6f97);color:#fff;border-radius:16px;padding:20px 24px'><div style='color:#f2c14e;font-weight:700;letter-spacing:.12em;font-size:.8rem'>CLB EDTECH BÁCH KHOA</div><div style='font-size:1.6rem;font-weight:800'>Chào mừng bạn đến với Canva Thực Chiến 👋</div><p style='margin:.4em 0 0'>Bắt đầu theo thứ tự: <b>① Hướng dẫn học tập → ② Video mở đầu → ③ Khảo sát đầu khóa → ④ Bài tự kiểm tra đầu vào</b>. Kết quả bài kiểm tra quyết định bạn bắt đầu từ Module 0 hay Module 1.</p></div>"]);
    addmod('page', 0, ['name' => '① Hướng dẫn học tập và lộ trình', 'idnumber' => 'GUIDE', 'content' => cv_guide_html(), 'contentformat' => FORMAT_HTML, 'display' => RESOURCELIB_DISPLAY_OPEN, 'printintro' => 0], ['completion' => COMPLETION_TRACKING_AUTOMATIC, 'completionview' => 1]);
    addmod('page', 0, ['name' => '② V1. Video mở đầu khóa (2 phút)', 'idnumber' => 'V1', 'content' => cv_extra_html('V1', $EXTRAS['V1']), 'contentformat' => FORMAT_HTML, 'display' => RESOURCELIB_DISPLAY_OPEN, 'printintro' => 0], ['completion' => COMPLETION_TRACKING_AUTOMATIC, 'completionview' => 1]);
    // Khảo sát đầu khóa (phân tích người học)
    global $gen;
    $fb = addmod('feedback', 0, ['name' => '③ Khảo sát đầu khóa: bạn là ai, bạn cần gì?', 'idnumber' => 'SURVEY_IN', 'intro' => '<p>5 câu, 2 phút. Giúp đội ngũ điều chỉnh khóa học cho bạn (phân tích người học, không tính điểm).</p>', 'anonymous' => 2], ['completion' => COMPLETION_TRACKING_AUTOMATIC, 'completionsubmit' => 1]);
    $fg = $gen->get_plugin_generator('mod_feedback'); $fbr = $DB->get_record('feedback', ['id' => $fb->id]);
    $fg->create_item_multichoice($fbr, ['name' => 'Bạn là', 'label' => 'role', 'values' => "Sinh viên đại học\nHọc sinh THPT\nĐã đi làm\nKhác", 'required' => 1]);
    $fg->create_item_multichoice($fbr, ['name' => 'Bạn cần làm sản phẩm nào nhất trong 1 tháng tới?', 'label' => 'need', 'subtype' => 'c', 'values' => "Slide thuyết trình\nPoster, ấn phẩm CLB\nBài đăng mạng xã hội\nCV\nInfographic, báo cáo"]);
    $fg->create_item_multichoice($fbr, ['name' => 'Bạn tự đánh giá mức dùng Canva của mình', 'label' => 'level', 'values' => "Mới mở vài lần, hay bị ngợp\nDùng mẫu có sẵn, chỉnh được chữ và ảnh\nTự dựng được sản phẩm nhưng chưa ưng ý\nTự tin, muốn làm nhanh hơn"]);
    $fg->create_item_textarea($fbr, ['name' => 'Điều bạn lo nhất khi học khóa này là gì?', 'label' => 'fear']);
    $fg->create_item_multichoice($fbr, ['name' => 'Bạn có tài khoản Canva Pro không?', 'label' => 'pro', 'values' => "Có\nKhông\nCanva for Education\nChưa biết"]);
    // Diễn đàn
    addmod('forum', 0, ['name' => 'Diễn đàn Hỏi đáp: vướng ở đâu, hỏi ở đây', 'idnumber' => 'FORUM_QA', 'type' => 'general', 'intro' => '<p>Ghi rõ <b>mã bài</b> và <b>mốc thời gian video</b> (ví dụ “Bài 1.2 – 04:10”), kèm ảnh chụp màn hình. Người dạy và bạn học sẽ trả lời.</p>']);
    addmod('forum', 0, ['name' => 'Phòng tranh: khoe sản phẩm, nhận góp ý', 'idnumber' => 'FORUM_GALLERY', 'type' => 'blog', 'intro' => '<p>Đăng sản phẩm của bạn (ảnh PNG) kèm 1 câu: <i>“Mình áp dụng nguyên tắc … ở chỗ …”</i>. Góp ý cho ít nhất 2 bạn theo mẫu: <b>1 điểm mạnh + 1 gợi ý cụ thể</b> theo 4 nguyên tắc nhìn.</p>']);
    // TKĐV SCORM
    $sc = addmod('scorm', 0, ['name' => '④ Bài tự kiểm tra đầu vào: bạn đang ở mức nào? (SCORM)', 'idnumber' => 'TKDV', 'intro' => '<p>10–15 phút, 3 phần: tự đánh giá thao tác, 5 câu chọn hình, tìm 5 lỗi trên poster. <b>Từ 70 điểm: Module 1 tự mở cho bạn.</b> Dưới 70: học Module 0 (khoảng 24 phút).</p>',
        'packagefile' => draft_from_path("$OUTDIR/scorm_tkdv.zip"), 'maxgrade' => 100, 'grademethod' => GRADEHIGHEST, 'whatgrade' => HIGHESTATTEMPT, 'maxattempt' => 0, 'popup' => 0, 'width' => 100, 'height' => 860, 'hidetoc' => 3, 'skipview' => 2],
        ['completion' => COMPLETION_TRACKING_AUTOMATIC, 'completionusegrade' => 1]);
    $R['inst']['TKDV'] = $sc->id;
});

// ---------- 3. Module 0–3: bài học ----------
$MODSEC = [0 => 1, 1 => 2, 2 => 3, 3 => 4];
foreach ($LESSONS as $id => $L) {
    step("Bài $id", function () use ($id, $L, $MODSEC, $MODNAMES, $OUTDIR, &$R) {
        $sec = subsection($MODSEC[$L['module']], "Bài $id. {$L['title']}");
        addmod('page', $sec, ['name' => "Bài $id · Học: " . $L['title'], 'idnumber' => "P$id", 'content' => cv_lesson_html($id, $L, $MODNAMES), 'contentformat' => FORMAT_HTML, 'display' => RESOURCELIB_DISPLAY_OPEN, 'printintro' => 0,
            'intro' => '<p>Video ' . $L['minutes'] . ' phút theo khung 4C, phiếu hướng dẫn kỹ năng, ví dụ trước và sau.</p>'], ['completion' => COMPLETION_TRACKING_AUTOMATIC, 'completionview' => 1]);
        if ($id === '0.2') {
            $lab = addmod('scorm', $sec, ['name' => 'Bài 0.2 · Phòng lab 4 nguyên tắc nhìn (SCORM, mô phỏng)', 'idnumber' => 'LAB', 'intro' => '<p>Chỉnh từng nguyên tắc và xem poster thay đổi. Bật đủ 4 đèn xanh để hoàn thành.</p>',
                'packagefile' => draft_from_path("$OUTDIR/scorm_lab.zip"), 'maxgrade' => 100, 'grademethod' => GRADEHIGHEST, 'whatgrade' => HIGHESTATTEMPT, 'maxattempt' => 0, 'popup' => 0, 'width' => 100, 'height' => 900, 'hidetoc' => 3, 'skipview' => 2],
                ['completion' => COMPLETION_TRACKING_AUTOMATIC, 'completionstatusrequired' => 4]);
            $R['inst']['LAB'] = $lab->id;
        }
        add_quiz($sec, "Bài $id · Kiểm tra nhanh", "Q$id", $L['quiz']);
        [$task, $deliver, $why] = $L['assign'];
        add_assign($sec, "Bài $id · Nộp sản phẩm", "A$id",
            "<p><b>Nhiệm vụ:</b> " . cv_e($task) . "</p><p><b>Nộp:</b> " . cv_e($deliver) . "</p><p><b>Trong ô văn bản, trả lời 1–2 câu:</b> " . cv_e($why) . "</p><p style='color:#6b7c8a'>Tự kiểm tra bằng phiếu hướng dẫn kỹ năng trong trang bài học trước khi nộp. Bài này không chấm điểm; người dạy và bạn học sẽ phản hồi.</p>");
    });
}

step('Module 3: game Thám tử thiết kế', function () use ($OUTDIR, &$R) {
    $g = addmod('scorm', 4, ['name' => '🕵️ Game ôn tập: Thám tử thiết kế (SCORM)', 'idnumber' => 'GAME', 'intro' => '<p>8 poster, mỗi poster phạm một lỗi. Tìm lỗi trong 15 giây. Điểm cao nhất lên <b>Bảng xếp hạng</b>.</p>',
        'packagefile' => draft_from_path("$OUTDIR/scorm_game.zip"), 'maxgrade' => 100, 'grademethod' => GRADEHIGHEST, 'whatgrade' => HIGHESTATTEMPT, 'maxattempt' => 0, 'popup' => 0, 'width' => 100, 'height' => 860, 'hidetoc' => 3, 'skipview' => 2],
        ['completion' => COMPLETION_TRACKING_AUTOMATIC, 'completionusegrade' => 1]);
    $R['inst']['GAME'] = $g->id;
});

// ---------- 4. Thử thách cuối khóa ----------
step('Thử thách cuối khóa: trang đề, bài nộp có rubric, khảo sát', function () use ($EXTRAS, $RUBRIC, &$R, $DB, $CID) {
    global $gen;
    addmod('page', 5, ['name' => 'V4. Hướng dẫn thử thách cuối khóa', 'idnumber' => 'V4', 'content' => cv_extra_html('V4', $EXTRAS['V4']) . cv_final_html($RUBRIC), 'contentformat' => FORMAT_HTML, 'display' => RESOURCELIB_DISPLAY_OPEN, 'printintro' => 0], ['completion' => COMPLETION_TRACKING_AUTOMATIC, 'completionview' => 1]);
    $a = add_assign(5, 'Nộp thử thách: infographic chủ đề tự chọn', 'FINAL',
        '<p>Nộp <b>file PNG hoặc PDF</b> infographic của bạn. Trong ô văn bản ghi: (1) chủ đề và nơi bạn định dùng infographic; (2) điểm tự chấm theo bảng tiêu chí; (3) một câu giải thích lựa chọn thiết kế quan trọng nhất.</p><p>Chấm bằng rubric 4 tiêu chí (tối đa 85, Moodle quy đổi sang 100). <b>Đạt từ 70 điểm</b>. Dưới 70 bạn được mở lại lượt nộp để sửa.</p>',
        true, ['completion' => COMPLETION_TRACKING_AUTOMATIC, 'completionusegrade' => 1, 'completionpassgrade' => 1, 'gradepass' => 70]);
    $R['inst']['FINAL'] = $a->id;
    // gradepass
    $gi = gradeitem('assign', $a->id); if ($gi) { $gi->gradepass = 70; $gi->update(); }
    // Rubric
    $ctx = context_module::instance($a->cmid);
    $criteria = [];
    foreach ($RUBRIC as [$name, $levels]) { $lv = []; foreach ($levels as [$score, $def]) { $lv[$def] = $score; } $criteria[$name] = $lv; }
    $gen->get_plugin_generator('gradingform_rubric')->create_instance($ctx, 'mod_assign', 'submissions', 'Rubric thử thách infographic (bài một trang)', 'Bài một trang không có tiêu chí Nhất quán: chấm trên 85 điểm, Moodle quy đổi tỉ lệ sang thang 100.', $criteria);
    // Khảo sát cuối khóa (Kirkpatrick mức 1 và chuẩn bị mức 3)
    $fb = addmod('feedback', 5, ['name' => 'Khảo sát cuối khóa (3 phút)', 'idnumber' => 'SURVEY_OUT', 'anonymous' => 1, 'intro' => '<p>Ý kiến của bạn giúp CLB cải tiến khóa cho đợt sau.</p>'], ['completion' => COMPLETION_TRACKING_AUTOMATIC, 'completionsubmit' => 1]);
    $fg = $gen->get_plugin_generator('mod_feedback'); $fbr = $DB->get_record('feedback', ['id' => $fb->id]);
    $fg->create_item_multichoice($fbr, ['name' => 'Mức hài lòng chung với khóa học', 'label' => 'sat', 'values' => "1 - Rất không hài lòng\n2\n3\n4\n5 - Rất hài lòng", 'horizontal' => 1, 'required' => 1]);
    $fg->create_item_multichoice($fbr, ['name' => 'Độ dài mỗi bài (video 10–14 phút) với bạn là', 'label' => 'len', 'values' => "Quá ngắn\nVừa\nHơi dài\nQuá dài"]);
    $fg->create_item_multichoice($fbr, ['name' => 'Giọng đọc AI trong video có dễ nghe không?', 'label' => 'voice', 'values' => "Rất dễ nghe\nỔn\nKhó nghe ở vài chỗ\nKhó nghe"]);
    $fg->create_item_textarea($fbr, ['name' => 'Bạn sẽ dùng kỹ năng nào trong tháng tới, cho việc gì?', 'label' => 'transfer']);
    $fg->create_item_textarea($fbr, ['name' => 'Một điều nên giữ, một điều nên sửa', 'label' => 'improve']);
});

// ---------- 5. Tài nguyên ----------
step('Tài nguyên: từ điển, V2, V3, liên kết', function () use ($EXTRAS, $GLOSSARY, $DB) {
    global $gen;
    $g = addmod('glossary', 6, ['name' => 'Từ điển Canva Việt – Anh', 'idnumber' => 'GLOSSARY', 'intro' => '<p>Thuật ngữ dùng trong khóa. Bạn có thể đề xuất thêm thuật ngữ mới.</p>', 'defaultapproval' => 0, 'usedynalink' => 1]);
    $gg = $gen->get_plugin_generator('mod_glossary'); $grec = $DB->get_record('glossary', ['id' => $g->id]);
    foreach ($GLOSSARY as [$c, $d]) { $gg->create_content($grec, ['concept' => $c, 'definition' => "<p>$d</p>", 'approved' => 1, 'usedynalink' => 0]); }
    addmod('page', 6, ['name' => 'V2. Chia sẻ và sao lưu (5 phút)', 'idnumber' => 'V2', 'content' => cv_extra_html('V2', $EXTRAS['V2']), 'contentformat' => FORMAT_HTML, 'display' => RESOURCELIB_DISPLAY_OPEN, 'printintro' => 0]);
    addmod('page', 6, ['name' => 'V3. Làm nhanh và làm hàng loạt (5 phút)', 'idnumber' => 'V3', 'content' => cv_extra_html('V3', $EXTRAS['V3']), 'contentformat' => FORMAT_HTML, 'display' => RESOURCELIB_DISPLAY_OPEN, 'printintro' => 0]);
    $creators = ['Serulian' => 'serulian-team', 'Lazime Creative' => 'lazimedesign', 'Jetnest Design' => 'jetnestdesign', 'THE DACH LAB' => 'thedachlab', '210 Studio' => '210canvastudio', 'gilicanva' => 'gilicanva'];
    $list = ''; foreach ($creators as $n => $s) { $list .= "<li><a href='https://www.canva.com/p/$s/' target='_blank'>$n</a></li>"; }
    addmod('page', 6, ['name' => 'Kho tài nguyên: Canva Creator Việt Nam, font, bảng màu', 'idnumber' => 'RESOURCES', 'contentformat' => FORMAT_HTML, 'display' => RESOURCELIB_DISPLAY_OPEN, 'printintro' => 0,
        'content' => cv_style() . "<div class='cv'><h3>Canva Creator Việt Nam (mẫu tiếng Việt miễn phí)</h3><ul>$list</ul><h3>Bảng màu</h3><ul><li><a href='https://colorhunt.co/' target='_blank'>Color Hunt</a></li><li><a href='https://paletton.com/' target='_blank'>Paletton</a></li></ul><h3>Phông chữ</h3><ul><li><a href='https://fonts.google.com/' target='_blank'>Google Fonts</a> (nhiều font đã có sẵn trong Canva)</li></ul><div class='cv-warn'>⚖️ <b>Bản quyền:</b> chỉ dùng ảnh, thành phần và font được phép dùng; đọc điều khoản của từng Creator trước khi dùng cho sản phẩm thương mại.</div></div>"]);
    addmod('url', 6, ['name' => 'Trung tâm trợ giúp Canva (tiếng Việt)', 'externalurl' => 'https://www.canva.com/vi_vn/help/', 'display' => RESOURCELIB_DISPLAY_NEW]);
});

rebuild_course_cache($CID, true);

// ---------- 6. Lộ trình có điều kiện ----------
step('Điều kiện mở các module (Restrict access)', function () use ($CID, $DB, &$R, $course) {
    $cm = $R['cm'];
    $tkdvgi = gradeitem('scorm', $R['inst']['TKDV']);
    $set = function ($secnum, $json) use ($CID, $DB, $course) {
        $sec = $DB->get_record('course_sections', ['course' => $CID, 'section' => $secnum]);
        course_update_section($course, $sec, ['availability' => json_encode($json)]);
    };
    // Module 1: TKĐV >= 70% HOẶC hoàn thành kiểm tra nhanh 0.2 và phòng lab
    $set(2, ['op' => '|', 'show' => true, 'c' => [
        ['type' => 'grade', 'id' => (int) $tkdvgi->id, 'min' => 70],
        ['op' => '&', 'c' => [['type' => 'completion', 'cm' => (int) $cm['Q0.2'], 'e' => 1], ['type' => 'completion', 'cm' => (int) $cm['LAB'], 'e' => 1]]],
    ]]);
    $set(3, ['op' => '&', 'showc' => [true], 'c' => [['type' => 'completion', 'cm' => (int) $cm['Q1.4'], 'e' => 1]]]);
    $set(4, ['op' => '&', 'showc' => [true], 'c' => [['type' => 'completion', 'cm' => (int) $cm['Q2.2'], 'e' => 1]]]);
    $set(5, ['op' => '&', 'showc' => [true], 'c' => [['type' => 'completion', 'cm' => (int) $cm['Q3.2'], 'e' => 1]]]);
});

// ---------- 7. Hoàn thành khóa học ----------
step('Tiêu chí hoàn thành khóa học', function () use ($CID, &$R) {
    $data = new stdClass(); $data->id = $CID; $data->criteria_activity = [$R['cm']['FINAL'] => 1];
    (new completion_criteria_activity())->update_config($data);
    (new completion_aggregation(['course' => $CID, 'criteriatype' => null, 'method' => COMPLETION_AGGREGATION_ALL]))->save();
    (new completion_aggregation(['course' => $CID, 'criteriatype' => COMPLETION_CRITERIA_TYPE_ACTIVITY, 'method' => COMPLETION_AGGREGATION_ALL]))->save();
});

// ---------- 8. Huy hiệu ----------
step('Huy hiệu (6)', function () use ($CID, &$R, $OUTDIR, $DB, $LESSONS) {
    global $gen;
    $bg = $gen->get_plugin_generator('core_badges');
    $mk = function ($name, $desc, $img) use ($bg, $CID, $OUTDIR) {
        $b = $bg->create_badge(['name' => $name, 'description' => $desc, 'type' => BADGE_TYPE_COURSE, 'courseid' => $CID, 'status' => BADGE_STATUS_INACTIVE,
            'issuername' => 'CLB EdTech Bách Khoa', 'issuerurl' => 'http://moodle.local', 'issuercontact' => 'noreply@moodle.local', 'language' => 'vi', 'imagecaption' => $name,
            'messagesubject' => "Chúc mừng! Bạn nhận huy hiệu: $name", 'message' => "<p>Chúc mừng %FIRSTNAME%! Bạn vừa nhận huy hiệu <b>$name</b> trong khóa Canva Thực Chiến. Xem tại %BADGELINK%</p>"]);
        $b2 = new badge($b->id);
        $tmp = make_request_directory() . '/' . $img; copy("$OUTDIR/$img", $tmp);
        badges_process_badge_image($b2, $tmp);
        return new badge($b->id);
    };
    $activity = function (badge $b, array $cmids) {
        award_criteria::build(['badgeid' => $b->id, 'criteriatype' => BADGE_CRITERIA_TYPE_OVERALL])->save(['agg' => BADGE_CRITERIA_AGGREGATION_ALL]);
        $p = ['agg' => BADGE_CRITERIA_AGGREGATION_ALL]; foreach ($cmids as $c) { $p['module_' . $c] = $c; }
        award_criteria::build(['badgeid' => $b->id, 'criteriatype' => BADGE_CRITERIA_TYPE_ACTIVITY])->save($p);
        $b->set_status(BADGE_STATUS_ACTIVE);
    };
    $cm = $R['cm']; $mods = [0 => [], 1 => [], 2 => [], 3 => []];
    foreach ($LESSONS as $id => $L) { $mods[$L['module']][] = $cm["Q$id"]; $mods[$L['module']][] = $cm["A$id"]; }
    $mods[0][] = $cm['LAB']; $mods[3][] = $cm['GAME'];
    $info = [0 => ['Con mắt thiết kế', 'Hoàn thành Module 0: thao tác nền và bốn nguyên tắc nhìn.', 'badge_m0.png'], 1 => ['Poster Maker', 'Hoàn thành Module 1: poster và bài đăng.', 'badge_m1.png'],
        2 => ['Slide gọn mắt', 'Hoàn thành Module 2: slide thuyết trình.', 'badge_m2.png'], 3 => ['Kể chuyện bằng số liệu', 'Hoàn thành Module 3: CV và infographic.', 'badge_m3.png']];
    foreach ($info as $m => [$n, $d, $img]) { $activity($mk($n, $d, $img), $mods[$m]); }
    // Hoàn thành khóa học
    $b = $mk('Hoàn thành khóa học Canva Thực Chiến', 'Đạt từ 70/100 điểm ở thử thách cuối khóa (infographic chủ đề tự chọn), chấm theo rubric của CLB EdTech Bách Khoa.', 'badge_done.png');
    award_criteria::build(['badgeid' => $b->id, 'criteriatype' => BADGE_CRITERIA_TYPE_OVERALL])->save(['agg' => BADGE_CRITERIA_AGGREGATION_ALL]);
    award_criteria::build(['badgeid' => $b->id, 'criteriatype' => BADGE_CRITERIA_TYPE_COURSE])->save(['course_' . $CID => $CID]);
    $b->set_status(BADGE_STATUS_ACTIVE);
    // Xuất sắc: cấp thủ công bởi người chấm (giáo viên không chỉnh sửa) khi điểm >= 85
    $b = $mk('Thiết kế xuất sắc', 'Đạt từ 85/100 điểm ở thử thách cuối khóa. Do người chấm của CLB cấp.', 'badge_star.png');
    $roleid = $DB->get_field('role', 'id', ['shortname' => 'teacher']);
    $bg->create_criteria(['badgeid' => $b->id, 'roleid' => $roleid, 'description' => 'Người chấm cấp khi điểm thử thách từ 85.']);
    $b->set_status(BADGE_STATUS_ACTIVE);
});

// ---------- 9. Khối (blocks): bảng xếp hạng, huy hiệu ----------
step('Khối Bảng xếp hạng game + Huy hiệu mới nhất', function () use ($CID, &$R, $DB, $course) {
    $page = new moodle_page(); $page->set_course($course); $page->set_context(context_course::instance($CID)); $page->set_pagelayout('course'); $page->set_pagetype('course-view-topics');
    $page->blocks->add_region('side-pre', false);
    $page->blocks->add_block('activity_results', 'side-pre', 0, false, 'course-view-*');
    $page->blocks->add_block('badges', 'side-pre', 1, false, 'course-view-*');
    $page->blocks->add_block('completionstatus', 'side-pre', 2, false, 'course-view-*');
    $gi = gradeitem('scorm', $R['inst']['GAME']);
    $bi = $DB->get_record_sql("SELECT * FROM {block_instances} WHERE blockname='activity_results' AND parentcontextid=? ORDER BY id DESC", [context_course::instance($CID)->id], IGNORE_MULTIPLE);
    $cfg = (object) ['activityparent' => 'scorm', 'activityparentid' => $R['inst']['GAME'], 'activitygradeitemid' => $gi->id, 'showbest' => 5, 'showworst' => 0, 'usegroups' => 0, 'nameformat' => 1, 'gradeformat' => 1, 'decimalpoints' => 0];
    $DB->set_field('block_instances', 'configdata', base64_encode(serialize($cfg)), ['id' => $bi->id]);
});

// ---------- 10. Ghi danh + tài khoản demo ----------
step('Tự ghi danh (self enrolment)', function () use ($course) {
    $self = enrol_get_plugin('self');
    if ($self) { $self->add_instance($course, ['name' => 'Tự ghi danh khóa Canva', 'status' => ENROL_INSTANCE_ENABLED, 'customint6' => 1, 'customint4' => 1,
        'customtext1' => 'Chào mừng bạn đến với Canva Thực Chiến! Hãy bắt đầu ở mục “Bắt đầu tại đây”.', 'roleid' => $GLOBALS['DB']->get_field('role', 'id', ['shortname' => 'student'])]); }
});
$ACCOUNTS = [];
step('Tài khoản demo theo vai', function () use ($CID, $cat, &$ACCOUNTS, $DB) {
    global $gen;
    $people = [
        ['hv_moi', 'Minh', 'Học viên mới (Novice)', 'student', 'Học viên mới bắt đầu: sẽ làm bài tự kiểm tra dưới 70 điểm để thấy lộ trình Module 0.'],
        ['hv_kha', 'Lan', 'Học viên khá (Advanced Beginner)', 'student', 'Học viên khá: làm bài tự kiểm tra từ 70 điểm để thấy Module 1 tự mở.'],
        ['nguoi_cham', 'Hà', 'Người chấm CLB', 'teacher', 'Giáo viên không chỉnh sửa: chấm rubric, cấp huy hiệu Xuất sắc.'],
        ['giang_vien', 'Thắng', 'Ban chuyên môn', 'editingteacher', 'Giáo viên: sửa nội dung khóa học.'],
        ['quan_ly', 'Nga', 'Quản lý khóa học', 'manager', 'Quản lý ở cấp danh mục CLB EdTech Bách Khoa.'],
    ];
    foreach ($people as [$u, $fn, $ln, $role, $note]) {
        if ($DB->record_exists('user', ['username' => $u, 'deleted' => 0])) { logx("  - bỏ qua $u (đã tồn tại)"); continue; }
        $pw = 'Canva#' . random_int(1000, 9999) . 'x';
        $user = $gen->create_user(['username' => $u, 'password' => $pw, 'firstname' => $fn, 'lastname' => $ln, 'email' => "$u@example.invalid", 'lang' => 'vi', 'auth' => 'manual']);
        if ($role === 'manager') { role_assign($DB->get_field('role', 'id', ['shortname' => 'manager']), $user->id, context_coursecat::instance($cat->id)->id); }
        else { $gen->enrol_user($user->id, $CID, $role); }
        $ACCOUNTS[] = [$u, $pw, $role, $note];
    }
});

file_put_contents("$OUTDIR/build_result.json", json_encode(['R' => $R, 'accounts' => $ACCOUNTS, 'log' => $LOG], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
logx("Xong. Khóa học: {$CFG->wwwroot}/course/view.php?id=$CID");
