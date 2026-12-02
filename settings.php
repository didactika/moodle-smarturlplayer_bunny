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
 * Bunny Stream player settings, in sections: the player, playback, captions, the libraries and the page of the player.
 *
 * @package    smarturlplayer_bunny
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {
    $component = 'smarturlplayer_bunny';

    $settings->add(new admin_setting_heading(
        $component . '/player',
        get_string('player', $component),
        get_string('player_desc', $component),
    ));
    $settings->add(new admin_setting_configselect(
        $component . '/playerhost',
        get_string('playerhost', $component),
        get_string('playerhost_desc', $component),
        'player.mediadelivery.net',
        array_combine(\smarturlplayer_bunny\player::PLAYER_HOSTS, \smarturlplayer_bunny\player::PLAYER_HOSTS),
    ));

    $settings->add(new admin_setting_heading(
        $component . '/playback',
        get_string('playback', $component),
        get_string('playback_desc', $component),
    ));
    $choices = [
        '' => get_string('librarydefault', $component),
        'on' => get_string('on', $component),
        'off' => get_string('off', $component),
    ];
    foreach (array_keys(\smarturlplayer_bunny\player::SWITCHES) as $name) {
        $settings->add(new admin_setting_configselect(
            $component . '/' . $name,
            get_string($name, $component),
            get_string($name . '_desc', $component),
            '',
            $choices,
        ));
    }

    $settings->add(new admin_setting_heading(
        $component . '/captionsheading',
        get_string('captionsheading', $component),
        get_string('captionsheading_desc', $component),
    ));
    $settings->add(new admin_setting_configselect(
        $component . '/captions',
        get_string('captions', $component),
        get_string('captions_desc', $component),
        '',
        [
            '' => get_string('captionsnone', $component),
            \smarturlplayer_bunny\player::LANGUAGE_OF_VIEWER => get_string('languageviewer', $component),
        ] + get_string_manager()->get_list_of_languages(),
    ));
    $settings->add(new admin_setting_configcheckbox(
        $component . '/captionsauto',
        get_string('captionsauto', $component),
        get_string('captionsauto_desc', $component),
        0,
    ));
    $settings->add(new admin_setting_configselect(
        $component . '/interfacelanguage',
        get_string('interfacelanguage', $component),
        get_string('interfacelanguage_desc', $component),
        '',
        [
            '' => get_string('librarydefault', $component),
            \smarturlplayer_bunny\player::LANGUAGE_OF_VIEWER => get_string('languageviewer', $component),
        ] + get_string_manager()->get_list_of_languages(),
    ));
    $settings->add(new admin_setting_configselect(
        $component . '/nativehls',
        get_string('nativehls', $component),
        get_string('nativehls_desc', $component),
        '',
        ['' => get_string('librarydefault', $component)] + array_combine(
            \smarturlplayer_bunny\player::NATIVE_HLS,
            array_map(
                fn(string $mode): string => get_string('nativehls' . $mode, $component),
                \smarturlplayer_bunny\player::NATIVE_HLS,
            ),
        ),
    ));

    $settings->add(new admin_setting_heading(
        $component . '/libraries',
        get_string('libraries', $component),
        get_string('libraries_desc', $component),
    ));
    $settings->add(new admin_setting_configcheckbox(
        $component . '/discoverpullzones',
        get_string('discoverpullzones', $component),
        get_string('discoverpullzones_desc', $component),
        1,
    ));
    // The pull zones the site found are listed under the field, ready to be copied into it to keep them.
    $found = [];
    foreach (\smarturlplayer_bunny\player::found_pull_zones() as $library => $host) {
        $found[] = $host . ' = ' . $library;
    }
    $settings->add(new \smarturlplayer_bunny\admin\pullzones_setting(
        $component . '/pullzones',
        get_string('pullzones', $component),
        get_string('pullzones_desc', $component) . ($found ? html_writer::div(
            get_string('pullzonesfound', $component) . html_writer::tag('pre', s(implode("\n", $found)), ['class' => 'mb-0']),
            'mt-2',
            ['data-region' => 'pullzones-found'],
        ) : ''),
    ));
    $settings->add(new admin_setting_configpasswordunmask(
        $component . '/tokenkey',
        get_string('tokenkey', $component),
        get_string('tokenkey_desc', $component),
        '',
    ));
    $settings->add(new admin_setting_configduration(
        $component . '/tokenlifetime',
        get_string('tokenlifetime', $component),
        get_string('tokenlifetime_desc', $component),
        HOURSECS,
    ));

    $settings->add(new admin_setting_heading(
        $component . '/playerpage',
        get_string('playerpage', $component),
        get_string('playerpage_desc', $component),
    ));
    foreach (['headcode', 'bodycode'] as $name) {
        $settings->add(new admin_setting_configtextarea(
            $component . '/' . $name,
            get_string($name, $component),
            get_string($name . '_desc', $component),
            '',
            PARAM_RAW,
        ));
    }
}
