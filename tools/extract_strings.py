#!/usr/bin/env python3
"""List translatable strings of the plugin (PHP and block JS) as JSON."""
import json, os, re, sys
TOOLS = os.path.dirname(os.path.abspath(__file__))
ROOT = os.path.join(os.path.dirname(TOOLS), "smartmoney77-financial-calculators")
DOMAIN = "smartmoney77-financial-calculators"
pat = re.compile(r"(?:__|_e|esc_html__|esc_html_e|esc_attr__|esc_attr_e)\(\s*'((?:[^'\\]|\\.)*)'\s*,\s*'" + DOMAIN + r"'")
out = []
for rel in ["smartmoney77-financial-calculators.php", "includes/class-sm77-calculators.php", "includes/class-sm77-settings.php",
            "includes/class-sm77-shortcode.php", "includes/class-sm77-block.php", "src/block/index.js"]:
    src = open(os.path.join(ROOT, rel), encoding="utf-8").read()
    for m in pat.finditer(src):
        s = m.group(1).replace("\\'", "'")
        if s not in out:
            out.append(s)
json.dump(out, sys.stdout, ensure_ascii=False, indent=1)
