#!/bin/bash
# s195m-lancio-notte.sh — NOTTE m di S-195 (criterio wp195-harness/s195-criterio-notte-m.md): CATENA UNICA, un solo lock TOKEN s195,
# gate di finestra INVARIATI, poi in ORDINE: (1) guardia b9 = s186-guardia.sh INVARIATO (A = stash s183, Z gemello S-186, B =
# CANONICO s192) · (2) ORM t42 @ s191, t43 @ s192, t44 @ s192, t45 @ s191 · (3) WP t46 @ s191 · (4) WP t47 @ s192 · poi
# s195m-notte-confronto.py. COPIA DICHIARATA di s195n-lancio-notte.sh (manifest s195m-lancio-notte-copia.diff, generatore
# gen-notte-s195m.py) coi SOLI adattamenti: cartella catena-out-m e file catena-s195m.done, etichette, blocco finale con la guardia
# b9, le quattro coppie ORM e le due WordPress sui binari copiati dallo stash in /private/tmp/phpr-s195m-bin. Si lancia dalla sua cartella come
# "bash ./s195m-lancio-notte.sh".
set -u
export PATH=/usr/bin:/bin:/usr/sbin:/opt/homebrew/bin
H="/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust/wp195-harness"
LOG="$H/catena-out-m/lancio-catena.log"; mkdir -p "$H/catena-out-m"
echo "$(date '+%F %T') attesa quiete CI" >> "$LOG"
while pgrep -qx cargo || pgrep -qx rustc || pgrep -qf phpt-runner; do sleep 60; done
sleep 60
if pgrep -qx cargo || pgrep -qx rustc || pgrep -qf phpt-runner; then
  while pgrep -qx cargo || pgrep -qx rustc || pgrep -qf phpt-runner; do sleep 60; done
  sleep 60
fi
# EMENDA t24 (i): LOCK col TOKEN s183 — apre la finestra multi-gamba (la CI si mette in mutex sul lock); rimosso a chiusura di sessione
MLOCK=/private/tmp/phpr-measure.lock
echo "s195 notte m b9+t42..t47 @ s192/s191 $(date '+%F %T') pid=$$" > "$MLOCK"
echo "$(date '+%F %T') lock scritto: $MLOCK (TOKEN s195)" >> "$LOG"
# predicato anti-flare PRE-registrato (criterio p.6b): quiete CONTINUA 6x30s
echo "$(date '+%F %T') CI quieta — attesa quiete continua anti-flare (6x30s <5%)" >> "$LOG"
calm=0
while [ "$calm" -lt 6 ]; do
  c=$(top -l 2 -stats pid,cpu,command 2>/dev/null | awk '/mediaanalysisd/ {a=$2} /photolibraryd/ {b=$2} END {a+=0; b+=0; print (a>b?a:b)}')
  if awk -v c="$c" 'BEGIN{exit !(c<5.0)}'; then calm=$((calm+1)); else calm=0; fi
  echo "$(date '+%F %T') mediaanalysisd/photolibraryd(max)=$c calm=$calm" >> "$LOG"
  [ "$calm" -lt 6 ] && sleep 30
done
# EMENDA t23 EREDITATA + EMENDA t24 (ii): PRE-gate di carico PRIMA del pair — loadavg1 <3 (era <5) per 6 campioni consecutivi a 30 s
# (finestra NOTTURNA = conseguenza del gate, non un orario; il gate s129 per gamba resta INVARIATO)
lc=0
while [ "$lc" -lt 6 ]; do
  L1=$(sysctl -n vm.loadavg | awk '{print $2}')
  if awk -v l="$L1" 'BEGIN{exit !(l+0 < 3.0)}'; then lc=$((lc+1)); else lc=0; fi
  echo "$(date '+%F %T') loadavg1=$L1 lc=$lc" >> "$LOG"
  [ "$lc" -lt 6 ] && sleep 30
done
# EMENDA t24 (iii): E2 calma CPU TOTALE <150 % per 4 campioni a 30 s (predicato COPIATO da s181-promozione.sh:169-176; qui ripetuto finché passa)
cpu_tot(){ ps -Ao %cpu= | awk '{s+=$1} END{printf "%.0f", s}'; }
t=0
while :; do
  t=$((t+1)); ok=1; smp=""
  for k in 1 2 3 4; do c=$(cpu_tot); smp="$smp $c"; [ "$c" -lt 150 ] || ok=0; sleep 30; done
  if [ "$ok" = 1 ]; then echo "$(date '+%F %T') E2 calma CPU: PASS al tentativo $t (campioni:$smp %)" >> "$LOG"; break; fi
  echo "$(date '+%F %T') E2 calma CPU: tentativo $t FALLITO (campioni:$smp %)" >> "$LOG"
