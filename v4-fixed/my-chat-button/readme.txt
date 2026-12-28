=== My Chat Button ===
Contributors: yourwporgusername
Tags: whatsapp, chat, button, contact
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 0.3.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A small floating WhatsApp chat button for every page.

== Description ==

My Chat Button adds a small round chat button to the corner of every page. When a visitor clicks it, a small panel opens with your greeting and a "Start a chat" button that opens WhatsApp.

In Settings > Chat Button you can:

* Turn the button on or off
* Set your WhatsApp number, with country code
* Set a first message that is already typed for the visitor (optional)
* Choose the button color
* Put the button on the left or right side of the screen
* Write the greeting and the short line shown in the panel

The button works with the keyboard, fits on phones, and does not animate for visitors who turned on "reduce motion".

The button is hidden until you enter a number. Its CSS and JavaScript load only when the button is shown. No outside libraries, no tracking.

== Installation ==

1. Upload the `my-chat-button` folder to `/wp-content/plugins/`, or install it from the Plugins screen.
2. Activate the plugin.
3. Go to Settings > Chat Button and enter your WhatsApp number.

== Frequently Asked Questions ==

= How do I write my number? =

Use the full international number with digits only, without "+", spaces or leading zeros. Example: 12025550123.

= Why can't I see the button? =

Check that "Show the button" is ticked and that a number is saved.

= What happens to my settings if I delete the plugin? =

They are removed from the database.

== Changelog ==

= 0.3.0 =
* Tested with WordPress 7.2.
* The settings page now warns when the number starts with 0 or is too short, so you can add the country code. The number you typed is kept.
* A number that starts with 00 is saved without the 00.
* The settings page now warns when the number has no digits, which hides the button.
* Light button colors now get dark icons and dark text. The settings page warns when the color may be hard to see on a white page.
* Fixed: the button now lifts a little when the mouse is over it.
* Fixed: a very long word in the greeting or the short line no longer runs out of the panel on phones.

= 0.2.0 =
* New look: a round chat button that opens a small panel with a greeting and a "Start a chat" button.
* Added greeting and short line fields to the settings page.
* Soft open animation, turned off for visitors who prefer reduced motion.
* Works with the keyboard: Enter opens, Escape closes and returns to the button.
* CSS and JavaScript are separate files and load only when the button is shown.
* Added the Settings > Chat Button page.
* Button is hidden when no number is set.
* Settings are removed when the plugin is deleted.

= 0.1.0 =
* First version.
