#!/usr/bin/env python3
# gen-coda-q-s195.py — genera la CODA q di S-195 (criterio s195-criterio-notte.md p.12: ORM s191 contro s190 a disegno BILANCIATO,
# ordine s190, s191, s191, s190) come COPIE DICHIARATE degli script della coda r, ogni sostituzione con assert, manifest = diff:
#   s195q-lancio-coda.sh      <- s195r-lancio-coda.sh      (aspetta la catena del conto di self, gate INVARIATI, 4 passi + confronto)
#   s195q-orm-coppia-t38.sh   <- s195r-orm-coppia-t36.sh   (s190, posto 1)      s195q-orm-coppia-t39.sh <- ...-t37.sh (s191, posto 2)
#   s195q-orm-coppia-t40.sh   <- s195r-orm-coppia-t37.sh   (s191, posto 3)      s195q-orm-coppia-t41.sh <- ...-t36.sh (s190, posto 4)
# Generato con assistenza AI (Claude Fable 5.2).
import os, subprocess
os.chdir(os.path.dirname(os.path.abspath(__file__)))

def rep(s, old, new, n=1):
    assert s.count(old) == n, (old[:80], s.count(old), n)
    return s.replace(old, new)

def rep_all(s, old, new, at_least=1):
    c = s.count(old); assert c >= at_least, (old[:80], c)
    return s.replace(old, new)

def out(name, src, text):
    open(name, 'w', encoding='utf-8').write(text); os.chmod(name, 0o755)
    d = subprocess.run(['diff', src, name], capture_output=True, text=True).stdout
    open(name[:-3] + '-copia.diff', 'w', encoding='utf-8').write(d)

PAIRS = (('s190', 't36', 't38', 'a'), ('s191', 't37', 't39', 'a'), ('s191', 't37', 't40', 'b'), ('s190', 't36', 't41', 'b'))
for (S, OLD, NEW, K) in PAIRS:
    SRC = 's195r-orm-coppia-%s.sh' % OLD
    o = open(SRC, encoding='utf-8').read()
    D = 'orm-out-q-%s%s' % (S, K)
    o = rep(o, '#!/bin/bash\n', '#!/bin/bash\n'
            '# s195q-orm-coppia-%s.sh — S-195, coda q: coppia dbal+ORM %s @ copia dello STASH %s, disegno bilanciato (criterio p.12).\n'
            '# COPIA DICHIARATA di %s (manifest accanto, generatore gen-coda-q-s195.py) coi SOLI adattamenti: cartella %s,\n'
            '# verdetto s195q-orm-coppia-verdetto-%s.out, etichette. Testo precedente sotto:\n' % (NEW, NEW, S, SRC, D, NEW))
    o = rep(o, 'OUT="$H/orm-out-r-%s"; mkdir -p "$OUT"' % S, 'OUT="$H/%s"; mkdir -p "$OUT"' % D)
    o = rep_all(o, 'orm-out-r-%s/' % S, '%s/' % D)
    o = rep(o, 'VERD="$H/s195r-orm-coppia-verdetto-%s.out"' % OLD, 'VERD="$H/s195q-orm-coppia-verdetto-%s.out"' % NEW)
    o = rep(o, 'print("coppia-%s @ %s (user CPU;' % (OLD, S), 'print("coppia-%s @ %s (user CPU;' % (NEW, S))
    o = rep(o, '{ echo "== s195 coppia %s dbal+ORM (stash %s MISURATO $PINM' % (OLD, S), '{ echo "== s195 coppia %s dbal+ORM (stash %s MISURATO $PINM' % (NEW, S))
    body = '\n'.join(l for l in o.split('\n') if not l.startswith('#'))
    assert 'orm-out-r-' not in body and 's195r-orm' not in body and OLD not in body
    out('s195q-orm-coppia-%s.sh' % NEW, SRC, o)

SRC = 's195r-lancio-coda.sh'
s = open(SRC, encoding='utf-8').read()
head = '''#!/bin/bash
# s195q-lancio-coda.sh — CODA q di S-195 (criterio s195-criterio-notte.md p.12): aspetta la fine della catena del conto di self
# (file out/catena-self.done), ripete TUTTI i gate di finestra, prende il lock TOKEN s195 e misura quattro coppie ORM a disegno
# BILANCIATO: t38 @ s190, t39 @ s191, t40 @ s191, t41 @ s190; poi s195q-confronto.py. COPIA DICHIARATA di s195r-lancio-coda.sh
# (manifest s195q-lancio-coda-copia.diff, generatore gen-coda-q-s195.py) coi SOLI adattamenti: attesa iniziale, cartella catena-out-q
# e file catena-s195q.done, etichette, blocco finale coi quattro passi. Si lancia come "bash ./s195q-lancio-coda.sh".
'''
s = head + s[s.index('set -u\n'):]
s = rep_all(s, 'catena-out-r', 'catena-out-q', 6)
s = rep(s, 'catena-s195r.done"', 'catena-s195q.done"', 2)
s = rep(s, 'echo "$(date \'+%F %T\') coda r: attesa fine catena della notte" >> "$LOG"\n'
           'while [ ! -e "$H/catena-out-n/catena-s195n.done" ]; do sleep 60; done\n'
           'echo "$(date \'+%F %T\') catena finita ($(cat "$H/catena-out-n/catena-s195n.done")) — attesa quiete CI" >> "$LOG"\n',
           'echo "$(date \'+%F %T\') coda q: attesa fine catena del conto di self" >> "$LOG"\n'
           'while [ ! -e "$H/out/catena-self.done" ]; do sleep 60; done\n'
           'echo "$(date \'+%F %T\') catena finita (rc=$(cat "$H/out/catena-self.rc")) — attesa quiete CI" >> "$LOG"\n')
s = rep(s, 'echo "s195 notte coda r t36+t37 @ s190/s191 $(date', 'echo "s195 coda q t38+t39+t40+t41 @ s190/s191/s191/s190 $(date')
s = rep(s, '== dichiarazione finestra quieta CODA r S-195 (t36, t37)', '== dichiarazione finestra quieta CODA q S-195 (t38, t39, t40, t41)')
s = rep(s, '— (1) ORM t36 @ s190, (2) ORM t37 @ s191" >> "$LOG"', '— ORM t38 @ s190, t39 @ s191, t40 @ s191, t41 @ s190" >> "$LOG"')
anchor = 'for v in s195r-orm-coppia-verdetto-t36.out s195r-orm-coppia-verdetto-t37.out; do'
assert s.count(anchor) == 1
tail = '''for t in t38 t39 t40 t41; do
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
'''
s = s[:s.index(anchor)] + tail
b = s[s.index('set -u\n'):]
for bad in ('s195r', 't36', 't37', 'catena-s195n', 'catena-out-n'):
    assert bad not in b, bad
out('s195q-lancio-coda.sh', SRC, s)
print('ok')
