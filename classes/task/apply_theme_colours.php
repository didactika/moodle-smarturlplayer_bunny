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

namespace smarturlplayer_bunny\task;

use smarturlplayer_bunny\colours;

/**
 * Sends the colour of the theme to the Bunny Stream libraries again when it changed since it was last sent.
 *
 * @package    smarturlplayer_bunny
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class apply_theme_colours extends \core\task\scheduled_task {
    /**
     * The name of the task.
     *
     * @return string
     */
    public function get_name(): string {
        return get_string('taskapplycolours', 'smarturlplayer_bunny');
    }

    /**
     * Sends the colour when it changed.
     */
    public function execute(): void {
        $result = colours::apply();

        mtrace('Bunny Stream player colours: ' . $result['state'] . ' (' . $result['colour'] . ')');
    }
}
