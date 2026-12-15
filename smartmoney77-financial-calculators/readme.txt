=== SmartMoney77 Financial Calculators ===
Contributors: smartmoney77
Tags: financial calculator, compound interest, stock calculator, bitcoin, embed
Requires at least: 6.1
Tested up to: 7.2
Stable tag: 2.0.1
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Embed 31 free financial calculators: compound interest, FIRE, S&P 500, Bitcoin, gold and more. 5 languages, 23 currencies, auto height.

== Description ==

SmartMoney77 Financial Calculators lets you embed free, interactive financial tools from [SmartMoney77](https://smartmoney77.com) on any WordPress page or post, with a Gutenberg block or a shortcode. No account, no API key.

**Key features:**

* 31 calculators: financial planning, stock and index history, crypto and commodities
* 5 languages in 6 localized editions: Hebrew, English, Arabic, Spanish, Portuguese, plus an English edition for India
* 23 currencies
* Automatic height: each calculator resizes to fit its content, so visitors never scroll inside a box
* Gutenberg block with live preview and a category-grouped calculator list
* Classic editor shortcode
* Language picked automatically from your WordPress locale (right-to-left for Hebrew and Arabic)
* Admin screens translated into Hebrew, Arabic, Spanish, Portuguese, Hindi and French
* Lazy-loaded iframes: nothing loads until the calculator scrolls into view
* Completely free

**Available calculators:**

* **Financial planning (14):** Latte Factor, FIRE Number, Cost of Waiting, Young Millionaire, Inflation, Compound Interest, Killer Fees, Education ROI, Work Hours, Housing vs. Stocks, Digital Nomad, Zakat (English, Arabic, India editions), Credit Card, Emergency Fund
* **Stocks & indices (11):** S&P 500, Nasdaq 100, Nvidia Stock, Microsoft Stock, Meta Stock, Apple Stock, Tesla Stock, Amazon Stock, Google Stock, Netflix Stock, AMD Stock
* **Crypto (3):** Bitcoin, Ethereum, Solana
* **Commodities (3):** Gold Price, Silver Price, Oil Price

**How to use:**

Search for "SmartMoney77" in the block inserter, or use the shortcode:

`[smartmoney77 calculator="compound-interest"]`
`[smartmoney77 calculator="sp500-history" lang="es" currency="EUR"]`
`[smartmoney77 calculator="bitcoin-history"]`
`[smartmoney77 calculator="housing-vs-stocks" scenarios="1"]`

Every calculator and its shortcode is listed under Settings > SmartMoney77.

== Installation ==

1. Install the plugin from Plugins > Add New (search "SmartMoney77"), or upload the `smartmoney77-financial-calculators` folder to `/wp-content/plugins/`
2. Activate it
3. Optional: set defaults under Settings > SmartMoney77
4. Add a calculator with the SmartMoney77 block or a shortcode

== Frequently Asked Questions ==

= Do I need an account or API key? =

No. The plugin works as soon as it is activated.

= Is this plugin free? =

Yes. SmartMoney77 is a free financial literacy platform.

= Which languages are supported? =

Hebrew, English, Arabic, Spanish and Portuguese, plus an English edition for India. The language follows your WordPress locale unless you pick one per block, per shortcode (`lang="ar"`) or in the settings. The Zakat calculator is offered in the English, Arabic and India editions; elsewhere it opens in English.

= How does the height work? =

Each calculator reports its height and the plugin resizes the frame to fit (Settings > SmartMoney77 > Automatic Height). The listed recommended height is used until the calculator loads, or always if you turn automatic height off. You can also set a fixed height per block or with `height="1400"`.

= Does this plugin slow down my site? =

No. Calculators load in iframes with `loading="lazy"`. The stylesheet and the small resize script (under 1 KB) load only on pages that contain a calculator.

= What data is sent to SmartMoney77? =

None from your WordPress site. Your visitors' browsers load the calculator from smartmoney77.com, like any embedded page. See External Services below.

= Can I use several calculators on one page? =

Yes, as many as you like.

= What are "scenarios"? =

Some planning calculators have extra scenario comparison sections. Turn them on with `scenarios="1"` or the block toggle.

= Why is there a "Powered by SmartMoney77" link? =

SmartMoney77's embed terms ask for visible attribution. The link is on by default; you can turn it off in Settings > SmartMoney77.

== External Services ==

This plugin embeds calculators from [SmartMoney77](https://smartmoney77.com) in iframes. When a calculator is shown, your visitors' browsers load it from smartmoney77.com. The iframe address carries the calculator, language, optional currency and the parameters utm_source=wordpress, utm_medium=plugin, utm_campaign=embed.

No personal data is sent from your WordPress site. Standard server logs (IP address, browser) may be kept by SmartMoney77's hosting provider.

* Service: [https://smartmoney77.com](https://smartmoney77.com)
* Terms of Service: [https://smartmoney77.com/en/terms](https://smartmoney77.com/en/terms)
* Privacy Policy: [https://smartmoney77.com/en/privacy](https://smartmoney77.com/en/privacy)

== Screenshots ==

1. The SmartMoney77 block in the block editor, with its settings panel
2. The S&P 500 calculator embedded on a page
3. Settings page with every calculator and its shortcode
4. Hebrew site: right-to-left calculator chosen automatically

== Changelog ==

= 2.0.1 =
* Fix: the block now appears in the block editor (its script loaded before the editor libraries, so the block was missing from the inserter)

= 2.0.0 =
* 31 calculators, up from 14: S&P 500, Nasdaq 100, Nvidia, Microsoft, Meta, Apple, Tesla, Amazon, Google, Netflix, AMD, Bitcoin, Ethereum, Solana, gold, silver and oil join the planning set
* Calculator names, slugs and languages now come straight from smartmoney77.com, in the visitor's language
* Automatic height: frames resize to fit their content (on by default)
* Recommended heights re-measured for every calculator; the old 700px default no longer overrides them
* Admin screens translated into Hebrew, Arabic, Spanish, Portuguese, Hindi and French
* Styles and scripts load only on pages with a calculator
* Credit link opens the matching SmartMoney77 edition
* Currency codes validated (three letters)
* Requires WordPress 6.1+, tested up to 7.2

= 1.0.0 =
* Initial release: 14 financial planning calculators, Gutenberg block, shortcode, settings page

== Upgrade Notice ==

= 2.0.1 =
Fixes the SmartMoney77 block not showing in the block editor. Update recommended.

= 2.0.0 =
31 calculators (stocks, crypto, gold and more), automatic height and translated admin screens. Existing shortcodes and blocks keep working.
