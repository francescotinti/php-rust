#!/bin/bash
# s195-catena-A.sh — S-195 register slice, form A = 8271e07d (criterion s195-criterio-fetta-registri.md p.4, p.8, p.12):
# (1) acceptance with the flag off (default) s195A, (2) acceptance with PHPR_REG_SLICE=1 exported s195Aon, (3) ORM instructions pin source
# (abcbfd90) against the candidate at its default (cost of HAVING the forms), (4) ORM candidate off/on alternated on wrappers that fix the
# flag (paths without spaces), (5) WordPress pin source, off, on. Outcome: out/catena-A.out, .rc, .done.
# Generato con assistenza AI (Claude Fable 5.2).
set -u
export PATH=/usr/bin:/bin:/usr/sbin:/sbin:/opt/homebrew/bin:$HOME/.cargo/bin
P="/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust"; O="$P/wp195-harness/out"; W4="$P/wp194-harness"; T=/private/tmp
PINSRC=abcbfd9010e12079030856bca3750fec18e5f619; A=8271e07dab8ef43e3aeb796586407024b81d0956
V="$O/catena-A.out"; : > "$V"; rm -f "$O/catena-A.rc" "$O/catena-A.done"; RC=0
cd "$P" || exit 2
bash "$P/wp192-harness/s192-accettazione.sh" s195A > "$O/catena-A-acc.log" 2>&1; r=$?
echo "accettazione s195A (flag spento): rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1
PHPR_REG_SLICE=1 bash "$P/wp192-harness/s192-accettazione.sh" s195Aon > "$O/catena-A-acc-on.log" 2>&1; r=$?
echo "accettazione s195Aon (PHPR_REG_SLICE=1): rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1
REPS=2 python3 "$W4/s194-orm-istruzioni.py" PIN=$PINSRC A=$A > "$O/catena-A-orm-pin.log" 2>&1; r=$?
echo "ORM sorgente del pin contro candidato (default): rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1; tail -3 "$W4/s194-orm-istruzioni.out" >> "$V"
cp "$W4/out/phpr-orm-istr-A" "$T/phpr-s195-A" && cp "$W4/out/phpr-orm-istr-PIN" "$T/phpr-s195-P" || exit 2
for m in 0 1; do printf '#!/bin/sh\nPHPR_REG_SLICE=%s exec %s/phpr-s195-A "$@"\n' "$m" "$T" > "$T/phpr-s195-A$m"; chmod +x "$T/phpr-s195-A$m"; done
echo "forme emesse: spento $(PHPR_DUMP_OPS=1 "$T/phpr-s195-A0" -r 'function f(){return 1;} echo f();' 2>&1 | grep -c 'RetConst') acceso $(PHPR_DUMP_OPS=1 "$T/phpr-s195-A1" -r 'function f(){return 1;} echo f();' 2>&1 | grep -c 'RetConst')" >> "$V"
REPS=2 python3 "$W4/s194-orm-istruzioni.py" OFF=$T/phpr-s195-A0 ON=$T/phpr-s195-A1 > "$O/catena-A-orm-a.log" 2>&1; r=$?
echo "ORM giro spento,acceso: rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1; tail -3 "$W4/s194-orm-istruzioni.out" >> "$V"
REPS=2 python3 "$W4/s194-orm-istruzioni.py" ON=$T/phpr-s195-A1 OFF=$T/phpr-s195-A0 > "$O/catena-A-orm-b.log" 2>&1; r=$?
echo "ORM giro acceso,spento: rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1; tail -3 "$W4/s194-orm-istruzioni.out" >> "$V"
python3 "$W4/s194-wp-istruzioni.py" PIN=$T/phpr-s195-P OFF=$T/phpr-s195-A0 ON=$T/phpr-s195-A1 > "$O/catena-A-wp.log" 2>&1; r=$?
echo "WordPress pin, spento, acceso: rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1; tail -5 "$W4/s194-wp-istruzioni.out" >> "$V"
echo "esito rc=$RC $(date '+%F %T')" >> "$V"; echo "$RC" > "$O/catena-A.rc"; : > "$O/catena-A.done"; exit "$RC"
