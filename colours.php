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
 * Sends the colour of the player to the Bunny Stream libraries now, from the settings page.
 *
 * @package    smarturlplayer_bunny
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require(__DIR__ . '/../../../../../config.php');
require_once($CFG->libdir . '/adminlib.php');

require_login();
require_capability('moodle/site:config', context_system::instance());
require_sesskey();

$result = \smarturlplayer_bunny\colours::apply(true);
$back = new moodle_url('/admin/settings.php', ['section' => 'modsmarturl_smarturlplayer_bunny']);
$type = $result['state'] === 'done' ? \core\output\notification::NOTIFY_SUCCESS : \core\output\notification::NOTIFY_WARNING;

redirect($back, get_string('colours_' . $result['state'], 'smarturlplayer_bunny', $result['colour']), null, $type);
