# Our Area Guide Concierge

Add live local weather, road conditions, dining, and grocery answers to your vacation rental or hotel website.

**100% Free — No Signup, No API Key, No Database Tables**

[Open the live interactive configurator](https://ourareaguide.com/for-hosts/) to customize and preview the widget, copy your embed code, or create a printable QR card for your cabin or fridge.

## Customization

Choose a region slug from the list below. All other parameters are optional.

| Parameter | Script attribute | Value |
| --- | --- | --- |
| `partner` | `data-partner` | Your property identifier, 2–64 lowercase letters, numbers, or hyphens (example: `my-cabin`) |
| `town` | `data-town` | Town within the region (example: `whitefish`) |
| `theme` | `data-theme` | `auto`, `dark`, or `light` (default: `dark`) |
| `accent` | `data-accent` | 6-character hex color without `#` (example: `2E6F40`) |
| `radius` | `data-radius` | Border radius from `0` to `24` pixels (default: `12`) |

## Option 1 — AI Install Prompt (Fastest)

Paste this into Grok, ChatGPT, Cursor, Lovable, v0, or Bolt:

```text
Add the free Our Area Guide Local Concierge widget to our Guest Info / Area Guide page: https://ourareaguide.com/embed/flathead-valley/concierge/?partner=my-cabin&town=whitefish&theme=auto&accent=2E6F40&radius=12
Customize partner (property slug), town (town slug), theme (auto/dark/light), accent (6-character hex without #), and radius (0–24) to match our site.
Embed it as a responsive iframe spanning the full container width, 560px tall, with loading="lazy" and border: 0.
Keep the "Powered by Our Area Guide" attribution link intact.
```

## Option 2 — 1-Line Iframe Embed

Paste into an HTML or embed block on Wix, Squarespace, WordPress, Lodgify, OwnerRez, Guesty, or Hospitable:

```html
<iframe src="https://ourareaguide.com/embed/flathead-valley/concierge/?partner=my-cabin&town=whitefish&theme=auto&accent=2E6F40&radius=12" title="Our Area Guide Local Concierge" loading="lazy" style="width:100%;height:560px;border:0;" referrerpolicy="no-referrer-when-downgrade"></iframe>
```

## Option 3 — Lightweight Script Loader

Under 1 KB gzipped. The widget automatically resizes to fit its content.

```html
<script src="https://ourareaguide.com/embed/concierge.js" data-region="flathead-valley" data-partner="my-cabin" data-town="whitefish" data-theme="auto" data-accent="2E6F40" data-radius="12" async></script>
```

## Option 4 — Zero-Dependency WordPress Plugin

Requires WordPress 6.2+ and PHP 7.4+. No external JavaScript dependencies and no database tables.

1. [Download our-area-guide-concierge.zip](https://ourareaguide.com/downloads/our-area-guide-concierge.zip).
2. In WordPress, go to **Plugins → Add New Plugin → Upload Plugin**, upload the zip, and activate it.

**Shortcode:**

```text
[oag_concierge region="flathead-valley" town="whitefish" partner="my-cabin" theme="auto" accent="2E6F40" radius="12"]
```

**Gutenberg block:** Edit a page or post, click **+**, add the **Our Area Guide Concierge** block, and set the region, town, partner, theme, accent, and radius in the block settings sidebar.

To install manually, copy the plugin files from this repository into a `wp-content/plugins/our-area-guide-concierge/` folder, keeping `block/` beside `our-area-guide-concierge.php`.

## Supported Regions (7 Live Now)

| Region | Slug |
| --- | --- |
| Flathead Valley, MT | `flathead-valley` |
| Bozeman & Big Sky, MT | `bozeman-big-sky` |
| Missoula & Bitterroot, MT | `missoula-bitterroot` |
| Cedar Rapids & Iowa City, IA | `cedar-rapids-iowa-city` |
| North Georgia & Blue Ridge, GA | `north-georgia-blue-ridge` |
| Pigeon Forge & Gatlinburg, TN | `pigeon-forge-gatlinburg` |
| Savannah & Coastal Georgia, GA | `savannah-coastal-georgia` |

## New Regions Rolling Out in Q1 2027

New regions are rolling out in **Q1 2027**. Don't see your area? Tell us where to launch next: **[Request your region](https://ourareaguide.com/for-hosts/#request-region)**.

## External Services, Privacy & License

The widget loads content from [Our Area Guide](https://ourareaguide.com/), where guests can submit local questions. See our [Privacy Policy](https://ourareaguide.com/privacy/) and [Terms of Service](https://ourareaguide.com/terms/).

The WordPress plugin and code in this repository are licensed under the GNU General Public License v2.0 or later. See [LICENSE](LICENSE).
