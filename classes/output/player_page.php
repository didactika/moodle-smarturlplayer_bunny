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

namespace smarturlplayer_bunny\output;

use smarturlplayer_bunny\player;

/**
 * The page of the site that holds the Bunny Stream player, with the code the site adds at the end of its head and body.
 *
 * @package    smarturlplayer_bunny
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class player_page implements \renderable, \templatable {
    /**
     * Holds a player.
     *
     * @param string $src The embed address of a video in the Bunny Stream player.
     */
    private function __construct(
        /** @var string The embed address of a video in the Bunny Stream player. */
        private readonly string $src,
    ) {
    }

    /**
     * The page a request asks for, only when it comes from a page of this site the person was shown and names the embed
     * address of a video of Bunny Stream.
     *
     * @param string $src The address the request names.
     * @param string $sesskey The session key the request carries.
     * @return self
     * @throws \moodle_exception When the session key is not the one of the person, or the address is not a Bunny player.
     */
    public static function from_request(string $src, string $sesskey): self {
        // An empty key would make confirm_sesskey() look for one in the request itself.
        if ($sesskey === '' || !confirm_sesskey($sesskey)) {
            throw new \moodle_exception('invalidsesskey');
        }
        if (!player::is_embed_url($src)) {
            throw new \moodle_exception('invalidurl');
        }
        return new self($src);
    }

    /**
     * The address of the player the page holds.
     *
     * @return string
     */
    public function get_src(): string {
        return $this->src;
    }

    /**
     * Exports the page for the template smarturlplayer_bunny/player_page.
     *
     * @param \renderer_base $output The renderer.
     * @return array
     */
    public function export_for_template(\renderer_base $output): array {
        $config = get_config('smarturlplayer_bunny');
        return [
            'lang' => current_language(),
            'title' => get_string('pluginname', 'smarturlplayer_bunny'),
            'src' => $this->src,
            'allow' => implode('; ', player::FRAME_FEATURES),
            'headcode' => (string)($config->headcode ?? ''),
            'bodycode' => (string)($config->bodycode ?? ''),
        ];
    }
}
