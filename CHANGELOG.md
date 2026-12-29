# Changelog

## [1.0.1-m503]

- The version number is one day after the one of the Moodle 4.5 line, which had the same: a site that moves to Moodle 5.3 updates the plugin.
- The Spanish interface addresses the person as *usted* everywhere; some texts used *tú*.

## [1.0.0-m503]

- The cover of every video of a library comes without naming its pull zone: the site asks the Bunny Stream player of a video for it once and keeps it in the cache of Moodle, a library whose pull zone is not found is looked for again a day later, and **Find the pull zones** turns it off. The settings page lists the pull zones found, ready to be copied into the field, which tidies its lines before saving them. The pull zones of the libraries are only needed for links to the files of a video on its CDN and for libraries whose player asks for a token.
- The player asks the frame that holds it for the browser features Bunny embeds it with (encrypted media, picture in picture and the motion sensors), so videos with DRM and 360° videos play; it needs Smart URL 1.0.1-m503, which lends them.
- The page of the player only opens from a page of the site the person was shown (its address carries their session key), and it is styled on its own elements, with no global selector.
- The options follow the parameters Bunny documents: heatmap, remembering the settings of the person, the quality limited to the size of the player, AirPlay, the player on iPhone, native playback and the language of the player are added, and "fill the space of the page" goes, as the player always fills its frame. The captions setting turns them on at the start, and the automatic ones are chosen with their own option.
- Named Bunny Stream player. Its settings come in sections styled with the design system by Smart URL, which Moodle still draws. The site can add code at the end of the head and of the body of a page of its own that holds the player, so that code can talk to the player; with none, the player is embedded directly.
- Initial release for Moodle 5.3: plays the embed and play links of Bunny Stream and the links of the pull zone of a library the site names, with every option of the Bunny Stream player configurable for the site and the signed addresses of embed view token authentication.
