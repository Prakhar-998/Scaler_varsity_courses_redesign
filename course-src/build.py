"""Build a course JSON for the Varsity Free Courses importer.

  python3 course-src/build.py              # Agentic AI (files in course-src/)
  python3 course-src/build.py <folder>     # another course, e.g. course-src/fde
Each course folder holds course.json, landing.md, questions.json and lessons/.
Output: courses/<course slug>.json and .php.

Lesson files: lessons/NN-*.md with a front-matter block, a body in light
markup, and an optional "=== quick check" section in the plugin's format.
"""
import html, json, re, glob, os, sys

HERE = os.path.dirname(os.path.abspath(__file__))
ROOT = os.path.dirname(HERE)
if len(sys.argv) > 1:
    HERE = os.path.abspath(sys.argv[1])


def inline(t):
    t = html.escape(t, quote=False)
    t = re.sub(r'`([^`]+)`', r'<code>\1</code>', t)
    t = re.sub(r'\*\*([^*]+)\*\*', r'<strong>\1</strong>', t)
    t = re.sub(r'\[([^\]]+)\]\(([^)]+)\)', r'<a href="\2">\1</a>', t)
    return t


def blocks(src):
    out, lines, i = [], src.strip('\n').split('\n'), 0
    in_faq = False  # under an H2 that names FAQs: question H3s get font size M
    while i < len(lines):
        ln = lines[i]
        if not ln.strip():
            i += 1; continue
        if ln.startswith('```'):
            j = i + 1; code = []
            while j < len(lines) and not lines[j].startswith('```'):
                code.append(lines[j]); j += 1
            body = html.escape('\n'.join(code), quote=False)
            out.append(f'<!-- wp:code -->\n<pre class="wp-block-code"><code>{body}</code></pre>\n<!-- /wp:code -->')
            i = j + 1; continue
        m = re.match(r'^(#{2,3}) (.+)', ln)
        if m:
            lvl = len(m.group(1))
            if lvl == 2:
                in_faq = bool(re.search(r'\b(FAQs?|frequently asked)\b', m.group(2), re.I))
                attr, cls = '', 'wp-block-heading'
            elif in_faq:
                attr, cls = ' {"level":3,"fontSize":"medium"}', 'wp-block-heading has-medium-font-size'
            else:
                attr, cls = ' {"level":3}', 'wp-block-heading'
            out.append(f'<!-- wp:heading{attr} -->\n<h{lvl} class="{cls}">{inline(m.group(2))}</h{lvl}>\n<!-- /wp:heading -->')
            i += 1; continue
        if re.match(r'^(- |\d+\. )', ln):
            ordered = bool(re.match(r'^\d+\. ', ln)); items = []
            while i < len(lines) and re.match(r'^(- |\d+\. )', lines[i]):
                items.append(re.sub(r'^(- |\d+\. )', '', lines[i])); i += 1
            tag = 'ol' if ordered else 'ul'
            attr = ' {"ordered":true}' if ordered else ''
            lis = ''.join(f'<!-- wp:list-item -->\n<li>{inline(x)}</li>\n<!-- /wp:list-item -->' for x in items)
            out.append(f'<!-- wp:list{attr} -->\n<{tag} class="wp-block-list">{lis}</{tag}>\n<!-- /wp:list -->')
            continue
        if ln.startswith('|'):
            rows = []
            while i < len(lines) and lines[i].startswith('|'):
                cells = [c.strip() for c in lines[i].strip('|').split('|')]
                if not all(re.match(r'^:?-+:?$', c) for c in cells):
                    rows.append(cells)
                i += 1
            head = ''.join(f'<th>{inline(c)}</th>' for c in rows[0])
            body = ''.join('<tr>' + ''.join(f'<td>{inline(c)}</td>' for c in r) + '</tr>' for r in rows[1:])
            out.append(f'<!-- wp:table -->\n<figure class="wp-block-table"><table><thead><tr>{head}</tr></thead><tbody>{body}</tbody></table></figure>\n<!-- /wp:table -->')
            continue
        if ln.startswith('> '):
            txt = []
            while i < len(lines) and lines[i].startswith('> '):
                txt.append(lines[i][2:]); i += 1
            out.append(f'<!-- wp:quote -->\n<blockquote class="wp-block-quote"><!-- wp:paragraph -->\n<p>{inline(" ".join(txt))}</p>\n<!-- /wp:paragraph --></blockquote>\n<!-- /wp:quote -->')
            continue
        para = []
        while i < len(lines) and lines[i].strip() and not re.match(r'^(#{2,3} |- |\d+\. |```|\||> )', lines[i]):
            para.append(lines[i]); i += 1
        out.append(f'<!-- wp:paragraph -->\n<p>{inline(" ".join(para))}</p>\n<!-- /wp:paragraph -->')
    return '\n\n'.join(out)


