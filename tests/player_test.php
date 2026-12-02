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
    private const VIDEO = '0a1b2c3d-4e5f-4a6b-8c7d-9e0f1a2b3c4d';

    /**
     * The tests ask no player of Bunny for a pull zone unless they say what it answers.
     */
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        set_config('discoverpullzones', 0, 'smarturlplayer_bunny');
    }

    /**
     * Checks that no player was asked: the answer left for one is still there. Takes it, so no later test gets it.
     *
     * @param string $answer The answer left for a player.
     */
    private function assert_not_asked(string $answer): void {
        global $CFG;
        require_once($CFG->libdir . '/filelib.php');
        $this->assertSame($answer, (new \curl())->get('https://player.mediadelivery.net/'));
    }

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
            'https://iframe.mediadelivery.net/embed/100001/' . self::VIDEO . '?t=90',
            'https://player.mediadelivery.net/play/100001/' . self::VIDEO . '?t=90',
            'https://video.bunnycdn.com/play/100001/' . strtoupper(self::VIDEO) . '?t=90',
        ];
        $embed = 'https://player.mediadelivery.net/embed/100001/' . self::VIDEO . '?';
        foreach ($links as $url) {
            $target = $player->describe($url);
            $this->assertNotNull($target, $url);
            $this->assertSame('frame', $target['kind']);
            $this->assertTrue($target['playable']);
            $this->assertStringStartsWith($embed, $target['embedurl']);
            $this->assertSame(['t' => '90'], self::query($target), $url);
            $this->assertNull($target['poster']);
            $this->assertContains('encrypted-media', $target['allow'], 'A library with DRM needs it to play.');
        }
    }

    /**
     * A link to the CDN of a library plays only when the site names the library of its pull zone, with its thumbnail.
     */
    public function test_cdn_links_need_their_library(): void {
        $this->resetAfterTest();
        $url = 'https://vz-0a1b2c3d-4e5.b-cdn.net/' . self::VIDEO . '/play_720p.mp4';
        $this->assertNull((new player())->describe($url));

        set_config('pullzones', "vz-0a1b2c3d-4e5.b-cdn.net = 100001\nnot a line", 'smarturlplayer_bunny');
        $target = (new player())->describe($url);

        $this->assertStringStartsWith('https://player.mediadelivery.net/embed/100001/' . self::VIDEO, $target['embedurl']);
        $this->assertSame('https://vz-0a1b2c3d-4e5.b-cdn.net/' . self::VIDEO . '/thumbnail.jpg', $target['poster']);
        $embed = (new player())->describe('https://iframe.mediadelivery.net/embed/100001/' . self::VIDEO);
        $this->assertSame($target['poster'], $embed['poster']);
    }

    /**
     * The pull zone of a library the site does not name is found once in the player of a video, and kept.
     */
    public function test_finds_the_pull_zone_of_a_library(): void {
        set_config('discoverpullzones', 1, 'smarturlplayer_bunny');
        $link = 'https://player.mediadelivery.net/play/100001/' . self::VIDEO;
        $thumbnail = 'https://vz-0a1b2c3d-4e5.b-cdn.net/' . self::VIDEO . '/thumbnail.jpg';
        \curl::mock_response('<meta property="og:image" content="' . $thumbnail . '">');

        $this->assertSame($thumbnail, (new player())->describe($link)['poster']);

        // Kept: another video of the library does not ask again, whatever a player would answer now.
        $answer = '<meta property="og:image" content="https://vz-ffffffff-fff.b-cdn.net/x/thumbnail.jpg">';
        \curl::mock_response($answer);
        $other = '0f0e0d0c-0b0a-4908-8706-050403020100';
        $this->assertSame(
            'https://vz-0a1b2c3d-4e5.b-cdn.net/' . $other . '/thumbnail.jpg',
            (new player())->describe('https://player.mediadelivery.net/embed/100001/' . $other)['poster'],
        );
        $this->assert_not_asked($answer);
    }

    /**
     * A library whose player does not show its pull zone has no thumbnail, and is not asked again for a day.
     */
    public function test_a_pull_zone_not_found_waits_a_day(): void {
        set_config('discoverpullzones', 1, 'smarturlplayer_bunny');
        $link = 'https://player.mediadelivery.net/embed/100001/' . self::VIDEO;
        $thumbnail = 'https://vz-0a1b2c3d-4e5.b-cdn.net/' . self::VIDEO . '/thumbnail.jpg';
        \curl::mock_response('<html><title>Forbidden</title></html>');
        $this->assertNull((new player())->describe($link)['poster']);

        \curl::mock_response('<meta property="og:image" content="' . $thumbnail . '">');
        $this->assertNull((new player())->describe($link)['poster']);

        \cache::make('smarturlplayer_bunny', 'pullzones')->set('libraries', ['100001' => ['host' => '', 'retry' => time() - 1]]);
        $this->assertSame($thumbnail, (new player())->describe($link)['poster']);
    }

    /**
     * The settings page lists the pull zones found, but not the libraries the site names or whose pull zone was not found.
     */
    public function test_lists_the_pull_zones_found(): void {
        set_config('discoverpullzones', 1, 'smarturlplayer_bunny');
        \cache::make('smarturlplayer_bunny', 'pullzones')->set('libraries', [
            '826050' => ['host' => 'vz-1d5bfcf7-e54.b-cdn.net', 'retry' => 0],
            '100001' => ['host' => 'vz-0a1b2c3d-4e5.b-cdn.net', 'retry' => 0],
            '100002' => ['host' => '', 'retry' => time() + DAYSECS],
        ]);
        set_config('pullzones', 'vz-0a1b2c3d-4e5.b-cdn.net = 100001', 'smarturlplayer_bunny');

        $this->assertSame(['826050' => 'vz-1d5bfcf7-e54.b-cdn.net'], player::found_pull_zones());
    }

    /**
     * A pull zone the site names is used without asking, and nothing is asked when finding them is off.
     */
    public function test_named_pull_zones_and_no_finding(): void {
        set_config('discoverpullzones', 1, 'smarturlplayer_bunny');
        set_config('pullzones', 'vz-0a1b2c3d-4e5.b-cdn.net = 100001', 'smarturlplayer_bunny');
        $answer = '<meta property="og:image" content="https://vz-ffffffff-fff.b-cdn.net/x/thumbnail.jpg">';
        \curl::mock_response($answer);
        $named = (new player())->describe('https://player.mediadelivery.net/embed/100001/' . self::VIDEO)['poster'];
        $this->assertSame('https://vz-0a1b2c3d-4e5.b-cdn.net/' . self::VIDEO . '/thumbnail.jpg', $named);

        set_config('discoverpullzones', 0, 'smarturlplayer_bunny');
        $this->assertNull((new player())->describe('https://player.mediadelivery.net/embed/100002/' . self::VIDEO)['poster']);
        $this->assert_not_asked($answer);
    }

    /**
     * Every option set reaches the embed URL; one left to the library does not.
     */
    public function test_every_setting_reaches_the_embed(): void {
        $this->resetAfterTest();
        $config = [
            'autoplay' => 'on', 'muted' => 'on', 'loop' => 'off', 'preload' => 'off', 'playsinline' => 'on',
            'chromecast' => 'off', 'showspeed' => 'on', 'rememberposition' => 'on', 'compactcontrols' => 'off',
            'showheatmap' => 'on', 'remembersettings' => 'off', 'levelcap' => 'on', 'disableairplay' => 'on',
            'disableiosplayer' => 'off', 'playerhost' => 'iframe.mediadelivery.net',
            'captions' => player::LANGUAGE_OF_VIEWER, 'captionsauto' => 1, 'interfacelanguage' => 'es', 'nativehls' => 'safari',
        ];
        foreach ($config as $name => $value) {
            set_config($name, $value, 'smarturlplayer_bunny');
        }

        $target = (new player())->describe('https://player.mediadelivery.net/embed/100001/' . self::VIDEO);
        $query = self::query($target);

        $this->assertStringStartsWith('https://iframe.mediadelivery.net/embed/100001/', $target['embedurl']);
        $this->assertSame([
            'autoplay' => 'true', 'muted' => 'true', 'loop' => 'false', 'preload' => 'false', 'playsinline' => 'true',
            'chromecast' => 'false', 'showSpeed' => 'true', 'rememberPosition' => 'true', 'compactControls' => 'false',
            'showHeatmap' => 'true', 'rememberSettings' => 'false', 'levelCap' => 'true', 'disableAirPlay' => 'true',
            'disableIosPlayer' => 'false', 'captions' => 'en-auto', 'lang' => 'es', 'nativeHls' => 'safari',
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
        $query = self::query((new player())->describe('https://player.mediadelivery.net/embed/100001/' . self::VIDEO));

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
        $this->assertNull($player->describe('https://player.mediadelivery.net/embed/100001/not-a-video'));
        $this->assertNull($player->describe('https://youtu.be/dQw4w9WgXcQ'));
    }

    /**
     * With code for the page of the player, the player is shown inside that page of the site; with none, directly.
     */
    public function test_page_of_the_player(): void {
        $this->resetAfterTest();
        $link = 'https://player.mediadelivery.net/embed/100001/' . self::VIDEO;
        $direct = (new player())->describe($link)['embedurl'];
        $this->assertStringStartsWith($link, $direct);

        set_config('bodycode', '<script>window.ready = true;</script>', 'smarturlplayer_bunny');
        $page = (new player())->describe($link)['embedurl'];
        parse_str((string)parse_url($page, PHP_URL_QUERY), $query);

        $this->assertStringStartsWith((new \moodle_url('/mod/smarturl/media/player/bunny/embed.php'))->out(false), $page);
        $this->assertStringStartsWith($link, $query['src']);
        $this->assertTrue(player::is_embed_url($query['src']));
    }

    /**
     * The page of the player only holds the embed address of a video of Bunny Stream.
     */
    public function test_page_holds_only_bunny_players(): void {
        $this->assertTrue(player::is_embed_url('https://iframe.mediadelivery.net/embed/100001/' . self::VIDEO . '?t=30'));
        $this->assertFalse(player::is_embed_url('http://player.mediadelivery.net/embed/100001/' . self::VIDEO));
        $this->assertFalse(player::is_embed_url('https://example.org/embed/100001/' . self::VIDEO));
        $this->assertFalse(player::is_embed_url('https://player.mediadelivery.net.example.org/embed/100001/' . self::VIDEO));
        $this->assertFalse(player::is_embed_url('https://player.mediadelivery.net/play/100001/' . self::VIDEO));
        $this->assertFalse(player::is_embed_url('https://player.mediadelivery.net/embed/100001/not-a-video'));
        $this->assertFalse(player::is_embed_url('javascript:alert(1)'));
    }
}
