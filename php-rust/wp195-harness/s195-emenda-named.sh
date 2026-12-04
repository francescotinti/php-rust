#!/bin/bash
# s195-emenda-named.sh — S-195: waits for the local CI to finish the tip (1ff83abe) with an empty queue, applies the declared emend
# s195-corpus-emenda-named.py on that run, replays the corpus gate on the same raw outputs. Outcome in out/emenda-named.rc (0 = the
# replayed gate is green). Launch from this folder (bash ./s195-emenda-named.sh). Generato con assistenza AI (Claude Fable 5.2).
set -u
export PATH=/usr/bin:/bin:/usr/sbin:/sbin:/opt/homebrew/bin
P="/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust"; O="$P/wp195-harness/out"; CI="/Volumes/Extreme Pro/Claude/phpr-ci"; R="$CI/out/1ff83abe11c0/corpus"
mkdir -p "$O"; rm -f "$O/emenda-named.rc" "$O/emenda-named.done"; cd "$P" || exit 2
until grep -q '^DONE 1ff83abe11c0' "$CI/CI_FEED.log" && [ -z "$(ls "$CI/queue" | grep -v '^\._')" ] && ! pgrep -x cargo > /dev/null; do sleep 30; done
python3 wp195-harness/s195-corpus-emenda-named.py > "$O/emenda-named.log" 2>&1; r=$?
if [ "$r" = 0 ]; then bash scripts/corpus-gate.sh --replay "$R/off.norm" "$R/on.norm" "$O/emenda-named-replay" >> "$O/emenda-named.log" 2>&1; r=$?; fi
echo "$r" > "$O/emenda-named.rc"; : > "$O/emenda-named.done"; exit "$r"
