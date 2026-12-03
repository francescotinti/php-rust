#!/usr/bin/env python3
"""s195m-notte-confronto.py — S-195 night m, criterion s195-criterio-notte-m.md p.3-7: pin s192 against stash s191 in the same night
(ORM balanced t42 s191, t43 s192, t44 s192, t45 s191; WordPress t46 s191, t47 s192), the b9 guard line, drift against the previous
nights. Output: s195m-notte-confronto.out. Generato con assistenza AI (Claude Fable 5.2)."""
import glob, pathlib, re
R = pathlib.Path("/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust")
W = R / "wp195-harness"
def read(p): return p.read_text(errors="replace") if p.exists() else ""
def orm(tag):
    m = re.search(r"rapporto net \(companion\): \[([0-9.]+); ([0-9.]+)\]", read(W / ("s195m-orm-coppia-verdetto-%s.out" % tag)))
    return (float(m.group(1)), float(m.group(2))) if m else None
def wp(tag):
    m = re.search(r"mediana_%s=([0-9.]+) \(N=(\d+)" % tag, read(W / ("s195-pair-verdetto-%s.out" % tag)))
    return (float(m.group(1)), int(m.group(2))) if m else None
f = lambda x: "[%.3f; %.3f]" % x if x else "ASSENTE"
b1, a1, a2, b2 = orm("t42"), orm("t43"), orm("t44"), orm("t45")
out = ["== s195 notte m: s192 contro s191 nella STESSA notte (criterio s195-criterio-notte-m.md) ==",
       "ORM prima meta'   (s191 poi s192): s191 t42 %s · s192 t43 %s" % (f(b1), f(a1)),
       "ORM seconda meta' (s192 poi s191): s192 t44 %s · s191 t45 %s" % (f(a2), f(b2))]
if not (a1 and a2 and b1 and b2): jo = "non giudicabile (verdetto assente)"
else:
    up1, up2 = a1[0] > b1[1], a2[0] > b2[1]
    jo = "REGRESSIONE (s192 sopra s191 nelle due meta')" if up1 and up2 else ("NON DECISO (s192 sopra s191 in una sola meta')" if up1 or up2 else "CONFERMATO (in nessuna meta' s192 sta sopra s191)")
    out.append("ORM unioni: s192 %s · s191 %s" % (f((min(a1[0], a2[0]), max(a1[1], a2[1]))), f((min(b1[0], b2[0]), max(b1[1], b2[1])))))
pa, pb = wp("t47"), wp("t46")
out.append("WordPress: s191 t46 %s · s192 t47 %s" % ("%.3f (N=%d)" % pb if pb else "ASSENTE", "%.3f (N=%d)" % pa if pa else "ASSENTE"))
if not pa or not pb: jw = "non giudicabile (verdetto assente)"
elif pa[1] < 4 or pb[1] < 4: jw = "non giudicabile (meno di 4 coppie pulite: s192 N=%d, s191 N=%d)" % (pa[1], pb[1])
else:
    d = pa[0] - pb[0]
    jw = ("CONFERMATA" if d < -0.010 else ("REGRESSIONE" if d > 0.010 else "NON DISTINGUIBILE")) + " (scarto %+.3f, banda 0,010)" % d
out.append("GIUDIZIO s192 contro s191: ORM %s · WordPress %s" % (jo, jw))
bad = jo.startswith("REGRESSIONE") or jw.startswith("REGRESSIONE")
und = "non giudicabile" in jo or "non giudicabile" in jw or jo.startswith("NON DECISO")
out.append("CONFERMA (p.5): " + ("s192 NON confermato (regressione su un carico)" if bad else ("carico dovuto, nessun verdetto completo" if und else "s192 CONFERMATO di notte sui carichi")))
if pb: out.append("deriva fra notti, WordPress s191: stanotte %.3f contro 01/12 1.556 (scarto %+.3f)%s" % (pb[0], pb[0] - 1.556, " — finestra diversa" if abs(pb[0] - 1.556) > 0.010 else ""))
if b1 and b2: out.append("deriva fra notti, ORM s191: stanotte %s e %s contro 03/12 [5.213; 5.286] e [5.346; 5.643]" % (f(b1), f(b2)))
g = read(R / "wp186-harness" / "s186-guardia-verdetto-b9.out")
gl = [l for l in g.splitlines() if "mcalls-dq" in l]
out.append("guardia b9, voce mcalls-dq (p.6: D <= 8,00 con rumore < 2,00 non peggiorato · D >= 10,00 peggiorato · altrimenti non deciso; s191 il 01/12: +6,00):")
out += ["  " + l[:300] for l in gl] or ["  verdetto b9 ASSENTE"]
for tag, want in (("t46", "cc97fe04cb00cd50"), ("t47", "a560bec78a5d4f5f")):
    seen = set()
    for fn in glob.glob(str(W / "pair-out" / (tag + "-leg*-on") / "*")):
        try: seen |= set(re.findall(r"^phpr=([0-9a-f]{16})", open(fn, errors="replace").read(), re.M))
        except (IsADirectoryError, OSError): pass
    out.append("binario delle gambe WordPress %s: %s (atteso %s) %s" % (tag, sorted(seen) or "NON TROVATO", want, "OK" if seen == {want} else "DA VERIFICARE"))
out.append("limiti: WordPress a ordine non bilanciato (s191 prima); Data sotto soglia per delibera")
(W / "s195m-notte-confronto.out").write_text("\n".join(out) + "\n")
print("\n".join(out))
