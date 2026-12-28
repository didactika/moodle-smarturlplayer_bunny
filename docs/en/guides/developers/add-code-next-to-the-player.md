---
title: "Add code next to the player"
summary: "Show the player inside a page of the site that runs your code, and talk to the player with player.js."
order: 10
---

**Who:** a site administrator with a developer, since only administrators can write the code. **Before you start:** the extension is [installed](page:getting-started/installation).

The Bunny Stream player comes from the site of Bunny, so no code of Moodle can go inside it. When **Code at the end of the head** or **Code at the end of the body** holds something, the activity shows the player inside `/mod/smarturl/media/player/bunny/embed.php`, a page of the site that carries that code.

## Attach to the player

1. Open the [settings](page:reference/settings) of the extension and go to **Page of the player**.
2. Put styles or scripts for the head in **Code at the end of the head** (1).
3. Put the code that runs after the player in **Code at the end of the body** (2). For the example below, paste it here.
4. Select **Save changes**.

![The Page of the player settings with the code for the head (1) and the code for the body (2)](asset:en/page-code.png)

```html
<script src="https://assets.mediadelivery.net/playerjs/playerjs-latest.min.js"></script>
<script>
    window.sitePlayer = new playerjs.Player(document.querySelector('iframe'));
    sitePlayer.on('ready', () => {
        sitePlayer.on('play', () => console.log('Video playing'));
        sitePlayer.on('pause', () => console.log('Video paused'));
        sitePlayer.on('ended', () => console.log('Video ended'));
    });
</script>
```

5. Open a Smart URL with a Bunny Stream link.
6. In the console of the browser, choose the frame of `embed.php` and run `sitePlayer.mute(); sitePlayer.play()`.

Expected result: the video plays and the console shows `Video playing`. `sitePlayer.pause()` shows `Video paused`, and `sitePlayer.getCurrentTime(console.log)` gives the second the video is at.

## Limits

- The page asks the person to be signed in, and its address carries their session key: it opens only from a page of the site that they were shown.
- It only holds the embed address of a Bunny Stream video, signed when a token authentication key is set.
- The code goes out as it is written and runs in the pages of the site, like the additional HTML of Moodle. Paste only code you trust.
- With both fields empty, the player is embedded directly and the page is not used.
- The script of the example comes from Bunny, and the browser of the person who watches loads it.
