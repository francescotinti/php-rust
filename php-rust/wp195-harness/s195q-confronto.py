#!/usr/bin/env python3
"""s195q-confronto.py — S-195, tail q, criterion s195-criterio-notte.md p.12: ORM s191 against s190 in a balanced design
(t38 @ s190, t39 @ s191, t40 @ s191, t41 @ s190). Output: s195q-confronto.out. Generato con assistenza AI (Claude Fable 5.2)."""
import pathlib, re
W = pathlib.Path("/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust/wp195-harness")
def orm(t):
    p = W / ("s195q-orm-coppia-verdetto-%s.out" % t)
    m = re.search(r"rapporto net \(companion\): \[([0-9.]+); ([0-9.]+)\]", p.read_text(errors="replace") if p.exists() else "")
    return (float(m.group(1)), float(m.group(2))) if m else None
b1, a1, a2, b2 = orm("t38"), orm("t39"), orm("t40"), orm("t41")
f = lambda x: "[%.3f; %.3f]" % x if x else "ASSENTE"
out = ["== s195 coda q: ORM s191 contro s190 a disegno bilanciato (criterio p.12) ==",
       "prima meta'   (s190 poi s191): s190 t38 %s · s191 t39 %s" % (f(b1), f(a1)),
       "seconda meta' (s191 poi s190): s191 t40 %s · s190 t41 %s" % (f(a2), f(b2))]
if not (a1 and a2 and b1 and b2): out.append("LETTURA: non giudicabile (verdetto assente)")
else:
    up1, up2 = a1[0] > b1[1], a2[0] > b2[1]
    ua, ub = (min(a1[0], a2[0]), max(a1[1], a2[1])), (min(b1[0], b2[0]), max(b1[1], b2[1]))
    out.append("unioni: s191 %s · s190 %s" % (f(ua), f(ub)))
    if up1 and up2: out.append("LETTURA: REGRESSIONE nelle due meta': s191 NON confermato sull'ORM")
    elif up1 or up2: out.append("LETTURA: s191 sopra s190 in una sola meta': ORM NON DECISO")
    else: out.append("LETTURA: in nessuna meta' s191 sta sopra s190: s191 CONFERMATO sull'ORM (non peggiore di s190)")
(W / "s195q-confronto.out").write_text("\n".join(out) + "\n")
print("\n".join(out))
