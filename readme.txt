=== Carmo Copy to Clipboard ===
Contributors: carmopereira
Donate link: https://ko-fi.com/carmopereira
Tags: copy, clipboard, code block, syntax highlighting, gutenberg
Requires at least: 6.9
Tested up to: 7.2
Stable tag: 1.1.0
Requires PHP: 8.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds a "Copy to Clipboard" button and syntax highlighting to Gutenberg code blocks.

== Description ==

This plugin will add a new copy to clipboard functionality to Gutenberg Code Block.
It will add a copy button at the top right corner of the block. After clicked, it will select the text, copy to clipboard, and after copy it will deselect the copied text.

This plugin makes use of two javascript libraries:
Clipboard.js (the copy bundled with WordPress) and Prism.js

== Installation ==

1. Install the plugin from the Plugins screen, or upload the `carmo-copy-to-clipboard` folder to `/wp-content/plugins/`.
2. Activate it through the Plugins screen.
3. Every Gutenberg Code block on the site now shows a copy button.

== Screenshots ==

1. Example of two code blocks next to each other
2. Example of a small code block
3. Example of a code block when the copy button is pressed

== Frequently Asked Questions ==

= Does it only affect Gutenberg code blocks? =

Yes. It only affects blocks of the core/code type.

= Why is the block style black? =

It's one of the default themes of Prism. In the future we may add more styles.

= Which languages are highlighted? =

JavaScript by default. For HTML or CSS, add `language-markup` or `language-css` to the block's "Additional CSS class(es)" field.

== Changelog ==

= 1.1.0 =
* Tested up to WordPress 7.2. Now requires WordPress 6.9 and PHP 8.2.
* Security: Prism updated from 1.29.0 to 1.30.0.
* Fixed: the block lost its own classes, colors and other styles when the button was added.
* Fixed: the copy button did not work on archives, or on code blocks placed in templates and widgets.
* Fixed: the button no longer appears in feeds and REST API responses.
* Added: the highlighting language can be set with a CSS class, and the button text can be translated.

= 1.0 =
* First Version.

== Upgrade Notice ==

= 1.1.0 =
Includes a security update to the bundled Prism library. Requires WordPress 6.9 and PHP 8.2.
