#!/usr/bin/env python3
"""s195-corpus-emenda-named.py — S-195, declared emend of the corpus gate for named arguments through runtime callables and
#[\\Deprecated] on user functions (forms nine to fourteen, tip 1ff83abe). DECLARED COPY of s195-corpus-emenda-self.py: only the two name
lists, the run directory (the local CI's corpus run of the tip, same code as the acceptance that follows), the output name and two
message strings change. Eleven frozen Zend failures pass now; thirteen more still fail with a different output (each checked against
the oracle: closer or equal, none further). Same asserts as the original; the caller replays the gate and commits only on rc=0.
Generato con assistenza AI (Claude Fable 5.2)."""
import hashlib, pathlib, re
P = pathlib.Path("/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust")
G = P / "wp109-harness/corpus-gate"; Z = "/Volumes/Extreme Pro/Claude/php-8.5.7/Zend/tests/"
RUN = pathlib.Path("/Volumes/Extreme Pro/Claude/phpr-ci/out/1ff83abe11c0/corpus")
NOW = ["attributes/deprecated/functions/deprecated_handler_003.phpt","attributes/deprecated/functions/error_code_001.phpt","attributes/deprecated/functions/message_004.phpt","attributes/deprecated/functions/message_005.phpt","attributes/deprecated/functions/throwing_error_handler_002.phpt","attributes/deprecated/functions/throwing_error_handler_003.phpt","attributes/deprecated/message_001.phpt","attributes/deprecated/message_002.phpt","attributes/deprecated/message_003.phpt","attributes/deprecated/message_004.phpt","named_params/call_user_func_array.phpt"]
MOVED = ["attributes/delayed_target_validation/with_Deprecated.phpt","attributes/deprecated/functions/001.phpt","attributes/deprecated/functions/deprecated_handler_001.phpt","attributes/deprecated/functions/deprecated_handler_002.phpt","attributes/deprecated/functions/throwing_error_handler_001.phpt","attributes/deprecated/type_validation_001.phpt","attributes/deprecated/type_validation_002.phpt","attributes/deprecated/type_validation_003.phpt","attributes/deprecated/type_validation_004.phpt","attributes/nodiscard/008.phpt","constexpr/new_named_params.phpt","function_arguments/gh20435.phpt","named_params/variadic.phpt"]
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
out = ["S-195, emenda dichiarata del corpus-gate (argomenti con nome via callable a run-time e `#[\\Deprecated]`; zero pass->fail)"]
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
    out.append(f"modo {mode}: congelato {n0} -> {len(names)} (passano ora: {', '.join(NOW)}); golden: {r0} -> {len(keep)} righe, {changed} digest aggiornati (falliscono ancora con uscita diversa, piu' vicina all'oracle o uguale in conto: {', '.join(MOVED)})")
(P / "wp195-harness/s195-corpus-emenda-named.out").write_text("\n".join(out) + "\n")
print("\n".join(out))