#!/bin/bash
# s195-cicli-pin.sh — S-195, criterion s195-criterio-promozione.md p.8: the cycle gate REPEATED on the pin s191 just born (canonical
# binary), same four entries and same rule as on the candidate arm. Outcome: s195-cicli-pin.out, out/cicli-pin.done.
# Generato con assistenza AI (Claude Fable 5.2).
set -u
export PATH=/usr/bin:/bin:/usr/sbin:/sbin:/opt/homebrew/bin
P="/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust"; W="$P/wp195-harness"; W4="$P/wp194-harness"
ST="/Volumes/Extreme Pro/Claude/phpr-old-target/release"; rm -f "$W/out/cicli-pin.done"
cp "$ST/phpr-s190" /private/tmp/phpr-s195-c190 && cp "$ST/phpr-s190" /private/tmp/phpr-s195-c190b && cp "$ST/phpr-s189" /private/tmp/phpr-s195-c189 && cp "$ST/phpr-s191" /private/tmp/phpr-s195-cpin || exit 2
[ "$(shasum -a 256 /private/tmp/phpr-s195-cpin | cut -c1-16)" = cc97fe04cb00cd50 ] || exit 3
R=9 python3 "$W4/s194g-cicli.py" s195pin s190=/private/tmp/phpr-s195-c190 s190b=/private/tmp/phpr-s195-c190b s191=/private/tmp/phpr-s195-cpin s189=/private/tmp/phpr-s195-c189; rc=$?
cp "$W4/s194g-cicli-s195pin.out" "$W/s195-cicli-pin.out"; echo "$rc" > "$W/out/cicli-pin.done"
