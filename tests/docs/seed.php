<?php
// This file is part of Moodle - https://moodle.org/
//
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Example data of the documentation captures. It creates accounts, a role, a course and a Smart URL with invented names,
 * brings the settings of the extension back to their defaults, and it can run again. The video is the sample that Bunny
 * publishes in the documentation of its embed view token authentication.
 *
 * Options: --remove deletes the example data.
 *
 * @package    smarturlplayer_bunny
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define('CLI_SCRIPT', true);

require(__DIR__ . '/../../../../../../../config.php');
require_once($CFG->libdir . '/clilib.php');
require_once($CFG->libdir . '/testing/generator/lib.php');
require_once($CFG->dirroot . '/user/lib.php');
require_once($CFG->dirroot . '/course/lib.php');

[$options] = cli_get_params(['remove' => false]);

\core\session\manager::set_user(get_admin());

$defaults = [
    'disabled' => 0,
    'playerhost' => 'player.mediadelivery.net',
    'autoplay' => '',
    'muted' => '',
    'loop' => '',
    'preload' => '',
    'playsinline' => '',
    'chromecast' => '',
    'showspeed' => '',
    'rememberposition' => '',
    'compactcontrols' => '',
    'showheatmap' => '',
    'remembersettings' => '',
    'levelcap' => '',
    'disableairplay' => '',
    'disableiosplayer' => '',
    'captions' => '',
    'captionsauto' => 0,
    'interfacelanguage' => '',
    'nativehls' => '',
    'discoverpullzones' => 1,
    'pullzones' => '',
    'tokenkey' => '',
    'tokenlifetime' => HOURSECS,
    'headcode' => '',
    'bodycode' => '',
];
foreach ($defaults as $name => $value) {
    set_config($name, $value, 'smarturlplayer_bunny');
}
\core_plugin_manager::reset_caches();

$people = [
    'bnadmin' => ['Nadia', 'Ferrer'],
    'bnteacher' => ['Iker', 'Salvatierra'],
    'bnstudent' => ['Noa', 'Villalba'],
];
$system = context_system::instance();

if ($options['remove']) {
    if ($course = $DB->get_record('course', ['shortname' => 'BN-FILM'])) {
        delete_course($course, false);
    }
    foreach (array_keys($people) as $username) {
        if ($user = $DB->get_record('user', ['username' => $username, 'deleted' => 0])) {
            delete_user($user);
        }
    }
    if ($roleid = $DB->get_field('role', 'id', ['shortname' => 'bnsiteadmin'])) {
        delete_role($roleid);
    }
    \cache::make('smarturlplayer_bunny', 'pullzones')->purge();
    cli_writeln('Example data removed.');
    exit(0);
}

$password = getenv('DOCS_PASSWORD');
if (!$password) {
    cli_error('Set DOCS_PASSWORD with the password of the example accounts.');
}

$generator = new testing_data_generator();
$ids = [];
foreach ($people as $username => [$firstname, $lastname]) {
    $ids[$username] = (int)$DB->get_field('user', 'id', ['username' => $username, 'deleted' => 0])
        ?: (int)$generator->create_user([
            'username' => $username,
            'firstname' => $firstname,
            'lastname' => $lastname,
            'email' => $username . '@example.com',
            'password' => $password,
            'lang' => 'en',
        ])->id;
}

$roleid = (int)$DB->get_field('role', 'id', ['shortname' => 'bnsiteadmin']);
if (!$roleid) {
    $roleid = create_role('Documentation Bunny administrator', 'bnsiteadmin', '');
    set_role_contextlevels($roleid, [CONTEXT_SYSTEM]);
}
assign_capability('moodle/site:config', CAP_ALLOW, $roleid, $system->id, true);
role_assign($roleid, $ids['bnadmin'], $system->id);
$managerrole = (int)$DB->get_field('role', 'id', ['shortname' => 'manager'], MUST_EXIST);
role_assign($managerrole, $ids['bnadmin'], $system->id);

$courseid = (int)$DB->get_field('course', 'id', ['shortname' => 'BN-FILM']);
if (!$courseid) {
    $course = $generator->create_course([
        'shortname' => 'BN-FILM',
        'fullname' => 'Film Studies',
        'numsections' => 2,
        'startdate' => time() - WEEKSECS,
    ]);
    $courseid = (int)$course->id;
    $generator->enrol_user($ids['bnteacher'], $courseid, 'editingteacher');
    $generator->enrol_user($ids['bnstudent'], $courseid, 'student');
}

$link = 'https://player.mediadelivery.net/embed/759/eb1c4f77-0cda-46be-b47d-1118ad7c2ffe';
$modules = get_coursemodules_in_course('smarturl', $courseid);
if ($modules) {
    $cmid = (int)reset($modules)->id;
} else {
    $cmid = (int)$generator->create_module('smarturl', [
        'course' => $courseid,
        'section' => 1,
        'name' => 'Studio meeting',
        'externalurl' => $link,
        'intro' => 'A short film to discuss framing.',
    ])->cmid;
}

cli_writeln("Example data ready. Course {$courseid}, Smart URL {$cmid}.");
