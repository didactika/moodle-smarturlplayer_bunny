@mod @mod_smarturl @smarturlplayer_bunny @javascript
Feature: The page of the Bunny Stream player
  In order to run code of the site next to the Bunny Stream player
  As an administrator
  I can have the player shown inside a page of the site that carries that code

  Background:
    Given the following config values are set as admin:
      | config            | value | plugin               |
      | discoverpullzones | 0     | smarturlplayer_bunny |
    And the following "courses" exist:
      | fullname     | shortname |
      | Video course | VIDEO     |
    And the following "activities" exist:
      | activity | course | idnumber | name         | externalurl                                                                     | display_mode |
      | smarturl | VIDEO  | lesson   | Video lesson | https://player.mediadelivery.net/embed/100001/0a1b2c3d-4e5f-4a6b-8c7d-9e0f1a2b3c4d | EMBED        |

  Scenario: Without code for the page the player is embedded directly
    When I am on the "Video lesson" "smarturl activity" page logged in as "admin"
    Then "iframe[src^='https://player.mediadelivery.net/embed/100001/0a1b2c3d-4e5f-4a6b-8c7d-9e0f1a2b3c4d']" "css_element" should exist
    And "iframe[src*='/mod/smarturl/media/player/bunny/embed.php']" "css_element" should not exist
    And "iframe[allow*='encrypted-media'][allow*='gyroscope']" "css_element" should exist

  Scenario: With code for the page the player is shown inside a page of the site that carries it
    Given the following config values are set as admin:
      | config   | value                                     | plugin               |
      | headcode | <meta name="bunny-head-code" content="1"> | smarturlplayer_bunny |
      | bodycode | <div id="bunny-body-code"></div>          | smarturlplayer_bunny |
    When I am on the "Video lesson" "smarturl activity" page logged in as "admin"
    And I open the page of the Bunny Stream player
    Then "iframe[src^='https://player.mediadelivery.net/embed/100001/0a1b2c3d-4e5f-4a6b-8c7d-9e0f1a2b3c4d']" "css_element" should exist
    And "head meta[name='bunny-head-code']" "css_element" should exist
    And "body #bunny-body-code" "css_element" should exist
