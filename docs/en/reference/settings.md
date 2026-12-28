---
title: "Settings"
summary: "Every setting of the player, its default and the parameter of the Bunny Stream player that it sets."
order: 10
---

The settings are in **Site administration > Plugins > Activity modules > Smart URL > Extensions**, under the settings button of **Bunny Stream player** (`/admin/settings.php?section=modsmarturl_smarturlplayer_bunny`). The extension has no scheduled tasks. They are stored in the component `smarturlplayer_bunny`.

## Player

| Setting | Name | Values | Default |
|---|---|---|---|
| **Player address** | `playerhost` | `player.mediadelivery.net`, `iframe.mediadelivery.net` | `player.mediadelivery.net` |

## Playback

Each of these settings takes **As the video library says** (the default, which adds nothing to the address), **Yes** (`true`) or **No** (`false`).

| Setting | Name | In the player address |
|---|---|---|
| **Start playing automatically** | `autoplay` | `autoplay` |
| **Start muted** | `muted` | `muted` |
| **Play in a loop** | `loop` | `loop` |
| **Preload** | `preload` | `preload` |
| **Play inside the page on mobile devices** | `playsinline` | `playsinline` |
| **Chromecast** | `chromecast` | `chromecast` |
| **Playback speed control** | `showspeed` | `showSpeed` |
| **Remember the position** | `rememberposition` | `rememberPosition` |
| **Compact controls** | `compactcontrols` | `compactControls` |
| **Heatmap** | `showheatmap` | `showHeatmap` |
| **Remember the settings of the person** | `remembersettings` | `rememberSettings` |
| **Limit the quality to the size of the player** | `levelcap` | `levelCap` |
| **Hide AirPlay** | `disableairplay` | `disableAirPlay` |
| **Keep the player on iPhone** | `disableiosplayer` | `disableIosPlayer` |

## Captions

| Setting | Name | Values | Default | In the player address |
|---|---|---|---|---|
| **Captions turned on at the start** | `captions` | **None**, **The language of the person viewing**, or a language | None | `captions` |
| **Use the automatic captions** | `captionsauto` | On, off | Off | `-auto` after the language of `captions` |
| **Language of the player** | `interfacelanguage` | **As the video library says**, **The language of the person viewing**, or a language | As the video library says | `lang` |
| **Native playback** | `nativehls` | **As the video library says**, **Never**, **When the browser can**, **Only in Safari** | As the video library says | `nativeHls` |

With **The language of the person viewing**, the player takes the Moodle language of each person, without its variant: `es_mx` is sent as `es`.

## Video libraries

| Setting | Name | Values | Default |
|---|---|---|---|
| **Find the pull zones** | `discoverpullzones` | On, off | On |
| **Pull zones of the libraries** | `pullzones` | One `<pull zone> = <library id>` per line | Empty |
| **Token authentication key** | `tokenkey` | The key of the video library | Empty |
| **Validity of a signed address** | `tokenlifetime` | A duration, one minute at least | 1 hour |

With **Find the pull zones** on, the site asks the player of the first video of a library it shows for the pull zone, with a limit of three seconds, and keeps the answer in the cache of Moodle. A library whose pull zone is not found is looked for again a day later. A library named in the list is never looked for.

With a key, the address of the player carries `expires`, the Unix time it stops working, and `token`, the SHA-256 of the key, the video id and `expires`.

## Page of the player

| Setting | Name | Values | Default |
|---|---|---|---|
| **Code at the end of the head** | `headcode` | HTML | Empty |
| **Code at the end of the body** | `bodycode` | HTML | Empty |

See [Add code next to the player](page:guides/developers/add-code-next-to-the-player).

## Always in the address

The address is `https://<player address>/embed/<library>/<video>`, and keeps the start time of the link as `t`. What each parameter does is defined by Bunny in the [documentation of Bunny Stream](https://docs.bunny.net/docs/stream).
