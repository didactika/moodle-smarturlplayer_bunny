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

namespace smarturlplayer_bunny\admin;

use smarturlplayer_bunny\player;

/**
 * The pull zones of the video libraries, one `<host> = <library id>` per line, tidied before they are saved.
 *
 * Spaces at either end of a line or around the equals sign, non-breaking spaces, empty lines, the scheme and the closing
 * slash of the host, as they come when the host is copied from Bunny, are taken away; a line that still does not name a
 * host and a library is refused with its number.
 *
 * @package    smarturlplayer_bunny
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class pullzones_setting extends \admin_setting_configtextarea {
    /**
     * Builds the setting, empty by default.
     *
     * @param string $name The name of the setting.
     * @param string $visiblename The label of the setting.
     * @param string $description The description of the setting.
     */
    public function __construct($name, $visiblename, $description) {
        parent::__construct($name, $visiblename, $description, '', PARAM_RAW);
    }

    /**
     * Saves the lines tidied, once the text as it was written is checked, so an error names the line the person sees.
     *
     * @param mixed $data The text written in the setting.
     * @return string Empty when saved, else the error.
     */
    public function write_setting($data) {
        $valid = $this->validate($data);
        if ($valid !== true) {
            return $valid;
        }
        return parent::write_setting(self::tidy((string)$data));
    }

    /**
     * Accepts the text when every line that is not empty names a host and a library once tidied.
     *
     * @param string $data The text written in the setting.
     * @return true|string True, or the error naming the first wrong line.
     */
    public function validate($data) {
        foreach (preg_split('/\R/u', (string)$data) as $number => $line) {
            $line = player::tidy_pull_zone_line($line);
            if ($line !== '' && !preg_match(player::PULL_ZONE_LINE, $line)) {
                return get_string('pullzonesinvalid', 'smarturlplayer_bunny', (object)[
                    'line' => $number + 1,
                    'text' => s($line),
                ]);
            }
        }
        return true;
    }

    /**
     * The text with each line tidied and no empty line.
     *
     * @param string $data The text written in the setting.
     * @return string
     */
    public static function tidy(string $data): string {
        $lines = array_map([player::class, 'tidy_pull_zone_line'], preg_split('/\R/u', $data));
        return implode("\n", array_filter($lines, fn(string $line): bool => $line !== ''));
    }
}
