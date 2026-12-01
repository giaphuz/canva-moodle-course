<?php
// Kiểm tra lộ trình có điều kiện bằng điểm giả lập, rồi hoàn tác (không để lại dữ liệu).
define('CLI_SCRIPT', true);
require('C:/wamp64/www/moodle/config.php');
require_once($CFG->libdir . '/gradelib.php');
global $DB;
$c = $DB->get_record('course', ['shortname' => 'CANVA-EDTECH-01'], '*', MUST_EXIST);
$sc = $DB->get_record_sql("SELECT s.* FROM {scorm} s JOIN {course_modules} cm ON cm.instance=s.id JOIN {modules} m ON m.id=cm.module AND m.name='scorm' WHERE s.course=? AND cm.idnumber='TKDV'", [$c->id]);
$gi = grade_item::fetch(['itemtype' => 'mod', 'itemmodule' => 'scorm', 'iteminstance' => $sc->id, 'courseid' => $c->id]);
$check = function ($username) use ($c) {
    global $DB; $u = $DB->get_record('user', ['username' => $username]);
    $mi = get_fast_modinfo($c, $u->id); $out = [];
    foreach ([1, 2, 3, 4, 5] as $n) { $s = $mi->get_section_info($n); $out[] = "S$n:" . ($s->available ? 'MỞ' : 'khóa'); }
    return "$username => " . implode(' ', $out);
};
echo "Ban đầu:\n  " . $check('hv_moi') . "\n  " . $check('hv_kha') . "\n";
$u = $DB->get_record('user', ['username' => 'hv_kha']);
foreach ([55, 85] as $score) {
    $gi->update_final_grade($u->id, $score, 'test'); get_fast_modinfo($c, 0, true);
    echo "hv_kha điểm đầu vào $score:\n  " . $check('hv_kha') . "\n";
}
// Hoàn tác
$DB->delete_records('grade_grades', ['itemid' => $gi->id, 'userid' => $u->id]);
$DB->delete_records('grade_grades', ['itemid' => grade_item::fetch_course_item($c->id)->id, 'userid' => $u->id]);
get_fast_modinfo($c, 0, true);
echo "Đã hoàn tác điểm giả lập. " . $check('hv_kha') . "\n";
