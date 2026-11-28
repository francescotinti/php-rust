#!/bin/bash
# s195-promo-coda.sh — CODA della promozione → pin phpr s191: E2 calma CPU, quiescenza, micro R=5, conferme post-pin, gate ORM per
# nome, gate http-kernel, ripristino del server di record nella canonica. COPIA DICHIARATA di s195-promozione.sh (generatore
# gen-coda-s195.py, manifest s195-promo-coda-copia.diff) coi SOLI adattamenti: (1) niente build, batteria, pin, corpus, gate di
# fixture (gia' eseguiti e verdi il 28/11, righe nel verdetto); (2) precondizione: canonica == stash phpr-s191 == cc97fe04cb00cd50;
# (3) E2 aspetta la calma senza tetto di tentativi (soglia 150 % invariata), i tentativi falliti vanno nel log; (4) riga finale.
set -u
export PATH=/usr/bin:/bin:/usr/sbin:/opt/homebrew/bin:"$HOME/.cargo/bin"
SRC="/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust"
H="$SRC/wp172-harness"
H4="$SRC/wp174-harness"
H8="$SRC/wp181-harness"
H9="$SRC/wp184-harness"; H3="$SRC/wp182-harness"
H10="$SRC/wp185-harness"
H11="$SRC/wp190-harness"; H12="$SRC/wp186-harness"; H13="$SRC/wp193-harness"; H14="$SRC/wp194-harness"; H15="$SRC/wp195-harness"
BIN="$HOME/Claude/php-rust-output/release/phpr"
RUNNER="$HOME/Claude/php-rust-output/release/phpt-runner"
STASH="/Volumes/Extreme Pro/Claude/phpr-old-target/release"
WD="/Volumes/Extreme Pro/Claude/wp13-harness/run-with-watchdog.sh"
GATES="/Volumes/Extreme Pro/Claude/wp9-harness/gates"
QUIESCE="$SRC/wp129-harness/s129-quiescenza.sh"
SP="${PROMO_SP:?PROMO_SP (workdir APFS per i gate ORM/hk) richiesto}"
OUT="$H15/promo-out"; mkdir -p "$OUT"
VERD="$H15/s195-promo-verdetto.out"
disk_guard(){ local g; g=$(df -g /System/Volumes/Data | awk 'NR==2{print $4}'); [ "${g:-0}" -ge 3 ] || stop "guardia disco: Data ${g}G < 3G prima di $1 — STOP"; note "guardia disco: Data ${g}G prima di $1"; }
REF="$STASH/phpr-s190"; REF_EXP="97e000aa00fe802e"
CAND="$H15/out/phpr-cand"; CAND_COMMIT="${CAND_COMMIT:-abcbfd90}"
note(){ echo "$1"; echo "$1" >> "$VERD"; }
stop(){ note "$1"; echo 1 > "$OUT/rcb"; exit 1; }
H2="cc97fe04cb00cd50"
[ "$(shasum -a 256 "$BIN" | cut -c1-16)" = "$H2" ] || stop "CODA PRE: canonica != pin s191 $H2 — STOP"
[ "$(shasum -a 256 "$STASH/phpr-s191" | cut -c1-16)" = "$H2" ] || stop "CODA PRE: stash phpr-s191 != $H2 — STOP"
[ "$(shasum -a 256 "$REF" | cut -c1-16)" = "$REF_EXP" ] || stop "CODA PRE: stash phpr-s190 != $REF_EXP — STOP"
cd "$SRC" || exit 4
rm -f "$OUT/rcb"
note "CODA (criterio p.14): riprende dopo lo stop «E2 calma CPU» del 28/11 18:07; pin s191 = $H2 nella canonica e nello stash; restano E2, quiescenza, micro, conferme post-pin, ORM, http-kernel, server"

# E2 (emenda S-177, lezione: gate s129 cieco ai pesi utente): calma CPU TOTALE <150 % per 4 campioni a 30 s
# PRIMA della quiescenza; fino a 30 tentativi, poi STOP senza micro.
cpu_tot(){ ps -Ao %cpu= | awk '{s+=$1} END{printf "%.0f", s}'; }
E2OK=1
for t in $(seq 1 100000); do
  ok=1; smp=""
  for k in 1 2 3 4; do c=$(cpu_tot); smp="$smp $c"; [ "$c" -lt 150 ] || ok=0; sleep 30; done
  if [ "$ok" = 1 ]; then E2OK=0; note "promozione E2 calma CPU: PASS al tentativo $t (campioni:$smp %)"; break; fi
  echo "E2 calma CPU: tentativo $t FALLITO (campioni:$smp %) $(date +%T)"
