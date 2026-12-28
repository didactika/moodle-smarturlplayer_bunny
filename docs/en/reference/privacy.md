---
title: "Privacy"
summary: "What the extension stores about people and what leaves the site when a video is shown."
order: 30
---

## What is stored

Nothing about people. The extension has no tables, no user preferences and no scheduled tasks. It stores the settings of the site, keeps the pull zones it finds in the cache of Moodle, and implements the Privacy API of Moodle as a plugin that holds no personal data. There is nothing to export or delete for a person.

## What leaves the site

The video is served by Bunny. The browser of the person who watches asks for it, and the server of Moodle asks Bunny only for the pull zone of a library.

| Request | Sent by | When | What it carries |
|---|---|---|---|
| The player | The browser, to the player address | When a player is shown | The video, the [settings](page:reference/settings) as parameters and, with a key, the signature |
| The language | With the player | When a language setting is **The language of the person viewing** | The language code of the person |
| The cover | The browser, to the pull zone (`b-cdn.net`) | When Smart URL shows the thumbnail of the video as the cover | The video |
| The pull zone | The server of Moodle, to the player address | Once per library, with **Find the pull zones** on | The library and a video of it |

As any request of a browser, those of the browser also give Bunny the IP address and the data of the browser. What Bunny does with the requests is set by its own privacy policy.

The [code of the page of the player](page:guides/developers/add-code-next-to-the-player) can load more code and send data elsewhere: that is up to what the site adds.
