<?php
// Chỉ xóa khóa học CANVA-EDTECH-01 và 5 tài khoản demo do script build.php tạo (không đụng dữ liệu khác).
define('CLI_SCRIPT', true);
require('C:/wamp64/www/moodle/config.php');
require_once($CFG->dirroot . '/user/lib.php');
\core\session\manager::set_user(get_admin());
global $DB;
if ($c = $DB->get_record('course', ['shortname' => 'CANVA-EDTECH-01'])) { ob_start(); delete_course($c, false); ob_end_clean(); echo "Đã xóa khóa học id={$c->id}\n"; }
foreach (['hv_moi', 'hv_kha', 'nguoi_cham', 'giang_vien', 'quan_ly'] as $u) {
    if ($user = $DB->get_record('user', ['username' => $u, 'deleted' => 0, 'email' => "$u@example.invalid"])) { delete_user($user); echo "Đã xóa tài khoản demo $u\n"; }
}
