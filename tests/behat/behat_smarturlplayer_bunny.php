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

// NOTE: no MOODLE_INTERNAL test here, this file may be required by behat before including /config.php.

require_once(__DIR__ . '/../../../../../../../lib/behat/behat_base.php');

/**
 * Steps of the Bunny Stream player.
 *
 * @package    smarturlplayer_bunny
 * @category   test
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class behat_smarturlplayer_bunny extends behat_base {
    /**
     * Opens the page of the site that holds the Bunny Stream player shown on the current page, at the address the
     * current page gives it, with the session key of the person.
     *
     * @When I open the page of the Bunny Stream player
     */
    public function i_open_the_page_of_the_bunny_stream_player(): void {
        $frame = $this->find('css', 'iframe[src*="/mod/smarturl/media/player/bunny/embed.php"]');
        $this->getSession()->visit($frame->getAttribute('src'));
    }
}
