#!/bin/bash
# s195c-prepara-promo.sh — S-195 promotion c, criterion s195-criterio-promozione-c.md p.4/p.7/p.8/p.9, everything before the launch: (1) candidate
# arm (chain W8, commit of the corrected cure) copied to out/phpr-cand, (2) chain generated, (3) dry run of the fixture gates, (4) probe gate of
# REGOLE §9 against s192, s191, s190, (5) cycle gate on mcalls-dq (R=9): stash s192, a second COPY of s192 (A-A), candidate, stash s191.
# Adapted from s195b-prepara-promo.sh (names, arm, references, the probe gate added). Outcome: out/prepara-promo-c.out, .rc, .done.
# Generato con assistenza AI (Claude Fable 5.2).
set -u
export PATH=/usr/bin:/bin:/usr/sbin:/sbin:/opt/homebrew/bin
P="/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust"; W="$P/wp195-harness"; W4="$P/wp194-harness"; O="$W/out"
ST="/Volumes/Extreme Pro/Claude/phpr-old-target/release"
V="$O/prepara-promo-c.out"; : > "$V"; rm -f "$O/prepara-promo-c.rc" "$O/prepara-promo-c.done"; RC=0
cd "$P" || exit 2
cp /private/tmp/phpr-s195W8-A "$O/phpr-cand" || exit 2
h=$(shasum -a 256 "$O/phpr-cand" | cut -c1-16); echo "candidato $h (braccio A della catena W8, commit 56b3109a)" >> "$V"
grep -q "hash B .* A $h" "$O/catena-W8.out" || { echo "candidato != braccio A della catena W8" >> "$V"; RC=1; }
python3 "$W/gen-promozione-s195c.py" 56b3109a "$@" >> "$V" 2>&1 || RC=1
bash -n "$W/s195c-promozione.sh" && bash -n "$W/s195c-lancio-promo.sh" && bash -n "$W/s195c-dryrun.sh" || RC=1
bash "$W/s195c-dryrun.sh"; echo "prova a secco: gate che mordono = $(cat "$O/dryrun-c.rc")" >> "$V"; [ "$(cat "$O/dryrun-c.rc")" = 0 ] || RC=1
grep "MORDE" "$O/dryrun-c.out" | cut -c1-200 >> "$V"
for n in s192 s191 s190; do
  python3 "$P/scripts/sonde-gate.py" "$ST/phpr-$n" "$O/phpr-cand" "$P/sonde" > "$O/prepara-c-sonde-$n.out" 2>&1
  if [ "$n" = s192 ]; then m=$(grep -c '^BITE' "$O/prepara-c-sonde-$n.out"); else m=$(grep -c '^BITE.*(was right)$\|^BITE.*(new error)$' "$O/prepara-c-sonde-$n.out"); fi; [ "$m" = 0 ] || RC=1  # criterion c p.15
  echo "sonde contro $n: $(tail -1 "$O/prepara-c-sonde-$n.out")" >> "$V"
done
cp "$ST/phpr-s192" /private/tmp/phpr-s195c-c192 && cp "$ST/phpr-s192" /private/tmp/phpr-s195c-c192b && cp "$ST/phpr-s191" /private/tmp/phpr-s195c-c191 && cp "$O/phpr-cand" /private/tmp/phpr-s195c-ccand || exit 2
R=9 python3 "$W4/s194g-cicli.py" s195cpromo s192=/private/tmp/phpr-s195c-c192 s192b=/private/tmp/phpr-s195c-c192b cand=/private/tmp/phpr-s195c-ccand s191=/private/tmp/phpr-s195c-c191 >> "$V" 2>&1 || RC=1
cp "$W4/s194g-cicli-s195cpromo.out" "$W/s195c-cicli-promo.out" && cat "$W/s195c-cicli-promo.out" >> "$V"
echo "esito rc=$RC $(date '+%F %T')" >> "$V"; echo "$RC" > "$O/prepara-promo-c.rc"; : > "$O/prepara-promo-c.done"; exit "$RC"
