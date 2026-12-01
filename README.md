# Bunny Stream player

A player of [Smart URL](https://github.com/didactika/moodle-mod_smarturl).

Plays the videos of [Bunny Stream](https://bunny.net/stream/) linked from Smart URL in the Bunny Stream player,
configured once for the whole site.

It recognises:

- the embed and play links of Bunny Stream: `https://player.mediadelivery.net/embed/<library>/<video>`,
  `https://iframe.mediadelivery.net/embed/<library>/<video>`, `.../play/<library>/<video>` and
  `https://video.bunnycdn.com/play/<library>/<video>`;
- the links to the files of a video on the pull zone of its library (`https://<pull zone>.b-cdn.net/<video>/...`, for
  example `playlist.m3u8` or `play_720p.mp4`), when the site names the library of that pull zone.

The start time of a link (`t=90`, `t=1m30s`, `t=00:01:30`) is kept. Links that go through a Moodle page of their own
(for example a proxy of the site) are not Bunny links and keep working as they do.

Install this directory at `mod/smarturl/media/player/bunny` in Moodle 4.5 or `public/mod/smarturl/media/player/bunny`
in Moodle 5.3. Use the release that matches the Moodle version, and install Smart URL first.

## Settings

*Site administration > Plugins > Activity modules > Smart URL*, then the settings of the Bunny Stream player
(`/admin/settings.php?section=modsmarturl_smarturlplayer_bunny`).

Moodle draws the page; the styles of Smart URL give it the look of the Didactika design system (each heading opens a
section, the rows are apart by a line, an on or off setting reads as a switch, and the fields and selects are those of
the system), with no script over the page.

The settings come in sections: Player, Playback, Captions, Video libraries and Page of the player. Every playback
option can be left to the player settings of the video library in Bunny, or set to yes or no for the whole site.

| Setting | Player parameter | Default |
|---|---|---|
| Player address | `player.mediadelivery.net` or `iframe.mediadelivery.net` | `player.mediadelivery.net` |
| Start playing automatically | `autoplay` | As the library says |
| Start muted | `muted` | As the library says |
| Play in a loop | `loop` | As the library says |
| Preload | `preload` | As the library says |
| Play inside the page on mobile devices | `playsinline` | As the library says |
| Chromecast | `chromecast` | As the library says |
| Playback speed control | `showSpeed` | As the library says |
| Remember the position | `rememberPosition` | As the library says |
| Compact controls | `compactControls` | As the library says |
| Heatmap | `showHeatmap` | As the library says |
| Remember the settings of the person | `rememberSettings` | As the library says |
| Limit the quality to the size of the player | `levelCap` | As the library says |
| Hide AirPlay | `disableAirPlay` | As the library says |
| Keep the player on iPhone | `disableIosPlayer` | As the library says |
| Captions turned on at the start | `captions` (a language, or the one of the person viewing) | None |
| Use the automatic captions | `captions=<language>-auto` | No |
| Language of the player | `lang` (a language, or the one of the person viewing) | As the library says |
| Native playback | `nativeHls` (`off`, `auto`, `safari`) | As the library says |
| Pull zones of the libraries | `<host> = <library id>`, one per line | None |
| Token authentication key | signs `token` and `expires` | None |
| Validity of a signed address | `expires` | 1 hour |
| Code at the end of the head | HTML of the page of the player | None |
| Code at the end of the body | HTML of the page of the player | None |

With a token authentication key, the address of the player is signed as Bunny Stream asks for embed view token
authentication: `token = SHA256_HEX(key + video id + expires)`, `expires` being a Unix time. The key stays on the
server; only the signed address reaches the browser.

The heatmap and the other options Bunny only offers in the settings of a library are configured there.

## Page of the player

The Bunny Stream player is served by Bunny from its own site, so no code of the Moodle site can go inside it. When
*Code at the end of the head* or *Code at the end of the body* holds something, the player is shown inside a page of the
site, `/mod/smarturl/media/player/bunny/embed.php`, that carries that code at the end of its `<head>` and of its
`<body>`, after the player. From there the code can talk to the player, for example through the
[player.js](https://github.com/embedly/player.js) messages Bunny Stream supports. With both fields empty the player is
embedded directly, as before.

The page asks the person to be signed in, only opens from a page of the site they were shown (its address carries their session key) and only holds the embed address of a video of Bunny Stream
(`https://player.mediadelivery.net/embed/<library>/<video>` or `iframe.mediadelivery.net`), already signed when the
library uses token authentication. The code is written by the administrators of the site and goes out as it is, like the
additional HTML of Moodle.

## Testing

1. Install the plugin and open its settings.
2. Create a Smart URL with a Bunny Stream link, for example
   `https://iframe.mediadelivery.net/embed/<library>/<video>?t=30`, and open it: the video plays in the Bunny Stream
   player and starts at 30 seconds.
3. Add `vz-<pull zone>.b-cdn.net = <library>` to *Pull zones of the libraries*: the Smart URL shows the thumbnail of the
   video, and a link to `https://vz-<pull zone>.b-cdn.net/<video>/play_720p.mp4` plays in the same player.
4. Change the playback options and reload: the address of the player frame carries them.
5. If the library uses embed view token authentication, set its key: without it Bunny answers 403, with it the video
   plays.
6. Write `<script>console.log('player page');</script>` in *Code at the end of the body* and reload the Smart URL: the
   frame of the player now opens `/mod/smarturl/media/player/bunny/embed.php`, the browser console shows the message,
   and the video plays as before. Empty the field again and the frame opens the Bunny Stream player directly.

## License

GNU GPL v3 or later. See [LICENSE](LICENSE).
