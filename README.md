<div align="center">

<img src="docs/_assets/icon.svg" width="96" alt="Bunny Stream player icon">

# Bunny Stream player for Smart URL

*Plays Bunny Stream videos inside Smart URL, with the player options, signed addresses and page code set once for the site*

[![Release](https://img.shields.io/github/v/release/didactika/moodle-smarturlplayer_bunny?filter=v*-m405&style=flat-square)](https://github.com/didactika/moodle-smarturlplayer_bunny/releases)
[![Moodle](https://img.shields.io/badge/Moodle-4.5_to_5.2-f98012?style=flat-square&logo=moodle&logoColor=white)](https://moodle.org)
[![PHP](https://img.shields.io/badge/PHP-8.1+-777bb4?style=flat-square&logo=php&logoColor=white)](https://www.php.net)
[![License](https://img.shields.io/badge/License-GPL_v3-blue?style=flat-square)](LICENSE)

[Overview](#overview) • [Installation](#installation) • [Usage](#usage) • [Configuration](#configuration) • [Page of the player](#page-of-the-player) • [Development](#development) • [Troubleshooting](#troubleshooting)

</div>

Bunny Stream player (**smarturlplayer_bunny**) is a player extension of [Smart URL](https://github.com/didactika/moodle-mod_smarturl). When a Smart URL links to a [Bunny Stream](https://bunny.net/stream/) video, the activity shows it in the Bunny Stream player instead of a plain link or a generic frame. The administrator sets how the player behaves for the whole site (autoplay, captions, language, controls…), signs its addresses when a video library uses token authentication, and can run code of the site next to the player. Teachers only paste the link.

## Overview

- **Bunny links recognised as they are copied**: the embed and play links of Bunny Stream, and the links to the files of a video on the pull zone of its library (`playlist.m3u8`, `play_720p.mp4`…).
- **The start time of the link is kept**: `t=90`, `t=1m30s` or `t=00:01:30`.
- **Every option of the player, once for the site**: each playback option is left to the settings of the video library in Bunny, or set to yes or no for every video.
- **Captions and language**: the captions the player turns on at the start and the language of its menus, fixed or the one of the person viewing.
- **Thumbnails**: the `thumbnail.jpg` of the video on the pull zone of its library is the cover of the activity; a video whose thumbnail Bunny keeps under another name shows a broken cover. The site finds the pull zone of each library once, from the Bunny Stream player, and keeps it.
- **Signed addresses**: with the key of a library that uses embed view token authentication, every address of the player is signed on the server and expires.
- **Code next to the player**: HTML for the end of the head and of the body of a page of the site that holds the player, for analytics or scripts that talk to the player.

## Installation

**Requirements:** Moodle 4.5 to 5.2 and PHP 8.1 or newer, with [Smart URL](https://github.com/didactika/moodle-mod_smarturl) `1.0.1-m405` or later installed first.

**From a release:** download the release ZIP of this line (`-m405`), open **Site administration → Plugins → Install plugins**, upload the package and follow the prompts. Moodle places it in `mod/smarturl/media/player/bunny`, or `public/mod/smarturl/media/player/bunny` from Moodle 5.1 on.

**From Git:**

```bash
cd /path/to/moodle
git clone --branch MOODLE_405_STABLE https://github.com/didactika/moodle-smarturlplayer_bunny.git mod/smarturl/media/player/bunny
php admin/cli/upgrade.php --non-interactive
```

On Moodle 5.1 and 5.2 clone it into `public/mod/smarturl/media/player/bunny`.

The extension is enabled once installed. **Site administration → Plugins → Activity modules → Smart URL → Extensions** enables or disables it and opens its settings.

### Branches and releases

| Branch | Moodle | Directory | Release |
|--------|--------|-----------|---------|
| `main` | 5.3 | `public/mod/smarturl/media/player/bunny` | `X.Y.Z-m503` |
| `MOODLE_405_STABLE` | 4.5 to 5.2 | `mod/smarturl/media/player/bunny`, under `public/` from 5.1 | `X.Y.Z-m405` |

A release is named after the delivery and the lowest Moodle version of the line, like the releases of Smart URL: install the one that matches your Moodle and your Smart URL. The release ZIP carries the English strings only; the other languages come from the Moodle language packs.

## Usage

Create a Smart URL and paste a Bunny Stream link as its **Link**. The player recognises:

| Link | Example | Needs |
|---|---|---|
| Embed link | `https://player.mediadelivery.net/embed/<library>/<video>` | Nothing |
| Embed link of the previous player | `https://iframe.mediadelivery.net/embed/<library>/<video>` | Nothing |
| Play link | `https://player.mediadelivery.net/play/<library>/<video>`, `https://video.bunnycdn.com/play/<library>/<video>` | Nothing |
| A file of the video on its pull zone | `https://vz-0a1b2c3d-4e5.b-cdn.net/<video>/play_720p.mp4` | The pull zone named in the settings |

`<library>` is the id of the video library and `<video>` the id of the video, both shown by Bunny under **Stream → the library → the video**. Whatever the link, the activity plays the video at the player address and with the options of the site; only the start time (`t`) of the link is kept.

With the viewer layout **Automatic** or **Embedded**, the video plays inside the activity like a YouTube one. When the pull zone of its library is named, the `thumbnail.jpg` of the video is the cover of the activity for the cover sources **Automatic** and **Provider image**. Links that are not Bunny videos go to the other players of Smart URL, as before.

## Configuration

**Site administration → Plugins → Activity modules → Smart URL → Extensions**, then the settings button of **Bunny Stream player** (`/admin/settings.php?section=modsmarturl_smarturlplayer_bunny`). The settings come in five sections. Every playback option starts as **As the video library says**, which leaves it to the player settings of the library in Bunny.

| Section | Setting | Player parameter | Default |
|---|---|---|---|
| Player | Player address | `player.mediadelivery.net` or `iframe.mediadelivery.net` | `player.mediadelivery.net` |
| Playback | Start playing automatically | `autoplay` | As the library says |
| | Start muted | `muted` | As the library says |
| | Play in a loop | `loop` | As the library says |
| | Preload | `preload` | As the library says |
| | Play inside the page on mobile devices | `playsinline` | As the library says |
| | Chromecast | `chromecast` | As the library says |
| | Playback speed control | `showSpeed` | As the library says |
| | Remember the position | `rememberPosition` | As the library says |
| | Compact controls | `compactControls` | As the library says |
| | Heatmap | `showHeatmap` | As the library says |
| | Remember the settings of the person | `rememberSettings` | As the library says |
| | Limit the quality to the size of the player | `levelCap` | As the library says |
| | Hide AirPlay | `disableAirPlay` | As the library says |
| | Keep the player on iPhone | `disableIosPlayer` | As the library says |
| Captions | Captions turned on at the start | `captions`: a language, or the one of the person viewing | None |
| | Use the automatic captions | `captions=<language>-auto` | No |
| | Language of the player | `lang`: a language, or the one of the person viewing | As the library says |
| | Native playback | `nativeHls`: `off`, `auto` or `safari` | As the library says |
| Video libraries | Find the pull zones | Asks the player of a video for the pull zone of its library | Yes |
| | Pull zones of the libraries | `<host> = <library id>`, one per line | None |
| | Token authentication key | Signs `token` and `expires` | None |
| | Validity of a signed address | `expires` | 1 hour |
| Page of the player | Code at the end of the head | HTML of the page of the player | None |
| | Code at the end of the body | HTML of the page of the player | None |

> [!TIP]
> Browsers usually block a video that starts playing with sound. Set **Start muted** to yes together with **Start playing automatically**.

### Pull zones

The cover of a video is `https://<pull zone>/<video>/thumbnail.jpg`, and the pull zone of its library cannot be told from its link. With **Find the pull zones** on, the site asks the Bunny Stream player of the first video of a library it shows, reads the pull zone from the thumbnail that page names, and keeps it in the cache of Moodle (`smarturlplayer_bunny/pullzones`): one request per library, of three seconds at most. A library whose pull zone cannot be found has no cover, and is looked for again a day later.

**Pull zones of the libraries** is only needed for:

- links to the files of a video on the CDN of its library, such as `https://<pull zone>/<video>/play_720p.mp4`: they name the pull zone but not the library, which the player needs;
- libraries whose player cannot be read without a token, so their pull zone cannot be found.

Each line names the pull zone of a library and its id:

```text
vz-0a1b2c3d-4e5.b-cdn.net = 100001
vz-9f8e7d6c-5b4.b-cdn.net = 100002
```

A library listed there is never looked for. Under the field, the settings page lists the pull zones the site found and keeps in its cache, as lines ready to be copied into it, so one can be kept when the caches are purged. The pull zone of a library is under **Stream → the library → API** in Bunny.

> [!NOTE]
> Bunny can refuse the files of a library that are not asked for from a page, such as a thumbnail opened in the address bar of the browser (403). Inside Moodle the cover tells Bunny the site that shows it and loads. If the library only allows some domains, add the one of Moodle.

### Token authentication

When a library has **Embed view token authentication** turned on (**Stream → the library → Security**), Bunny only plays an address that carries a valid token. Paste the key of the library in **Token authentication key**, and every address of the player is signed as Bunny asks:

```text
token   = SHA256_HEX(key + video id + expires)
expires = the Unix time the address stops working
```

The key stays on the server; only the signed address reaches the browser. **Validity of a signed address** sets how long after a page is shown its player can still be opened (one minute at least).

> [!NOTE]
> The key is one for the site, and Bunny gives each library a key of its own: token authentication works for the library whose key is set. Videos of other libraries play only when those libraries do not use it.

## Page of the player

The Bunny Stream player is served by Bunny from its own site, so no code of Moodle can go inside it. When **Code at the end of the head** or **Code at the end of the body** holds something, the activity shows the player inside a page of the site, `/mod/smarturl/media/player/bunny/embed.php`, that carries that code at the end of its `<head>` and of its `<body>`, after the player. From there the code can talk to the player, for example with the [player.js](https://github.com/embedly/player.js) messages Bunny Stream supports:

```html
<script src="https://cdn.embed.ly/player-0.1.0.min.js"></script>
<script>
  const player = new playerjs.Player(document.querySelector('iframe'));
  player.on('ready', () => player.on('ended', () => console.log('The video ended')));
</script>
```

With both fields empty, the player is embedded directly and the page is not used.

The page asks the person to be signed in, opens only from a page of the site they were shown (its address carries their session key), and only holds the embed address of a Bunny Stream video, already signed when the library uses token authentication.

> [!WARNING]
> The code goes out as it is written and runs in the pages of the site, like the additional HTML of Moodle. Only administrators can write it; paste only code you trust.

### Privacy

The extension stores no personal data. The video, its thumbnail and its captions are served by Bunny, which receives the requests of the browser of the person who watches, as with any embedded player. The code of the page of the player can send data elsewhere; that is up to the code the site adds.

## Development

The tests run in a Moodle checkout with Smart URL and this extension installed:

```bash
vendor/bin/phpunit --testsuite smarturlplayer_bunny_testsuite
php admin/tool/behat/cli/init.php
vendor/bin/behat --config /path/to/behatdata/behatrun/behat/behat.yml --tags=@smarturlplayer_bunny
```

PHPUnit covers the links the player recognises, the embed address it builds from every setting, the signed addresses and the page of the player; Behat checks that an activity opens that page with the code of the site, and embeds the player directly without it.

Pull requests to `main` and `MOODLE_*_STABLE` run `moodle-plugin-ci` against every Moodle version in `$plugin->supported`, inside the matching line of Smart URL, and a change of `$plugin->release` on those branches publishes the release with the notes of its version in [CHANGELOG.md](CHANGELOG.md).

## Troubleshooting

| Problem | Check |
|---|---|
| A Bunny link shows as a plain link | The link is not one of the [forms recognised](#usage), the extension is disabled under **Extensions**, or the link is to a pull zone that is not listed in **Pull zones of the libraries**. |
| The player answers 403 | The library uses token authentication and the key is missing or wrong, or the page was open longer than **Validity of a signed address**: reload it. |
| The cover is empty | The pull zone of the library could not be found (the site cannot reach Bunny, or the library asks for a token) and is not listed, or the cover source of the activity is not **Automatic** or **Provider image**. |
| The cover answers 403 when it is opened on its own | Bunny refuses files not asked for from a page; inside Moodle it loads. If the library only allows some domains, add the one of Moodle. |
| The video does not start on its own | The browser blocked autoplay with sound. Set **Start muted** to yes. |
| The captions do not turn on | The video has no captions in that language, or **Use the automatic captions** is on and Bunny has not generated them. |
| The player shows the login page or an error | The page of the player is in use and the session of the person ended or changed. Reload the activity. |
| The code of the page does not run | Both code fields are empty, so the player is embedded directly, or the code has an error: look at the console of the browser in the frame of the player. |

## Getting help

Open an [issue](https://github.com/didactika/moodle-smarturlplayer_bunny/issues) with your Moodle, PHP and Smart URL versions, the link of the video (the library and video ids can be changed) and what you expected to happen.
