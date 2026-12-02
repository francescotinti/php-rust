#!/bin/bash
# s195-catena-self.sh — S-195, cost of `self` as an enforced type (criterion s195-criterio-self.md p.4): instructions on the whole
# workloads, source of the previous commit (B) against the candidate (A), same run. ADAPTED from s195-catena-K.sh: no acceptance step
# (done before the commit, tag s195self), no flag wrappers, two arms only; kept as they are: the wait for the local CI to drain, the
# measure lock, the ORM count REPS=2 in both orders, the idle-machine wait, the two mirrored WordPress rounds with a discarded warm-up leg.
# Launch from this folder (bash ./s195-catena-self.sh). Do not push while it runs. Generato con assistenza AI (Claude Fable 5.2).
set -u
export PATH=/usr/bin:/bin:/usr/sbin:/sbin:/opt/homebrew/bin:$HOME/.cargo/bin
P="/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust"; O="$P/wp195-harness/out"; W4="$P/wp194-harness"; T=/private/tmp
B=c0c19492908c930767b83d5f5502f17296513200; A=8790a02a8f0cc1615401a7227a833f1595db41b5
V="$O/catena-self.out"; mkdir -p "$O"; : > "$V"; rm -f "$O/catena-self.rc" "$O/catena-self.done"; RC=0
cd "$P" || exit 2
FEED="/Volumes/Extreme Pro/Claude/phpr-ci/CI_FEED.log"; Q="/Volumes/Extreme Pro/Claude/phpr-ci/queue"; LOCK=/private/tmp/phpr-measure.lock
until [ ! -e "$LOCK" ] && [ -z "$(ls "$Q" | grep -v '^\._')" ] && tail -1 "$FEED" | grep -q '^DONE' && ! pgrep -x cargo > /dev/null; do sleep 60; done
echo "s195-catena-self $$" > "$LOCK"; echo "coda CI vuota, lock preso $(date '+%F %T'); Data libera $(df -g /System/Volumes/Data | awk 'NR==2{print $4}')G" >> "$V"
REPS=2 python3 "$W4/s194-orm-istruzioni.py" B=$B A=$A > "$O/catena-self-orm-a.log" 2>&1; r=$?
echo "ORM giro B,A (costruiti dai commit): rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1; tail -5 "$W4/s194-orm-istruzioni.out" >> "$V"
cp "$W4/out/phpr-orm-istr-A" "$T/phpr-s195self-A" && cp "$W4/out/phpr-orm-istr-B" "$T/phpr-s195self-B" || { rm -f "$LOCK"; echo 2 > "$O/catena-self.rc"; exit 2; }
echo "hash B $(shasum -a 256 "$T/phpr-s195self-B" | cut -c1-16) A $(shasum -a 256 "$T/phpr-s195self-A" | cut -c1-16)" >> "$V"
REPS=2 python3 "$W4/s194-orm-istruzioni.py" A=$T/phpr-s195self-A B=$T/phpr-s195self-B > "$O/catena-self-orm-b.log" 2>&1; r=$?
echo "ORM giro A,B: rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1; tail -5 "$W4/s194-orm-istruzioni.out" >> "$V"
calm=0
while [ "$calm" -lt 5 ]; do
  load=$(/usr/sbin/sysctl -n vm.loadavg | /usr/bin/awk '{print $2}')
  if ! /usr/bin/pgrep -x cargo > /dev/null && ! /usr/bin/pgrep -x rustc > /dev/null && [ "$(echo "$load < 3" | /usr/bin/bc)" = 1 ]; then calm=$((calm + 1)); else calm=0; fi
  echo "$(date '+%T') load=$load calm=$calm" > "$O/catena-self.attesa"
  [ "$calm" -lt 5 ] && sleep 60
done
echo "macchina ferma $(date '+%F %T') load=$load" >> "$V"
python3 "$W4/s194-wp-istruzioni.py" W=$T/phpr-s195self-B B=$T/phpr-s195self-B A=$T/phpr-s195self-A > "$O/catena-self-wp-a.log" 2>&1; r=$?
echo "WordPress giro W,B,A: rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1; tail -6 "$W4/s194-wp-istruzioni.out" >> "$V"
python3 "$W4/s194-wp-istruzioni.py" W=$T/phpr-s195self-B A=$T/phpr-s195self-A B=$T/phpr-s195self-B > "$O/catena-self-wp-b.log" 2>&1; r=$?
echo "WordPress giro W,A,B: rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1; tail -6 "$W4/s194-wp-istruzioni.out" >> "$V"
rm -f "$LOCK"
echo "esito rc=$RC $(date '+%F %T')" >> "$V"; echo "$RC" > "$O/catena-self.rc"; : > "$O/catena-self.done"; exit "$RC"
