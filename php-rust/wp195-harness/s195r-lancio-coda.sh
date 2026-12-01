#!/bin/bash
# s195r-lancio-coda.sh — CODA r della notte di S-195 (criterio s195-criterio-notte.md p.10): aspetta la fine della catena della notte
# (file catena-s195n.done), ripete TUTTI i gate di finestra, riprende il lock TOKEN s195 e misura le due coppie ORM a ORDINE
# ROVESCIATO: t36 @ s190, poi t37 @ s191; poi s195r-confronto.py. COPIA DICHIARATA di s195n-lancio-notte.sh (manifest
# s195r-lancio-coda-copia.diff, generatore gen-coda-r-s195.py) coi SOLI adattamenti: attesa iniziale della catena, cartella
# catena-out-r e file catena-s195r.done, etichette, blocco finale coi due passi. Si lancia come "bash ./s195r-lancio-coda.sh".
set -u
export PATH=/usr/bin:/bin:/usr/sbin:/opt/homebrew/bin
H="/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust/wp195-harness"
LOG="$H/catena-out-r/lancio-catena.log"; mkdir -p "$H/catena-out-r"
echo "$(date '+%F %T') coda r: attesa fine catena della notte" >> "$LOG"
while [ ! -e "$H/catena-out-n/catena-s195n.done" ]; do sleep 60; done
echo "$(date '+%F %T') catena finita ($(cat "$H/catena-out-n/catena-s195n.done")) — attesa quiete CI" >> "$LOG"
while pgrep -qx cargo || pgrep -qx rustc || pgrep -qf phpt-runner; do sleep 60; done
sleep 60
if pgrep -qx cargo || pgrep -qx rustc || pgrep -qf phpt-runner; then
  while pgrep -qx cargo || pgrep -qx rustc || pgrep -qf phpt-runner; do sleep 60; done
  sleep 60
fi
# EMENDA t24 (i): LOCK col TOKEN s183 — apre la finestra multi-gamba (la CI si mette in mutex sul lock); rimosso a chiusura di sessione
MLOCK=/private/tmp/phpr-measure.lock
echo "s195 notte coda r t36+t37 @ s190/s191 $(date '+%F %T') pid=$$" > "$MLOCK"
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
( WD="$H/catena-out-r/watchdog-catena.txt"; PD="$H/catena-out-r/catena-s195r.done"; t0=$(date +%s); tdone=0
  while :; do
    f=$(df -g /System/Volumes/Data | awk 'NR==2{print $4}'); a=""; [ "${f:-0}" -lt 8 ] && a=" ALLARME<8G"
    echo "$(date '+%F %T') Data=${f}G swap=$(sysctl -n vm.swapusage | awk '{print $6}')$a" >> "$WD"
    now=$(date +%s); [ -e "$PD" ] && [ "$tdone" = 0 ] && tdone=$now
    { [ "$tdone" != 0 ] && [ $((now-tdone)) -ge 600 ]; } && break
    [ $((now-t0)) -ge 25200 ] && break
    sleep 60
  done ) > /dev/null 2>&1 &
# dichiarazione finestra QUIETA (criterio p.6c): uptime + top
Q="$H/catena-out-r/quiet-decl-catena.txt"
{ echo "== dichiarazione finestra quieta CODA r S-195 (t36, t37) $(date '+%F %T') =="
  uptime
  top -l 1 -n 8 -o cpu -stats pid,cpu,command 2>/dev/null | tail -12
} > "$Q" 2>&1
echo "$(date '+%F %T') quiete raggiunta — dichiarazione in quiet-decl-catena.txt — (1) ORM t36 @ s190, (2) ORM t37 @ s191" >> "$LOG"
REPO="/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust"; STASH="/Volumes/Extreme Pro/Claude/phpr-old-target/release"
DONE="$H/catena-out-r/catena-s195r.done"; rm -f "$DONE"
fine(){ echo "$(date '+%F %T') $1" >> "$LOG"; echo "$2" > "$DONE"; rm -f "$MLOCK"; exit "$3"; }
BIN=/private/tmp/phpr-s195n-bin; mkdir -p "$BIN"
for pair in s191:cc97fe04cb00cd50 s190:97e000aa00fe802e; do
  n=${pair%%:*}; h=${pair##*:}
  [ "$(shasum -a 256 "$STASH/phpr-$n" | cut -c1-16)" = "$h" ] || fine "stash $n != $h" "rc=9 stash-$n" 9
  cp "$STASH/phpr-$n" "$BIN/phpr-$n" && chmod 755 "$BIN/phpr-$n"
  [ "$(shasum -a 256 "$BIN/phpr-$n" | cut -c1-16)" = "$h" ] || fine "copia $n != $h" "rc=9 copia-$n" 9
done
for v in s195r-orm-coppia-verdetto-t36.out s195r-orm-coppia-verdetto-t37.out; do
  [ -e "$H/$v" ] && fine "verdetto $v ESISTE già: spostarlo prima" "rc=7 $v" 7
done
export E5=1 ORA_REF2=4.870 SENT_LO=4.81 SENT_HI=4.93 REF2_MIN=34.23 REF2_MAX=34.31
echo "$(date '+%F %T') binari copiati e verificati in $BIN — (1) ORM t36 @ s190" >> "$LOG"
SPD=/private/tmp/phpr-s195r-orm-s190; mkdir -p "$SPD"
PIN_ATTESO=97e000aa00fe802e MAPPA_SP="$SPD" /bin/bash "$H/s195r-orm-coppia-t36.sh"
rc1=$?; R1="$(cat "$H/orm-out-r-s190/rimisura.done" 2>/dev/null)"
echo "$(date '+%F %T') t36 fine rc=$rc1 ($R1) — (2) ORM t37 @ s191" >> "$LOG"
SPD=/private/tmp/phpr-s195r-orm-s191; mkdir -p "$SPD"
PIN_ATTESO=cc97fe04cb00cd50 MAPPA_SP="$SPD" /bin/bash "$H/s195r-orm-coppia-t37.sh"
rc2=$?; R2="$(cat "$H/orm-out-r-s191/rimisura.done" 2>/dev/null)"
python3 "$H/s195r-confronto.py" >> "$LOG" 2>&1
RC=0; for r in "$rc1" "$rc2"; do [ "$r" -gt "$RC" ] && RC=$r; done
fine "coda r fine: t36 rc=$rc1 · t37 rc=$rc2; confronto in s195r-confronto.out; lock rimosso" "rc=$RC t36=[$R1] t37=[$R2]" "$RC"
