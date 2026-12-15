# SmartMoney77 Financial Calculators (WordPress plugin)

Live on wordpress.org: https://wordpress.org/plugins/smartmoney77-financial-calculators/

- `smartmoney77-financial-calculators/` is the plugin exactly as it goes to the wordpress.org SVN `trunk/` (and `tags/<version>/`).
- `tools/` is not shipped. It keeps the plugin in step with smartmoney77.com:
  - `site-calculators.json`: calculator slugs, names (6 editions), categories and languages exported from the site repo (`src/i18n/translations.ts`, `calculatorSlugs`, `calculatorCategories`, `CALC_LANG_RESTRICTIONS`).
  - `site-stats.json`: currency, language and edition counts from the site's `src/config/siteStats.ts`.
  - `heights.json`: rendered height of `/{lang}/embed/<slug>` (largest of en 412px, en 1366px, he 412px, ar 412px), rounded up to 50px.
  - `build_registry.py` writes `includes/calculators-data.php`; `build_languages.py` writes `languages/` (.pot, .po, .mo and the block editor JSON) from `translations.json`; `check.py` fails if any number in the readme or plugin header differs from the data.

When the site adds a calculator: refresh the JSON files, run `python3 tools/build_registry.py`, `python3 tools/build_languages.py`, `python3 tools/check.py`, bump the version in the plugin header, `SM77_VERSION`, `Stable tag` and the changelog.

The site must serve every slug at `https://smartmoney77.com/{lang}/embed/{slug}` and post `{ type: "sm77-height", height }` to the parent frame.
