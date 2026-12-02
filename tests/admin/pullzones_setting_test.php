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

use PHPUnit\Framework\Attributes\CoversClass;
use smarturlplayer_bunny\player;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/adminlib.php');

#[CoversClass(pullzones_setting::class)]
/**
 * Tests the setting of the pull zones of the video libraries.
 *
 * @package    smarturlplayer_bunny
 * @category   test
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \smarturlplayer_bunny\admin\pullzones_setting
 */
final class pullzones_setting_test extends \advanced_testcase {
    /**
     * The setting of the pull zones, as settings.php builds it.
     *
     * @return pullzones_setting
     */
    private static function setting(): pullzones_setting {
        return new pullzones_setting('smarturlplayer_bunny/pullzones', 'Pull zones', '');
    }

    /**
     * Lines written or pasted with spaces, the scheme or a closing slash are saved tidy, and play.
     */
    public function test_saves_the_lines_tidy(): void {
        $this->resetAfterTest();
        $written = "  vz-1d5bfcf7-e54.b-cdn.net = 826050  \r\n"
            . "\n"
            . "VZ-0A1B2C3D-4E5.b-cdn.net\u{00A0}=\u{00A0}100001\n"
            . "https://vz-9f8e7d6c-5b4.b-cdn.net/=100002\t\n";

        $this->assertSame('', self::setting()->write_setting($written));

        $this->assertSame(
            "vz-1d5bfcf7-e54.b-cdn.net = 826050\nvz-0a1b2c3d-4e5.b-cdn.net = 100001\nvz-9f8e7d6c-5b4.b-cdn.net = 100002",
            get_config('smarturlplayer_bunny', 'pullzones'),
        );
        $this->assertSame([
            'vz-1d5bfcf7-e54.b-cdn.net' => '826050',
            'vz-0a1b2c3d-4e5.b-cdn.net' => '100001',
            'vz-9f8e7d6c-5b4.b-cdn.net' => '100002',
        ], player::pull_zones());
    }

    /**
     * An empty setting is saved empty.
     */
    public function test_saves_nothing(): void {
        $this->resetAfterTest();
        $this->assertSame('', self::setting()->write_setting(" \n\r\n "));
        $this->assertSame('', get_config('smarturlplayer_bunny', 'pullzones'));
    }

    /**
     * A line that names no pull zone and library is refused with the number the person sees, and nothing is saved.
     */
    public function test_refuses_a_wrong_line(): void {
        $this->resetAfterTest();
        set_config('pullzones', 'vz-1d5bfcf7-e54.b-cdn.net = 826050', 'smarturlplayer_bunny');

        $error = self::setting()->write_setting("vz-0a1b2c3d-4e5.b-cdn.net = 100001\n\nvz-9f8e7d6c-5b4.b-cdn.net 100002");

        $this->assertSame(get_string('pullzonesinvalid', 'smarturlplayer_bunny', (object)[
            'line' => 3,
            'text' => 'vz-9f8e7d6c-5b4.b-cdn.net 100002',
        ]), $error);
        $this->assertSame('vz-1d5bfcf7-e54.b-cdn.net = 826050', get_config('smarturlplayer_bunny', 'pullzones'));
    }

    /**
     * The settings page lists under the field the pull zones the site found, ready to be copied into it.
     */
    public function test_settings_page_lists_the_pull_zones_found(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $description = fn(): string => admin_get_root(true, true)
            ->locate('modsmarturl_smarturlplayer_bunny')->settings->smarturlplayer_bunnypullzones->description;
        $this->assertStringNotContainsString('pullzones-found', $description());

        \cache::make('smarturlplayer_bunny', 'pullzones')->set('libraries', [
            '826050' => ['host' => 'vz-1d5bfcf7-e54.b-cdn.net', 'retry' => 0],
        ]);

        $this->assertStringContainsString('<pre class="mb-0">vz-1d5bfcf7-e54.b-cdn.net = 826050</pre>', $description());
    }

    /**
     * Lines saved before the setting tidied them still play, non-breaking spaces included.
     */
    public function test_reads_lines_saved_before(): void {
        $this->resetAfterTest();
        set_config('pullzones', "  vz-1d5bfcf7-e54.b-cdn.net\u{00A0}= 826050 \r\nnot a line", 'smarturlplayer_bunny');
        $this->assertSame(['vz-1d5bfcf7-e54.b-cdn.net' => '826050'], player::pull_zones());
    }
}
