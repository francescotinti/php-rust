#!/usr/bin/env python3
# gen-coda-r-s195.py — genera la CODA r della notte di S-195 (criterio s195-criterio-notte.md p.10: le due coppie ORM a ordine
# rovesciato) come COPIE DICHIARATE degli script della notte, ogni sostituzione con assert, manifest = diff vecchio/nuovo:
#   s195r-lancio-coda.sh         <- s195n-lancio-notte.sh       (aspetta la catena, gate INVARIATI, 2 passi + confronto)
#   s195r-orm-coppia-t36.sh      <- s195n-orm-coppia-t35.sh     (s190)
#   s195r-orm-coppia-t37.sh      <- s195n-orm-coppia-t34.sh     (s191)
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

for (S, OLD, NEW) in (('s190', 't35', 't36'), ('s191', 't34', 't37')):
    SRC = 's195n-orm-coppia-%s.sh' % OLD
    o = open(SRC, encoding='utf-8').read()
    o = rep(o, '#!/bin/bash\n', '#!/bin/bash\n'
            '# s195r-orm-coppia-%s.sh — S-195 notte, coda r: coppia dbal+ORM %s @ copia dello STASH %s a ORDINE ROVESCIATO (criterio p.10).\n'
            '# COPIA DICHIARATA di %s (manifest accanto, generatore gen-coda-r-s195.py) coi SOLI adattamenti: cartella orm-out-r-%s,\n'
            '# verdetto s195r-orm-coppia-verdetto-%s.out, etichette. Testo precedente sotto:\n' % (NEW, NEW, S, SRC, S, NEW))
    o = rep(o, 'OUT="$H/orm-out-n-%s"; mkdir -p "$OUT"' % S, 'OUT="$H/orm-out-r-%s"; mkdir -p "$OUT"' % S)
    o = rep_all(o, 'orm-out-n-%s/' % S, 'orm-out-r-%s/' % S)
    o = rep(o, 'VERD="$H/s195n-orm-coppia-verdetto-%s.out"' % OLD, 'VERD="$H/s195r-orm-coppia-verdetto-%s.out"' % NEW)
    o = rep(o, 'print("coppia-%s @ %s (user CPU;' % (OLD, S), 'print("coppia-%s @ %s (user CPU;' % (NEW, S))
    o = rep(o, '{ echo "== s195 coppia %s dbal+ORM (stash %s MISURATO $PINM' % (OLD, S), '{ echo "== s195 coppia %s dbal+ORM (stash %s MISURATO $PINM' % (NEW, S))
    body = '\n'.join(l for l in o.split('\n') if not l.startswith('#'))
    assert 'orm-out-n-' not in body and 's195n-orm' not in body
    out('s195r-orm-coppia-%s.sh' % NEW, SRC, o)

SRC = 's195n-lancio-notte.sh'
s = open(SRC, encoding='utf-8').read()
head = '''#!/bin/bash
# s195r-lancio-coda.sh — CODA r della notte di S-195 (criterio s195-criterio-notte.md p.10): aspetta la fine della catena della notte
# (file catena-s195n.done), ripete TUTTI i gate di finestra, riprende il lock TOKEN s195 e misura le due coppie ORM a ORDINE
# ROVESCIATO: t36 @ s190, poi t37 @ s191; poi s195r-confronto.py. COPIA DICHIARATA di s195n-lancio-notte.sh (manifest
# s195r-lancio-coda-copia.diff, generatore gen-coda-r-s195.py) coi SOLI adattamenti: attesa iniziale della catena, cartella
# catena-out-r e file catena-s195r.done, etichette, blocco finale coi due passi. Si lancia come "bash ./s195r-lancio-coda.sh".
'''
s = head + s[s.index('set -u\n'):]
s = rep_all(s, 'catena-out-n', 'catena-out-r', 6)
s = rep(s, 'catena-s195n.done"', 'catena-s195r.done"', 2)
s = rep(s, 'echo "$(date \'+%F %T\') attesa quiete CI" >> "$LOG"\n',
        'echo "$(date \'+%F %T\') coda r: attesa fine catena della notte" >> "$LOG"\n'
        'while [ ! -e "$H/catena-out-n/catena-s195n.done" ]; do sleep 60; done\n'
        'echo "$(date \'+%F %T\') catena finita ($(cat "$H/catena-out-n/catena-s195n.done")) — attesa quiete CI" >> "$LOG"\n')
s = rep(s, 'echo "s195 notte b8+t34+t35+t33+t32 @ s191/s190 $(date', 'echo "s195 notte coda r t36+t37 @ s190/s191 $(date')
s = rep(s, '== dichiarazione finestra quieta NOTTE S-195 (b8, t34, t35, t33, t32)', '== dichiarazione finestra quieta CODA r S-195 (t36, t37)')
s = rep(s, '— (1) guardia b8, (2) ORM t34, (3) ORM t35, (4) WP t33, (5) WP t32" >> "$LOG"', '— (1) ORM t36 @ s190, (2) ORM t37 @ s191" >> "$LOG"')
anchor = 'CANON="$HOME/Claude/php-rust-output/release/phpr"'
assert s.count(anchor) == 1
s = s[:s.index(anchor)] + '''for v in s195r-orm-coppia-verdetto-t36.out s195r-orm-coppia-verdetto-t37.out; do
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
'''
b = s[s.index('set -u\n'):]
for bad in ('guardia', 's195n-pair', 't33', 't32'):
    assert bad not in b, bad
assert b.count('catena-out-n/catena-s195n.done') == 2
out('s195r-lancio-coda.sh', SRC, s)
print('ok')
