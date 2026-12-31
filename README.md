<div align="center">

<img src="https://capsule-render.vercel.app/api?type=waving&color=0:4a0e24,55:7a1738,100:b03a5b&height=200&section=header&text=WooCommerce%20Quiz%20Funnel&fontSize=42&fontColor=ffffff&fontAlignY=38&desc=Answer%20a%20few%20questions.%20Get%20matched%20products.&descSize=17&descAlignY=58&animation=fadeIn" alt="WooCommerce Quiz Funnel" width="100%" />

<img src="https://img.shields.io/badge/WordPress-6.5%2B-21759B?style=flat-square&logo=wordpress&logoColor=white" alt="WordPress 6.5+" />
<img src="https://img.shields.io/badge/WooCommerce-8.0%2B-96588A?style=flat-square&logo=woocommerce&logoColor=white" alt="WooCommerce 8.0+" />
<img src="https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP 7.4+" />
<img src="https://img.shields.io/badge/Licence-GPL--2.0--or--later-7A1738?style=flat-square" alt="GPL-2.0-or-later" />
<img src="https://img.shields.io/badge/jQuery-none-1d1d1f?style=flat-square" alt="No jQuery" />

</div>

A free WordPress plugin that adds a **product-finder quiz** to a WooCommerce store. Visitors answer a few questions, the plugin scores their answers against your product categories and tags, and shows up to 4 matched, in-stock products with prices and add-to-cart buttons. Optional email capture before results, with leads stored on your own site.

> **Honest note:** this is a demo and showcase plugin, written from scratch to show how a quiz funnel works. Test it on a staging copy of your store first, like you should with any plugin.

## How it works

1. You write up to 6 questions in **WooCommerce > Quiz Funnel**. Each answer points to a product **category slug** or **tag slug**, with a weight from 1 to 10.
2. A visitor answers on the front end. Only the answer positions are sent to the server; slugs and weights never leave it.
3. The server tallies weights per category or tag. The highest total wins.
4. Up to 4 published, in-stock products from the winning category or tag are shown, best sellers first. If nothing matches, it falls back to your best sellers so the quiz never ends on an empty page.

Example: a skincare store asks skin type, main concern and budget. "Sensitive" points to the `sensitive-skin` tag, "dryness" points to the `hydration` category with a higher weight, so hydration products win. The plugin ships with this skincare example so you can see the shape, clearly labelled as an example. Replace it with your own questions.

## Features

- Shortcode `[woo_quiz_funnel]` and a **Quiz Funnel** Gutenberg block
- Up to 6 questions, up to 6 answers each, weighted scoring
- Progress bar, back and next, keyboard accessible, screen-reader announcements, mobile responsive, reduced-motion friendly
- Optional email step before results (off by default), with consent checkbox and a skip option
- Leads stored in your own database, listed in admin, exportable as CSV
- Accent colour, start button text and results heading settings
- Vanilla JavaScript and hand-written CSS. No jQuery, no external requests, no tracking
- HPOS (High-Performance Order Storage) compatible
- Nonces, capability checks, sanitisation and escaping throughout

## Install

1. Download this repository as a ZIP, or clone it into `wp-content/plugins/woocommerce-quiz-funnel`.
2. In wp-admin, go to **Plugins > Add New > Upload Plugin** and upload the ZIP, then activate. WooCommerce must be active.
3. Go to **WooCommerce > Quiz Funnel**, replace the example questions with your own category and tag slugs, and save.
4. Add `[woo_quiz_funnel]` to any page, or insert the **Quiz Funnel** block.

## Settings

| Setting | What it does |
|---|---|
| Accent colour | Buttons, progress bar and selected answers |
| Start button text | Label on the button that opens the quiz |
| Results heading | Heading above the recommended products |
| Email capture | Ask for an email before results. Visitors can always skip |
| Questions | Text plus answers. Each answer needs a label, a real category or tag slug, a type and a weight |

A question needs at least 2 complete answers to appear. Leave a question blank to remove it. Slugs must match **Products > Categories** or **Products > Tags** exactly.

## Privacy

The plugin makes no external requests and loads nothing from third-party servers. If email capture is on, the email, quiz answers and result are stored in a table in your own WordPress database, only when the visitor enters an email and ticks the consent box. Deleting the plugin removes its settings and the leads table. Deactivating keeps them.

## Requirements

- WordPress 6.5 or later
- WooCommerce 8.0 or later
- PHP 7.4 or later

## Licence

GPL-2.0-or-later. See [LICENSE](LICENSE).

## Author

Built by **Jasmeet Saini**, WordPress, WooCommerce and Shopify developer with 6+ years of WordPress work, including custom quiz, community and rewards plugins for a US health platform.

[Portfolio](https://creativesolutiondev.com) · [LinkedIn](https://www.linkedin.com/in/jasmeet-saini-aa326320a) · [GitHub](https://github.com/Creativedev009)

**Need a quiz funnel, custom plugin or store build?** [Get in touch through my portfolio](https://creativesolutiondev.com).
