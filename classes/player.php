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

use mod_smarturl\local\url\player as player_contract;

/**
 * Bunny Stream player for Smart URL.
 *
 * Recognises the embed and play links of Bunny Stream (`player.mediadelivery.net`, `iframe.mediadelivery.net`,
 * `video.bunnycdn.com`) and the links of the CDN of a video library (`<pull zone>.b-cdn.net/<video>/...`) whose library
 * the site names, and embeds the video with the options of the site, signing the address when the library asks for
 * embed view token authentication. When the site adds code to the page of the player, the player is shown inside a
 * page of the site that carries that code.
 *
 * @package    smarturlplayer_bunny
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class player implements player_contract {
    /** @var string[] The hosts that serve the Bunny Stream player. */
    public const PLAYER_HOSTS = ['player.mediadelivery.net', 'iframe.mediadelivery.net'];

    /** @var array<string, string> Each switch of the player, by setting, with the name of its URL parameter. */
    public const SWITCHES = [
        'autoplay' => 'autoplay',
        'muted' => 'muted',
        'loop' => 'loop',
        'preload' => 'preload',
        'playsinline' => 'playsinline',
        'chromecast' => 'chromecast',
        'showspeed' => 'showSpeed',
        'rememberposition' => 'rememberPosition',
        'compactcontrols' => 'compactControls',
        'showheatmap' => 'showHeatmap',
        'remembersettings' => 'rememberSettings',
        'levelcap' => 'levelCap',
        'disableairplay' => 'disableAirPlay',
        'disableiosplayer' => 'disableIosPlayer',
    ];

    /** @var string[] The browser features the player needs from the frame that holds it, as Bunny embeds it. */
    public const FRAME_FEATURES = ['autoplay', 'fullscreen', 'encrypted-media', 'picture-in-picture', 'accelerometer', 'gyroscope'];

    /** @var string[] How the browser may play the video itself (nativeHls). */
    public const NATIVE_HLS = ['off', 'auto', 'safari'];

    /** @var string The value of a language setting that takes the language of the person viewing. */
    public const LANGUAGE_OF_VIEWER = 'viewer';

    /** @var string A video id of Bunny Stream. */
    private const GUID = '[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}';

    /**
     * Describes a Bunny Stream link as an embedded player with the site settings.
     *
     * @param string $url Resource URL.
     * @return array|null
     */
    public function describe(string $url): ?array {
        $video = self::video_of($url);
        if (!$video) {
            return null;
        }
        return [
            'kind' => 'frame',
            'url' => $url,
            'embedurl' => self::page_url(self::embed_url($video['library'], $video['video'], $video['start'])),
            'host' => (string)parse_url($url, PHP_URL_HOST),
            'poster' => self::poster($video['library'], $video['video'], $video['pullzone']),
            'playable' => true,
            'markup' => '',
            'allow' => self::FRAME_FEATURES,
        ];
    }

    /**
     * The library, the video, the start time and the pull zone a link names.
     *
     * @param string $url The link.
     * @return array|null Null when it is not a video of Bunny Stream the site can embed.
     */
    public static function video_of(string $url): ?array {
        $host = strtolower((string)parse_url($url, PHP_URL_HOST));
        $path = trim((string)parse_url($url, PHP_URL_PATH), '/');
        parse_str((string)parse_url($url, PHP_URL_QUERY), $query);
        $start = is_string($query['t'] ?? null) ? $query['t'] : '';

        if (in_array($host, [...self::PLAYER_HOSTS, 'video.bunnycdn.com'], true)) {
            if (!preg_match('~^(?:embed|play)/(\d+)/(' . self::GUID . ')$~iD', $path, $parts)) {
                return null;
            }
            return ['library' => $parts[1], 'video' => strtolower($parts[2]), 'start' => $start, 'pullzone' => null];
        }

        if (str_ends_with($host, '.b-cdn.net') && preg_match('~^(' . self::GUID . ')(?:/|$)~iD', $path, $parts)) {
            $library = self::pull_zones()[$host] ?? null;
            if ($library === null) {
                return null;
            }
            return ['library' => $library, 'video' => strtolower($parts[1]), 'start' => $start, 'pullzone' => $host];
        }

        return null;
    }

    /**
     * Builds the embed URL of a video with the site settings.
     *
     * @param string $library The video library.
     * @param string $video The video.
     * @param string $start The start time the link asked for, empty for the beginning.
     * @return string
     */
    public static function embed_url(string $library, string $video, string $start = ''): string {
        $config = get_config('smarturlplayer_bunny');
        $host = in_array($config->playerhost ?? '', self::PLAYER_HOSTS, true) ? $config->playerhost : self::PLAYER_HOSTS[0];
        $params = [];

        foreach (self::SWITCHES as $setting => $parameter) {
            $value = $config->$setting ?? '';
            if ($value === 'on' || $value === 'off') {
                $params[$parameter] = $value === 'on' ? 'true' : 'false';
            }
        }
        if (preg_match('/^(\d+|\d+:\d{1,2}(:\d{1,2})?|(\d+h)?(\d+m)?(\d+s)?)$/D', $start) && $start !== '') {
            $params['t'] = $start;
        }
        if ($captions = self::language($config->captions ?? '')) {
            $params['captions'] = $captions . (empty($config->captionsauto) ? '' : '-auto');
        }
        if ($interface = self::language($config->interfacelanguage ?? '')) {
            $params['lang'] = $interface;
        }
        if (in_array($config->nativehls ?? '', self::NATIVE_HLS, true)) {
            $params['nativeHls'] = $config->nativehls;
        }
        if (!empty($config->tokenkey)) {
            $expires = time() + max(60, (int)($config->tokenlifetime ?? HOURSECS));
            $params['token'] = hash('sha256', $config->tokenkey . $video . $expires);
            $params['expires'] = $expires;
        }

        return (new \moodle_url('https://' . $host . '/embed/' . $library . '/' . $video, $params))->out(false);
    }

    /**
     * The address that shows a player: the page of the site that holds it when the site adds code to that page, else
     * the player itself.
     *
     * @param string $embedurl The address of the player.
     * @return string
     */
    public static function page_url(string $embedurl): string {
        $config = get_config('smarturlplayer_bunny');
        if (trim((string)($config->headcode ?? '')) === '' && trim((string)($config->bodycode ?? '')) === '') {
            return $embedurl;
        }
        $page = new \moodle_url('/mod/smarturl/media/player/bunny/embed.php', ['src' => $embedurl, 'sesskey' => sesskey()]);
        return $page->out(false);
    }

    /**
     * Whether an address is the embed address of a video in the Bunny Stream player, the only one the page of the
     * player holds.
     *
     * @param string $url The address.
     * @return bool
     */
    public static function is_embed_url(string $url): bool {
        $parts = parse_url($url);
        return ($parts['scheme'] ?? '') === 'https'
            && in_array(strtolower($parts['host'] ?? ''), self::PLAYER_HOSTS, true)
            && !isset($parts['user']) && !isset($parts['pass']) && !isset($parts['port']) && !isset($parts['fragment'])
            && (bool)preg_match('~^/embed/\d+/' . self::GUID . '$~iD', $parts['path'] ?? '');
    }

    /**
     * The thumbnail of a video, from the pull zone of its library.
     *
     * @param string $library The video library.
     * @param string $video The video.
     * @param string|null $pullzone The pull zone the link named, if any.
     * @return string|null Null when the site names no pull zone for the library.
     */
    public static function poster(string $library, string $video, ?string $pullzone): ?string {
        $pullzone ??= array_search($library, self::pull_zones(), true) ?: null;
        return $pullzone ? 'https://' . $pullzone . '/' . $video . '/thumbnail.jpg' : null;
    }

    /**
     * The video library of each pull zone the site names, one `<host> = <library id>` per line.
     *
     * @return array<string, string> Library ids, by host.
     */
    public static function pull_zones(): array {
        $zones = [];
        foreach (preg_split('/\R/', (string)get_config('smarturlplayer_bunny', 'pullzones')) as $line) {
            if (preg_match('/^\s*([a-z0-9.-]+)\s*=\s*(\d+)\s*$/i', $line, $parts)) {
                $zones[strtolower($parts[1])] = $parts[2];
            }
        }
        return $zones;
    }

    /**
     * The language code a language setting stands for.
     *
     * @param string $setting The setting: empty, the language of the viewer, or a language code.
     * @return string The code, or empty for no default captions.
     */
    private static function language(string $setting): string {
        $code = $setting === self::LANGUAGE_OF_VIEWER ? current_language() : $setting;
        return (string)preg_replace('/[^a-z].*$/', '', strtolower($code));
    }
}
