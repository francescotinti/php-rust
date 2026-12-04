#!/usr/bin/env python3
"""s195p-confronto.py — S-195, tail p, criterion s195-criterio-notte-m.md p.12: ORM s192 against s191 over FOUR halves, the two of
night m (t42/t43, t45/t44) and the two of tail p (t49/t48, t50/t51). Output: s195p-confronto.out.
Generato con assistenza AI (Claude Fable 5.2)."""
import pathlib, re
W = pathlib.Path("/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust/wp195-harness")
def orm(pfx, t):
    p = W / ("%s-orm-coppia-verdetto-%s.out" % (pfx, t))
    m = re.search(r"rapporto net \(companion\): \[([0-9.]+); ([0-9.]+)\]", p.read_text(errors="replace") if p.exists() else "")
    return (float(m.group(1)), float(m.group(2))) if m else None
f = lambda x: "[%.3f; %.3f]" % x if x else "ASSENTE"
H = [("notte m, 1", orm("s195m", "t42"), orm("s195m", "t43")), ("notte m, 2", orm("s195m", "t45"), orm("s195m", "t44")),
     ("coda p, 1", orm("s195p", "t49"), orm("s195p", "t48")), ("coda p, 2", orm("s195p", "t50"), orm("s195p", "t51"))]
out = ["== s195 coda p: ORM s192 contro s191 su quattro meta' (criterio notte-m p.12) =="]
up = 0; miss = False
for name, b, a in H:
    if not a or not b: miss = True; out.append("%s: s191 %s · s192 %s" % (name, f(b), f(a))); continue
    u = a[0] > b[1]; up += u
    out.append("%s: s191 %s · s192 %s · %s" % (name, f(b), f(a), "s192 SOPRA" if u else "non sopra"))
if miss: out.append("LETTURA: non giudicabile (verdetto assente)")
elif up >= 3: out.append("LETTURA: s192 sopra s191 in %d meta' su 4: REGRESSIONE, s192 NON confermato sull'ORM" % up)
elif up == 2: out.append("LETTURA: s192 sopra s191 in 2 meta' su 4: NON DECISO, istruttoria di giorno in istruzioni e cicli")
else: out.append("LETTURA: s192 sopra s191 in %d meta' su 4: s192 CONFERMATO sull'ORM (non peggiore di s191)" % up)
(W / "s195p-confronto.out").write_text("\n".join(out) + "\n")
print("\n".join(out))
