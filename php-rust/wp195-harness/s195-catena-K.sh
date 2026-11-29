#!/bin/bash
# s195-catena-K.sh — S-195 register slice, counter-probe K = 7cfbf9aa: the tree WITHOUT form B (criterion s195-criterio-fetta-registri.md p.19).
# DECLARED COPY of s195-catena-BC.sh (gen-catena-k.py, manifest s195-catena-K-copia.diff). Adaptations only: the candidate commit; tags
# s195K / s195Kon and PHPR_REG_SLICE=C; two wrappers (flag 0, C); no B arm anywhere; at the start it waits WITHOUT a limit for the local CI
# to drain (queue empty, DONE, no cargo) and takes the measure lock itself; the single WordPress run is replaced by the idle-machine wait
# and the two mirrored rounds with a discarded warm-up leg of s195-lancio-bc-fermo.sh (W pin off C, W C off pin); the lock is released at
# the end. Do not push while it runs.
# Generato con assistenza AI (Claude Fable 5.2).
set -u
export PATH=/usr/bin:/bin:/usr/sbin:/sbin:/opt/homebrew/bin:$HOME/.cargo/bin
P="/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust"; O="$P/wp195-harness/out"; W4="$P/wp194-harness"; T=/private/tmp
PINSRC=abcbfd9010e12079030856bca3750fec18e5f619; A=7cfbf9aa855f0e957de1adcf9329b509dcc8850a
V="$O/catena-K.out"; : > "$V"; rm -f "$O/catena-K.rc" "$O/catena-K.done"; RC=0
cd "$P" || exit 2
FEED="/Volumes/Extreme Pro/Claude/phpr-ci/CI_FEED.log"; Q="/Volumes/Extreme Pro/Claude/phpr-ci/queue"; LOCK=/private/tmp/phpr-measure.lock
until [ ! -e "$LOCK" ] && [ -z "$(ls "$Q" | grep -v '^\._')" ] && tail -1 "$FEED" | grep -q '^DONE' && ! pgrep -x cargo > /dev/null; do sleep 60; done
echo "s195-catena-K $$" > "$LOCK"; echo "coda CI vuota, lock preso $(date '+%F %T')" >> "$V"
bash "$P/wp192-harness/s192-accettazione.sh" s195K > "$O/catena-K-acc.log" 2>&1; r=$?
echo "accettazione s195K (flag spento): rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1
PHPR_REG_SLICE=C bash "$P/wp192-harness/s192-accettazione.sh" s195Kon > "$O/catena-K-acc-on.log" 2>&1; r=$?
echo "accettazione s195Kon (PHPR_REG_SLICE=C): rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1
REPS=2 python3 "$W4/s194-orm-istruzioni.py" PIN=$PINSRC A=$A > "$O/catena-K-orm-pin.log" 2>&1; r=$?
echo "ORM sorgente del pin contro candidato (default): rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1; tail -5 "$W4/s194-orm-istruzioni.out" >> "$V"
cp "$W4/out/phpr-orm-istr-A" "$T/phpr-s195-A" && cp "$W4/out/phpr-orm-istr-PIN" "$T/phpr-s195-P" || { rm -f "$LOCK"; exit 2; }
for m in 0 C; do printf '#!/bin/sh\nPHPR_REG_SLICE=%s exec %s/phpr-s195-A "$@"\n' "$m" "$T" > "$T/phpr-s195-A$m"; chmod +x "$T/phpr-s195-A$m"; done
for m in 0 C; do echo "forme emesse, flag $m: CallBuiltinSlot $(PHPR_DUMP_OPS=1 "$T/phpr-s195-A$m" "$P/wp195-harness/s195-fetta-bc.php" 2>&1 | grep -c 'CallBuiltinSlot') MethodCallSlot $(PHPR_DUMP_OPS=1 "$T/phpr-s195-A$m" "$P/wp195-harness/s195-fetta-bc.php" 2>&1 | grep -c 'MethodCallSlot')" >> "$V"; done
REPS=2 python3 "$W4/s194-orm-istruzioni.py" OFF=$T/phpr-s195-A0 C=$T/phpr-s195-AC > "$O/catena-K-orm-a.log" 2>&1; r=$?
echo "ORM giro spento,C: rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1; tail -5 "$W4/s194-orm-istruzioni.out" >> "$V"
REPS=2 python3 "$W4/s194-orm-istruzioni.py" C=$T/phpr-s195-AC OFF=$T/phpr-s195-A0 > "$O/catena-K-orm-b.log" 2>&1; r=$?
echo "ORM giro C,spento: rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1; tail -5 "$W4/s194-orm-istruzioni.out" >> "$V"
calm=0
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
echo "esito rc=$RC $(date '+%F %T')" >> "$V"; echo "$RC" > "$O/catena-K.rc"; : > "$O/catena-K.done"; exit "$RC"
