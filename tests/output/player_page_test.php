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

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;

#[CoversClass(player_page::class)]
/**
 * Tests the page of the site that holds the Bunny Stream player (embed.php).
 *
 * @package    smarturlplayer_bunny
 * @category   test
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \smarturlplayer_bunny\output\player_page
 */
final class player_page_test extends \advanced_testcase {
    /** @var string The embed address of a video of the test library. */
    private const SRC = 'https://player.mediadelivery.net/embed/100001/0a1b2c3d-4e5f-4a6b-8c7d-9e0f1a2b3c4d?t=30&autoplay=true';

    /**
     * The page holds the player with the code of the site at the end of its head and of its body.
     */
    public function test_holds_the_player_and_the_code_of_the_site(): void {
        global $PAGE;
        $this->resetAfterTest();
        set_config('headcode', '<meta name="head-code" content="1">', 'smarturlplayer_bunny');
        set_config('bodycode', '<script>window.bodyCode = true;</script>', 'smarturlplayer_bunny');

        $html = $PAGE->get_renderer('core')->render(player_page::from_request(self::SRC, sesskey()));

        $this->assertStringContainsString(
            '<iframe src="' . s(self::SRC) . '" title="' . get_string('pluginname', 'smarturlplayer_bunny') . '"',
            $html,
        );
        $this->assertStringContainsString(
            'allow="autoplay; fullscreen; encrypted-media; picture-in-picture; accelerometer; gyroscope"',
            $html,
        );
        $this->assertMatchesRegularExpression('~<meta name="head-code" content="1">\s*</head>~', $html);
        $this->assertMatchesRegularExpression('~</iframe>\s*<script>window.bodyCode = true;</script>\s*</body>~', $html);
        $this->assertStringContainsString('<html lang="en"', $html);
    }

    /**
     * Without the code of the site the page still holds the player, with nothing else.
     */
    public function test_holds_the_player_without_code(): void {
        global $PAGE;
        $this->resetAfterTest();

        $context = player_page::from_request(self::SRC, sesskey())->export_for_template($PAGE->get_renderer('core'));

        $this->assertSame(self::SRC, $context['src']);
        $this->assertSame('', $context['headcode']);
        $this->assertSame('', $context['bodycode']);
    }

    /**
     * A request without the session key of the person, or with another one, is refused.
     *
     * @dataProvider wrong_session_keys
     * @param string $sesskey The session key the request carries.
     */
    #[DataProvider('wrong_session_keys')]
    public function test_needs_the_session_key(string $sesskey): void {
        $this->expectException(\moodle_exception::class);
        $this->expectExceptionMessage(get_string('invalidsesskey', 'error'));
        player_page::from_request(self::SRC, $sesskey);
    }

    /**
     * Session keys that are not the one of the person.
     *
     * @return array
     */
    public static function wrong_session_keys(): array {
        return [
            'none' => [''],
            'another' => ['notthesesskey'],
        ];
    }

    /**
     * The page only holds the embed address of a video of Bunny Stream, even with the right session key.
     *
     * @dataProvider other_addresses
     * @param string $src The address the request names.
     */
    #[DataProvider('other_addresses')]
    public function test_holds_only_bunny_players(string $src): void {
        $this->expectException(\moodle_exception::class);
        $this->expectExceptionMessage(get_string('invalidurl', 'error'));
        player_page::from_request($src, sesskey());
    }

    /**
     * Addresses that are not the embed address of a video of Bunny Stream.
     *
     * @return array
     */
    public static function other_addresses(): array {
        $video = '100001/0a1b2c3d-4e5f-4a6b-8c7d-9e0f1a2b3c4d';
        return [
            'another site' => ['https://example.org/embed/' . $video],
            'a lookalike host' => ['https://player.mediadelivery.net.example.org/embed/' . $video],
            'without https' => ['http://player.mediadelivery.net/embed/' . $video],
            'a play link' => ['https://player.mediadelivery.net/play/' . $video],
            'empty' => [''],
        ];
    }
}
