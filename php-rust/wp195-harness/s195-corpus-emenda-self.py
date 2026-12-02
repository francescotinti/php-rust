#!/usr/bin/env python3
"""s195-corpus-emenda-self.py — S-195, declared emend of the corpus gate for `self` as a declared type (acceptance tag s195self).
DECLARED COPY of s195-corpus-emenda-invoke.py: only the two name lists, the run directory, the output name and two message strings change.
Two frozen Zend failures pass now; two more still fail but now raise the TypeError (what is left is the anonymous-class name in the
message). Same asserts as the original; the caller replays the gate (corpus-gate.sh --replay) and commits only on rc=0.
Generato con assistenza AI (Claude Fable 5.2)."""
import hashlib, pathlib, re
P = pathlib.Path("/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust")
G = P / "wp109-harness/corpus-gate"; Z = "/Volumes/Extreme Pro/Claude/php-8.5.7/Zend/tests/"
RUN = P / "wp190-harness/corpus-out/s195self"
NOW = ["objects/objects_022.phpt", "typehints/bug43332_1.phpt"]
MOVED = ["gh19304.phpt", "type_declarations/union_types/anonymous_class.phpt"]
gate = (RUN / "corpus-gate.out").read_text()
for mode in ("off", "on"):
    assert f"gate CORPUS({mode}) NOMI: DIVERGE dal congelato (extra 0, mancanti {len(NOW)})" in gate, mode
    assert f"gate CORPUS({mode}) CONTENUTO: {len(MOVED)} test con chunk DIVERSO dal golden" in gate, mode
assert "CORPUS-DIFF: ZERO differenze" in gate
for n in NOW:
    assert gate.count("-" + Z + n + "\n") == 2, n
for n in MOVED:
    assert gate.count("  " + Z + n + "\n") == 2, n
CH = re.compile(rb"^--- (.+?) ---\n(.*?)(?=^--- .+? ---$|\Z)", re.M | re.S)
out = ["S-195, emenda dichiarata del corpus-gate (`self` come tipo dichiarato; zero pass->fail)"]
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
    out.append(f"modo {mode}: congelato {n0} -> {len(names)} (passano ora: {', '.join(NOW)}); golden: {r0} -> {len(keep)} righe, {changed} digest aggiornati (falliscono ancora: l'errore ora c'e', resta il nome della classe anonima nel messaggio: {', '.join(MOVED)})")
(P / "wp195-harness/s195-corpus-emenda-self.out").write_text("\n".join(out) + "\n")
print("\n".join(out))
