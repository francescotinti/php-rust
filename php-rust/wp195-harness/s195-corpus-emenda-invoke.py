#!/usr/bin/env python3
"""s195-corpus-emenda-invoke.py — S-195, declared emend of the corpus gate for the `$closure->__invoke()` fix (acceptance tag s195inv):
seven frozen Zend failures pass now, seven more still fail but further on (their first difference moved down: every one read by hand,
listed in the session minutes). Removes the passing names from the frozen fail-sets and their rows from the golden digests, and
replaces the digests of the seven that changed with the digest of the chunk the acceptance run produced, both modes. Asserts: the gate
saw exactly these names (extra 0, missing 7, content 7), each name is there exactly once, off<->on identical. The caller then replays
the gate on the same raw outputs (corpus-gate.sh --replay) and commits only on rc=0. Output: s195-corpus-emenda-2026-11-29.out.
Generato con assistenza AI (Claude Fable 5.2)."""
import hashlib, pathlib, re
P = pathlib.Path("/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust")
G = P / "wp109-harness/corpus-gate"; Z = "/Volumes/Extreme Pro/Claude/php-8.5.7/Zend/tests/"
RUN = P / "wp190-harness/corpus-out/s195inv"
NOW = ["closures/bug52060.phpt", "closures/closure_013.phpt", "closures/closure_030.phpt", "closures/closure_058.phpt",
       "closures/closure_invoke_case_insensitive.phpt", "closures/closure_invoke_ref_warning.phpt", "variadic/closure_invoke.phpt"]
MOVED = ["call_user_functions/call_user_func_003.phpt", "closures/bug77627.phpt", "closures/bug78689.phpt", "closures/closure_014.phpt",
         "closures/closure_016.phpt", "closures/closure_020.phpt", "closures/closure_059.phpt"]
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
out = ["S-195, emenda dichiarata del corpus-gate (`$closure->__invoke()` e le forme [$closure, '__invoke']; zero pass->fail)"]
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
    out.append(f"modo {mode}: congelato {n0} -> {len(names)} (passano ora: {', '.join(NOW)}); golden: {r0} -> {len(keep)} righe, {changed} digest aggiornati (falliscono ancora, piu' avanti: {', '.join(MOVED)})")
(P / "wp195-harness/s195-corpus-emenda-2026-11-29.out").write_text("\n".join(out) + "\n")
print("\n".join(out))
