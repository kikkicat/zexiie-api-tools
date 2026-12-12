=== ZEXIIE Background Remover ===
Contributors: kikkicat
Tags: background removal, remove background, cut out, transparent, media library
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Remove the background from Media Library images with one click. The cut-out is saved as a new image.

== Description ==

ZEXIIE Background Remover adds a "Remove background" link to every image in your Media Library.

* Click it, and the cut-out is saved as a new transparent PNG or WebP image.
* Your original image is never changed.
* Select up to 10 images at once with the "Remove background" bulk action.
* Choose the size: a quick preview, medium, HD, or full size up to 25 megapixels.
* See your credits on the settings page.

You need a ZEXIIE API key. Every key gets 50 free previews a month. [Request a key](https://zexiie.com/api#key).

== External services ==

This plugin uses the ZEXIIE API (https://api.zexiie.com) to remove backgrounds. It cannot work without it.

* **What is sent:** when you click "Remove background" (or use the bulk action), the image file, your API key and your chosen size and file type are sent to https://api.zexiie.com/v1.0/removebg. When you open the settings page, your API key is sent to https://api.zexiie.com/v1.0/account to show your credits.
* **When:** only when you click "Remove background", use the bulk action, or open the settings page with a key saved. Nothing is sent in the background, and nothing about your site's visitors is sent.
* **Kept:** images are processed and not kept after the cut-out is returned.

The service is provided by ZEXIIE: [Terms of use](https://zexiie.com/terms), [Privacy policy](https://zexiie.com/privacy).

== Installation ==

1. Install and activate the plugin.
2. Go to Settings, then Background Remover, and paste your API key.
3. Go to Media, then Library (list view), and choose "Remove background" under an image.

== Frequently Asked Questions ==

= Does it change my original image? =

No. The cut-out is saved as a new image next to it.

= How much does it cost? =

A preview (up to 0.25 megapixels) uses a quarter of a credit, and each key gets 50 free previews a month. Other sizes use 1 credit.

= Which images work? =

JPG, PNG, WebP and TIFF, up to 12 MB.

== Screenshots ==

1. The cut-out is saved next to the original in the Media Library.

== Changelog ==

= 1.0.0 =
* First release.
