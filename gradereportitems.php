<?php
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * gradereportitems for webservice_ptpdx
 *
 * @package    webservice_ptpdx
 * @copyright  2023 Bismarck Public Schools (https://www.bismarckschools.org)
 * @author     Michael Gerszewski
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// Based off of mod/glossary/showentry_ajax.php
// Designed as a JSONP formatted output to be included as a script tag in a remote site
// to pull gradereportitems for import into other gradebooks
// Inlclude callback=fnName to define the return fnName.

define('AJAX_SCRIPT', true);

require_once('../../config.php');
//require_once('../../../mod/glossary/lib.php');
//require_once('../../enrol/externallib.php');
//require_once('../../grade/report/user/externallib.php');
require_once($CFG->libdir . '/gradelib.php');
require_once($CFG->libdir . '/enrollib.php');
require_once($CFG->libdir . '/filelib.php');

$concept  = optional_param('concept', '', PARAM_CLEAN);
$courseid = optional_param('courseid', 0, PARAM_INT);
$eid      = optional_param('eid', 0, PARAM_INT); // glossary entry id
$displayformat = optional_param('displayformat',-1, PARAM_SAFEDIR);
$itemtype = optional_param('itemtype',-1, PARAM_SAFEDIR);
$itemmodule = optional_param('itemmodule',-1, PARAM_SAFEDIR);
$iteminstance = optional_param('iteminstance',-1, PARAM_INT);

// added for callback name
$callback = optional_param('callback',null, PARAM_TEXT);

$coursecontext = context_course::instance($courseid);
// check if user is authorized to view this page
if(!isloggedin() || isguestuser($USER) || !has_capability('gradereport/grader:view', $coursecontext)){
	// user isn't logged in, is a guest, or can't view this course's grade report
	header("HTTP/1.1 401 Unauthorized");
	exit;
}



if(!$callback) {
	$callback = 'JSON_CALLBACK';
}

/*
$url = new moodle_url('/mod/glossary/showentry.php');
$url->param('concept', $concept);
$url->param('courseid', $courseid);
$url->param('eid', $eid);
$url->param('displayformat', $displayformat);
$PAGE->set_url($url);
*/

// seems to cause redirect that makes the plugin unusable if your session expired, making it open
if ($CFG->forcelogin) {
    require_login();
}

/*
if ($eid) {
    $entry = $DB->get_record('glossary_entries', array('id'=>$eid), '*', MUST_EXIST);
    $glossary = $DB->get_record('glossary', array('id'=>$entry->glossaryid), '*', MUST_EXIST);
    $cm = get_coursemodule_from_instance('glossary', $glossary->id, 0, false, MUST_EXIST);
    $course = $DB->get_record('course', array('id'=>$cm->course), '*', MUST_EXIST);
    require_course_login($course, true, $cm, true, true);
    $entry->glossaryname = $glossary->name;
    $entry->cmid = $cm->id;
    $entry->courseid = $cm->course;
    $entries = array($entry);

} else if ($concept) {
    $course = $DB->get_record('course', array('id'=>$courseid), '*', MUST_EXIST);
    require_course_login($course, true, null, true, true);
    $entries = glossary_get_entries_search($concept, $courseid);

} else {
    print_error('invalidelementid');
}

if ($entries) {
    foreach ($entries as $key => $entry) {
        // Need to get the course where the entry is,
        // in order to check for visibility/approve permissions there
        $entrycourse = $DB->get_record('course', array('id' => $entry->courseid), '*', MUST_EXIST);
        $modinfo = get_fast_modinfo($entrycourse);
        // make sure the entry is visible
        if (empty($modinfo->cms[$entry->cmid]->uservisible)) {
            unset($entries[$key]);
            continue;
        }
        // make sure the entry is approved (or approvable by current user)
        if (!$entry->approved and ($USER->id != $entry->userid)) {
            $context = get_context_instance(CONTEXT_MODULE, $entry->cmid);
            if (!has_capability('mod/glossary:approve', $context)) {
                unset($entries[$key]);
                continue;
            }
        }

        $context = get_context_instance(CONTEXT_MODULE, $entry->cmid);
        $definition = file_rewrite_pluginfile_urls($entry->definition, 'pluginfile.php', $context->id, 'mod_glossary', 'entry', $entry->id);

        $options = new stdClass();
        $options->para = false;
        $options->trusted = $entry->definitiontrust;
        $options->context = $context;
        $entries[$key]->definition = format_text($definition, $entry->definitionformat, $options);

        $entries[$key]->footer = "<p style=\"text-align:right\">&raquo;&nbsp;<a href=\"$CFG->wwwroot/mod/glossary/view.php?g=$entry->glossaryid\">".format_string($entry->glossaryname,true)."</a></p>";
        add_to_log($entry->courseid, 'glossary', 'view entry', "showentry.php?eid=$entry->id", $entry->id, $entry->cmid);
    }
}
*/

//$entries = core_enrol_external::get_users_courses($USER->id);

//$entries = grade_item::fetch_all(array('courseid'=>$courseid));
//$entries = gradereport_user_external::get_grade_items($courseid);

// Start setting up the page.
$PAGE->set_context($coursecontext);

$courseusers = get_enrolled_users($coursecontext, '',0,'u.id, u.idnumber, u.email, u.lastname, u.firstname', null, 0, 0, true);
$entries = grade_get_grades($courseid, $itemtype, $itemmodule, $iteminstance, array_keys($courseusers));
//$entries->params = array($coursecontext, $courseid, $itemtype, $itemmodule, $iteminstance);
echo $OUTPUT->header();

$result = new stdClass;
$result->success = true;
$result->grades = $entries;
$result->students = $courseusers;

// added callback wrapper function
if ($callback == '-1'){
	echo json_encode($result);
}
else {
	echo $callback.'('.json_encode($result).');';
}

echo $OUTPUT->footer();

