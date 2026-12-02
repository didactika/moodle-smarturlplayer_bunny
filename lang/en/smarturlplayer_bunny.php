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
 * Language strings.
 *
 * @package    smarturlplayer_bunny
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['autoplay'] = 'Start playing automatically';
$string['autoplay_desc'] = 'Browsers usually only allow it when the video starts muted.';
$string['bodycode'] = 'Code at the end of the body';
$string['bodycode_desc'] = 'HTML added just before the end of the body of the page that holds the player, after the player, for example a script.';
$string['cachedef_pullzones'] = 'Pull zones found for the video libraries';
$string['captions'] = 'Captions turned on at the start';
$string['captions_desc'] = 'The captions the player turns on when the video starts, when the video has them in that language.';
$string['captionsauto'] = 'Use the automatic captions';
$string['captionsauto_desc'] = 'Turns on the captions Bunny generates automatically in that language instead of the ones uploaded with the video.';
$string['captionsheading'] = 'Captions';
$string['captionsheading_desc'] = 'The captions the player selects when a video has them.';
$string['captionsnone'] = 'None';
$string['chromecast'] = 'Chromecast';
$string['chromecast_desc'] = 'Shows the button to play the video on a Chromecast.';
$string['compactcontrols'] = 'Compact controls';
$string['compactcontrols_desc'] = 'Shows smaller controls, for small players.';
$string['disableairplay'] = 'Hide AirPlay';
$string['disableairplay_desc'] = 'Hides the button that sends the video to an Apple TV or another AirPlay device.';
$string['disableiosplayer'] = 'Keep the player on iPhone';
$string['disableiosplayer_desc'] = 'On an iPhone the video plays in this player instead of the player of iOS, even in full screen.';
$string['discoverpullzones'] = 'Find the pull zones';
$string['discoverpullzones_desc'] = 'For a library not listed below, the site asks the Bunny Stream player of one of its videos once for the pull zone of the library, and keeps it, so its videos show their thumbnails. Turn it off when the site cannot reach Bunny.';
$string['headcode'] = 'Code at the end of the head';
$string['headcode_desc'] = 'HTML added just before the end of the head of the page that holds the player, for example styles or a script.';
$string['interfacelanguage'] = 'Language of the player';
$string['interfacelanguage_desc'] = 'The language of the menus and buttons of the player.';
$string['languageviewer'] = 'The language of the person viewing';
$string['levelcap'] = 'Limit the quality to the size of the player';
$string['levelcap_desc'] = 'The player does not load a quality larger than the space it has on the page, which saves data.';
$string['libraries'] = 'Video libraries';
$string['libraries_desc'] = 'How the links of each video library play, and how their addresses are signed.';
$string['librarydefault'] = 'As the video library says';
$string['loop'] = 'Play in a loop';
$string['loop_desc'] = 'Starts the video again when it ends.';
$string['muted'] = 'Start muted';
$string['muted_desc'] = 'The video starts without sound; the person can turn it on.';
$string['nativehls'] = 'Native playback';
$string['nativehls_desc'] = 'Whether the browser plays the video itself instead of the player of Bunny: never, when the browser can, or only in Safari.';
$string['nativehlsauto'] = 'When the browser can';
$string['nativehlsoff'] = 'Never';
$string['nativehlssafari'] = 'Only in Safari';
$string['off'] = 'No';
$string['on'] = 'Yes';
$string['playback'] = 'Playback';
$string['playback_desc'] = 'Each option is left to the player settings of the video library in Bunny unless it is set here.';
$string['player'] = 'Player';
$string['player_desc'] = 'Where the player comes from.';
$string['playerhost'] = 'Player address';
$string['playerhost_desc'] = 'player.mediadelivery.net is the current player of Bunny Stream; iframe.mediadelivery.net is the previous one, which Bunny still serves.';
$string['playerpage'] = 'Page of the player';
$string['playerpage_desc'] = 'The player of Bunny Stream comes from another site, so no code of this site can go inside it. With code in one of these fields, the player is shown inside a page of this site that carries that code, and the code can talk to the player from there. With both empty, the player is embedded directly.';
$string['playsinline'] = 'Play inside the page on mobile devices';
$string['playsinline_desc'] = 'On iOS the video plays inside the page instead of opening in full screen.';
$string['pluginname'] = 'Bunny Stream player';
$string['preload'] = 'Preload';
$string['preload_desc'] = 'The player starts downloading the video at once, so it starts sooner when played.';
$string['privacy:metadata'] = 'This extension does not store personal data. The player is served by Bunny Stream.';
$string['pullzones'] = 'Pull zones of the libraries';
$string['pullzones_desc'] = 'One line per video library, <code>host = library id</code>, for example <code>vz-0a1b2c3d-4e5.b-cdn.net = 100001</code>. Needed for the links to the files of a video on that host (playlist.m3u8, play_720p.mp4) to play in the Bunny Stream player; it also gives the thumbnails of a library whose pull zone cannot be found, for example one with token authentication. A library listed here is not looked for.';
$string['pullzonesfound'] = 'Found by the site and kept in its cache, which is emptied when the caches are purged. Copy a line into the field to keep it:';
$string['pullzonesinvalid'] = 'Line {$a->line} does not name a pull zone and its library as <code>host = library id</code>: {$a->text}';
$string['rememberposition'] = 'Remember the position';
$string['rememberposition_desc'] = 'The video continues where the person left it.';
$string['remembersettings'] = 'Remember the settings of the person';
$string['remembersettings_desc'] = 'The player keeps the volume, speed and captions the person chose for the next video.';
$string['showheatmap'] = 'Heatmap';
$string['showheatmap_desc'] = 'Shows over the progress bar which parts of the video are watched the most. It is not shown with compact controls.';
$string['showspeed'] = 'Playback speed control';
$string['showspeed_desc'] = 'Shows the control to change the playback speed.';
$string['tokenkey'] = 'Token authentication key';
$string['tokenkey_desc'] = 'The key of the embed view token authentication of the video library (Bunny: Stream > the library > Security). When it is set, every address of the player is signed and expires; leave it empty when the library does not use token authentication.';
$string['tokenlifetime'] = 'Validity of a signed address';
$string['tokenlifetime_desc'] = 'How long a signed address of the player can be opened after the page is shown.';
