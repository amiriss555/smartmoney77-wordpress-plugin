# Changelog

## 2.0.1

* Fix: block editor script had no dependencies (no `src/block/index.asset.php`), so it ran before `wp.blocks`/`wp.element` and the block never registered in the editor. Present since 1.0.0.

## 2.0.0

* 31 calculators (stocks, indices, crypto, commodities join the 14 planning calculators)
* Calculator names, slugs and languages generated from the SmartMoney77 site (tools/build_registry.py)
* Automatic iframe height via the site's `sm77-height` postMessage
* Recommended heights re-measured; the saved 700px default from 1.0.0 no longer overrides them
* Admin translations: he_IL, ar, es_ES, pt_BR, hi_IN, fr_FR
* Conditional asset loading, credit link to the matching edition, currency validation

## 1.0.0

* Initial release: 14 embeddable financial calculators, Gutenberg block, shortcode, settings page
