# Changelog

## [1.0.0-m503]

- The page of the player only opens from a page of the site the person was shown (its address carries their session key), and it is styled on its own elements, with no global selector.
- The options follow the parameters Bunny documents: heatmap, remembering the settings of the person, the quality limited to the size of the player, AirPlay, the player on iPhone, native playback and the language of the player are added, and "fill the space of the page" goes, as the player always fills its frame. The captions setting turns them on at the start, and the automatic ones are chosen with their own option.
- Named Bunny Stream player. Its settings come in sections styled with the design system by Smart URL, which Moodle still draws. The site can add code at the end of the head and of the body of a page of its own that holds the player, so that code can talk to the player; with none, the player is embedded directly.
- Initial release for Moodle 5.3: plays the embed and play links of Bunny Stream and the links of the pull zone of a library the site names, with every option of the Bunny Stream player configurable for the site and the signed addresses of embed view token authentication.
