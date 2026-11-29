#!/bin/bash
# s195-k-build.sh — S-195 register slice, candidate K (form B withdrawn, criterion p.19): compile check before the commit. Takes the
# measure lock itself (the local CI pauses after its current job), waits for the CI at DONE and no cargo, builds dev-release, runs the
# LOC tooth and the runtime lib tests of the slice, releases the lock. Outcome: out/k-build.out/.rc/.done.
# Generato con assistenza AI (Claude Fable 5.2).
set -u
export PATH=/usr/bin:/bin:/usr/sbin:/sbin:/opt/homebrew/bin:$HOME/.cargo/bin
P="/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust"; O="$P/wp195-harness/out"; L=/private/tmp/phpr-measure.lock
FEED="/Volumes/Extreme Pro/Claude/phpr-ci/CI_FEED.log"
V="$O/k-build.out"; : > "$V"; rm -f "$O/k-build.rc" "$O/k-build.done"; RC=0
[ -e "$L" ] && { echo "lock presente: $(cat "$L")" >> "$V"; echo 3 > "$O/k-build.rc"; touch "$O/k-build.done"; exit 3; }
echo "s195-k-build $$" > "$L"; cd "$P" || exit 2
until tail -1 "$FEED" | grep -q '^DONE' && ! pgrep -x cargo >/dev/null; do sleep 20; done
cargo build --profile dev-release > "$O/k-build.log" 2>&1; r=$?; echo "build dev-release: rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1
cargo test --profile dev-release -p php-runtime --test loc_dente >> "$O/k-build.log" 2>&1; r=$?; echo "loc_dente: rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1
cargo test --profile dev-release -p php-runtime --lib reg_slice >> "$O/k-build.log" 2>&1; r=$?; echo "denti reg_slice: rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1
D="$HOME/Claude/phpr-target/dev-output/dev-release/phpr"
for m in 0 C; do PHPR_REG_SLICE=$m "$D" "$P/wp195-harness/s195-fetta-bc.php" > "/private/tmp/k-bc-$m.out" 2>/dev/null; done
/opt/homebrew/opt/php/bin/php "$P/wp195-harness/s195-fetta-bc.php" 2>/dev/null | diff - /private/tmp/k-bc-0.out > /private/tmp/k-bc-0.diff; diff -q /private/tmp/k-bc-0.diff "$P/wp195-harness/s195-fetta-bc.expected-diff" >/dev/null; r=$?; echo "dente di comportamento, flag spento == atteso: rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1
cmp -s /private/tmp/k-bc-0.out /private/tmp/k-bc-C.out; r=$?; echo "dente di comportamento, C == spento: rc=$r" >> "$V"; [ "$r" = 0 ] || RC=1
[ "$(cat "$L" 2>/dev/null)" = "s195-k-build $$" ] && rm -f "$L"
echo "esito rc=$RC $(date '+%F %T')" >> "$V"; echo "$RC" > "$O/k-build.rc"; touch "$O/k-build.done"; exit "$RC"