done
# GATE sentinella (az.rev. S-183 #3): nessun processo singolo > 50 % CPU al SECONDO campione di `top -l 2`, ×2 consecutivi
hog(){ /usr/bin/top -l 2 -n 1 -o cpu -stats cpu,command 2>/dev/null | tail -1 | awk '$1+0 > 50 {print}'; }
hc=0
while [ "$hc" -lt 2 ]; do hg=$(hog); if [ -z "$hg" ]; then hc=$((hc+1)); else hc=0; echo "$(date '+%F %T') processo singolo >50 % CPU: $hg — attesa" >> "$LOG"; fi; [ "$hc" -lt 2 ] && sleep 30; done
# EMENDA t24 (iv): watchdog disco Data (campione a 60 s in pair-out/watchdog-t24.txt; allarme <8G a verbale, NON abortisce: le misure sono a user-CPU);
# vive finché pair182-t24.done esiste da 4 h (copre l'ORM) o 14 h totali
( WD="$H/catena-out-m/watchdog-catena.txt"; PD="$H/catena-out-m/catena-s195m.done"; t0=$(date +%s); tdone=0
  while :; do
    f=$(df -g /System/Volumes/Data | awk 'NR==2{print $4}'); a=""; [ "${f:-0}" -lt 8 ] && a=" ALLARME<8G"
    echo "$(date '+%F %T') Data=${f}G swap=$(sysctl -n vm.swapusage | awk '{print $6}')$a" >> "$WD"
    now=$(date +%s); [ -e "$PD" ] && [ "$tdone" = 0 ] && tdone=$now
    { [ "$tdone" != 0 ] && [ $((now-tdone)) -ge 600 ]; } && break
    [ $((now-t0)) -ge 25200 ] && break
    sleep 60
  done ) > /dev/null 2>&1 &
