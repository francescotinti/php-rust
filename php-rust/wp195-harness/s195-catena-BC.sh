#!/bin/bash
# s195-catena-BC.sh — S-195 register slice, forms B and C = 54321342 (criterion s195-criterio-fetta-registri.md p.15-16). DECLARED COPY of
# s195-catena-BC.sh (gen-catena-bc.py, manifest s195-catena-BC-copia.diff). Adaptations only: the candidate commit; tags s195BC / s195BCon and
# PHPR_REG_SLICE=BC for the second acceptance; three wrappers (flag 0, B, C) instead of two; the emitted forms counted on the behaviour
# tooth; the ORM rounds and the WordPress run carry the arms off, B, C. Instructions only: the machine is shared, cycles are not read.
# Generato con assistenza AI (Claude Fable 5.2).
set -u
export PATH=/usr/bin:/bin:/usr/sbin:/sbin:/opt/homebrew/bin:$HOME/.cargo/bin
P="/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust"; O="$P/wp195-harness/out"; W4="$P/wp194-harness"; T=/private/tmp
PINSRC=abcbfd9010e12079030856bca3750fec18e5f619; A=54321342cbbbc644d1f5034a9c058f951f986526
V="$O/catena-BC.out"; : > "$V"; rm -f "$O/catena-BC.rc" "$O/catena-BC.done"; RC=0
cd "$P" || exit 2
bash "$P/wp192-harness/s192-accettazione.sh" s195BC > "$O/catena-BC-acc.log" 2>&1; r=$?
echo "accettazione s195BC (flag spento): rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1
PHPR_REG_SLICE=BC bash "$P/wp192-harness/s192-accettazione.sh" s195BCon > "$O/catena-BC-acc-on.log" 2>&1; r=$?
echo "accettazione s195BCon (PHPR_REG_SLICE=BC): rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1
REPS=2 python3 "$W4/s194-orm-istruzioni.py" PIN=$PINSRC A=$A > "$O/catena-BC-orm-pin.log" 2>&1; r=$?
echo "ORM sorgente del pin contro candidato (default): rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1; tail -5 "$W4/s194-orm-istruzioni.out" >> "$V"
cp "$W4/out/phpr-orm-istr-A" "$T/phpr-s195-A" && cp "$W4/out/phpr-orm-istr-PIN" "$T/phpr-s195-P" || exit 2
for m in 0 B C; do printf '#!/bin/sh\nPHPR_REG_SLICE=%s exec %s/phpr-s195-A "$@"\n' "$m" "$T" > "$T/phpr-s195-A$m"; chmod +x "$T/phpr-s195-A$m"; done
for m in 0 B C; do echo "forme emesse, flag $m: CallBuiltinSlot $(PHPR_DUMP_OPS=1 "$T/phpr-s195-A$m" "$P/wp195-harness/s195-fetta-bc.php" 2>&1 | grep -c 'CallBuiltinSlot') MethodCallSlot $(PHPR_DUMP_OPS=1 "$T/phpr-s195-A$m" "$P/wp195-harness/s195-fetta-bc.php" 2>&1 | grep -c 'MethodCallSlot')" >> "$V"; done
REPS=2 python3 "$W4/s194-orm-istruzioni.py" OFF=$T/phpr-s195-A0 B=$T/phpr-s195-AB C=$T/phpr-s195-AC > "$O/catena-BC-orm-a.log" 2>&1; r=$?
echo "ORM giro spento,B,C: rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1; tail -5 "$W4/s194-orm-istruzioni.out" >> "$V"
REPS=2 python3 "$W4/s194-orm-istruzioni.py" C=$T/phpr-s195-AC B=$T/phpr-s195-AB OFF=$T/phpr-s195-A0 > "$O/catena-BC-orm-b.log" 2>&1; r=$?
echo "ORM giro C,B,spento: rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1; tail -5 "$W4/s194-orm-istruzioni.out" >> "$V"
python3 "$W4/s194-wp-istruzioni.py" PIN=$T/phpr-s195-P OFF=$T/phpr-s195-A0 B=$T/phpr-s195-AB C=$T/phpr-s195-AC > "$O/catena-BC-wp.log" 2>&1; r=$?
echo "WordPress pin, spento, B, C: rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1; tail -8 "$W4/s194-wp-istruzioni.out" >> "$V"
echo "esito rc=$RC $(date '+%F %T')" >> "$V"; echo "$RC" > "$O/catena-BC.rc"; : > "$O/catena-BC.done"; exit "$RC"
