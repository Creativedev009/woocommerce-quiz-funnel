=== WooCommerce Quiz Funnel ===
Contributors: jasmeetsaini
Tags: woocommerce, quiz, product finder, funnel, recommendations
Requires at least: 6.5
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A product-finder quiz for WooCommerce. Visitors answer a few questions and get matched product recommendations, with optional email capture.

== Description ==

WooCommerce Quiz Funnel adds a product-finder quiz to your store. Write up to 6 questions in WooCommerce > Quiz Funnel, point each answer at a product category or tag slug with a weight, and the plugin scores visitor answers on the server and recommends up to 4 in-stock products from the winning category or tag. If nothing matches, it falls back to your best sellers.

Add the quiz with the shortcode [woo_quiz_funnel] or the Quiz Funnel block.

Features:

* Weighted scoring per category or tag, done on the server
* Progress bar, back and next, keyboard accessible, mobile responsive
* Optional email capture before results, with consent checkbox and skip option
* Leads stored on your own site, listed in admin, CSV export
* Accent colour, button text and results heading settings
* Vanilla JavaScript, no jQuery, no external requests, no tracking
* HPOS compatible

The plugin ships with a clearly labelled skincare example quiz. Replace it with your own questions using real category and tag slugs.

This is a demo and showcase plugin. Test on a staging copy first.

== Installation ==

1. Upload the plugin folder to wp-content/plugins, or install the ZIP via Plugins > Add New > Upload Plugin. WooCommerce must be active.
2. Activate the plugin.
3. Go to WooCommerce > Quiz Funnel and set up your questions.
4. Add [woo_quiz_funnel] to a page, or insert the Quiz Funnel block.

== Frequently Asked Questions ==

= How does scoring work? =

Each answer adds its weight (1 to 10) to a category or tag. The category or tag with the highest total wins, and up to 4 published, in-stock products from it are shown, best sellers first.

= Where are leads stored? =

In a table in your own WordPress database, only when a visitor enters an email and ticks the consent box. Nothing is sent to any third party. Deleting the plugin removes the table and settings.

= Does it need jQuery or an external service? =

No. Vanilla JavaScript and hand-written CSS, no external requests.

== Changelog ==

= 1.0.0 =
* First release: quiz shortcode and block, weighted category/tag scoring, optional email capture with leads list and CSV export.
