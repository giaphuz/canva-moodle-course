<?php
define('CLI_SCRIPT', true);
require('C:/wamp64/www/moodle/config.php');
global $DB;
$c = $DB->get_record('course', ['shortname' => 'CANVA-EDTECH-01'], '*', MUST_EXIST);
$modinfo = get_fast_modinfo($c);
$counts = [];
foreach ($modinfo->get_cms() as $cm) { $counts[$cm->modname] = ($counts[$cm->modname] ?? 0) + 1; }
echo "Course {$c->id}: "; print_r($counts);
foreach ($modinfo->get_section_info_all() as $s) {
    echo "Sec {$s->section} [" . ($s->component ?: 'main') . "] " . get_section_name($c, $s) . " | cms=" . count($modinfo->sections[$s->section] ?? []) . ($s->availability ? " | avail=" . $s->availability : '') . "\n";
}
foreach ($DB->get_records('quiz', ['course' => $c->id]) as $q) {
    $n = $DB->count_records('quiz_slots', ['quizid' => $q->id]);
    echo "Quiz {$q->name}: slots=$n sumgrades={$q->sumgrades} grade={$q->grade} behaviour={$q->preferredbehaviour}\n";
}
foreach ($DB->get_records('scorm', ['course' => $c->id]) as $s) {
    echo "SCORM {$s->name}: version={$s->version} scoes=" . $DB->count_records('scorm_scoes', ['scorm' => $s->id]) . " launch={$s->launch} maxgrade={$s->maxgrade}\n";
}
echo "Rubric definitions: " . $DB->count_records_sql("SELECT COUNT(*) FROM {grading_definitions} d JOIN {grading_areas} a ON a.id=d.areaid WHERE d.method='rubric'") .
    " criteria=" . $DB->count_records('gradingform_rubric_criteria') . "\n";
foreach ($DB->get_records('badge', ['courseid' => $c->id]) as $b) { echo "Badge {$b->name}: status={$b->status} criteria=" . $DB->count_records('badge_criteria', ['badgeid' => $b->id]) . "\n"; }
echo "Completion criteria: " . $DB->count_records('course_completion_criteria', ['course' => $c->id]) . "\n";
echo "Glossary entries: " . $DB->count_records_sql("SELECT COUNT(*) FROM {glossary_entries} e JOIN {glossary} g ON g.id=e.glossaryid WHERE g.course=?", [$c->id]) . "\n";
echo "Enrolments: " . $DB->count_records_sql("SELECT COUNT(*) FROM {user_enrolments} ue JOIN {enrol} e ON e.id=ue.enrolid WHERE e.courseid=?", [$c->id]) . " methods=" . implode(',', $DB->get_fieldset_select('enrol', 'enrol', 'courseid=? AND status=0', [$c->id])) . "\n";
echo "Blocks: " . implode(',', $DB->get_fieldset_select('block_instances', 'blockname', 'parentcontextid=?', [context_course::instance($c->id)->id])) . "\n";
