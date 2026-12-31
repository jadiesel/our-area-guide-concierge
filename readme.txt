=== Our Area Guide Concierge ===
Contributors: ourareaguide
Tags: vacation rental, local guide, concierge, area guide, iframe
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Embed the free Our Area Guide Local Concierge widget via shortcode or Gutenberg block.

== Description ==

Add live local weather, roads, dining, and grocery delivery answers to your Guest Info or Area Guide page.

* Shortcode: `[oag_concierge region="flathead-valley" partner="my-cabin" theme="auto" radius="12" hide="lodging"]`
* Gutenberg block with Region, Town, Partner, Theme, Accent, Radius, and Hide competing lodging controls
* Zero external JavaScript dependencies
* Zero WordPress database tables
* Strict `esc_attr()` / `esc_url()` sanitization

Currently supported regions (use the slug in `region=`):

* Flathead Valley, MT (`flathead-valley`)
* Bozeman & Big Sky, MT (`bozeman-big-sky`)
* Missoula & Bitterroot, MT (`missoula-bitterroot`)
* Cedar Rapids & Iowa City, IA (`cedar-rapids-iowa-city`)
* North Georgia & Blue Ridge, GA (`north-georgia-blue-ridge`)
* Pigeon Forge & Gatlinburg, TN (`pigeon-forge-gatlinburg`)
* Savannah & Coastal Georgia, GA (`savannah-coastal-georgia`)

New regions are rolling out in Q1 2027. Hosts outside these areas can request coverage via the **Request your region** form: https://ourareaguide.com/for-hosts/#request-region

100% free. No signup or API key required.

Learn more: https://ourareaguide.com/for-hosts/

== Installation ==

1. Upload the `our-area-guide-concierge` folder to `/wp-content/plugins/`
2. Activate the plugin through the Plugins menu
3. Add the shortcode or Gutenberg block to any page

== Frequently Asked Questions ==

= Is it really free / does it need an API key? =

Yes — it is 100% free. There is no signup and no API key. Activate the plugin, pick a region, and embed the Local Concierge.

= Which regions are supported? =

These seven regions are live today (slug in parentheses):

* Flathead Valley, MT (`flathead-valley`)
* Bozeman & Big Sky, MT (`bozeman-big-sky`)
* Missoula & Bitterroot, MT (`missoula-bitterroot`)
* Cedar Rapids & Iowa City, IA (`cedar-rapids-iowa-city`)
* North Georgia & Blue Ridge, GA (`north-georgia-blue-ridge`)
* Pigeon Forge & Gatlinburg, TN (`pigeon-forge-gatlinburg`)
* Savannah & Coastal Georgia, GA (`savannah-coastal-georgia`)

New regions are rolling out in Q1 2027. If your area is not listed yet, use the **Request your region** form: https://ourareaguide.com/for-hosts/#request-region

= How do I customize the theme, accent color, or border radius? =

Use shortcode attributes or the Gutenberg block controls:

* `theme` — `auto`, `dark`, or `light`
* `accent` — 6-character hex color without `#` (example: `2E6F40`)
* `radius` — border radius in pixels from `0` to `24` (default `12`)
* `hide` — comma-separated categories to omit from Concierge results. Use `lodging` (default) to hide competing lodging. Set `hide=""` to show lodging.

Example: `[oag_concierge region="flathead-valley" theme="light" accent="2E6F40" radius="8"]`

= Does it work with both the Block Editor and Classic Editor / shortcodes? =

Yes. Use the **Our Area Guide Concierge** block in the Block Editor, or the `[oag_concierge]` shortcode in the Classic Editor, widgets, or any shortcode-capable page builder.

== External services ==

This plugin embeds an iframe from Our Area Guide (`https://ourareaguide.com/embed/<region>/concierge/`) so site visitors can see live local weather, road conditions, and verified local business answers.

The iframe URL may include these query parameters set by the site owner: `partner` (optional partner slug), `town` (optional town slug), `theme` (`auto` / `dark` / `light`), `accent` (optional 6-character hex color), `radius` (border radius 0–24), and `hide` (optional, e.g. `lodging` to omit competing lodging). The plugin does not send WordPress user account data, emails, passwords, or other personally identifiable information (PII) from the WordPress site.

Service privacy policy: https://ourareaguide.com/privacy/
Service terms: https://ourareaguide.com/terms/

== Changelog ==

= 1.0.1 =
* Add `hide` shortcode/block attribute (default `lodging`) to append `&hide=lodging` on the Concierge iframe URL. Omit `hide` when empty.

= 1.0.0 =
* Initial release
* WordPress.org directory headers, External services disclosure, and FAQ
