---
title: "Troubleshooting"
summary: "The usual problems with the player, their causes and their solutions."
order: 90
---

| Symptom | Cause | Solution |
|---|---|---|
| The settings of the player have no effect | The extension is turned off | Turn its switch on in **Site administration > Plugins > Activity modules > Smart URL > Extensions** |
| The settings page is not in the menu of Site administration | It is reached from the list of extensions | Open **Extensions** and select the settings button of **Bunny Stream player** |
| A Bunny Stream link shows as a plain link | The link is not one of the recognised forms, the extension is off, or its pull zone is not named | Use a [recognised link](page:guides/teachers/add-a-bunny-video#links-that-play-in-the-player), or [name the pull zone](page:guides/administrators/set-up-the-player#play-the-links-of-a-pull-zone) |
| The player answers 403 | The library uses token authentication and the key is missing or wrong, or the signed address expired | Check the **Token authentication key**, and reload the activity |
| The cover is a broken image | Bunny keeps the thumbnail of the video under another name than `thumbnail.jpg` | Set **Cover source** to **Uploaded image** or **Image URL** |
| There is no cover | The pull zone of the library could not be found | [Name the pull zone](page:guides/administrators/set-up-the-player#play-the-links-of-a-pull-zone) |
| The cover answers 403 when it is opened on its own | Bunny can refuse files that are not asked for from a page | Inside Moodle it loads. If the library only allows some domains, add the one of Moodle |
| The video does not start on its own | The browser blocked autoplay with sound | Set **Start muted** to **Yes** together with **Start playing automatically** |
| The captions do not turn on | The video has no captions in that language, or **Use the automatic captions** is on and Bunny has not generated them | Check the captions of the video in Bunny |
| The page of the player shows an error about the session | The session of the person ended or changed | Reload the activity |
| The code of the page does not run | Both code fields are empty, or the code has an error | Fill in a field, and look at the console of the browser in the frame of the player |
| The extension comes back after uninstalling it | Its folder was not deleted | Delete the folder and uninstall it again |

To report a bug, open an [issue](https://github.com/didactika/moodle-smarturlplayer_bunny/issues) with your Moodle, PHP and Smart URL versions, the link of the video (the library and video ids can be changed) and what you expected to happen.
