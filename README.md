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

The page is laid out with the design system of Smart URL (sections as cards, the name and what it does next to each
control, switches and a save bar) when the installed Smart URL has it.

The settings come in sections: Player, Playback, Captions, Colours of the player and Video libraries. Every playback
option can be left to the player settings of the video library in Bunny, or set to yes or no for the whole site.

| Setting | Player parameter | Default |
|---|---|---|
| Player address | `player.mediadelivery.net` or `iframe.mediadelivery.net` | `player.mediadelivery.net` |
| Start playing automatically | `autoplay` | As the library says |
| Start muted | `muted` | As the library says |
| Play in a loop | `loop` | As the library says |
| Preload | `preload` | As the library says |
| Fill the space of the page | `responsive` | As the library says |
| Play inside the page on mobile devices | `playsinline` | As the library says |
| Chromecast | `chromecast` | As the library says |
| Playback speed control | `showSpeed` | As the library says |
| Remember the position | `rememberPosition` | As the library says |
| Compact controls | `compactControls` | As the library says |
| Captions shown by default | `captions` (a language, or the one of the person viewing) | None |
| Turn the captions on when the video starts | `captions=<language>-auto` | No |
| Pull zones of the libraries | `<host> = <library id>`, one per line | None |
| Token authentication key | signs `token` and `expires` | None |
| Validity of a signed address | `expires` | 1 hour |
| Use the colours of the site | sends `PlayerKeyColor` to the libraries | No |
| Colour | the key colour; empty takes the brand colour of the theme | Empty |
| More video libraries | ids of other libraries that take the colour | None |
| API key of the account | needed to change the settings of a library | None |

With a token authentication key, the address of the player is signed as Bunny Stream asks for embed view token
authentication: `token = SHA256_HEX(key + video id + expires)`, `expires` being a Unix time. The key stays on the
server; only the signed address reaches the browser.

The heatmap and the other options Bunny only offers in the settings of a library are configured there.

## Colours of the player

Bunny takes no colour in the address of a video: the key colour of the player (buttons, progress bar and menus) is the
`PlayerKeyColor` of each video library. With *Use the colours of the site* on and the API key of the bunny.net account
set, Moodle sends the colour (the one chosen in *Colour*, else the brand colour of the theme of the site, else the one of
Boost) to every library of the pull zones and of *More video libraries*, with `POST https://api.bunny.net/videolibrary/<id>`:
when the settings are saved, with *Send the colour now*, and every hour from the scheduled task when the theme changed.
What was sent last, and what failed, is shown on the settings page. Every player of those libraries shows the colour,
also outside Moodle. The API key only travels to api.bunny.net.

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
6. Turn on *Use the colours of the site*, set the API key of the account and save: the settings page says the colour was
   sent, and the player of a video of those libraries shows it after a reload.
