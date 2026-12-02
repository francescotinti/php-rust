#!/bin/bash
# s195q-lancio-coda.sh — CODA q di S-195 (criterio s195-criterio-notte.md p.12): aspetta la fine della catena del conto di self
# (file out/catena-self.done), ripete TUTTI i gate di finestra, prende il lock TOKEN s195 e misura quattro coppie ORM a disegno
# BILANCIATO: t38 @ s190, t39 @ s191, t40 @ s191, t41 @ s190; poi s195q-confronto.py. COPIA DICHIARATA di s195r-lancio-coda.sh
# (manifest s195q-lancio-coda-copia.diff, generatore gen-coda-q-s195.py) coi SOLI adattamenti: attesa iniziale, cartella catena-out-q
# e file catena-s195q.done, etichette, blocco finale coi quattro passi. Si lancia come "bash ./s195q-lancio-coda.sh".
set -u
export PATH=/usr/bin:/bin:/usr/sbin:/opt/homebrew/bin
H="/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust/wp195-harness"
LOG="$H/catena-out-q/lancio-catena.log"; mkdir -p "$H/catena-out-q"
echo "$(date '+%F %T') coda q: attesa fine catena del conto di self" >> "$LOG"
while [ ! -e "$H/out/catena-self.done" ]; do sleep 60; done
echo "$(date '+%F %T') catena finita (rc=$(cat "$H/out/catena-self.rc")) — attesa quiete CI" >> "$LOG"
while pgrep -qx cargo || pgrep -qx rustc || pgrep -qf phpt-runner; do sleep 60; done
sleep 60
if pgrep -qx cargo || pgrep -qx rustc || pgrep -qf phpt-runner; then
  while pgrep -qx cargo || pgrep -qx rustc || pgrep -qf phpt-runner; do sleep 60; done
  sleep 60
fi
# EMENDA t24 (i): LOCK col TOKEN s183 — apre la finestra multi-gamba (la CI si mette in mutex sul lock); rimosso a chiusura di sessione
MLOCK=/private/tmp/phpr-measure.lock
echo "s195 coda q t38+t39+t40+t41 @ s190/s191/s191/s190 $(date '+%F %T') pid=$$" > "$MLOCK"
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
( WD="$H/catena-out-q/watchdog-catena.txt"; PD="$H/catena-out-q/catena-s195q.done"; t0=$(date +%s); tdone=0
  while :; do
    f=$(df -g /System/Volumes/Data | awk 'NR==2{print $4}'); a=""; [ "${f:-0}" -lt 8 ] && a=" ALLARME<8G"
    echo "$(date '+%F %T') Data=${f}G swap=$(sysctl -n vm.swapusage | awk '{print $6}')$a" >> "$WD"
    now=$(date +%s); [ -e "$PD" ] && [ "$tdone" = 0 ] && tdone=$now
    { [ "$tdone" != 0 ] && [ $((now-tdone)) -ge 600 ]; } && break
    [ $((now-t0)) -ge 25200 ] && break
    sleep 60
  done ) > /dev/null 2>&1 &
# dichiarazione finestra QUIETA (criterio p.6c): uptime + top
Q="$H/catena-out-q/quiet-decl-catena.txt"
{ echo "== dichiarazione finestra quieta CODA q S-195 (t38, t39, t40, t41) $(date '+%F %T') =="
  uptime
  top -l 1 -n 8 -o cpu -stats pid,cpu,command 2>/dev/null | tail -12
} > "$Q" 2>&1
echo "$(date '+%F %T') quiete raggiunta — dichiarazione in quiet-decl-catena.txt — ORM t38 @ s190, t39 @ s191, t40 @ s191, t41 @ s190" >> "$LOG"
REPO="/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust"; STASH="/Volumes/Extreme Pro/Claude/phpr-old-target/release"
DONE="$H/catena-out-q/catena-s195q.done"; rm -f "$DONE"
fine(){ echo "$(date '+%F %T') $1" >> "$LOG"; echo "$2" > "$DONE"; rm -f "$MLOCK"; exit "$3"; }
BIN=/private/tmp/phpr-s195n-bin; mkdir -p "$BIN"
for pair in s191:cc97fe04cb00cd50 s190:97e000aa00fe802e; do
  n=${pair%%:*}; h=${pair##*:}
  [ "$(shasum -a 256 "$STASH/phpr-$n" | cut -c1-16)" = "$h" ] || fine "stash $n != $h" "rc=9 stash-$n" 9
  cp "$STASH/phpr-$n" "$BIN/phpr-$n" && chmod 755 "$BIN/phpr-$n"
  [ "$(shasum -a 256 "$BIN/phpr-$n" | cut -c1-16)" = "$h" ] || fine "copia $n != $h" "rc=9 copia-$n" 9
done
for t in t38 t39 t40 t41; do
  [ -e "$H/s195q-orm-coppia-verdetto-$t.out" ] && fine "verdetto $t ESISTE già: spostarlo prima" "rc=7 $t" 7
done
export E5=1 ORA_REF2=4.870 SENT_LO=4.81 SENT_HI=4.93 REF2_MIN=34.23 REF2_MAX=34.31
echo "$(date '+%F %T') binari copiati e verificati in $BIN" >> "$LOG"
RC=0; RS=""
for step in t38:s190:a:97e000aa00fe802e t39:s191:a:cc97fe04cb00cd50 t40:s191:b:cc97fe04cb00cd50 t41:s190:b:97e000aa00fe802e; do
  t=$(echo "$step" | cut -d: -f1); n=$(echo "$step" | cut -d: -f2); k=$(echo "$step" | cut -d: -f3); h=$(echo "$step" | cut -d: -f4)
  echo "$(date '+%F %T') ORM $t @ $n" >> "$LOG"
  SPD=/private/tmp/phpr-s195q-orm-$n$k; mkdir -p "$SPD"
  PIN_ATTESO=$h MAPPA_SP="$SPD" /bin/bash "$H/s195q-orm-coppia-$t.sh"
  r=$?; R="$(cat "$H/orm-out-q-$n$k/rimisura.done" 2>/dev/null)"
  echo "$(date '+%F %T') $t fine rc=$r ($R)" >> "$LOG"; RS="$RS $t=$r"; [ "$r" -gt "$RC" ] && RC=$r
done
python3 "$H/s195q-confronto.py" >> "$LOG" 2>&1
fine "coda q fine:$RS; confronto in s195q-confronto.out; lock rimosso" "rc=$RC$RS" "$RC"
