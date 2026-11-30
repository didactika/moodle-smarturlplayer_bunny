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

#[CoversClass(colours::class)]
/**
 * Tests the colour the Bunny Stream player takes from the site and how it is sent to the video libraries.
 *
 * @package    smarturlplayer_bunny
 * @category   test
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \smarturlplayer_bunny\colours
 */
final class colours_test extends \advanced_testcase {
    #[\Override]
    protected function setUp(): void {
        global $CFG;

        parent::setUp();
        $this->resetAfterTest();
        require_once($CFG->libdir . '/filelib.php');
        set_config('pullzones', "vz-1.b-cdn.net = 415697\nvz-2.b-cdn.net = 415698", 'smarturlplayer_bunny');
    }

    /**
     * The colour chosen in the settings comes first, then the brand colour of the theme, then the one of Boost.
     */
    public function test_takes_the_chosen_colour_then_the_one_of_the_theme(): void {
        global $CFG;

        $CFG->theme = 'boost';
        set_config('brandcolor', '', 'theme_boost');
        $this->assertSame(colours::MOODLE_PRIMARY, colours::colour());

        set_config('brandcolor', '#AbC', 'theme_boost');
        $this->assertSame('#aabbcc', colours::colour());

        set_config('keycolour', '#123456', 'smarturlplayer_bunny');
        $this->assertSame('#123456', colours::colour());

        set_config('keycolour', 'not a colour', 'smarturlplayer_bunny');
        $this->assertSame('#aabbcc', colours::colour());
    }

    /**
     * The libraries are those of the pull zones and those listed on their own, once each.
     */
    public function test_libraries_of_the_pull_zones_and_the_listed_ones(): void {
        set_config('colourlibraries', '415698, 500000;abc', 'smarturlplayer_bunny');

        $this->assertSame(['415697', '415698', '500000'], colours::libraries());
    }

    /**
     * Nothing is sent unless the site gives the player its colours and has the API key.
     */
    public function test_sends_nothing_when_disabled_or_without_key(): void {
        $this->assertSame('disabled', colours::apply()['state']);

        set_config('themecolours', 1, 'smarturlplayer_bunny');
        $this->assertSame('nokey', colours::apply()['state']);
        $this->assertSame('nokey', colours::last()['state']);
    }

    /**
     * The colour goes to every library once; a second time nothing changed, nothing is sent, unless asked.
     */
    public function test_sends_the_colour_to_every_library_once(): void {
        set_config('themecolours', 1, 'smarturlplayer_bunny');
        set_config('apikey', 'account-key', 'smarturlplayer_bunny');
        set_config('keycolour', '#ff7755', 'smarturlplayer_bunny');
        \curl::mock_response(json_encode(['Id' => 415697, 'PlayerKeyColor' => '#ff7755']));
        \curl::mock_response(json_encode(['Id' => 415698, 'PlayerKeyColor' => '#ff7755']));

        $result = colours::apply();

        $this->assertSame('done', $result['state']);
        $this->assertSame(['415697' => true, '415698' => true], $result['libraries']);
        $this->assertSame('unchanged', colours::apply()['state']);

        \curl::mock_response(json_encode(['Message' => 'The request is not valid']));
        \curl::mock_response(json_encode(['Message' => 'The request is not valid']));
        $again = colours::apply(true);

        $this->assertSame('failed', $again['state']);
        $this->assertStringContainsString('The request is not valid', $again['libraries']['415697']);
        $this->assertStringContainsString('The request is not valid', $again['libraries']['415698']);
        $this->assertSame('failed', colours::last()['state']);
    }
}
