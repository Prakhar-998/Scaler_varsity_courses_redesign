"""Check one lesson file: quick-check balance (same rules as build.py) and banned phrases.
Usage: python3 qc_check.py path/to/lesson.md"""
import re, sys
src = open(sys.argv[1]).read()
qc = src.split('=== quick check', 1)
probs = []
if len(qc) < 2:
    probs.append('no "=== quick check" block')
else:
    items = []
    for block in re.split(r'\n\s*\n', qc[1].strip()):
        lines = [l for l in block.strip().split('\n') if l.strip()]
        q = next((l[2:].strip() for l in lines if l.startswith('Q:')), None)
        opts = [(l[2:].strip(), l[0] == '*') for l in lines if l[:2] in ('- ', '* ')]
        why = [l for l in lines if l.startswith('>')]
        if not q:
            continue
        if sum(c for _, c in opts) != 1: probs.append(f'"{q[:50]}": needs exactly one * option')
        if len(opts) != 3: probs.append(f'"{q[:50]}": use exactly 3 options')
        if not why: probs.append(f'"{q[:50]}": missing > explanation')
        items.append((q, [o for o, _ in opts], next((i for i, (_, c) in enumerate(opts) if c), 0)))
    for q, o, c in items:
        wrong = [len(x) for i, x in enumerate(o) if i != c]
        if wrong and len(o[c]) > 1.3 * sum(wrong) / len(wrong):
            probs.append(f'"{q[:50]}": right answer much longer than the wrong ones ({len(o[c])} vs avg {sum(wrong)//len(wrong)} chars)')
        if wrong and len(o[c]) > max(wrong):
            print(f'note: right answer is the longest in "{q[:50]}" (allowed in at most 1 of 3)')
    print('right answer positions:', ''.join('ABC'[c] for _, _, c in items))
body = qc[0]
for pat in [r'\bdelve', r'\blandscape\b', r'\btapestry', r'\bseamless', r'\brobust\b', r'\bleverag', r'\bcrucial', r'\bpivotal', r'\bin today\'s', r'\bunlock', r'\bgame[- ]chang', r'\belevate', r'\bharness', r'\bembark', r'\brealm\b', r'\bnot just\b.*\bbut\b', r'\bit\'s important to note', r'\bin conclusion', r'\bfurthermore\b', r'\bmoreover\b', r'\badditionally\b', r'\bjourney', '—', r'\btestament', r'\bshowcas', r'\bfoster', r'\bmeticulous', r'\bintricate', r'\bmultifaceted', r'\bholistic', r'\bever-evolving', r'\bgenuine(ly)?\b', r'\btruly\b', r'\bquietly\b', r'\bit\'s worth noting', r'\bin summary', r'\bnotably\b', r'\bhere\'s the thing', r'\bthe truth is', r'\bkey insight', r'\bwhere it gets interesting', r'\bit\'s not\b[^.]{0,60}\. it\'s\b', r'\bnot an? \w+\. an? \w+']:
    for m in re.finditer(pat, body, re.I):
        probs.append(f'banned/AI-sounding: "{m.group(0)}" near: ...{body[max(0,m.start()-40):m.end()+40]!r}...')
rt = len(re.findall(r'\brather than\b', body, re.I))
if rt > 1: probs.append(f'"rather than" used {rt} times (max 1)')
print('words:', len(re.findall(r"\w+", body)))
print('\n'.join(probs) if probs else 'OK')
