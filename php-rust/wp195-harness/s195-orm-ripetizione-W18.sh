#!/bin/bash
# s195-orm-ripetizione-W18.sh — S-195, criterion s195-criterio-promozione-c.md p.27-28; DECLARED COPY of s195-orm-ripetizione-W17.sh, only the chain name changes (manifest s195-orm-ripetizione-W18-copia.diff): the ORM instruction count repeated on the SAME
# two arm binaries of chain W18 (no rebuild), mirrored order, up to 6 rounds, each after an idle-machine wait. Outcomes only in
# out/orm-ripetizione-W18.out / .rc / .done. Launch from this folder. Do not push while it runs. Generato con assistenza AI (Claude Fable 5.2).
set -u
export PATH=/usr/bin:/bin:/usr/sbin:/sbin:/opt/homebrew/bin:$HOME/.cargo/bin
P="/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust"; O="$P/wp195-harness/out"; W4="$P/wp194-harness"; T=/private/tmp
V="$O/orm-ripetizione-W18.out"; mkdir -p "$O"; : > "$V"; rm -f "$O/orm-ripetizione-W18.rc" "$O/orm-ripetizione-W18.done"; RC=0
cd "$P" || exit 2
FEED="/Volumes/Extreme Pro/Claude/phpr-ci/CI_FEED.log"; LOCK=/private/tmp/phpr-measure.lock
until [ ! -e "$LOCK" ] && tail -1 "$FEED" | grep -q '^DONE' && ! pgrep -x cargo > /dev/null; do sleep 60; done
echo "s195-orm-ripetizione-W18 $$" > "$LOCK"
echo "hash B $(shasum -a 256 "$T/phpr-s195W18-B" | cut -c1-16) A $(shasum -a 256 "$T/phpr-s195W18-A" | cut -c1-16) $(date '+%F %T')" >> "$V"
for n in 1 2 3 4 5 6; do
  calm=0
  while [ "$calm" -lt 5 ]; do
    load=$(/usr/sbin/sysctl -n vm.loadavg | /usr/bin/awk '{print $2}')
    if ! /usr/bin/pgrep -x cargo > /dev/null && ! /usr/bin/pgrep -x rustc > /dev/null && [ "$(echo "$load < 3" | /usr/bin/bc)" = 1 ]; then calm=$((calm + 1)); else calm=0; fi
    [ "$calm" -lt 5 ] && sleep 60
  done
  if [ $((n % 2)) = 1 ]; then arms="B=$T/phpr-s195W18-B A=$T/phpr-s195W18-A"; else arms="A=$T/phpr-s195W18-A B=$T/phpr-s195W18-B"; fi
  REPS=2 python3 "$W4/s194-orm-istruzioni.py" $arms > "$O/orm-ripetizione-W18-$n.log" 2>&1; r=$?
  echo "giro $n ($arms) load=$load: rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1; tail -5 "$W4/s194-orm-istruzioni.out" >> "$V"
done
rm -f "$LOCK"
echo "esito rc=$RC $(date '+%F %T')" >> "$V"; echo "$RC" > "$O/orm-ripetizione-W18.rc"; : > "$O/orm-ripetizione-W18.done"; exit "$RC"
