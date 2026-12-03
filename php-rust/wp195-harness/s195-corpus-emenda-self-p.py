#!/usr/bin/env python3
"""s195-corpus-emenda-self-p.py — S-195, second declared emend for `self` (acceptance tag s195selfP, the form restricted to parameters and
properties). DECLARED COPY of s195-corpus-emenda-self.py: no name changes (the frozen set stays at 1390), one digest is replaced
(anonymous_class.phpt: the return check is gone again, the parameter check stays); the name assert reads "== congelato".
Generato con assistenza AI (Claude Fable 5.2)."""
import hashlib, pathlib, re
P = pathlib.Path("/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust")
G = P / "wp109-harness/corpus-gate"; Z = "/Volumes/Extreme Pro/Claude/php-8.5.7/Zend/tests/"
RUN = P / "wp190-harness/corpus-out/s195selfP"
NOW = []
MOVED = ["type_declarations/union_types/anonymous_class.phpt"]
gate = (RUN / "corpus-gate.out").read_text()
for mode in ("off", "on"):
    assert f"gate CORPUS({mode}) NOMI: == congelato s109 (1390)" in gate, mode
    assert f"gate CORPUS({mode}) CONTENUTO: {len(MOVED)} test con chunk DIVERSO dal golden" in gate, mode
assert "CORPUS-DIFF: ZERO differenze" in gate
for n in NOW:
    assert gate.count("-" + Z + n + "\n") == 2, n
for n in MOVED:
    assert gate.count("  " + Z + n + "\n") == 2, n
CH = re.compile(rb"^--- (.+?) ---\n(.*?)(?=^--- .+? ---$|\Z)", re.M | re.S)
out = ["S-195, emenda dichiarata del corpus-gate (`self` ristretto a parametri e proprieta': il ritorno `: self` torna non verificato; zero pass->fail, nessun nome cambia)"]
for mode in ("off", "on"):
    chunks = {m.group(1).decode(): m.group(2) for m in CH.finditer((RUN / f"{mode}.norm").read_bytes())}
    f = G / f"corpus-s109-{mode}.fails"; names = f.read_text().splitlines(); n0 = len(names)
    for n in NOW:
        assert names.count(Z + n) == 1 and Z + n not in chunks, (mode, n)
    names = [x for x in names if x not in [Z + n for n in NOW]]
    assert len(names) == n0 - len(NOW)
    f.write_text("\n".join(names) + "\n")
    g = G / f"golden-content-{mode}.tsv"; rows = g.read_text().splitlines(); r0 = len(rows); keep = []; changed = 0
    for r in rows:
        d, n = r.split("\t", 1)
        if n in [Z + x for x in NOW]:
            continue
        if n in [Z + x for x in MOVED]:
            nd = hashlib.sha256(chunks[n]).hexdigest(); assert nd != d, (mode, n); d = nd; changed += 1
        keep.append(d + "\t" + n)
    assert len(keep) == r0 - len(NOW) and changed == len(MOVED), (mode, r0, len(keep), changed)
    g.write_text("\n".join(keep) + "\n")
    out.append(f"modo {mode}: congelato {n0} -> {len(names)} (passano ora: {', '.join(NOW)}); golden: {r0} -> {len(keep)} righe, {changed} digest aggiornati (fallisce ancora: l'errore sul parametro c'e', quello sul ritorno no: {', '.join(MOVED)})")
(P / "wp195-harness/s195-corpus-emenda-self-p.out").write_text("\n".join(out) + "\n")
print("\n".join(out))
