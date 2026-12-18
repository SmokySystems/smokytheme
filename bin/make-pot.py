#!/usr/bin/env python3
"""Builds languages/smokytheme.pot from the theme PHP and JS files.

Usage: python3 bin/make-pot.py
Needs: pip install polib
"""
import json
import os
import re

import polib

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
DOMAIN = 'smokytheme'
SKIP = {'.git', 'node_modules', 'vendor', 'languages', 'bin', 'scripts'}

STR = r"""(?:'((?:[^'\\]|\\.)*)'|"((?:[^"\\]|\\.)*)")"""
SIMPLE = re.compile(r'\b(?:__|_e|esc_html__|esc_attr__|esc_html_e|esc_attr_e)\(\s*' + STR + r'\s*,\s*[\'"]' + DOMAIN + r'[\'"]')
CONTEXT = re.compile(r'\b(?:_x|esc_html_x|esc_attr_x)\(\s*' + STR + r'\s*,\s*' + STR + r'\s*,\s*[\'"]' + DOMAIN + r'[\'"]')
PLURAL = re.compile(r'\b_n\(\s*' + STR + r'\s*,\s*' + STR + r'\s*,\s*[^,]+,\s*[\'"]' + DOMAIN + r'[\'"]')
TRANSLATORS = re.compile(r'/\*\s*translators:\s*(.*?)\s*\*/', re.S)


def unescape(single, double):
    if single is not None:
        return single.replace("\\'", "'").replace('\\\\', '\\')
    return double.replace('\\"', '"').replace('\\\\', '\\').replace('\\n', '\n')


entries = {}


def add(msgid, path, line, ctx=None, plural=None, comment=''):
    key = (ctx, msgid)
    entry = entries.get(key)
    if not entry:
        entry = polib.POEntry(msgid=msgid, msgctxt=ctx, msgid_plural=plural or '', occurrences=[], comment=comment)
        entries[key] = entry
    entry.occurrences.append((path, str(line)))
    if comment and not entry.comment:
        entry.comment = comment


for base, dirs, files in os.walk(ROOT):
    dirs[:] = [d for d in dirs if d not in SKIP]
    for name in sorted(files):
        full = os.path.join(base, name)
        rel = os.path.relpath(full, ROOT)
        if name.endswith(('.php', '.js')) and not name.endswith('.min.js'):
            text = open(full, encoding='utf-8').read()
            for rx, kind in ((SIMPLE, 'simple'), (CONTEXT, 'context'), (PLURAL, 'plural')):
                for m in rx.finditer(text):
                    line = text.count('\n', 0, m.start()) + 1
                    before = text[max(0, m.start() - 160):m.start()]
                    tm = TRANSLATORS.findall(before)
                    comment = ('translators: ' + tm[-1]) if tm and text.count('\n', 0, m.start()) - text[:m.start()].rfind(tm[-1]) >= 0 else ''
                    g = m.groups()
                    if kind == 'simple':
                        add(unescape(g[0], g[1]), rel, line, comment=comment)
                    elif kind == 'context':
                        add(unescape(g[0], g[1]), rel, line, ctx=unescape(g[2], g[3]), comment=comment)
                    else:
                        add(unescape(g[0], g[1]), rel, line, plural=unescape(g[2], g[3]), comment=comment)
        if rel.startswith('patterns' + os.sep) and name.endswith('.php'):
            text = open(full, encoding='utf-8').read()
            for key in ('Title', 'Description'):
                m = re.search(r'^\s*\*\s*' + key + r':\s*(.+?)\s*$', text, re.M)
                if m:
                    add(m.group(1), rel, text.count('\n', 0, m.start()) + 1)
        elif name == 'block.json':
            data = json.load(open(full, encoding='utf-8'))
            for key in ('title', 'description'):
                if key in data:
                    add(data[key], rel, 1, ctx='block ' + key)

pot = polib.POFile()
pot.metadata = {
    'Project-Id-Version': 'SmokyTheme',
    'Report-Msgid-Bugs-To': 'https://www.smokytheme.com',
    'MIME-Version': '1.0',
    'Content-Type': 'text/plain; charset=UTF-8',
    'Content-Transfer-Encoding': '8bit',
    'X-Domain': DOMAIN,
}
for key in sorted(entries, key=lambda k: (entries[k].occurrences[0][0], int(entries[k].occurrences[0][1]))):
    pot.append(entries[key])

os.makedirs(os.path.join(ROOT, 'languages'), exist_ok=True)
pot.save(os.path.join(ROOT, 'languages', DOMAIN + '.pot'))
print(len(pot), 'strings')