done
[ "$E2OK" = 0 ] || stop "E2 calma CPU MAI raggiunta in 30 tentativi — STOP prima delle misure"

QOK=1
for t in $(seq 1 30); do
  if "$QUIESCE" "$OUT/quiesce.rc" > "$OUT/quiesce-t$t.log" 2>&1; then QOK=0; note "promozione quiescenza: PASS al tentativo $t"; break; fi
  sleep 60
done
[ "$QOK" = 0 ] || stop "quiescenza MAI PASS in 30 tentativi — STOP prima delle misure"

PHPR="$BIN" R=5 "$SRC/wp97-harness/micro/run-micro.sh" > "$OUT/micro-pin-s191.out" 2>&1
note "promozione micro pin s191: $(grep -E '^rapporto_' "$OUT/micro-pin-s191.out" | tr '\n' ' ')"

# ---- conferma POST-PIN = guardia di costo sul binario della canonica (REGOLE §6): R=5 pin s191 vs stash s190 (STESSA toolchain 1.98.1) su ret-buf-dq-k0, mcalls-dq, calls-dq, prop-dq; D = A(stash) − B(pin): POSITIVO = pin più veloce ----
ucpu(){ { /usr/bin/time -p perl -e 'alarm 900; exec @ARGV or die' -- "$1" "$2" > /dev/null; } 2>&1 | awk '/^user/{print $2}'; }
floor3(){ local a b c; a=$(ucpu "$1" "$2"); b=$(ucpu "$1" "$2"); c=$(ucpu "$1" "$2"); printf '%s\n%s\n%s\n' "$a" "$b" "$c" | sort -n | awk 'NR==2'; }
FA=$(floor3 "$REF" "$SRC/wp160-harness/empty.php"); FB=$(floor3 "$BIN" "$SRC/wp160-harness/empty.php")
conferma(){ # $1=driver $2=etichetta
  local DQ="$1" NDQ CT
  NDQ=$(awk 'match($0, /\$i<[0-9]+/) {print substr($0, RSTART+3, RLENGTH-3); exit}' "$DQ")
  CT="$OUT/conferma-$2-runs.tsv"; : > "$CT"
  for i in 1 2 3 4 5; do
    if [ $((i % 2)) -eq 1 ]; then TA=$(ucpu "$REF" "$DQ"); TB=$(ucpu "$BIN" "$DQ"); else TB=$(ucpu "$BIN" "$DQ"); TA=$(ucpu "$REF" "$DQ"); fi
    printf '%s\t%s\t%s\t%s\n' "$TA" "$TB" "$FA" "$FB" >> "$CT"
  done
  python3 - "$CT" "$NDQ" <<'PY'
import sys
rows=[l.split("\t") for l in open(sys.argv[1]).read().strip().split("\n")]
n=float(sys.argv[2])
na=[(float(t[0])-float(t[2]))/n*1e9 for t in rows]
nb=[(float(t[1])-float(t[3]))/n*1e9 for t in rows]
def med(v): s=sorted(v); k=len(s); return s[k//2] if k%2 else (s[k//2-1]+s[k//2])/2
def trange(v):
    m=med(v); w=sorted(v,key=lambda x:(abs(x-m),x))[:-1]; return max(w)-min(w)
d=med(na)-med(nb); noise=max(trange(na),trange(nb))
segni=sum(1 for a,b in zip(na,nb) if a>b)
print(f"D={d:+.2f} rumore={noise:.2f} segni={segni}/5 A={med(na):.2f} B={med(nb):.2f} ns/iter (N={int(n)} dal driver)")
PY
}
note "conferma post-pin ret-buf-dq-k0 (guardia, pin s191 vs stash s190, stessa toolchain; ns/iter = 65 Ret): $(conferma "$H12/ret-buf-dq-k0.php" k0) (attesa piatta o favorevole: nessuna leva di S-195 bersaglia il Ret; D ≤ −260 ns/iter = −4 ns/Ret con 5/5 segni = regressione da dichiarare)"
note "conferma post-pin mcalls-dq (guardia, pin s191 vs stash s190): $(conferma "$H10/mcalls-dq.php" mcalls) (attesa piatta o favorevole; D ≤ −4 con 5/5 segni = regressione da dichiarare)"
note "conferma post-pin calls-dq (guardia, pin s191 vs stash s190): $(conferma "$H9/calls-dq.php" calls) (attesa piatta o favorevole; D ≤ −4 con 5/5 segni = regressione da dichiarare)"
note "conferma post-pin prop-dq (guardia, pin s191 vs stash s190): $(conferma "$H/prop-dq.php" prop) (attesa piatta o favorevole; D ≤ −4 con 5/5 segni = regressione da dichiarare)"

# ---- gate ORM per NOME ----
rm -rf "$SP/orm-work" && mkdir -p "$SP" && tar xzf "$GATES/orm-work.tgz" -C "$SP" || stop "untar orm-work"
( cd "$SP/orm-work" && "$WD" -t 2400 -s 600 -p "$OUT/orm.log" -o "$OUT" -- \
    "$BIN" vendor/bin/phpunit --no-coverage > "$OUT/orm.log" 2>&1 )
orc=$?; echo "$orc" > "$OUT/orm.rc"
SUMM=$(tr -d '\0' < "$OUT/orm.log" | grep -E "^(Tests:|OK)" | tail -1)
tr -d '\0' < "$OUT/orm.log" | sed -n 's/^[0-9][0-9]*) \(.*\)$/\1/p' | sort -u > "$OUT/orm-failnames.txt"
if diff -q "$SRC/wp125-harness/orm-baseline-failnames.txt" "$OUT/orm-failnames.txt" > /dev/null; then
  note "promozione gate ORM: fail-set per NOME == baseline (16 nomi) · $SUMM · orm.rc=$orc (exit PHPUnit, non gate)"
else
  diff "$SRC/wp125-harness/orm-baseline-failnames.txt" "$OUT/orm-failnames.txt" > "$OUT/orm-failnames.diff" || true
  stop "gate ORM: fail-set DIVERGE per NOME (promo-out/orm-failnames.diff) · $SUMM"
fi

# ---- gate http-kernel: 0E/0F ----
rm -rf "$SP/hk-work" && tar xzf "$GATES/hk-work.tgz" -C "$SP" || stop "untar hk-work"
( cd "$SP/hk-work" && "$WD" -t 1800 -s 600 -p "$OUT/hk.log" -o "$OUT" -- \
    "$BIN" vendor/bin/phpunit --no-coverage > "$OUT/hk.log" 2>&1 )
hrc=$?; echo "$hrc" > "$OUT/hk.rc"
HSUMM=$(tr -d '\0' < "$OUT/hk.log" | grep -E "^(Tests:|OK)" | tail -1)
HE=$(printf '%s' "$HSUMM" | sed -n 's/.*Errors: \([0-9]*\).*/\1/p'); HE=${HE:-0}
HF=$(printf '%s' "$HSUMM" | sed -n 's/.*Failures: \([0-9]*\).*/\1/p'); HF=${HF:-0}
if [ "$HE" = 0 ] && [ "$HF" = 0 ] && [ -n "$HSUMM" ]; then
  note "promozione gate http-kernel: 0E/0F · $HSUMM · hk.rc=$hrc (exit PHPUnit per warning/deprecation: il gate è sul summary — rilievo 4 S-180, dichiarato)"
else
  stop "gate http-kernel: E=$HE F=$HF (attesi 0/0) · $HSUMM · hk.rc=$hrc"
fi

# criterio s194 p.9: il server s191 di record NON si tocca. La build del workspace nella canonica ha però riscritto
# release/php-server (senza la feature del pin): lo si RIPRISTINA dallo stash e si verifica l'hash del pin di record.
SRV_EXP="c413398a44f9b0a4"
cp "$STASH/php-server-s191" "$HOME/Claude/php-rust-output/release/php-server" || stop "server: ripristino dallo stash FALLITO"
[ "$(shasum -a 256 "$HOME/Claude/php-rust-output/release/php-server" | cut -c1-16)" = "$SRV_EXP" ] || stop "server: hash dopo il ripristino != $SRV_EXP — STOP"
note "promozione server: passo pin-server.sh TOLTO (criterio s194 p.9); canonica ripristinata dallo stash php-server-s191 = $SRV_EXP (pin di record intatto)"

echo 0 > "$OUT/rcb"
note "PROMOZIONE COMPLETA rc=0 (da promo-out/rcb; catena del 28/11 fino ai gate di fixture + coda s195-promo-coda.sh): pin s191 = $H2"
exit 0
