#!/usr/bin/env python3
"""Consistency check: every number the plugin states matches its data.

Fails when the readme or plugin header claim a calculator, language or
currency count that differs from tools/site-calculators.json and
tools/site-stats.json, or when generated files are stale.
Usage: python3 tools/check.py
"""
import json, os, re, subprocess, sys

TOOLS = os.path.dirname(os.path.abspath(__file__))
ROOT = os.path.join(os.path.dirname(TOOLS), "smartmoney77-financial-calculators")
calcs = json.load(open(os.path.join(TOOLS, "site-calculators.json"), encoding="utf-8"))
stats = json.load(open(os.path.join(TOOLS, "site-stats.json"), encoding="utf-8"))
n = len(calcs)
errors = []
texts = {
    "readme.txt": open(os.path.join(ROOT, "readme.txt"), encoding="utf-8").read(),
    "plugin header": open(os.path.join(ROOT, "smartmoney77-financial-calculators.php"), encoding="utf-8").read().split("*/")[0],
    # The wordpress.org banner image is rendered from this file (tools/listing/README.md).
    "listing banner": re.sub(r"\s+", " ", re.sub(r"<[^>]+>", " ", open(os.path.join(TOOLS, "listing", "banner.html"), encoding="utf-8").read())),
}
if not re.search(r"\b%d free financial calculators" % n, texts["listing banner"]):
    errors.append("listing banner does not say %d free financial calculators" % n)
for name, text in texts.items():
    for m in re.finditer(r"(\d+) (?:free )?(?:financial )?calculators", text):
        if int(m.group(1)) not in (n, 14):  # 14 = the 1.0.0 changelog entry
            errors.append("%s says %s calculators, data has %d" % (name, m.group(1), n))
    for m in re.finditer(r"(\d+) currencies", text):
        if int(m.group(1)) != stats["currency_count"]:
            errors.append("%s says %s currencies, site has %d" % (name, m.group(1), stats["currency_count"]))
    for m in re.finditer(r"(\d+) languages", text):
        if int(m.group(1)) != stats["language_count"]:
            errors.append("%s says %s languages, site has %d" % (name, m.group(1), stats["language_count"]))
ver = re.search(r"Version:\s+([\d.]+)", texts["plugin header"]).group(1)
stable = re.search(r"Stable tag:\s+([\d.]+)", texts["readme.txt"]).group(1)
const = re.search(r"define\( 'SM77_VERSION', '([\d.]+)' \)", open(os.path.join(ROOT, "smartmoney77-financial-calculators.php")).read()).group(1)
if not ver == stable == const:
    errors.append("version mismatch: header %s, stable tag %s, SM77_VERSION %s" % (ver, stable, const))
data = open(os.path.join(ROOT, "includes", "calculators-data.php"), encoding="utf-8").read()
for c in calcs:
    if "'%s' => array(" % c["slug"] not in data:
        errors.append("calculators-data.php lacks %s: run tools/build_registry.py" % c["slug"])
if data.count("'height' =>") != n:
    errors.append("calculators-data.php has %d calculators, data has %d" % (data.count("'height' =>"), n))
if errors:
    print("\n".join(errors)); sys.exit(1)
print("ok: %d calculators, %d languages, %d currencies, version %s" % (n, stats["language_count"], stats["currency_count"], ver))
