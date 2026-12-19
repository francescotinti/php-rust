#!/usr/bin/env python3
"""sonde-gate.py <previous-pin-binary> <candidate-binary> [probe-dir] — REGOLE §9, promotion gate "no step back" (user decision
2026-12-04, after s192 turned a silently wrong value into a false TypeError). Every probe in sonde/ runs under the oracle, the
previous pin and the candidate (cwd = probe dir, relative name, stdout+stderr). Outputs are ALIGNED to the oracle's (difflib), not
compared by index (a missing Deprecated line must not shift the rest). The candidate BITES when (a) an oracle line the previous pin
reproduced is not reproduced by the candidate, or (b) the candidate puts an error/diagnostic line where the oracle has a
non-error line and the previous pin had no error there either, or (c) the oracle and the previous pin both raise an error
on a case (whatever the previous pin's message) and the candidate no longer does. Probes number their cases ("#3 ok …") so that equal lines of
different cases cannot be confused. Exit 0 = no bite, 1 = bites (listed), 2 = apparatus.
Options (both off by default; the verdict logic is the same): --jobs N runs N probes at a time (the three binaries of one probe stay
in sequence; a probe that timed out is re-run alone afterwards); --cache DIR keeps the oracle's and the previous pin's output of a
probe, keyed by binary digest + probe dir + probe digest (never the candidate's; a timeout only when the re-run confirms it). With either option every timeout is listed (TIMEOUT …).
Generato con assistenza AI (Claude Fable 5.2)."""
import collections, hashlib, json, os, re, subprocess, sys
ORACLE = "/opt/homebrew/opt/php/bin/php"
ERR = re.compile(r"(Error|Exception|Fatal|Warning|Deprecated|Notice)\b")
def run(b, d, f):
    try:
        p = subprocess.run([b, f], cwd=d, capture_output=True, timeout=30, stdin=subprocess.DEVNULL)
        raw = (p.stdout + p.stderr).decode("utf-8", "replace").splitlines() + ["[rc=%d]" % p.returncode]
        out = []; label = None  # a diagnostic printed mid-case splits "#3 " from its result: re-join them
        for l in raw:
            if re.fullmatch(r"#\d+ ", l): label = l; continue
            if label is not None and not re.match(r"(PHP )?(Deprecated|Warning|Notice):|$", l): l = label + l; label = None
            out.append(l)
        return out
    except subprocess.TimeoutExpired:
        return ["[timeout]"]
def digest(path):
    with open(path, "rb") as fh: return hashlib.sha256(fh.read()).hexdigest()
def run_cached(b, bh, d, f, cache, keep_timeout=False):
    if not cache: return run(b, d, f)
    key = hashlib.sha256("\0".join((bh, os.path.abspath(d), f, digest(os.path.join(d, f)))).encode()).hexdigest()
    path = os.path.join(cache, key[:2], key)
    try:
        with open(path, encoding="utf-8") as fh: return json.load(fh)
    except (OSError, ValueError): pass
    out = run(b, d, f)
    if out != ["[timeout]"] or keep_timeout:
        os.makedirs(os.path.dirname(path), exist_ok=True); tmp = "%s.%d" % (path, os.getpid())
        with open(tmp, "w", encoding="utf-8") as fh: json.dump(out, fh)
        os.replace(tmp, path)
    return out
