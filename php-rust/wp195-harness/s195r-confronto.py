#!/usr/bin/env python3
"""s195r-confronto.py — S-195 night, tail r, criterion s195-criterio-notte.md p.10: the two ORM pairs in reversed order (t36 @ s190,
t37 @ s191) read against the first two (t34 @ s191, t35 @ s190). Output: s195r-confronto.out.
Generato con assistenza AI (Claude Fable 5.2)."""
import pathlib, re
W = pathlib.Path("/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust/wp195-harness")
def orm(n):
    p = W / n
    m = re.search(r"rapporto net \(companion\): \[([0-9.]+); ([0-9.]+)\]", p.read_text(errors="replace") if p.exists() else "")
    return (float(m.group(1)), float(m.group(2))) if m else None
a1, b1 = orm("s195n-orm-coppia-verdetto-t34.out"), orm("s195n-orm-coppia-verdetto-t35.out")
b2, a2 = orm("s195r-orm-coppia-verdetto-t36.out"), orm("s195r-orm-coppia-verdetto-t37.out")
f = lambda x: "[%.3f; %.3f]" % x if x else "ASSENTE"
out = ["== s195 notte, coda r: ORM a ordine rovesciato (criterio p.10) ==",
       "primo giro (s191 poi s190): s191 t34 %s · s190 t35 %s" % (f(a1), f(b1)),
       "coda r    (s190 poi s191): s190 t36 %s · s191 t37 %s" % (f(b2), f(a2))]
if not a2 or not b2: out.append("LETTURA: non giudicabile (verdetto assente)")
elif a2[0] > b2[1]: out.append("LETTURA (alfa): REGRESSIONE confermata e indipendente dall'ordine: s191 NON confermato sull'ORM")
elif b2[0] > a2[1]: out.append("LETTURA (beta): il verso si rovescia con l'ordine: ORM NON DECISO, dovuto con disegno bilanciato")
else: out.append("LETTURA (gamma): intervalli sovrapposti, la regressione di t34 non si riproduce: ORM NON DECISO")
if a1 and a2 and b1 and b2:
    ua, ub = (min(a1[0], a2[0]), max(a1[1], a2[1])), (min(b1[0], b2[0]), max(b1[1], b2[1]))
    out.append("unioni: s191 %s · s190 %s · %s" % (f(ua), f(ub), "s191 sopra s190" if ua[0] > ub[1] else ("s191 sotto s190" if ua[1] < ub[0] else "sovrapposte")))
(W / "s195r-confronto.out").write_text("\n".join(out) + "\n")
print("\n".join(out))
