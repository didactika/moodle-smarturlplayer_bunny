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
 * The page of the site that holds the Bunny Stream player, with the code the site adds at the end of its head and body.
 *
 * @package    smarturlplayer_bunny
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require(__DIR__ . '/../../../../../config.php');

require_login();
// The page is only opened from a page of this site the person was shown: its address carries their session key.
require_sesskey();

$src = required_param('src', PARAM_URL);
if (!\smarturlplayer_bunny\player::is_embed_url($src)) {
    throw new moodle_exception('invalidurl');
}

$PAGE->set_context(context_system::instance());
$PAGE->set_url(new moodle_url('/mod/smarturl/media/player/bunny/embed.php', ['src' => $src]));

if (empty($CFG->allowframembedding)) {
    @header('X-Frame-Options: SAMEORIGIN');
}

$config = get_config('smarturlplayer_bunny');
echo $OUTPUT->render_from_template('smarturlplayer_bunny/player_page', [
    'lang' => current_language(),
    'title' => get_string('pluginname', 'smarturlplayer_bunny'),
    'src' => $src,
    'headcode' => (string)($config->headcode ?? ''),
    'bodycode' => (string)($config->bodycode ?? ''),
]);
