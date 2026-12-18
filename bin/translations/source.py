"""Prints 'id|English' for every string, the list that bin/translations/<module>.txt files are written against.
Usage: python3 bin/translations/source.py   (needs: pip install polib)"""
import hashlib
import os
import subprocess
import sys

import polib

ROOT = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
subprocess.check_call([sys.executable, os.path.join(ROOT, 'bin', 'make-pot.py')], stdout=subprocess.DEVNULL)
pot = polib.pofile([os.path.join(ROOT, 'languages', f) for f in os.listdir(os.path.join(ROOT, 'languages')) if f.endswith('.pot')][0])
for e in pot:
    key = (e.msgctxt + '\x04' if e.msgctxt else '') + e.msgid
    s = e.msgid.replace('\n', '\\n')
    if e.msgid_plural:
        s += '  ¦  ' + e.msgid_plural.replace('\n', '\\n')
    print(hashlib.md5(key.encode()).hexdigest()[:6] + '|' + s)
