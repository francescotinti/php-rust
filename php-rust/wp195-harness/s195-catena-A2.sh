#!/bin/bash
# s195-catena-A2.sh — S-195 register slice, counter-test A2 = 21ce6c1d (criterion s195-criterio-fetta-registri.md p.13): the instruction
# counts of s195-catena-A.sh only (no acceptance: one attribute changed), with the pin-source binary already built by chain A.
# Declared copy of the counting part of s195-catena-A.sh (manifest s195-catena-A2-copia.diff). Outcome: out/catena-A2.out, .rc, .done.
# Generato con assistenza AI (Claude Fable 5.2).
set -u
export PATH=/usr/bin:/bin:/usr/sbin:/sbin:/opt/homebrew/bin:$HOME/.cargo/bin
P="/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust"; O="$P/wp195-harness/out"; W4="$P/wp194-harness"; T=/private/tmp
A=21ce6c1d98b27a6106515bd7de21e7af168942b8
V="$O/catena-A2.out"; : > "$V"; rm -f "$O/catena-A2.rc" "$O/catena-A2.done"; RC=0
cd "$P" || exit 2
[ -x "$T/phpr-s195-P" ] || exit 2
REPS=2 python3 "$W4/s194-orm-istruzioni.py" PIN=$T/phpr-s195-P A=$A > "$O/catena-A2-orm-pin.log" 2>&1; r=$?
echo "ORM sorgente del pin contro candidato (default): rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1; tail -3 "$W4/s194-orm-istruzioni.out" >> "$V"
cp "$W4/out/phpr-orm-istr-A" "$T/phpr-s195-A" || exit 2
for m in 0 1; do printf '#!/bin/sh\nPHPR_REG_SLICE=%s exec %s/phpr-s195-A "$@"\n' "$m" "$T" > "$T/phpr-s195-A$m"; chmod +x "$T/phpr-s195-A$m"; done
echo "forme emesse: spento $(PHPR_DUMP_OPS=1 "$T/phpr-s195-A0" -r 'function f(){return 1;} echo f();' 2>&1 | grep -c 'RetConst') acceso $(PHPR_DUMP_OPS=1 "$T/phpr-s195-A1" -r 'function f(){return 1;} echo f();' 2>&1 | grep -c 'RetConst')" >> "$V"
REPS=2 python3 "$W4/s194-orm-istruzioni.py" OFF=$T/phpr-s195-A0 ON=$T/phpr-s195-A1 > "$O/catena-A2-orm-a.log" 2>&1; r=$?
echo "ORM giro spento,acceso: rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1; tail -3 "$W4/s194-orm-istruzioni.out" >> "$V"
REPS=2 python3 "$W4/s194-orm-istruzioni.py" ON=$T/phpr-s195-A1 OFF=$T/phpr-s195-A0 > "$O/catena-A2-orm-b.log" 2>&1; r=$?
echo "ORM giro acceso,spento: rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1; tail -3 "$W4/s194-orm-istruzioni.out" >> "$V"
python3 "$W4/s194-wp-istruzioni.py" PIN=$T/phpr-s195-P OFF=$T/phpr-s195-A0 ON=$T/phpr-s195-A1 > "$O/catena-A2-wp.log" 2>&1; r=$?
echo "WordPress pin, spento, acceso: rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1; tail -5 "$W4/s194-wp-istruzioni.out" >> "$V"
echo "esito rc=$RC $(date '+%F %T')" >> "$V"; echo "$RC" > "$O/catena-A2.rc"; : > "$O/catena-A2.done"; exit "$RC"
