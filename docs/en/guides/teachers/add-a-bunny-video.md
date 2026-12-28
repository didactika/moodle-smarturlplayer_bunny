---
title: "Add a Bunny Stream video"
summary: "Paste the link of a video in a Smart URL so that it plays inside the course."
order: 10
---

**Who:** a teacher who can add a Smart URL to the course. **Before you start:** an administrator has installed the extension. Have the link of the video at hand.

## Add the video

1. Open the course, turn **Edit mode** on, select **Add content** in a section and then **Activity or resource**.
2. Choose **Smart URL** and select **Add**.
3. Enter the **Title** (1) of the activity.
4. Paste the address of the video in **Link** (2).

![The General section of a new Smart URL, with the Title (1) and the Link to a Bunny Stream video (2)](asset:en/add-video.png)

5. Under **Appearance**, keep **Viewer layout** (1) on **Automatic** and **Cover source** (2) on **Automatic**.

![The Appearance section with the Viewer layout (1) and the Cover source (2) both set to Automatic](asset:en/appearance.png)

6. Select **Save and return to course**.

## Result

Selecting the activity opens its page, where the video plays with the options that the site has set.

![The activity page with the Bunny Stream player embedded under the title Studio meeting](asset:en/video-page.png)

## The cover of the video

When the site knows the pull zone of the video library, Smart URL takes as the cover the file `thumbnail.jpg` of the video on that pull zone. To show it on the course page, set **Course layout** to **Card**.

> [!NOTE]
> Bunny can keep the thumbnail of a video under another name, for example `thumbnail_a5dcb377.jpg`. The cover of such a video shows as a broken image. Set **Cover source** to **Uploaded image** or **Image URL** and give the activity its own cover.

## Links that play in the player

| Link | Example |
|---|---|
| Embed link | `https://player.mediadelivery.net/embed/<library>/<video>` |
| Embed link of the previous player | `https://iframe.mediadelivery.net/embed/<library>/<video>` |
| Play link | `https://player.mediadelivery.net/play/<library>/<video>`, `https://video.bunnycdn.com/play/<library>/<video>` |
| A file of the video on its pull zone | `https://<pull zone>/<video>/play_720p.mp4`, when an administrator has [named the pull zone](page:guides/administrators/set-up-the-player#play-the-links-of-a-pull-zone) |

The only thing taken from the link besides the video is where to start: `t=90`, `t=1m30s` or `t=00:01:30`. Everything else in the address is dropped. A link that is not of a Bunny Stream video is treated as any other link of Smart URL.

## Where the player shows

| Choice in the activity | What happens |
|---|---|
| **Viewer layout**: Automatic or Embedded | The video is on the activity page |
| **Viewer layout**: Cover with button | The cover is shown, and the player loads when it is selected |
| **Viewer layout**: Dialog | The player opens in a dialog |
| **Viewer layout**: External link | Only a button that opens the link |
| **Open in**: In the course | The player is on the course page |
| **Open in**: External site, External tab or External window | The link opens on Bunny, without the settings of the site |

The rest of the form is described in [Add or change a Smart URL](https://docs.didactika.org/en/plugins/mod-smarturl/guides/add-a-smart-url/).
