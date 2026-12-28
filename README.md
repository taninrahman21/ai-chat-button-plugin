# Build a WordPress plugin with AI: floating chat button

A small WordPress plugin that adds a floating WhatsApp chat button to every page. It was built with AI, one step at a time, then tested, broken and fixed.

This repo has the code after each step and the prompts, so you can follow along or start from any version.

## Just want the plugin?

1. Download [`my-chat-button-0.3.0.zip`](my-chat-button-0.3.0.zip).
2. In WordPress, open **Plugins > Add Plugin > Upload Plugin** and choose the zip.
3. Activate it, then open **Settings > Chat Button** and type your WhatsApp number **with the country code**.
4. Click the button on your site and send yourself a message.

Needs WordPress 5.8 or newer and PHP 7.4 or newer. Tested on WordPress 7.2.

## The four versions

| Folder | What changed | Prompt |
|---|---|---|
| [`v1-by-hand`](v1-by-hand/my-chat-button) | One file, one hook, one link. Written by hand | None |
| [`v2-settings`](v2-settings/my-chat-button) | A settings page: number, first message, color, side | [`prompt-1-settings.txt`](prompts/prompt-1-settings.txt) |
| [`v3-beautiful`](v3-beautiful/my-chat-button) | Round button, chat panel, keyboard and phone support | [`prompt-2-beautiful.txt`](prompts/prompt-2-beautiful.txt) |
| [`v4-fixed`](v4-fixed/my-chat-button) | The problems found by testing, fixed. Same as the zip | [`prompt-3-fix.txt`](prompts/prompt-3-fix.txt) |

[`prompt-0-one-line.txt`](prompts/prompt-0-one-line.txt) is the lazy one-sentence prompt. It is here to compare with the better ones.

**Use v4 on a real site.** v1 to v3 are for learning, and v3 still has the bugs listed below.

## What testing found

v3 looked finished, but it passed only 18 of 23 browser tests. These five failed:

1. A number with no country code was saved with no warning, so the WhatsApp link could not work.
2. Typing words instead of a number hid the button without saying why.
3. A white button had a white icon.
4. A very long word ran out of the panel on a phone.
5. The hover effect never played.

After the fix prompt, v4 passed all 23, and the official Plugin Check tool showed no errors.

## Known limit

The country code warning looks for numbers that start with 0 or are too short. A 10-digit number such as `(202) 555-0123` gets no warning, so always type the country code: `1 202 555 0123`.

## Use the prompts for your own plugin

Each prompt has the same parts: what I have, what I want, the rules, and what to explain at the end. Change the first two for your idea and keep the rules.

If your plugin takes payments, handles logins or keeps customer data, ask a developer to check it before it goes live.

## Author

Tanin Rahman, WordPress product engineer. [Portfolio](https://builtbytanin.netlify.app) · [YouTube](https://www.youtube.com/@builtbytanin)

## License

[GPL-2.0-or-later](LICENSE). Not made or endorsed by WhatsApp or WordPress.org.
