#!/usr/bin/env python3
"""S-195 (2026-12-12) — emenda DICHIARATA della sonda sonde/r45_p01_sweep_diag.php, forma #21.

Delibera utente 12/12 (punto 1). La forma #21 stampava i distruttori di due oggetti di un ciclo morto nell'ordine
in cui li chiama gc_collect_cycles() (~c2~c1 nell'oracle). Quell'ordine in Zend e' l'ordine degli slot della root
buffer (zend_gc.c: slot liberati riusati dall'ultimo, gc_compact prima di ogni raccolta); phpr ordina per id
d'oggetto. In isolamento la riga era gia' diversa dall'oracle; nella sonda intera tornava uguale per coincidenza
di id riusati, e la cura 93 ha spostato la coincidenza (morso «was right» al cancello G85->G86).

L'emenda da' lo stesso nome ai due oggetti ('c'): la riga continua a provare cio' che la forma voleva provare
(i due distruttori girano dentro la raccolta, dopo ~i, e la raccolta conta 2) senza dipendere dall'ordine fra i due.
Il cancello (scripts/sonde-gate.py) non e' toccato. Idempotente. Divergenza annotata: PHPR_DIVERGENCES §3.41.
"""
import pathlib, sys
p = pathlib.Path(__file__).resolve().parent.parent / "sonde" / "r45_p01_sweep_diag.php"
lines = p.read_text().split("\n")
idx = [i for i, l in enumerate(lines) if l.startswith("t(21,")]
assert len(idx) == 1, idx
old = lines[idx[0]]
if "new D('c1')" not in old and "new D('c2')" not in old:
    print("gia' emendata:", old); sys.exit(0)
assert old.count("new D('c1')") == 1 and old.count("new D('c2')") == 1, old
new = old.replace("new D('c1')", "new D('c')").replace("new D('c2')", "new D('c')")
lines[idx[0]] = new
p.write_text("\n".join(lines))
print("PRIMA:", old); print("DOPO: ", new)
