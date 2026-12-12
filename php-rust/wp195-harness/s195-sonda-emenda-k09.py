#!/usr/bin/env python3
"""S-195 (2026-12-12) — emenda DICHIARATA della sonda sonde/k09_leafkinds_strict.php, forma #17.

Delibera utente 12/12 (morso del cancello G88->G90, «new error» alla riga 19). La forma #17 costruisce un
ArrayObject sopra un oggetto per provare le scritture tipizzate attraverso di lui. Da PHP 8.5 quel costruttore
emette «Deprecated: ArrayObject::__construct(): Using an object as a backing array…»: la cura 96 la emette come
l'oracle, cioe' una riga in piu'. Il cancello confronta riga per riga: con la riga nuova il candidato si allinea
all'oracle e alla riga 19 arriva la forma #18, che e' sbagliata IN MODO IDENTICO sul pin precedente e sul nuovo
(allargamento int->float attraverso un riferimento a proprieta' float|string in modo stretto: rifiuto prudente
`undo_ref_widen`, radice larga dichiarata, punto 7 dell'ordine). Nessun comportamento e' peggiorato.

L'emenda sopprime la deprecazione nella sola forma #17 (`@new ArrayObject($a)`): la forma continua a provare
cio' che voleva provare (le due scritture e i due valori finali) e l'allineamento delle righe resta quello di
prima. La deprecazione ha le sue sonde (r117_array_object_backing_*). Il cancello (scripts/sonde-gate.py) non
e' toccato. Idempotente.
"""
import pathlib, sys
p = pathlib.Path(__file__).resolve().parent.parent / "sonde" / "k09_leafkinds_strict.php"
lines = p.read_text().split("\n")
key = "$ao=new ArrayObject($a); $e=fail(function() use($ao){ $ao['fs']=5; });"
idx = [i for i, l in enumerate(lines) if key in l or key.replace("=new", "=@new") in l]
assert len(idx) == 1, idx
old = lines[idx[0]]
if "$ao=@new ArrayObject($a)" in old:
    print("gia' emendata:", old); sys.exit(0)
assert old.count("$ao=new ArrayObject($a)") == 1, old
new = old.replace("$ao=new ArrayObject($a)", "$ao=@new ArrayObject($a)")
lines[idx[0]] = new
p.write_text("\n".join(lines))
print("PRIMA:", old); print("DOPO: ", new)
