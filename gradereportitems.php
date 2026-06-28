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

// Designed as a JSONP formatted output to be included as a script tag in a remote site
// to pull gradereportitems for import into other gradebooks
// Inlclude callback=fnName to define the return fnName.

define('AJAX_SCRIPT', true);

require_once('../../config.php');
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

// seems to cause redirect that makes the plugin unusable if your session expired, making it open
if ($CFG->forcelogin) {
    require_login();
}

// Start setting up the page.
$PAGE->set_context($coursecontext);

$courseusers = get_enrolled_users($coursecontext, '',0,'u.id, u.idnumber, u.email, u.lastname, u.firstname', null, 0, 0, true);
$entries = grade_get_grades($courseid, $itemtype, $itemmodule, $iteminstance, array_keys($courseusers));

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
