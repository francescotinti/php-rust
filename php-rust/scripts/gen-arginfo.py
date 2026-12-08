#!/usr/bin/env python3
"""gen-arginfo.py <php-src> <out.tsv> — the parameter lists of PHP's global builtin functions, from the *.stub.php
files of the source tree (the same source Zend generates its arginfo from). One line per function:
  name<TAB>param;param;...     with param = "<type> <&><...>$name<=>"   (type as written in the stub, empty if none;
  "&" by reference, "..." variadic, "=" optional, followed by the default when it is a literal, `[]` or constants
  joined by "|"; "=?" for UNKNOWN (must be passed explicitly); anything else leaves the bare "=").
Methods and namespaced functions are left out. Deterministic (sorted). Generato con assistenza AI (Claude Fable 5.2).

Consumer: crates/php-runtime/src/vm/zpp.rs (argument checks of builtins). Where Zend's own parameter parsing differs from
the stub (measured on PHP 8.5.7 with the matrix of wp195-harness/zppgen.py), the table says what the parser does:
OVERRIDE gives the type the parser applies ("~" in front: converted the weak way whatever the caller's mode)."""
import re, sys, glob, os

OVERRIDE = {('number_format', 0): 'int|float',          # Z_PARAM_NUMBER
            ('in_array', 2): '~bool'}                   # "~": frameless call, weak even under strict_types

SIMPLE = re.compile(r"""^(?:null|true|false|-?\d+(?:\.\d+)?|\[\]|'[^'\\;$\t]*'|"[^"\\;$\t]*"|\w+(?:\s*\|\s*\w+)*)$""", re.I)

def split_top(s):
    out, depth, cur, q = [], 0, '', None
    i = 0
    while i < len(s):
        c = s[i]
        if q:
            cur += c
            if c == '\\' and i + 1 < len(s):
                cur += s[i + 1]; i += 1
            elif c == q:
                q = None
        elif c in '"\'':
            q = c; cur += c
        elif c in '([':
            depth += 1; cur += c
        elif c in ')]':
            depth -= 1; cur += c
        elif c == ',' and depth == 0:
            out.append(cur); cur = ''
        else:
            cur += c
        i += 1
    if cur.strip():
        out.append(cur)
    return out

def params_end(text, start):
    depth, q, i = 1, None, start
    while i < len(text):
        c = text[i]
        if q:
            if c == '\\': i += 1
            elif c == q: q = None
        elif c in '"\'': q = c
        elif c in '([': depth += 1
        elif c in ')]':
            depth -= 1
            if depth == 0: return i
        i += 1
    return -1

def main():
    src, out = sys.argv[1], sys.argv[2]
    funcs = {}
    for path in sorted(glob.glob(os.path.join(src, '**', '*.stub.php'), recursive=True)):
        text = open(path, encoding='utf-8', errors='replace').read()
        if re.search(r'^namespace\s+\w', text, re.M) and not re.search(r'^namespace\s*\{', text, re.M):
            pass  # namespaced blocks are skipped function by function below
        ns = ''
        pos = 0
        for m in re.finditer(r'^(namespace\s+([\w\\\\]+)\s*[;{]|namespace\s*\{|function\s+(\w+)\s*\()', text, re.M):
            if m.group(0).startswith('namespace'):
                ns = m.group(2) or ''
                continue
            if ns:
                continue
            name = m.group(3).lower()
            end = params_end(text, m.end())
            if end < 0:
                continue
            ps = []
            for raw in split_top(text[m.end():end]):
                raw = re.sub(r'#\[[^\]]*\]', '', raw).strip()
                pm = re.match(r'^(?:([^$&.]*?)\s*)?(&)?\s*(\.\.\.)?\s*\$(\w+)\s*(?:(=)\s*(.*))?$', raw, re.S)
                if not pm:
                    ps = None; break
                ty = (pm.group(1) or '').strip().replace(' ', '')
                ty = OVERRIDE.get((name, len(ps)), ty)
                dflt = (pm.group(6) or '').strip()
                if dflt == 'UNKNOWN':
                    dflt = '?'
                elif not SIMPLE.match(dflt):
                    dflt = ''
                ps.append('%s %s%s$%s%s%s' % (ty, pm.group(2) or '', pm.group(3) or '', pm.group(4), '=' if pm.group(5) else '', dflt))
            if ps is not None and name not in funcs:
                funcs[name] = ';'.join(ps)
    with open(out, 'w', encoding='utf-8') as f:
        for name in sorted(funcs):
            f.write('%s\t%s\n' % (name, funcs[name]))
    print(len(funcs), 'functions')

main()
