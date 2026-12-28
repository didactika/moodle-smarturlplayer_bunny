---
title: "Set up the player"
summary: "Choose how the Bunny Stream player behaves for every video of the site, or stop using it."
order: 10
---

**Who:** a site administrator. **Before you start:** the extension is [installed](page:getting-started/installation).

## Open the settings

1. Go to **Site administration > Plugins > Activity modules > Smart URL > Extensions**.
2. Check that the switch (1) of **Bunny Stream player** is on.
3. Select its settings button (2).

![The Smart URL extensions page with the switch of Bunny Stream player (1) and its settings button (2)](asset:en/extensions.png)

The settings page does not appear in the menu of Site administration: the **Extensions** page leads to it.

## Make videos start on their own

Every playback option starts as **As the video library says**, which leaves it to the player settings of the library in Bunny. Browsers usually block a video that starts playing with sound, so set both options below.

1. Under **Playback**, set **Start playing automatically** (1) to **Yes**.
2. Set **Start muted** (2) to **Yes**.
3. Select **Save changes** at the end of the page.

![The Playback settings with Start playing automatically (1) and Start muted (2) set to Yes](asset:en/playback-settings.png)

Expected result: when someone opens a video, it starts playing without sound, if their browser allows it.

## Play the links of a pull zone

The embed and play links name the video library. A link to a file of a video on the CDN of its library names only the pull zone, so the site has to be told which library it belongs to.

1. Under **Video libraries**, keep **Find the pull zones** (1) on, so that the site finds the pull zone of each library for the covers.
2. In **Pull zones of the libraries** (2), write one line per library: `<pull zone> = <library id>`. The pull zone and the library id are in Bunny, under **Stream > the library > API**.
3. Select **Save changes**.

![The library settings with Find the pull zones (1), the pull zones field (2) and the token authentication key (3)](asset:en/library-settings.png)

Expected result: the links of those pull zones play in the player. Under the field, the page lists the pull zones that the site found on its own; copy a line into the field to keep it when the caches are purged.

## Sign the addresses

When a library has **Embed view token authentication** on (**Stream > the library > Security** in Bunny), paste its key in **Token authentication key** (3) and save. The key stays on the server and every address of the player is signed and expires after **Validity of a signed address**, one hour by default.

> [!IMPORTANT]
> The key is one for the whole site, and Bunny gives each library its own key. Token authentication works for the library whose key is set.

## Other choices

The settings are in five groups: **Player**, **Playback**, **Captions**, **Video libraries** and **Page of the player**. Each one is described in [Settings](page:reference/settings). A saved change applies to every Smart URL with a Bunny Stream link, old and new, the next time its page is loaded. Teachers cannot change these options for one activity.

## Stop using the player

1. Go to **Site administration > Plugins > Activity modules > Smart URL > Extensions**.
2. Turn off the switch of **Bunny Stream player**.

Expected result: Smart URL treats the Bunny Stream links as ordinary links, so opening an activity goes to the page of the video on Bunny. The settings of the extension are kept for when you turn it on again.
