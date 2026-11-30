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
 * Bunny Stream player settings, in sections: the player, playback, captions, colours and the libraries.
 *
 * @package    smarturlplayer_bunny
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {
    $component = 'smarturlplayer_bunny';
    // The first heading lays out the page with the design system of Smart URL, when the installed version has it.
    $heading = class_exists(\mod_smarturl\local\settings_heading::class)
        ? \mod_smarturl\local\settings_heading::class : admin_setting_heading::class;
    $apply = [\smarturlplayer_bunny\colours::class, 'apply_after_settings'];

    $settings->add(new $heading(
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

    $last = \smarturlplayer_bunny\colours::last();
    $status = '';
    if ($last !== null) {
        $failed = array_filter($last['libraries'] ?? [], static fn($result) => $result !== true);
        $status = html_writer::div(
            get_string('colourslast', $component, (object)[
                'time' => userdate((int)($last['time'] ?? 0)),
                'state' => get_string('colours_' . $last['state'], $component, $last['colour']),
            ]) . ($failed ? html_writer::alist(array_map(
                static fn($library, $reason) => s($library . ': ' . $reason),
                array_keys($failed),
                $failed,
            )) : ''),
            'mt-2',
        );
    }
    $send = html_writer::link(
        new moodle_url('/mod/smarturl/media/player/bunny/colours.php', ['sesskey' => sesskey()]),
        get_string('coloursapply', $component),
        ['class' => 'btn btn-outline-secondary btn-sm mt-2'],
    );
    $settings->add(new admin_setting_heading(
        $component . '/colours',
        get_string('colours', $component),
        get_string('colours_desc', $component) . $status . $send,
    ));
    $setting = new admin_setting_configcheckbox(
        $component . '/themecolours',
        get_string('themecolours', $component),
        get_string('themecolours_desc', $component),
        0,
    );
    $setting->set_updatedcallback($apply);
    $settings->add($setting);
    $setting = new admin_setting_configcolourpicker(
        $component . '/keycolour',
        get_string('keycolour', $component),
        get_string('keycolour_desc', $component, \smarturlplayer_bunny\colours::colour()),
        '',
    );
    $setting->set_updatedcallback($apply);
    $settings->add($setting);
    $setting = new admin_setting_configtext(
        $component . '/colourlibraries',
        get_string('colourlibraries', $component),
        get_string('colourlibraries_desc', $component),
        '',
        PARAM_RAW_TRIMMED,
    );
    $setting->set_updatedcallback($apply);
    $settings->add($setting);
    $setting = new admin_setting_configpasswordunmask(
        $component . '/apikey',
        get_string('apikey', $component),
        get_string('apikey_desc', $component),
        '',
    );
    $setting->set_updatedcallback($apply);
    $settings->add($setting);

    $settings->add(new admin_setting_heading(
        $component . '/libraries',
        get_string('libraries', $component),
        get_string('libraries_desc', $component),
    ));
    $setting = new admin_setting_configtextarea(
        $component . '/pullzones',
        get_string('pullzones', $component),
        get_string('pullzones_desc', $component),
        '',
        PARAM_RAW_TRIMMED,
    );
    $setting->set_updatedcallback($apply);
    $settings->add($setting);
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
}
