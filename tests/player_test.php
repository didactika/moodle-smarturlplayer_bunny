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

namespace smarturlplayer_bunny;

use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(player::class)]
/**
 * Tests the links the Bunny Stream player recognises and the embed URL it builds from the site settings.
 *
 * @package    smarturlplayer_bunny
 * @category   test
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \smarturlplayer_bunny\player
 */
final class player_test extends \advanced_testcase {
    /** @var string A video of the test library. */
    private const VIDEO = '02cdbbc9-17b9-4c2f-86cd-8049bc7477ce';

    /**
     * The parameters of the embed URL of a target.
     *
     * @param array $target The target.
     * @return array
     */
    private static function query(array $target): array {
        parse_str((string)parse_url($target['embedurl'], PHP_URL_QUERY), $query);
        return $query;
    }

    /**
     * The embed and play links of Bunny Stream play in the player, with the start time of the link.
     */
    public function test_embed_and_play_links(): void {
        $this->resetAfterTest();
        $player = new player();

        $links = [
            'https://iframe.mediadelivery.net/embed/415697/' . self::VIDEO . '?t=90',
            'https://player.mediadelivery.net/play/415697/' . self::VIDEO . '?t=90',
            'https://video.bunnycdn.com/play/415697/' . strtoupper(self::VIDEO) . '?t=90',
        ];
        $embed = 'https://player.mediadelivery.net/embed/415697/' . self::VIDEO . '?';
        foreach ($links as $url) {
            $target = $player->describe($url);
            $this->assertNotNull($target, $url);
            $this->assertSame('frame', $target['kind']);
            $this->assertTrue($target['playable']);
            $this->assertStringStartsWith($embed, $target['embedurl']);
            $this->assertSame(['t' => '90'], self::query($target), $url);
            $this->assertNull($target['poster']);
        }
    }

    /**
     * A link to the CDN of a library plays only when the site names the library of its pull zone, with its thumbnail.
     */
    public function test_cdn_links_need_their_library(): void {
        $this->resetAfterTest();
        $url = 'https://vz-84c630ac-1e6.b-cdn.net/' . self::VIDEO . '/play_720p.mp4';
        $this->assertNull((new player())->describe($url));

        set_config('pullzones', "vz-84c630ac-1e6.b-cdn.net = 415697\nnot a line", 'smarturlplayer_bunny');
        $target = (new player())->describe($url);

        $this->assertStringStartsWith('https://player.mediadelivery.net/embed/415697/' . self::VIDEO, $target['embedurl']);
        $this->assertSame('https://vz-84c630ac-1e6.b-cdn.net/' . self::VIDEO . '/thumbnail.jpg', $target['poster']);
        $embed = (new player())->describe('https://iframe.mediadelivery.net/embed/415697/' . self::VIDEO);
        $this->assertSame($target['poster'], $embed['poster']);
    }

    /**
     * Every option set reaches the embed URL; one left to the library does not.
     */
    public function test_every_setting_reaches_the_embed(): void {
        $this->resetAfterTest();
        $config = [
            'autoplay' => 'on', 'muted' => 'on', 'loop' => 'off', 'preload' => 'off', 'responsive' => 'on',
            'playsinline' => 'on', 'chromecast' => 'off', 'showspeed' => 'on', 'rememberposition' => 'on',
            'playerhost' => 'iframe.mediadelivery.net', 'captions' => player::LANGUAGE_OF_VIEWER, 'captionsauto' => 1,
        ];
        foreach ($config as $name => $value) {
            set_config($name, $value, 'smarturlplayer_bunny');
        }

        $target = (new player())->describe('https://player.mediadelivery.net/embed/415697/' . self::VIDEO);
        $query = self::query($target);

        $this->assertStringStartsWith('https://iframe.mediadelivery.net/embed/415697/', $target['embedurl']);
        $this->assertSame([
            'autoplay' => 'true', 'muted' => 'true', 'loop' => 'false', 'preload' => 'false', 'responsive' => 'true',
            'playsinline' => 'true', 'chromecast' => 'false', 'showSpeed' => 'true', 'rememberPosition' => 'true',
            'captions' => 'en-auto',
        ], $query);
    }

    /**
     * With the key of the library every address is signed as Bunny Stream asks and expires.
     */
    public function test_signs_the_address(): void {
        $this->resetAfterTest();
        set_config('tokenkey', 'library-security-key', 'smarturlplayer_bunny');
        set_config('tokenlifetime', 600, 'smarturlplayer_bunny');

        $before = time();
        $query = self::query((new player())->describe('https://player.mediadelivery.net/embed/415697/' . self::VIDEO));

        $this->assertGreaterThanOrEqual($before + 600, (int)$query['expires']);
        $this->assertLessThanOrEqual(time() + 600, (int)$query['expires']);
        $this->assertSame(hash('sha256', 'library-security-key' . self::VIDEO . $query['expires']), $query['token']);
    }

    /**
     * Links that are not videos of Bunny Stream are left to the other players.
     */
    public function test_ignores_other_links(): void {
        $this->resetAfterTest();
        $player = new player();

        $this->assertNull($player->describe('https://example.org/video.mp4'));
        $this->assertNull($player->describe('https://player.mediadelivery.net/embed/415697/not-a-video'));
        $this->assertNull($player->describe('https://youtu.be/dQw4w9WgXcQ'));
    }
}
