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

/**
 * Gives the Bunny Stream player the colour of the site.
 *
 * Bunny takes no colour in the embed URL: the key colour of the player (buttons, progress bar, menus) is a setting of each
 * video library, changed with the account API. When the site asks for it, this class sends the colour (the one chosen in the
 * settings, else the brand colour of the theme) to every library the site knows: those of the pull zones and those listed
 * on their own. It remembers what it sent, so a change of the theme is sent again by the scheduled task and nothing is sent
 * twice. The API key only travels to api.bunny.net.
 *
 * @package    smarturlplayer_bunny
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class colours {
    /** @var string The endpoint that updates a video library. */
    public const ENDPOINT = 'https://api.bunny.net/videolibrary/';

    /** @var string The colour of Moodle's Boost theme, when the theme names none. */
    public const MOODLE_PRIMARY = '#0f6cbf';

    /** @var string The component. */
    private const COMPONENT = 'smarturlplayer_bunny';

    /**
     * Whether the site gives the player its colours.
     *
     * @return bool
     */
    public static function enabled(): bool {
        return !empty(get_config(self::COMPONENT, 'themecolours'));
    }

    /**
     * The colour the player takes: the one chosen in the settings, else the brand colour of the theme of the site, else
     * the one of its parent theme, else the colour of Boost.
     *
     * @return string A colour as #rrggbb.
     */
    public static function colour(): string {
        global $CFG;

        $candidates = [(string)get_config(self::COMPONENT, 'keycolour')];
        $theme = clean_param($CFG->theme ?? 'boost', PARAM_PLUGIN);

        $candidates[] = (string)get_config('theme_' . $theme, 'brandcolor');
        $candidates[] = (string)get_config('theme_boost', 'brandcolor');

        foreach ($candidates as $candidate) {
            $hex = self::hex($candidate);
            if ($hex !== null) {
                return $hex;
            }
        }

        return self::MOODLE_PRIMARY;
    }

    /**
     * The video libraries the colour goes to: those of the pull zones and those listed on their own.
     *
     * @return string[] Their ids, once each.
     */
    public static function libraries(): array {
        $listed = preg_split('/[\s,;]+/', (string)get_config(self::COMPONENT, 'colourlibraries'), -1, PREG_SPLIT_NO_EMPTY);
        $ids = array_merge(array_values(player::pull_zones()), $listed);

        return array_values(array_unique(array_filter(array_map('strval', $ids), static fn($id) => ctype_digit($id))));
    }

    /**
     * Sends the colour to every library when the site gives the player its colours.
     *
     * @param bool $always Send it even when it did not change since the last time.
     * @return array What happened: 'state' (disabled, nokey, nolibraries, unchanged, done or failed), 'colour' and, per
     *     library, true or the reason it failed.
     */
    public static function apply(bool $always = false): array {
        $colour = self::colour();
        $libraries = self::libraries();
        $key = trim((string)get_config(self::COMPONENT, 'apikey'));
        $signature = $colour . '|' . implode(',', $libraries) . '|' . sha1($key);

        if (!self::enabled()) {
            return ['state' => 'disabled', 'colour' => $colour, 'libraries' => []];
        }
        if ($key === '') {
            return self::remember(['state' => 'nokey', 'colour' => $colour, 'libraries' => []]);
        }
        if ($libraries === []) {
            return self::remember(['state' => 'nolibraries', 'colour' => $colour, 'libraries' => []]);
        }
        if (!$always && get_config(self::COMPONENT, 'coloursignature') === $signature) {
            return ['state' => 'unchanged', 'colour' => $colour, 'libraries' => []];
        }

        $results = [];
        foreach ($libraries as $library) {
            $results[$library] = self::send($key, $library, $colour);
        }
        $done = !in_array(false, array_map(static fn($result) => $result === true, $results), true);

        if ($done) {
            set_config('coloursignature', $signature, self::COMPONENT);
        }

        return self::remember(['state' => $done ? 'done' : 'failed', 'colour' => $colour, 'libraries' => $results]);
    }

    /**
     * Sends the colour after the settings were saved, once however many of its settings changed; what failed is shown
     * on the settings page.
     */
    public static function apply_after_settings(): void {
        self::apply();
    }

    /**
     * What the last sending did, for the settings page.
     *
     * @return array|null The last result with its time, or null when nothing was sent yet.
     */
    public static function last(): ?array {
        $last = json_decode((string)get_config(self::COMPONENT, 'colourstatus'), true);

        return is_array($last) ? $last : null;
    }

    /**
     * Sends the colour to one library.
     *
     * @param string $key The account API key.
     * @param string $library The library.
     * @param string $colour The colour.
     * @return bool|string True, or why it failed.
     */
    private static function send(string $key, string $library, string $colour) {
        global $CFG;
        require_once($CFG->libdir . '/filelib.php');

        $curl = new \curl(['ignoresecurity' => false]);
        $curl->setHeader(['AccessKey: ' . $key, 'Content-Type: application/json', 'Accept: application/json']);
        $answer = $curl->post(self::ENDPOINT . rawurlencode($library), json_encode(['PlayerKeyColor' => $colour]), [
            'CURLOPT_TIMEOUT' => 15,
            'CURLOPT_CONNECTTIMEOUT' => 5,
        ]);
        $code = (int)($curl->get_info()['http_code'] ?? 0);
        $body = json_decode((string)$answer, true);

        if ($curl->get_errno()) {
            return $curl->error ?: 'curl ' . $curl->get_errno();
        }
        // Bunny answers an update with the library it updated; anything else is not a change of the library.
        if (($code === 0 || ($code >= 200 && $code < 300)) && is_array($body) && isset($body['Id'])) {
            return true;
        }

        $message = is_array($body) && isset($body['Message']) ? ': ' . clean_param($body['Message'], PARAM_TEXT) : '';

        return 'HTTP ' . $code . $message;
    }

    /**
     * Keeps what happened, with the time, for the settings page.
     *
     * @param array $result What happened.
     * @return array The same result.
     */
    private static function remember(array $result): array {
        set_config('colourstatus', json_encode($result + ['time' => time()]), self::COMPONENT);

        return $result;
    }

    /**
     * A colour as #rrggbb, or null when the text is not one.
     *
     * @param string $value The text.
     * @return string|null
     */
    private static function hex(string $value): ?string {
        $value = strtolower(trim($value));

        if (preg_match('/^#([0-9a-f]{3})$/', $value, $short)) {
            return '#' . implode('', array_map(static fn($digit) => $digit . $digit, str_split($short[1])));
        }

        return preg_match('/^#[0-9a-f]{6}$/', $value) ? $value : null;
    }
}
