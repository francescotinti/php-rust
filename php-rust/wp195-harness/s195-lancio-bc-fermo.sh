#!/bin/bash
# s195-lancio-bc-fermo.sh — S-195 register slice, forms B and C: the WordPress count from scratch on an idle machine
# (criterion s195-criterio-fetta-registri.md p.18, user's order of 29/11). Waits WITHOUT a limit for: the measure lock taken
# here, the local CI at DONE, no cargo and no rustc process, 1-minute load below 3, five readings in a row 60 s apart.
# Then two mirrored rounds, each with a discarded warm-up leg first: W pin off B C, and W C B off pin.
# Outcome: out/bc-fermo.out, .rc, .done. Generato con assistenza AI (Claude Fable 5.2).
set -u
export PATH=/usr/bin:/bin:/usr/sbin:/sbin:/opt/homebrew/bin
P="/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust"; O="$P/wp195-harness/out"; W4="$P/wp194-harness"; T=/private/tmp
FEED="/Volumes/Extreme Pro/Claude/phpr-ci/CI_FEED.log"; LOCK=/private/tmp/phpr-measure.lock
V="$O/bc-fermo.out"; : > "$V"; rm -f "$O/bc-fermo.rc" "$O/bc-fermo.done"; RC=0
for b in phpr-s195-P phpr-s195-A phpr-s195-A0 phpr-s195-AB phpr-s195-AC; do [ -x "$T/$b" ] || { echo "manca $T/$b" >> "$V"; echo 2 > "$O/bc-fermo.rc"; : > "$O/bc-fermo.done"; exit 2; }; done
echo "s195-bc-fermo $$" > "$LOCK"
calm=0
while [ "$calm" -lt 5 ]; do
  load=$(/usr/sbin/sysctl -n vm.loadavg | /usr/bin/awk '{print $2}')
  if /usr/bin/tail -1 "$FEED" | /usr/bin/grep -q '^DONE' && ! /usr/bin/pgrep -x cargo > /dev/null && ! /usr/bin/pgrep -x rustc > /dev/null && [ "$(echo "$load < 3" | /usr/bin/bc)" = 1 ]; then calm=$((calm + 1)); else calm=0; fi
  echo "$(date '+%T') load=$load calm=$calm" > "$O/bc-fermo.attesa"
  [ "$calm" -lt 5 ] && sleep 60
done
echo "macchina ferma $(date '+%F %T') load=$load" >> "$V"
python3 "$W4/s194-wp-istruzioni.py" W=$T/phpr-s195-P PIN=$T/phpr-s195-P OFF=$T/phpr-s195-A0 B=$T/phpr-s195-AB C=$T/phpr-s195-AC > "$O/bc-fermo-a.log" 2>&1; r=$?
echo "giro W,pin,spento,B,C: rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1; tail -8 "$W4/s194-wp-istruzioni.out" >> "$V"
python3 "$W4/s194-wp-istruzioni.py" W=$T/phpr-s195-P C=$T/phpr-s195-AC B=$T/phpr-s195-AB OFF=$T/phpr-s195-A0 PIN=$T/phpr-s195-P > "$O/bc-fermo-b.log" 2>&1; r=$?
echo "giro W,C,B,spento,pin: rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1; tail -8 "$W4/s194-wp-istruzioni.out" >> "$V"
rm -f "$LOCK"
echo "esito rc=$RC $(date '+%F %T')" >> "$V"; echo "$RC" > "$O/bc-fermo.rc"; : > "$O/bc-fermo.done"; exit "$RC"
