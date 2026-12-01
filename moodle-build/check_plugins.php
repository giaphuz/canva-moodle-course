<?php
define('CLI_SCRIPT', true);
require('C:/wamp64/www/moodle/config.php');
\core\session\manager::set_user(get_admin());
$c = $DB->get_record('course', ['shortname' => 'CANVA-EDTECH-01'], '*', MUST_EXIST);
foreach ($DB->get_records('customcert', ['course' => $c->id]) as $cc) {
    $pages = $DB->get_records('customcert_pages', ['templateid' => $cc->templateid]);
    $n = 0; foreach ($pages as $p) { $n += $DB->count_records('customcert_elements', ['pageid' => $p->id]); }
    $cm = get_coursemodule_from_instance('customcert', $cc->id, $c->id);
    echo "Cert {$cc->name}: pages=" . count($pages) . " elements=$n avail={$cm->availability} email={$cc->emailstudents} auto={$cc->issueautomatically}\n";
    $tpl = \mod_customcert\template::from_record($DB->get_record('customcert_templates', ['id' => $cc->templateid]));
    $pdf = $tpl->generate_pdf(true, null, true);
    file_put_contents(__DIR__ . "/out/cert_preview_{$cc->id}.pdf", $pdf); echo "  -> out/cert_preview_{$cc->id}.pdf " . strlen($pdf) . " bytes\n";
}
echo "Checklists: " . $DB->count_records('checklist', ['course' => $c->id]) . " items=" . $DB->count_records_sql("SELECT COUNT(*) FROM {checklist_item} i JOIN {checklist} l ON l.id=i.checklist WHERE l.course=?", [$c->id]) . "\n";
echo "Blocks: " . implode(',', $DB->get_fieldset_select('block_instances', 'blockname', 'parentcontextid=? ORDER BY defaultweight', [context_course::instance($c->id)->id])) . "\n";
$x = $DB->get_record('block_xp_config', ['courseid' => $c->id]); echo "XP: enabled={$x->enabled} levels={$x->levels} title={$x->blocktitle}\n  levelsdata=" . substr($x->levelsdata, 0, 300) . "\n";
