#!/usr/bin/env python3
"""S-195 — failing Zend corpus tests grouped by symptom family, then by signature of the first divergence.

Usage: s195-famiglie.py <phpt-runner --list-fails output> [labels.tsv] > report.md
The runner output already carries the first divergence of every failing test, so nothing is re-run.
labels.tsv (optional): "<family>\t<signature>\t<cause>" lines (s195-famiglie-etichette.tsv): a cause inferred from the signature.
Generato con assistenza AI (Claude Fable 5.2).
"""
import collections
import re
import sys

DIAG = ("Warning: ", "Notice: ", "Deprecated: ")


def norm(s):
    s = re.sub(r"/[^ :()\"']*?/Zend/tests/[^ :()\"']*", "F", s)
    s = re.sub(r"%s\(%d\)|%s:%d|%s on line %d|F on line \d+|F\(\d+\)|F:\d+|%s", "F", s)
    s = re.sub(r"\$\w+", "$v", s)
    s = re.sub(r'"[^"]*"', '"…"', s)
    s = re.sub(r"\d+|%d", "N", s)
    return s.strip()[:110]


def family(e, g, got):
    ef, gf = e.startswith(("Fatal error:", "Parse error:")), g.startswith(("Fatal error:", "Parse error:"))
    eu, gu = "Uncaught" in e and ef, "Uncaught" in g and gf
    ed, gd = e.startswith(DIAG), g.startswith(DIAG)
    if gf and not ef:
        return "nostro Fatal/errore dove Zend prosegue", "g"
    if ef and not eu:
        return ("Fatal di compilazione con testo diverso", "p") if gf else ("Fatal di compilazione atteso, non emesso", "e")
    if eu:
        return ("errore non catturato con testo diverso", "p") if gu else ("errore a run-time atteso, non lanciato", "e")
    if ed and gd:
        return "diagnostico con testo/riga diversi", "p"
    if ed:
        return e.split(":")[0] + " atteso, non emesso", "e"
    if gd:
        return "nostro diagnostico in più", "g"
    if re.match(r"#\d+ ", e) or re.match(r"#\d+ ", g):
        return "traccia dello stack diversa", "p"
    if not got:
        return "uscita mancante o troncata", "e"
    if re.search(r"object\(.*\)#\d+|\*RECURSION\*|refcount|^\s*\[\"", e + g):
        return "forma del dump (id oggetto, chiavi, ricorsione)", "p"
    return "valore/ordine diverso", "p"


def main():
    text = open(sys.argv[1], "rb").read().replace(b"\0", b"").decode("utf-8", "replace")
    labels = {}
    if len(sys.argv) > 2:
        for line in open(sys.argv[2], encoding="utf-8"):
            parts = line.rstrip("\n").split("\t")
            if len(parts) == 3:
                labels[(parts[0], parts[1])] = parts[2]
    head = dict(re.findall(r"^(total|pass|fail|skip):\s+(\d+)", text, re.M))
    fams = collections.defaultdict(lambda: collections.defaultdict(list))
    for m in re.finditer(r"^--- .*?/Zend/tests/(.+?\.phpt) ---\n(.*?)(?=^--- |\Z)", text, re.M | re.S):
        name, body = m.group(1), m.group(2).split("\n")
        exp = [l[2:] for l in body if l.startswith("- ")]
        got = [l[2:] for l in body if l.startswith("+ ")]
        e = next((l for l in exp if l.strip()), "")
        g = next((l for l in got if l.strip()), "")
        fam, side = family(e, g, got)
        sig = norm(g) if side == "g" else norm(e) if side == "e" else norm(e) + "  ⇒  " + norm(g)
        fams[fam][sig].append(name)
    n = sum(len(v) for f in fams.values() for v in f.values())
    print("# S-195 — falliti del corpus Zend per famiglia di sintomo e per firma della prima divergenza\n")
    print("Generato con assistenza AI (Claude Fable 5.2).\n")
    print(f"Fonte: uscita del runner sul corpus Zend ({head.get('total')} test: {head.get('pass')} pass, {head.get('fail')} fail, "
          f"{head.get('skip')} skip). Rigenerabile: `wp195-harness/s195-famiglie.py <uscita del runner> [etichette]`.")
    print("La famiglia è MECCANICA (prima riga attesa `-` / nostra `+`); dentro ogni famiglia i test sono raggruppati per firma")
    print("normalizzata (percorsi, numeri, nomi di variabile e stringhe mascherati). La colonna «causa» viene dal file di etichette:")
    print("è DEDOTTA dalla firma (ipotesi, non ancora verificata leggendo i test); vuota = non ancora analizzato.\n")
    print(f"## Famiglie ({n} falliti)\n")
    print("| Famiglia | Test | Firme distinte | Firme con ≥2 test | Test in firme singole |")
    print("|---|---:|---:|---:|---:|")
    order = sorted(fams, key=lambda f: -sum(len(v) for v in fams[f].values()))
    for f in order:
        sigs = fams[f]
        tot = sum(len(v) for v in sigs.values())
        multi = [s for s in sigs if len(sigs[s]) > 1]
        print(f"| {f} | {tot} | {len(sigs)} | {len(multi)} | {tot - sum(len(sigs[s]) for s in multi)} |")
    for f in order:
        sigs = fams[f]
        print(f"\n## {f} ({sum(len(v) for v in sigs.values())})\n")
        print("| Test | Firma | Causa | Esempi |")
        print("|---:|---|---|---|")
        for s in sorted(sigs, key=lambda s: (-len(sigs[s]), s)):
            if len(sigs[s]) < 2:
                continue
            ex = " · ".join(sorted(sigs[s])[:4])
            print(f"| {len(sigs[s])} | `{s.replace('|', '¦').replace(chr(96), chr(39))}` | {labels.get((f, s), '')} | {ex} |")
        single = sorted(t for s in sigs if len(sigs[s]) == 1 for t in sigs[s])
        print(f"\nFirme singole ({len(single)}): " + " · ".join(single))


main()
