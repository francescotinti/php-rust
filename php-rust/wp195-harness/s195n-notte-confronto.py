#!/usr/bin/env python3
"""s195n-notte-confronto.py — S-195 night, criterion s195-criterio-notte.md p.3-7: same-night comparison of pin s191 (t34 ORM,
t32 WordPress) with stash s190 (t35, t33), the b8 guard line, drift against the night of 26/11. Output: s195n-notte-confronto.out.
Generato con assistenza AI (Claude Fable 5.2)."""
import glob, pathlib, re
R = pathlib.Path("/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust")
W = R / "wp195-harness"
def read(p): return p.read_text(errors="replace") if p.exists() else ""
def orm(tag):
    m = re.search(r"rapporto net \(companion\): \[([0-9.]+); ([0-9.]+)\]", read(W / ("s195n-orm-coppia-verdetto-%s.out" % tag)))
    return (float(m.group(1)), float(m.group(2))) if m else None
def wp(tag):
    m = re.search(r"mediana_%s=([0-9.]+) \(N=(\d+)" % tag, read(W / ("s195-pair-verdetto-%s.out" % tag)))
    return (float(m.group(1)), int(m.group(2))) if m else None
O = {"s191": orm("t34"), "s190": orm("t35")}
P = {"s191": wp("t32"), "s190": wp("t33")}
out = ["== s195 notte: s191 contro s190 nella STESSA notte (criterio s195-criterio-notte.md) =="]
for k in ("s190", "s191"):
    o, p = O[k], P[k]
    out.append("%s: ORM %s · WordPress %s" % (k, "[%.3f; %.3f]" % o if o else "ASSENTE", "%.3f (N=%d)" % p if p else "ASSENTE"))
a, b = O["s191"], O["s190"]
if not a or not b: jo = "non giudicabile (verdetto assente)"
else: jo = "CONFERMATA" if a[1] < b[0] else ("REGRESSIONE" if a[0] > b[1] else "NON DISTINGUIBILE")
a, b = P["s191"], P["s190"]
if not a or not b: jw = "non giudicabile (verdetto assente)"
elif a[1] < 4 or b[1] < 4: jw = "non giudicabile (meno di 4 coppie pulite: s191 N=%d, s190 N=%d)" % (a[1], b[1])
else:
    d = a[0] - b[0]
    jw = ("CONFERMATA" if d < -0.010 else ("REGRESSIONE" if d > 0.010 else "NON DISTINGUIBILE")) + " (scarto %+.3f, banda 0,010)" % d
out.append("GIUDIZIO s191 contro s190: ORM %s · WordPress %s" % (jo, jw))
bad = "REGRESSIONE" in jo or "REGRESSIONE" in jw
und = "non giudicabile" in jo or "non giudicabile" in jw
out.append("CONFERMA (p.5): " + ("s191 NON confermato (regressione su un carico)" if bad else ("carico dovuto, nessun verdetto completo" if und else "s191 CONFERMATO di notte sui carichi")))
if O["s190"]: out.append("deriva fra notti, ORM s190: stanotte [%.3f; %.3f] contro 26/11 [5.184; 5.316]%s" % (O["s190"] + (" — finestra diversa" if O["s190"][1] < 5.184 or O["s190"][0] > 5.316 else "",)))
if P["s190"]: out.append("deriva fra notti, WordPress s190: stanotte %.3f contro 26/11 1.555 (scarto %+.3f)%s" % (P["s190"][0], P["s190"][0] - 1.555, " — finestra diversa" if abs(P["s190"][0] - 1.555) > 0.010 else ""))
g = read(R / "wp186-harness" / "s186-guardia-verdetto-b8.out")
gl = [l for l in g.splitlines() if "mcalls-dq" in l]
out.append("guardia b8, voce mcalls-dq (p.6: D <= 6,00 con rumore < 2,00 rientrato · D >= 9,00 non rientrato · altrimenti non deciso):")
out += ["  " + l[:300] for l in gl] or ["  verdetto b8 ASSENTE"]
for tag, want in (("t32", "cc97fe04cb00cd50"), ("t33", "97e000aa00fe802e")):
    seen = set()
    for f in glob.glob(str(W / "pair-out" / (tag + "-leg*-on") / "*")):
        try: seen |= set(re.findall(r"^phpr=([0-9a-f]{16})", open(f, errors="replace").read(), re.M))
        except (IsADirectoryError, OSError): pass
    out.append("binario delle gambe WordPress %s: %s (atteso %s) %s" % (tag, sorted(seen) or "NON TROVATO", want, "OK" if seen == {want} else "DA VERIFICARE"))
out.append("limiti: ordine non bilanciato (ORM s191 prima, WordPress s190 prima); Data sotto soglia per delibera; macchina riavviata alle 01:05")
(W / "s195n-notte-confronto.out").write_text("\n".join(out) + "\n")
print("\n".join(out))
