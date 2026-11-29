#!/usr/bin/env python3
"""Generates s195-catena-BC.sh as a declared copy of s195-catena-A.sh (S-195 register slice, forms B and C, criterion p.15-16).
Every substitution asserts how many times its anchor occurs. The manifest s195-catena-BC-copia.diff is written next to it.
Generato con assistenza AI (Claude Fable 5.2)."""
import os, subprocess, sys
H = os.path.dirname(os.path.abspath(__file__))
src = open(os.path.join(H, "s195-catena-A.sh")).read()
def sub(old, new, n=1):
    global src
    assert src.count(old) == n, (old, src.count(old))
    src = src.replace(old, new)
CAND = sys.argv[1]
assert len(CAND) == 40
sub("""# s195-catena-A.sh — S-195 register slice, form A = 8271e07d (criterion s195-criterio-fetta-registri.md p.4, p.8, p.12):
# (1) acceptance with the flag off (default) s195A, (2) acceptance with PHPR_REG_SLICE=1 exported s195Aon, (3) ORM instructions pin source
# (abcbfd90) against the candidate at its default (cost of HAVING the forms), (4) ORM candidate off/on alternated on wrappers that fix the
# flag (paths without spaces), (5) WordPress pin source, off, on. Outcome: out/catena-A.out, .rc, .done.
""", """# s195-catena-BC.sh — S-195 register slice, forms B and C = %s (criterion s195-criterio-fetta-registri.md p.15-16). DECLARED COPY of
# s195-catena-A.sh (gen-catena-bc.py, manifest s195-catena-BC-copia.diff). Adaptations only: the candidate commit; tags s195BC / s195BCon and
# PHPR_REG_SLICE=BC for the second acceptance; three wrappers (flag 0, B, C) instead of two; the emitted forms counted on the behaviour
# tooth; the ORM rounds and the WordPress run carry the arms off, B, C. Instructions only: the machine is shared, cycles are not read.
""" % CAND[:8])
sub("A=8271e07dab8ef43e3aeb796586407024b81d0956", "A=" + CAND)
sub("catena-A", "catena-BC", src.count("catena-A"))
sub("accettazione.sh\" s195A >", "accettazione.sh\" s195BC >")
sub("accettazione s195A (flag spento)", "accettazione s195BC (flag spento)")
sub("PHPR_REG_SLICE=1 bash", "PHPR_REG_SLICE=BC bash")
sub("s195Aon >", "s195BCon >")
sub("accettazione s195Aon (PHPR_REG_SLICE=1)", "accettazione s195BCon (PHPR_REG_SLICE=BC)")
sub("for m in 0 1; do", "for m in 0 B C; do")
sub("""echo "forme emesse: spento $(PHPR_DUMP_OPS=1 "$T/phpr-s195-A0" -r 'function f(){return 1;} echo f();' 2>&1 | grep -c 'RetConst') acceso $(PHPR_DUMP_OPS=1 "$T/phpr-s195-A1" -r 'function f(){return 1;} echo f();' 2>&1 | grep -c 'RetConst')" >> "$V\"""",
    """for m in 0 B C; do echo "forme emesse, flag $m: CallBuiltinSlot $(PHPR_DUMP_OPS=1 "$T/phpr-s195-A$m" "$P/wp195-harness/s195-fetta-bc.php" 2>&1 | grep -c 'CallBuiltinSlot') MethodCallSlot $(PHPR_DUMP_OPS=1 "$T/phpr-s195-A$m" "$P/wp195-harness/s195-fetta-bc.php" 2>&1 | grep -c 'MethodCallSlot')" >> "$V"; done""")
sub("OFF=$T/phpr-s195-A0 ON=$T/phpr-s195-A1 > \"$O/catena-BC-orm-a.log\"", "OFF=$T/phpr-s195-A0 B=$T/phpr-s195-AB C=$T/phpr-s195-AC > \"$O/catena-BC-orm-a.log\"")
sub("ON=$T/phpr-s195-A1 OFF=$T/phpr-s195-A0 > \"$O/catena-BC-orm-b.log\"", "C=$T/phpr-s195-AC B=$T/phpr-s195-AB OFF=$T/phpr-s195-A0 > \"$O/catena-BC-orm-b.log\"")
sub("ORM giro spento,acceso", "ORM giro spento,B,C")
sub("ORM giro acceso,spento", "ORM giro C,B,spento")
sub("tail -3 \"$W4/s194-orm-istruzioni.out\"", "tail -5 \"$W4/s194-orm-istruzioni.out\"", 3)
sub("PIN=$T/phpr-s195-P OFF=$T/phpr-s195-A0 ON=$T/phpr-s195-A1 >", "PIN=$T/phpr-s195-P OFF=$T/phpr-s195-A0 B=$T/phpr-s195-AB C=$T/phpr-s195-AC >")
sub("WordPress pin, spento, acceso", "WordPress pin, spento, B, C")
sub("tail -5 \"$W4/s194-wp-istruzioni.out\"", "tail -8 \"$W4/s194-wp-istruzioni.out\"")
out = os.path.join(H, "s195-catena-BC.sh")
open(out, "w").write(src)
d = subprocess.run(["diff", os.path.join(H, "s195-catena-A.sh"), out], capture_output=True, text=True).stdout
open(os.path.join(H, "s195-catena-BC-copia.diff"), "w").write(d)
print("ok", len(d.splitlines()), "diff lines")
