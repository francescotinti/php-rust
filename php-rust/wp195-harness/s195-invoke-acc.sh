#!/bin/bash
# s195-invoke-acc.sh — S-195: acceptance of the `$closure->__invoke()` fix (tag s195inv). Takes the measure lock itself (the local CI
# pauses after its current job), runs wp192-harness/s192-accettazione.sh, then diffs the dev-release binary against the oracle on the
# probe, and releases the lock. Outcome: out/invoke-acc.out/.rc/.done. Generato con assistenza AI (Claude Fable 5.2).
set -u
export PATH=/usr/bin:/bin:/usr/sbin:/sbin:/opt/homebrew/bin:$HOME/.cargo/bin
P="/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust"; O="$P/wp195-harness/out"; L=/private/tmp/phpr-measure.lock
V="$O/invoke-acc.out"; : > "$V"; rm -f "$O/invoke-acc.rc" "$O/invoke-acc.done"; RC=0
[ -e "$L" ] && { echo "lock presente: $(cat "$L")" >> "$V"; echo 3 > "$O/invoke-acc.rc"; touch "$O/invoke-acc.done"; exit 3; }
echo "s195-invoke-acc $$" > "$L"
bash "$P/wp192-harness/s192-accettazione.sh" s195inv > "$O/invoke-acc.log" 2>&1; r=$?
echo "accettazione s195inv: rc=$r" >> "$V"; cat "$P/wp192-harness/out/accettazione-s195inv.out" >> "$V"; [ "$r" = 0 ] || RC=1
D="$HOME/Claude/phpr-target/dev-output/dev-release/phpr"
/opt/homebrew/opt/php/bin/php /private/tmp/inv.php > /private/tmp/inv.o 2>&1; "$D" /private/tmp/inv.php > /private/tmp/inv.d 2>&1
if cmp -s /private/tmp/inv.o /private/tmp/inv.d; then echo "sonda contro oracle: IDENTICA" >> "$V"; else echo "sonda contro oracle: DIVERSA" >> "$V"; diff /private/tmp/inv.o /private/tmp/inv.d >> "$V"; RC=1; fi
[ "$(cat "$L" 2>/dev/null)" = "s195-invoke-acc $$" ] && rm -f "$L"
echo "esito rc=$RC $(date '+%F %T')" >> "$V"; echo "$RC" > "$O/invoke-acc.rc"; touch "$O/invoke-acc.done"; exit "$RC"