def main():
    argv = sys.argv[1:]; jobs = 1; cache = None
    for opt in ("--jobs", "--cache"):
        if opt in argv:
            i = argv.index(opt)
            if i + 1 >= len(argv): print(__doc__); return 2
            if opt == "--jobs": jobs = max(1, int(argv[i + 1]))
            else: cache = argv[i + 1]
            del argv[i:i + 2]
    if len(argv) < 2: print(__doc__); return 2
    prev, cand = argv[0], argv[1]
    d = argv[2] if len(argv) > 2 else os.path.join(os.path.dirname(os.path.abspath(__file__)), "..", "sonde")
    for b in (ORACLE, prev, cand):
        if not os.access(b, os.X_OK): print("apparatus: not executable", b); return 2
    files = sorted(f for f in os.listdir(d) if f.endswith(".php") and not f.startswith("._"))
    if not files: print("apparatus: no probes in", d); return 2
    import difflib
    bites = 0; lines = 0; same = 0; samep = 0
    def matched(o, x):
        m = set()
        for a, b, n in difflib.SequenceMatcher(None, o, x, autojunk=False).get_matching_blocks(): m.update(range(a, a + n))
        return m
    def bite(f, kind, lo, lp, lc):
        print("BITE %s (%s)\n  oracle: %s\n  prev:   %s\n  cand:   %s" % (f, kind, lo[:160], lp[:160], lc[:160]))
    ho, hp = (digest(ORACLE), digest(prev)) if cache else ("", "")
    def triple(f, again=False): return run_cached(ORACLE, ho, d, f, cache, again), run_cached(prev, hp, d, f, cache, again), run(cand, d, f)
    if jobs > 1:
        import concurrent.futures
        with concurrent.futures.ThreadPoolExecutor(jobs) as ex: outs = list(ex.map(triple, files))
        outs = [triple(f, True) if ["[timeout]"] in t else t for f, t in zip(files, outs)]  # under load: once more, alone (a timeout seen twice is kept)
    else: outs = (triple(f) for f in files)
    for f, (o, p, c) in zip(files, outs):
        if jobs > 1 or cache:
            for who, x in (("oracle", o), ("previous", p), ("candidate", c)):
                if x == ["[timeout]"]: print("TIMEOUT %s %s" % (who, f))
        mp, mc = matched(o, p), matched(o, c); lines += len(o); same += len(mc); samep += len(mp)
        def errs(x):  # oracle index -> error line put there; and the oracle indices x has a line for at all
            e = {}; cov = {}
            for tag, a1, a2, b1, b2 in difflib.SequenceMatcher(None, o, x, autojunk=False).get_opcodes():
                if tag not in ("replace", "equal"): continue
                for k in range(min(a2 - a1, b2 - b1)):
                    cov[a1 + k] = x[b1 + k]
                    if tag == "replace" and ERR.search(x[b1 + k]) and not ERR.search(o[a1 + k]): e[a1 + k] = x[b1 + k]
            return e, cov
        (ep, cp), (ec, cc) = errs(p), errs(c)
        # The oracle prints an uncaught error twice (stdout and stderr): the previous pin and the candidate may each be aligned to a
        # different copy of the same text. A line the candidate reproduces on a copy the previous pin did not match is no step back
        # (user ruling 2026-12-04, criterion S-195 p.24); it is listed as ALIAS, never silently dropped.
        spare = collections.Counter(o[i] for i in mc - mp)
        for i in sorted(mp - mc):
            if spare[o[i]] > 0: spare[o[i]] -= 1; print("ALIAS %s:%d %s" % (f, i + 1, o[i][:120])); continue
            bites += 1; bite("%s:%d" % (f, i + 1), "was right", o[i], o[i], c[i] if i < len(c) else "<missing>")
        for i in sorted(set(ec) - set(ep) - (mp - mc)):
            if i not in cp: continue  # the previous pin never got to this case (it died earlier): not a step back
            bites += 1; bite("%s:%d" % (f, i + 1), "new error", o[i], cp[i], ec[i])
        for i in sorted(set(cp) & set(cc)):
            if ERR.search(o[i]) and ERR.search(cp[i]) and not ERR.search(cc[i]):
                bites += 1; bite("%s:%d" % (f, i + 1), "lost error", o[i], cp[i], cc[i])
    print("sonde-gate: %d probes, %d lines · equal to oracle: previous %d, candidate %d · bites %d" % (len(files), lines, samep, same, bites))
    return 1 if bites else 0
sys.exit(main())