def parse(path):
    raw = open(path, encoding='utf-8').read()
    m = re.match(r'---\n(.*?)\n---\n(.*)', raw, re.S)
    meta = dict(re.findall(r'^(\w+):\s*(.*)$', m.group(1), re.M))
    body = m.group(2)
    qc = ''
    if '=== quick check' in body:
        body, qc = body.split('=== quick check', 1)
    return meta, body, qc.strip()


def qc_items(qc):
    """(question, options, correct index) for each question in a quick-check block."""
    items = []
    for blk in re.split(r'\n\s*\n', qc.strip()):
        lines = blk.strip().split('\n')
        q = next((l[2:].strip() for l in lines if l.startswith('Q:')), '')
        opts = [l for l in lines if l[:2] in ('- ', '* ')]
        if q and opts:
            items.append((q, [o[2:].strip() for o in opts], next(i for i, o in enumerate(opts) if o.startswith('* '))))
    return items


def audit(items, label):
    """Catch answer keys you can guess without knowing the material.

    Fails when the right option is the longest too often, when one letter holds
    too many right answers, or when one right option is much longer than the
    wrong ones. Returns a list of problems (empty if fine).
    """
    if not items:
        return []
    problems, n = [], len(items)
    longest = sum(1 for _, o, c in items if len(o[c]) > max(len(x) for i, x in enumerate(o) if i != c))
    if longest / n > 0.30:
        problems.append(f"{label}: right answer is the longest option in {longest}/{n} questions (max 30%)")
    k = max(len(o) for _, o, _ in items)
    pos = [c for _, _, c in items]
    top = max(set(pos), key=pos.count)
    if n >= 8 and pos.count(top) / n > 1 / k + 0.15:
        problems.append(f"{label}: {pos.count(top)}/{n} right answers are option {'ABCDEF'[top]}")
    for q, o, c in items:
        wrong = [len(x) for i, x in enumerate(o) if i != c]
        if len(o[c]) > 1.3 * sum(wrong) / len(wrong):
            problems.append(f"{label}: right answer much longer than the others in \"{q[:60]}\"")
    return problems


def words(md):
    return len(re.findall(r'\w+', md))


def main():
    spec = json.load(open(os.path.join(HERE, 'course.json'), encoding='utf-8'))
    modules = []
    total = 0
    qc_all = []
    for mod in spec['modules']:
        lessons = []
        for fn in mod['files']:
            meta, body, qc = parse(os.path.join(HERE, 'lessons', fn))
            w = words(body); total += w
            qc_all += qc_items(qc)
            lessons.append({
                'title': meta['title'], 'slug': meta['slug'],
                'read_time': f"{max(4, round(w / 200))} min read",
                'summary': meta['summary'],
                'content': blocks(body),
                'quick_check': qc,
                'seo': {'title': meta.get('seo_title', ''), 'description': meta.get('seo_desc', ''), 'focus_keyword': meta.get('keyword', '')},
            })
            print(f"{fn}: {w} words, {qc.count('Q:')} checks", file=sys.stderr)
        modules.append({'title': mod['title'], 'lessons': lessons})
    c = spec['course']
    c['content'] = blocks(open(os.path.join(HERE, 'landing.md'), encoding='utf-8').read())
    f = spec['final']
    f['content'] = blocks(f['content_md']); del f['content_md']
    f['quiz']['questions'] = json.load(open(os.path.join(HERE, 'questions.json'), encoding='utf-8'))

    # The final assessment and the lesson quick checks must both pass the audit.
    errors = audit([(x['q'], x['options'], x['correct']) for x in f['quiz']['questions']], 'questions.json')
    errors += audit(qc_all, 'quick checks')
    if errors:
        print('\n'.join('ERROR ' + e for e in errors), file=sys.stderr)
        sys.exit('Build stopped: fix the answer options above.')
    out = {'course': c, 'modules': modules, 'final': f}
    dst = os.path.join(ROOT, 'courses', c['slug'] + '.json')
    json.dump(out, open(dst, 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
    # Same course as PHP, shipped in the plugin zip for Import course's
    # "course in this plugin version" option. Opened from the web it prints
    # nothing, so the answer key stays private (the .json is kept out of the zip).
    raw = json.dumps(out, ensure_ascii=False, indent=1)
    assert '\nVFC_COURSE_JSON' not in raw
    php = "<?php\n// Built by course-src/build.py. Do not edit.\ndefined( 'ABSPATH' ) || exit;\nreturn <<<'VFC_COURSE_JSON'\n" + raw + "\nVFC_COURSE_JSON;\n"
    open(os.path.splitext(dst)[0] + '.php', 'w', encoding='utf-8').write(php)
    print(f"total {total} words, {len(f['quiz']['questions'])} assessment questions -> {dst}", file=sys.stderr)


if __name__ == '__main__':
    main()
