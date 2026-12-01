<?php
// Tạo 12 tài khoản cho bạn bè test khóa CANVA-EDTECH-01. Bỏ qua tên đăng nhập đã tồn tại (không ghi đè).
// Mỗi tài khoản: mật khẩu tạm ngẫu nhiên, bắt buộc đổi mật khẩu khi đăng nhập lần đầu.
define('CLI_SCRIPT', true);
require('C:/wamp64/www/moodle/config.php');
require_once($CFG->dirroot . '/user/lib.php');
\core\session\manager::set_user(get_admin());
global $DB;
$gen = \core\test\phpunit\phpunit_util::get_data_generator();
$course = $DB->get_record('course', ['shortname' => 'CANVA-EDTECH-01'], '*', MUST_EXIST);
$cat = $DB->get_record('course_categories', ['id' => $course->category], '*', MUST_EXIST);

function strongpw() {
    $up = 'ABCDEFGHJKLMNPQRSTUVWXYZ'; $lo = 'abcdefghijkmnpqrstuvwxyz'; $dg = '23456789'; $sy = '#@!';
    $p = $up[random_int(0, 23)] . $lo[random_int(0, 23)] . $lo[random_int(0, 23)] . $lo[random_int(0, 23)] . $sy[random_int(0, 2)] . $dg[random_int(0, 7)] . $dg[random_int(0, 7)] . $dg[random_int(0, 7)] . $dg[random_int(0, 7)] . $lo[random_int(0, 23)];
    return $p;
}
$plan = [
    ['quanly01', 'Quản lý', '01', 'manager', 'Quản lý (Manager) cấp danh mục CLB EdTech Bách Khoa', 'Lead nhóm: quản lý khóa học trong danh mục, xem báo cáo'],
    ['giaovien01', 'Giáo viên', '01', 'editingteacher', 'Giáo viên (Teacher)', 'Soạn và sửa nội dung bài học, quiz, video'],
    ['giaovien02', 'Giáo viên', '02', 'editingteacher', 'Giáo viên (Teacher)', 'Soạn và sửa nội dung bài học, quiz, video'],
    ['chamdiem01', 'Người chấm', '01', 'teacher', 'Giáo viên không chỉnh sửa (người chấm)', 'Chấm rubric, trả lời diễn đàn, cấp huy hiệu Xuất sắc'],
    ['chamdiem02', 'Người chấm', '02', 'teacher', 'Giáo viên không chỉnh sửa (người chấm)', 'Chấm rubric, trả lời diễn đàn, cấp huy hiệu Xuất sắc'],
    ['chamdiem03', 'Người chấm', '03', 'teacher', 'Giáo viên không chỉnh sửa (người chấm)', 'Chấm rubric, trả lời diễn đàn, cấp huy hiệu Xuất sắc'],
];
for ($i = 1; $i <= 6; $i++) { $n = sprintf('%02d', $i); $plan[] = ["hocvien$n", 'Học viên', $n, 'student', 'Học viên (Student)', 'Học khóa Canva, làm bài, nộp sản phẩm']; }

$out = [];
foreach ($plan as [$u, $fn, $ln, $role, $rolelabel, $task]) {
    if ($DB->record_exists('user', ['username' => $u, 'deleted' => 0])) { echo "Bỏ qua $u (đã tồn tại)\n"; continue; }
    $pw = strongpw();
    $user = $gen->create_user(['username' => $u, 'password' => $pw, 'firstname' => $fn, 'lastname' => $ln, 'email' => "$u@example.invalid", 'lang' => 'vi', 'auth' => 'manual', 'city' => 'Hà Nội', 'country' => 'VN']);
    // Không bắt buộc đổi mật khẩu (theo yêu cầu 28/11/2026).
    if ($role === 'manager') {
        role_assign($DB->get_field('role', 'id', ['shortname' => 'manager']), $user->id, context_coursecat::instance($cat->id)->id);
    } else {
        $gen->enrol_user($user->id, $course->id, $role, 'manual');
    }
    $out[] = ['username' => $u, 'password' => $pw, 'role' => $role, 'rolelabel' => $rolelabel, 'task' => $task, 'name' => "$fn $ln"];
    echo "Đã tạo $u ($role)\n";
}
file_put_contents(__DIR__ . '/out/accounts_12.json', json_encode(['wwwroot' => $CFG->wwwroot, 'courseid' => $course->id, 'coursename' => $course->fullname, 'accounts' => $out], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "Xong: " . count($out) . " tài khoản\n";
