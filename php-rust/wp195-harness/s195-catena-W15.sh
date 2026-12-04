#!/bin/bash
# s195-catena-W.sh — S-195, promotion c (criterion s195-criterio-promozione-c.md p.6-7): acceptance s195w, then the instruction count
# of the strict-union widening, commit before the cure (B) against the commit of the cure (A). DECLARED COPY of s195-catena-W15.sh
# (generator gen-catena-W-s195.py, manifest s195-catena-W-copia.diff). Previous header below.
# s195-catena-W15.sh — S-195, RECOUNT of `self` restricted to parameters and properties (criterion s195-criterio-self.md p.6-7); copy of
# s195-catena-self.sh, only the candidate commit and the file names change (manifest s195-catena-W15-copia.diff): instructions on the whole
# workloads, source of the previous commit (B) against the candidate (A), same run. ADAPTED from s195-catena-K.sh: no acceptance step
# (done before the commit, tag s195self), no flag wrappers, two arms only; kept as they are: the wait for the local CI to drain, the
# measure lock, the ORM count REPS=2 in both orders, the idle-machine wait, the two mirrored WordPress rounds with a discarded warm-up leg.
# Launch from this folder (bash ./s195-catena-W15.sh). Do not push while it runs. Generato con assistenza AI (Claude Fable 5.2).
set -u
export PATH=/usr/bin:/bin:/usr/sbin:/sbin:/opt/homebrew/bin:$HOME/.cargo/bin
P="/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust"; O="$P/wp195-harness/out"; W4="$P/wp194-harness"; T=/private/tmp
B=f9ccc80233944e644c8121a5120797f723fde34e; A=69b05180a85b1377136012a19d140c70e9b5dcbb
V="$O/catena-W15.out"; mkdir -p "$O"; : > "$V"; rm -f "$O/catena-W15.rc" "$O/catena-W15.done"; RC=0
cd "$P" || exit 2
FEED="/Volumes/Extreme Pro/Claude/phpr-ci/CI_FEED.log"; Q="/Volumes/Extreme Pro/Claude/phpr-ci/queue"; LOCK=/private/tmp/phpr-measure.lock
until [ ! -e "$LOCK" ] && [ -z "$(ls "$Q" | grep -v '^\._')" ] && tail -1 "$FEED" | grep -q '^DONE' && ! pgrep -x cargo > /dev/null; do sleep 60; done
echo "s195-catena-W15 $$" > "$LOCK"; echo "coda CI vuota, lock preso $(date '+%F %T'); Data libera $(df -g /System/Volumes/Data | awk 'NR==2{print $4}')G" >> "$V"
bash "$P/wp192-harness/s192-accettazione.sh" s195w15 > "$O/catena-W-acc.log" 2>&1; r=$?
echo "accettazione s195w15: rc=$r" >> "$V"; cat "$P/wp192-harness/out/accettazione-s195w15.out" >> "$V"; [ "$r" = 0 ] || { rm -f "$LOCK"; echo 1 > "$O/catena-W15.rc"; : > "$O/catena-W15.done"; exit 1; }
REPS=2 python3 "$W4/s194-orm-istruzioni.py" B=$B A=$A > "$O/catena-W15-orm-a.log" 2>&1; r=$?
echo "ORM giro B,A (costruiti dai commit): rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1; tail -5 "$W4/s194-orm-istruzioni.out" >> "$V"
cp "$W4/out/phpr-orm-istr-A" "$T/phpr-s195W15-A" && cp "$W4/out/phpr-orm-istr-B" "$T/phpr-s195W15-B" || { rm -f "$LOCK"; echo 2 > "$O/catena-W15.rc"; exit 2; }
echo "hash B $(shasum -a 256 "$T/phpr-s195W15-B" | cut -c1-16) A $(shasum -a 256 "$T/phpr-s195W15-A" | cut -c1-16)" >> "$V"
REPS=2 python3 "$W4/s194-orm-istruzioni.py" A=$T/phpr-s195W15-A B=$T/phpr-s195W15-B > "$O/catena-W15-orm-b.log" 2>&1; r=$?
echo "ORM giro A,B: rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1; tail -5 "$W4/s194-orm-istruzioni.out" >> "$V"
calm=0
while [ "$calm" -lt 5 ]; do
  load=$(/usr/sbin/sysctl -n vm.loadavg | /usr/bin/awk '{print $2}')
  if ! /usr/bin/pgrep -x cargo > /dev/null && ! /usr/bin/pgrep -x rustc > /dev/null && [ "$(echo "$load < 3" | /usr/bin/bc)" = 1 ]; then calm=$((calm + 1)); else calm=0; fi
  echo "$(date '+%T') load=$load calm=$calm" > "$O/catena-W15.attesa"
  [ "$calm" -lt 5 ] && sleep 60
done
echo "macchina ferma $(date '+%F %T') load=$load" >> "$V"
python3 "$W4/s194-wp-istruzioni.py" W=$T/phpr-s195W15-B B=$T/phpr-s195W15-B A=$T/phpr-s195W15-A > "$O/catena-W15-wp-a.log" 2>&1; r=$?
echo "WordPress giro W,B,A: rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1; tail -6 "$W4/s194-wp-istruzioni.out" >> "$V"
python3 "$W4/s194-wp-istruzioni.py" W=$T/phpr-s195W15-B A=$T/phpr-s195W15-A B=$T/phpr-s195W15-B > "$O/catena-W15-wp-b.log" 2>&1; r=$?
echo "WordPress giro W,A,B: rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1; tail -6 "$W4/s194-wp-istruzioni.out" >> "$V"
rm -f "$LOCK"
echo "esito rc=$RC $(date '+%F %T')" >> "$V"; echo "$RC" > "$O/catena-W15.rc"; : > "$O/catena-W15.done"; exit "$RC"
