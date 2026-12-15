# wordpress.org listing assets

The files in `/.wordpress-org/` (icon, banners, screenshots) are uploaded to the
plugin's SVN `assets/` folder by the deploy workflow on every version tag.

- `screenshot-N.png` match the numbered captions under `== Screenshots ==` in
  `readme.txt`.
- The banner is rendered from `banner.html` (1544x500, and 772x250 at half
  scale) in headless Chrome. It states the calculator, language and currency
  counts; when `tools/check.py` reports new counts, update `banner.html` and
  render it again.
- The icon is the site favicon, centre-cropped.
