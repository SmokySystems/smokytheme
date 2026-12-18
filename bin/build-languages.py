#!/usr/bin/env python3
"""Rebuilds languages/: the .pot, then for every locale in bin/locales.py the .mo (and, where bin/make-json.py exists, the editor JSON).

Translations live in bin/translations/<module>.txt, one 'id|text' line per string
(plural forms separated by ' ¦ ', one form per plural form the locale needs).
Print the ids and English texts with: python3 bin/translations/source.py
Usage: python3 bin/build-languages.py   (needs: pip install polib)
Exit code 1 when a locale has a missing or broken translation."""
import hashlib
import os
import re
import subprocess
import sys

import polib

sys.path.insert(0, os.path.dirname(__file__))
from locales import LOCALES, PLURALS  # noqa: E402

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
DOMAIN = 'smokytheme'
LANG = os.path.join(ROOT, 'languages')
TR = os.path.join(os.path.dirname(__file__), 'translations')

subprocess.check_call([sys.executable, os.path.join(ROOT, 'bin', 'make-pot.py')], stdout=subprocess.DEVNULL)
POT = polib.pofile(os.path.join(LANG, DOMAIN + '.pot'))
ENTRIES = list(POT)


def sid(e):
    key = (e.msgctxt + '\x04' if e.msgctxt else '') + e.msgid
    return hashlib.md5(key.encode()).hexdigest()[:6]


BY_ID = {}
for e in ENTRIES:
    assert sid(e) not in BY_ID, 'id collision ' + sid(e)
    BY_ID[sid(e)] = e

TOKEN = re.compile(r'%(?:\d+\$)?[sdf]|</?[a-zA-Z][^>]*>|\{[a-z_]+\}')


def load(module):
    table = {}
    path = os.path.join(TR, module + '.txt')
    for n, line in enumerate(open(path, encoding='utf-8').read().split('\n'), 1):
        if not line.strip() or line.startswith('#'):
            continue
        key, _, text = line.partition('|')
        key = key.strip()
        if key not in BY_ID:
            print('  %s.txt line %d: unknown id %s (string removed?)' % (module, n, key))
            continue
        e = BY_ID[key]
        text = text.strip().replace('\\n', '\n')
        table[key] = text.split(' ¦ ') if e.msgid_plural else text
    return table


def check(code, table):
    problems = []
    nplurals = PLURALS[LOCALES[code]['plural']][0]
    for i, e in BY_ID.items():
        tr = table.get(i)
        if not tr:
            problems.append('MISSING %s %s' % (i, e.msgid))
            continue
        if e.msgid_plural:
            if not isinstance(tr, list) or len(tr) != nplurals:
                problems.append('PLURAL FORMS (need %d) %s %s' % (nplurals, i, e.msgid))
            continue
        if sorted(TOKEN.findall(e.msgid)) != sorted(TOKEN.findall(tr)):
            problems.append('PLACEHOLDERS %s %s -> %s' % (i, e.msgid, tr))
    return problems


def build(code, table):
    nplurals, rule = PLURALS[LOCALES[code]['plural']]
    po = polib.POFile()
    po.metadata = {
        'Project-Id-Version': POT.metadata.get('Project-Id-Version', DOMAIN),
        'MIME-Version': '1.0', 'Content-Type': 'text/plain; charset=UTF-8', 'Content-Transfer-Encoding': '8bit',
        'Language': code, 'Plural-Forms': 'nplurals=%d; plural=%s;' % (nplurals, rule), 'X-Domain': DOMAIN,
    }
    for i, e in BY_ID.items():
        tr = table.get(i)
        if not tr:
            continue
        n = polib.POEntry(msgid=e.msgid, msgctxt=e.msgctxt, msgid_plural=e.msgid_plural or '')
        if e.msgid_plural:
            n.msgstr_plural = {k: v for k, v in enumerate(tr)}
        else:
            n.msgstr = tr
        po.append(n)
    po.save_as_mofile(os.path.join(LANG, '%s.mo' % code))
    return po


wanted = set(LOCALES)
for fn in os.listdir(LANG):
    m = re.match(r'^([a-z]{2,3}(?:_[A-Za-z_]+)?)\.(?:po|mo)$', fn)
    if m and (m.group(1) not in wanted or fn.endswith('.po')):
        os.remove(os.path.join(LANG, fn))

failed = False
cache = {}
for code, info in LOCALES.items():
    mod = info['module']
    if mod not in cache:
        if not os.path.exists(os.path.join(TR, mod + '.txt')):
            print('%-12s NO translation file %s.txt' % (code, mod))
            failed = True
            continue
        cache[mod] = load(mod)
    table = cache[mod]
    problems = check(code, table)
    build(code, table)
    done = sum(1 for i in BY_ID if table.get(i))
    print('%-12s %d/%d translated%s' % (code, done, len(BY_ID), '' if not problems else '  <-- %d PROBLEM(S)' % len(problems)))
    for p in problems[:20]:
        print('    ' + p)
    failed = failed or bool(problems)

if os.path.exists(os.path.join(ROOT, 'bin', 'make-json.py')):
    subprocess.check_call([sys.executable, os.path.join(ROOT, 'bin', 'make-json.py')], stdout=subprocess.DEVNULL)
print(len(LOCALES), 'locales')
sys.exit(1 if failed else 0)
