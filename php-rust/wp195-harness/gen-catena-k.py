#!/usr/bin/env python3
"""Generates s195-catena-K.sh as a declared copy of s195-catena-BC.sh (S-195 register slice, counter-probe without form B, criterion p.19).
Every substitution asserts how many times its anchor occurs. The manifest s195-catena-K-copia.diff is written next to it.
Generato con assistenza AI (Claude Fable 5.2)."""
import os, subprocess, sys
H = os.path.dirname(os.path.abspath(__file__))
src = open(os.path.join(H, "s195-catena-BC.sh")).read()
def sub(old, new, n=1):
    global src
    assert src.count(old) == n, (old, src.count(old))
    src = src.replace(old, new)
CAND = sys.argv[1]
assert len(CAND) == 40
sub("""# s195-catena-BC.sh — S-195 register slice, forms B and C = 54321342 (criterion s195-criterio-fetta-registri.md p.15-16). DECLARED COPY of
# s195-catena-BC.sh (gen-catena-bc.py, manifest s195-catena-BC-copia.diff). Adaptations only: the candidate commit; tags s195BC / s195BCon and
# PHPR_REG_SLICE=BC for the second acceptance; three wrappers (flag 0, B, C) instead of two; the emitted forms counted on the behaviour
# tooth; the ORM rounds and the WordPress run carry the arms off, B, C. Instructions only: the machine is shared, cycles are not read.
""", """# s195-catena-K.sh — S-195 register slice, counter-probe K = %s: the tree WITHOUT form B (criterion s195-criterio-fetta-registri.md p.19).
# DECLARED COPY of s195-catena-@@.sh (gen-catena-k.py, manifest s195-catena-K-copia.diff). Adaptations only: the candidate commit; tags
# s195K / s195Kon and PHPR_REG_SLICE=C; two wrappers (flag 0, C); no B arm anywhere; at the start it waits WITHOUT a limit for the local CI
# to drain (queue empty, DONE, no cargo) and takes the measure lock itself; the single WordPress run is replaced by the idle-machine wait
# and the two mirrored rounds with a discarded warm-up leg of s195-lancio-bc-fermo.sh (W pin off C, W C off pin); the lock is released at
# the end. Do not push while it runs.
""" % CAND[:8])
sub("A=54321342cbbbc644d1f5034a9c058f951f986526", "A=" + CAND)
sub("catena-BC", "catena-K", src.count("catena-BC"))
sub("s195-catena-@@.sh", "s195-catena-BC.sh")
sub('cd "$P" || exit 2\n', """cd "$P" || exit 2
FEED="/Volumes/Extreme Pro/Claude/phpr-ci/CI_FEED.log"; Q="/Volumes/Extreme Pro/Claude/phpr-ci/queue"; LOCK=/private/tmp/phpr-measure.lock
until [ ! -e "$LOCK" ] && [ -z "$(ls "$Q" | grep -v '^\\._')" ] && tail -1 "$FEED" | grep -q '^DONE' && ! pgrep -x cargo > /dev/null; do sleep 60; done
echo "s195-catena-K $$" > "$LOCK"; echo "coda CI vuota, lock preso $(date '+%F %T')" >> "$V"
""")
sub('accettazione.sh" s195BC >', 'accettazione.sh" s195K >')
sub("accettazione s195BC (flag spento)", "accettazione s195K (flag spento)")
sub("PHPR_REG_SLICE=BC bash", "PHPR_REG_SLICE=C bash")
sub("s195BCon >", "s195Kon >")
sub("accettazione s195BCon (PHPR_REG_SLICE=BC)", "accettazione s195Kon (PHPR_REG_SLICE=C)")
sub("for m in 0 B C; do", "for m in 0 C; do", 2)
sub('OFF=$T/phpr-s195-A0 B=$T/phpr-s195-AB C=$T/phpr-s195-AC > "$O/catena-K-orm-a.log"', 'OFF=$T/phpr-s195-A0 C=$T/phpr-s195-AC > "$O/catena-K-orm-a.log"')
sub('C=$T/phpr-s195-AC B=$T/phpr-s195-AB OFF=$T/phpr-s195-A0 > "$O/catena-K-orm-b.log"', 'C=$T/phpr-s195-AC OFF=$T/phpr-s195-A0 > "$O/catena-K-orm-b.log"')
sub("ORM giro spento,B,C", "ORM giro spento,C")
sub("ORM giro C,B,spento", "ORM giro C,spento")
sub("""python3 "$W4/s194-wp-istruzioni.py" PIN=$T/phpr-s195-P OFF=$T/phpr-s195-A0 B=$T/phpr-s195-AB C=$T/phpr-s195-AC > "$O/catena-K-wp.log" 2>&1; r=$?
echo "WordPress pin, spento, B, C: rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1; tail -8 "$W4/s194-wp-istruzioni.out" >> "$V"
""", """calm=0
while [ "$calm" -lt 5 ]; do
  load=$(/usr/sbin/sysctl -n vm.loadavg | /usr/bin/awk '{print $2}')
  if ! /usr/bin/pgrep -x cargo > /dev/null && ! /usr/bin/pgrep -x rustc > /dev/null && [ "$(echo "$load < 3" | /usr/bin/bc)" = 1 ]; then calm=$((calm + 1)); else calm=0; fi
  echo "$(date '+%T') load=$load calm=$calm" > "$O/catena-K.attesa"
  [ "$calm" -lt 5 ] && sleep 60
done
echo "macchina ferma $(date '+%F %T') load=$load" >> "$V"
python3 "$W4/s194-wp-istruzioni.py" W=$T/phpr-s195-P PIN=$T/phpr-s195-P OFF=$T/phpr-s195-A0 C=$T/phpr-s195-AC > "$O/catena-K-wp-a.log" 2>&1; r=$?
echo "WordPress giro W,pin,spento,C: rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1; tail -7 "$W4/s194-wp-istruzioni.out" >> "$V"
python3 "$W4/s194-wp-istruzioni.py" W=$T/phpr-s195-P C=$T/phpr-s195-AC OFF=$T/phpr-s195-A0 PIN=$T/phpr-s195-P > "$O/catena-K-wp-b.log" 2>&1; r=$?
echo "WordPress giro W,C,spento,pin: rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1; tail -7 "$W4/s194-wp-istruzioni.out" >> "$V"
rm -f "$LOCK"
""")
sub('"$T/phpr-s195-P" || exit 2\n', '"$T/phpr-s195-P" || { rm -f "$LOCK"; exit 2; }\n')
assert "s195-AB" not in src and "$this" not in src
out = os.path.join(H, "s195-catena-K.sh")
open(out, "w").write(src)
d = subprocess.run(["diff", os.path.join(H, "s195-catena-BC.sh"), out], capture_output=True, text=True).stdout
open(os.path.join(H, "s195-catena-K-copia.diff"), "w").write(d)
print("ok", len(d.splitlines()), "diff lines")