# dichiarazione finestra QUIETA (criterio p.6c): uptime + top
Q="$H/catena-out-m/quiet-decl-catena.txt"
{ echo "== dichiarazione finestra quieta NOTTE m S-195 (b9, t42-t45, t46, t47) $(date '+%F %T') =="
  uptime
  top -l 1 -n 8 -o cpu -stats pid,cpu,command 2>/dev/null | tail -12
} > "$Q" 2>&1
echo "$(date '+%F %T') quiete raggiunta — dichiarazione in quiet-decl-catena.txt — (1) guardia b9, (2) ORM t42-t45, (3) WP t46, (4) WP t47" >> "$LOG"
REPO="/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust"; STASH="/Volumes/Extreme Pro/Claude/phpr-old-target/release"
DONE="$H/catena-out-m/catena-s195m.done"; rm -f "$DONE"
fine(){ echo "$(date '+%F %T') $1" >> "$LOG"; echo "$2" > "$DONE"; rm -f "$MLOCK"; exit "$3"; }
BIN=/private/tmp/phpr-s195m-bin; mkdir -p "$BIN"
for pair in s192:a560bec78a5d4f5f s191:cc97fe04cb00cd50; do
  n=${pair%%:*}; h=${pair##*:}
  [ "$(shasum -a 256 "$STASH/phpr-$n" | cut -c1-16)" = "$h" ] || fine "stash $n != $h" "rc=9 stash-$n" 9
  cp "$STASH/phpr-$n" "$BIN/phpr-$n" && chmod 755 "$BIN/phpr-$n"
  [ "$(shasum -a 256 "$BIN/phpr-$n" | cut -c1-16)" = "$h" ] || fine "copia $n != $h" "rc=9 copia-$n" 9
done
CANON="$HOME/Claude/php-rust-output/release/phpr"
PC=$(shasum -a 256 "$CANON" | cut -c1-16)
[ "$PC" = "a560bec78a5d4f5f" ] || fine "pin canonico $PC != s192 a560bec78a5d4f5f" "rc=9 pin" 9
PIN183=$(shasum -a 256 "$STASH/phpr-s183" | cut -c1-16)
[ "$PIN183" = "9a6ae11bf7e900ef" ] || fine "stash s183 $PIN183 != 9a6ae11bf7e900ef" "rc=9 stash183" 9
ZB="$REPO/wp186-harness/ab-out/s186-leva/phpr-Z"
[ "$(shasum -a 256 "$ZB" 2>/dev/null | cut -c1-16)" = "23c0a94c26db62eb" ] || fine "gemello Z assente o diverso ($ZB)" "rc=9 Z" 9
[ -e "$REPO/wp186-harness/s186-guardia-verdetto-b9.out" ] && fine "verdetto b9 ESISTE già: spostarlo prima" "rc=7 verdetto-b9" 7
SRVC=$(shasum -a 256 "$HOME/Claude/php-rust-output/release/php-server" | cut -c1-16)
[ "$SRVC" = "c413398a44f9b0a4" ] || fine "server canonico $SRVC != s191 c413398a44f9b0a4" "rc=9 server" 9
for v in s195m-orm-coppia-verdetto-t42.out s195m-orm-coppia-verdetto-t43.out s195m-orm-coppia-verdetto-t44.out s195m-orm-coppia-verdetto-t45.out s195-pair-verdetto-t46.out s195-pair-verdetto-t47.out; do
  [ -e "$H/$v" ] && fine "verdetto $v ESISTE già: spostarlo prima" "rc=7 $v" 7
done
echo "$(date '+%F %T') binari copiati e verificati in $BIN · canonico $PC (s192) · stash s183 $PIN183 · server $SRVC · Z ok — (1) GUARDIA b9 (A=stash s183, Z, B=CANONICO s192, R=5)" >> "$LOG"
PIN="$STASH/phpr-s183" Z="$ZB" B="$CANON" R=5 RE3=3 TAG=b9 /bin/bash "$REPO/wp186-harness/s186-guardia.sh"
rc0=$?; GR="$(cat "$REPO/wp186-harness/guardia-out-b9/guardia.done" 2>/dev/null)"
export E5=1 ORA_REF2=4.870 SENT_LO=4.81 SENT_HI=4.93 REF2_MIN=34.23 REF2_MAX=34.31
echo "$(date '+%F %T') guardia b9 fine rc=$rc0 ($GR)" >> "$LOG"
RC=0; RS=""
for step in t42:s191:a:cc97fe04cb00cd50 t43:s192:a:a560bec78a5d4f5f t44:s192:b:a560bec78a5d4f5f t45:s191:b:cc97fe04cb00cd50; do
  t=$(echo "$step" | cut -d: -f1); n=$(echo "$step" | cut -d: -f2); k=$(echo "$step" | cut -d: -f3); h=$(echo "$step" | cut -d: -f4)
  echo "$(date '+%F %T') ORM $t @ $n" >> "$LOG"
  SPD=/private/tmp/phpr-s195m-orm-$n$k; mkdir -p "$SPD"
  PIN_ATTESO=$h MAPPA_SP="$SPD" /bin/bash "$H/s195m-orm-coppia-$t.sh"
  r=$?; R="$(cat "$H/orm-out-m-$n$k/rimisura.done" 2>/dev/null)"
  echo "$(date '+%F %T') $t fine rc=$r ($R)" >> "$LOG"; RS="$RS $t=$r"; [ "$r" -gt "$RC" ] && RC=$r
done
echo "$(date '+%F %T') WP t46 @ s191" >> "$LOG"
PIN_ATTESO=cc97fe04cb00cd50 SRV_ATTESO="$SRVC" /bin/bash "$H/s195m-pair-s191.sh" t46
r=$?; R3="$(cat "$H/pair-out/pair195-t46.done" 2>/dev/null)"; RS="$RS t46=$r"; [ "$r" -gt "$RC" ] && RC=$r
echo "$(date '+%F %T') t46 fine rc=$r ($R3) — WP t47 @ s192" >> "$LOG"
PIN_ATTESO=a560bec78a5d4f5f SRV_ATTESO="$SRVC" /bin/bash "$H/s195m-pair-s192.sh" t47
r=$?; R4="$(cat "$H/pair-out/pair195-t47.done" 2>/dev/null)"; RS="$RS t47=$r"; [ "$r" -gt "$RC" ] && RC=$r
python3 "$H/s195m-notte-confronto.py" >> "$LOG" 2>&1
fine "notte m fine: b9 rc=$rc0 ·$RS; confronto in s195m-notte-confronto.out; lock rimosso" "rc=$RC b9=[$GR]$RS t46=[$R3] t47=[$R4]" "$RC"
