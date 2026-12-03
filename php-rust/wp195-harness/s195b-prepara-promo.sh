#!/bin/bash
# s195b-prepara-promo.sh — S-195 promotion b, criterion s195-criterio-promozione-b.md p.5/p.7/p.8, everything that needs no disk: (1) candidate
# arm copied to out/phpr-cand, (2) chain generated, (3) dry run of the fixture gates, (4) cycle gate on mcalls-dq (s194g-cicli.py, R=9):
# stash s191, a second COPY of s191 (A-A round), candidate, stash s190. Adapted from s195-prepara-promo.sh (names, arm, references; the
# disk threshold is the generator's second argument). Outcome: out/prepara-promo-b.out, .rc, .done. Generato con assistenza AI (Claude Fable 5.2).
set -u
export PATH=/usr/bin:/bin:/usr/sbin:/sbin:/opt/homebrew/bin
P="/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust"; W="$P/wp195-harness"; W4="$P/wp194-harness"; O="$W/out"
ST="/Volumes/Extreme Pro/Claude/phpr-old-target/release"; DISK="${DISK:-10}"
V="$O/prepara-promo-b.out"; : > "$V"; rm -f "$O/prepara-promo-b.rc" "$O/prepara-promo-b.done"; RC=0
cd "$P" || exit 2
cp "$W4/out/phpr-orm-istr-A" "$O/phpr-cand" || exit 2
h=$(shasum -a 256 "$O/phpr-cand" | cut -c1-16); echo "candidato $h" >> "$V"; [ "$h" = b76c4f8a57048f51 ] || { echo "candidato != b76c4f8a57048f51" >> "$V"; RC=1; }
python3 "$W/gen-promozione-s195b.py" ca277fed "$DISK" "$@" >> "$V" 2>&1 || RC=1
bash -n "$W/s195b-promozione.sh" && bash -n "$W/s195b-lancio-promo.sh" && bash -n "$W/s195b-dryrun.sh" || RC=1
bash "$W/s195b-dryrun.sh"; echo "prova a secco: gate che mordono = $(cat "$O/dryrun-b.rc")" >> "$V"; [ "$(cat "$O/dryrun-b.rc")" = 0 ] || RC=1
grep "MORDE" "$O/dryrun-b.out" | cut -c1-200 >> "$V"
cp "$ST/phpr-s191" /private/tmp/phpr-s195b-c191 && cp "$ST/phpr-s191" /private/tmp/phpr-s195b-c191b && cp "$ST/phpr-s190" /private/tmp/phpr-s195b-c190 && cp "$O/phpr-cand" /private/tmp/phpr-s195b-ccand || exit 2
R=9 python3 "$W4/s194g-cicli.py" s195bpromo s191=/private/tmp/phpr-s195b-c191 s191b=/private/tmp/phpr-s195b-c191b cand=/private/tmp/phpr-s195b-ccand s190=/private/tmp/phpr-s195b-c190 >> "$V" 2>&1 || RC=1
cp "$W4/s194g-cicli-s195bpromo.out" "$W/s195b-cicli-promo.out" && cat "$W/s195b-cicli-promo.out" >> "$V"
echo "esito rc=$RC $(date '+%F %T')" >> "$V"; echo "$RC" > "$O/prepara-promo-b.rc"; : > "$O/prepara-promo-b.done"; exit "$RC"
