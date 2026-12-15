#!/usr/bin/env python3
"""Write languages/*.pot, *.po, *.mo and block-editor JSON from tools/translations.json.

Usage: python3 tools/build_languages.py
"""
import hashlib, json, os, re, struct, subprocess, sys

TOOLS = os.path.dirname(os.path.abspath(__file__))
ROOT = os.path.join(os.path.dirname(TOOLS), "smartmoney77-financial-calculators")
DOMAIN = "smartmoney77-financial-calculators"
LOCALES = {"he": ("he_IL", "Hebrew"), "ar": ("ar", "Arabic"), "es": ("es_ES", "Spanish (Spain)"),
           "pt": ("pt_BR", "Portuguese (Brazil)"), "hi": ("hi_IN", "Hindi"), "fr": ("fr_FR", "French (France)")}
PLURAL = {"ar": "nplurals=6; plural=(n==0 ? 0 : n==1 ? 1 : n==2 ? 2 : n%100>=3 && n%100<=10 ? 3 : n%100>=11 ? 4 : 5);",
          "fr": "nplurals=2; plural=(n > 1);"}
JS_FILE = "src/block/index.js"


def esc(s):
    return s.replace("\\", "\\\\").replace('"', '\\"')


def header(lang, name):
    return {"Project-Id-Version": "SmartMoney77 Financial Calculators 2.0.0", "Language": lang,
            "Language-Team": name, "MIME-Version": "1.0", "Content-Type": "text/plain; charset=UTF-8",
            "Content-Transfer-Encoding": "8bit",
            "Plural-Forms": PLURAL.get(lang[:2], "nplurals=2; plural=(n != 1);"), "X-Domain": DOMAIN}


def write_po(path, hdr, pairs):
    lines = ['msgid ""', 'msgstr ""'] + ['"%s: %s\\n"' % (k, v) for k, v in hdr.items()] + [""]
    for mid, mstr in pairs:
        if "%" in mid:
            lines.append("#, php-format")
        lines += ['msgid "%s"' % esc(mid), 'msgstr "%s"' % esc(mstr), ""]
    open(path, "w", encoding="utf-8", newline="\n").write("\n".join(lines))


def write_mo(path, hdr, pairs):
    entries = {"": "".join("%s: %s\n" % (k, v) for k, v in hdr.items())}
    entries.update(dict(pairs))
    keys = sorted(entries)
    ids = b"".join(k.encode() + b"\0" for k in keys)
    strs = b"".join(entries[k].encode() + b"\0" for k in keys)
    n = len(keys)
    koff, voff, o = [], [], 0
    for k in keys:
        koff.append((len(k.encode()), o)); o += len(k.encode()) + 1
    o = 0
    for k in keys:
        v = entries[k].encode(); voff.append((len(v), o)); o += len(v) + 1
    start = 7 * 4 + 16 * n
    out = struct.pack("Iiiiiii", 0x950412DE, 0, n, 7 * 4, 7 * 4 + 8 * n, 0, 0)
    out += b"".join(struct.pack("ii", l, start + off) for l, off in koff)
    out += b"".join(struct.pack("ii", l, start + len(ids) + off) for l, off in voff)
    open(path, "wb").write(out + ids + strs)


def main():
    tr = json.load(open(os.path.join(TOOLS, "translations.json"), encoding="utf-8"))
    strings = json.loads(subprocess.check_output([sys.executable, "-I", os.path.join(TOOLS, "extract_strings.py")]))
    missing = [s for s in strings if s not in tr]
    if missing:
        sys.exit("untranslated: %r" % missing)
    js_src = open(os.path.join(ROOT, JS_FILE), encoding="utf-8").read()
    js_strings = [s for s in strings if ("'" + s.replace("'", "\\'") + "'") in js_src]
    lang_dir = os.path.join(ROOT, "languages")
    os.makedirs(lang_dir, exist_ok=True)
    write_po(os.path.join(lang_dir, DOMAIN + ".pot"), header("en", "English"), [(s, "") for s in strings])
    md5 = hashlib.md5(JS_FILE.encode()).hexdigest()
    for key, (locale, name) in LOCALES.items():
        pairs = [(s, tr[s][key]) for s in strings]
        hdr = header(locale, name)
        base = os.path.join(lang_dir, "%s-%s" % (DOMAIN, locale))
        write_po(base + ".po", hdr, pairs)
        write_mo(base + ".mo", hdr, pairs)
        jed = {"domain": "messages", "locale_data": {"messages": {"": {"domain": "messages", "lang": locale,
               "plural-forms": hdr["Plural-Forms"]}}}}
        for s in js_strings:
            jed["locale_data"]["messages"][s] = [tr[s][key]]
        json.dump(jed, open("%s-%s.json" % (base, md5), "w", encoding="utf-8"), ensure_ascii=False)
    print("wrote", len(strings), "strings,", len(js_strings), "for the block editor,", len(LOCALES), "locales")


if __name__ == "__main__":
    main()
