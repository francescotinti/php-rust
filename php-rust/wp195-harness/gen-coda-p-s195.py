#!/usr/bin/env python3
# gen-coda-p-s195.py — genera la CODA p di S-195 (criterio s195-criterio-notte-m.md p.12: altre quattro coppie ORM s192/s191 a ordine
# specchiato) come COPIE DICHIARATE, ogni sostituzione con assert, manifest = diff:
#   s195p-lancio-coda.sh       <- s195q-lancio-coda.sh       (aspetta la notte m, gate INVARIATI, 4 passi + confronto)
#   s195p-orm-coppia-t48/t51.sh <- s195m-orm-coppia-t43.sh   (s192)      s195p-orm-coppia-t49/t50.sh <- s195m-orm-coppia-t42.sh (s191)
# Generato con assistenza AI (Claude Fable 5.2).
import os, subprocess
os.chdir(os.path.dirname(os.path.abspath(__file__)))

def rep(s, old, new, n=1):
    assert s.count(old) == n, (old[:80], s.count(old), n)
    return s.replace(old, new)

def rep_all(s, old, new, at_least=1):
    c = s.count(old); assert c >= at_least, (old[:80], c)
    return s.replace(old, new)

def body(s):
    return '\n'.join(l for l in s.split('\n') if not l.startswith('#'))

def out(name, src, text):
    open(name, 'w', encoding='utf-8').write(text); os.chmod(name, 0o755)
    d = subprocess.run(['diff', src, name], capture_output=True, text=True).stdout
    open(name[:-3] + '-copia.diff', 'w', encoding='utf-8').write(d)

for (S, OLD, NEW, K) in (('s192', 't43', 't48', 'a'), ('s191', 't42', 't49', 'a'), ('s191', 't42', 't50', 'b'), ('s192', 't43', 't51', 'b')):
    SRC = 's195m-orm-coppia-%s.sh' % OLD
    o = open(SRC, encoding='utf-8').read(); D = 'orm-out-p-%s%s' % (S, K)
    o = rep(o, '#!/bin/bash\n', '#!/bin/bash\n'
            '# s195p-orm-coppia-%s.sh — S-195, coda p: coppia dbal+ORM %s @ copia dello STASH %s (criterio notte-m p.12).\n'
            '# COPIA DICHIARATA di %s (manifest accanto, generatore gen-coda-p-s195.py) coi SOLI adattamenti: cartella %s,\n'
            '# verdetto s195p-orm-coppia-verdetto-%s.out, etichette. Testo precedente sotto:\n' % (NEW, NEW, S, SRC, D, NEW))
    o = rep(o, 'OUT="$H/orm-out-m-%sa"; mkdir -p "$OUT"' % S, 'OUT="$H/%s"; mkdir -p "$OUT"' % D)
    o = rep_all(o, 'orm-out-m-%sa/' % S, D + '/')
    o = rep(o, 'VERD="$H/s195m-orm-coppia-verdetto-%s.out"' % OLD, 'VERD="$H/s195p-orm-coppia-verdetto-%s.out"' % NEW)
    o = rep(o, 'print("coppia-%s @ %s (user CPU;' % (OLD, S), 'print("coppia-%s @ %s (user CPU;' % (NEW, S))
    o = rep(o, '{ echo "== s195 coppia %s dbal+ORM (stash %s MISURATO $PINM' % (OLD, S), '{ echo "== s195 coppia %s dbal+ORM (stash %s MISURATO $PINM' % (NEW, S))
    b = body(o)
    for bad in ('orm-out-m-', 's195m-orm', OLD):
        assert bad not in b, bad
    out('s195p-orm-coppia-%s.sh' % NEW, SRC, o)

SRC = 's195q-lancio-coda.sh'
s = open(SRC, encoding='utf-8').read()
head = '''#!/bin/bash
# s195p-lancio-coda.sh — CODA p di S-195 (criterio s195-criterio-notte-m.md p.12): aspetta la fine della notte m (file
# catena-out-m/catena-s195m.done), ripete TUTTI i gate di finestra, prende il lock TOKEN s195 e misura quattro coppie ORM a ordine
# specchiato: t48 @ s192, t49 @ s191, t50 @ s191, t51 @ s192; poi s195p-confronto.py. COPIA DICHIARATA di s195q-lancio-coda.sh
# (manifest s195p-lancio-coda-copia.diff, generatore gen-coda-p-s195.py) coi SOLI adattamenti: attesa iniziale, cartella catena-out-p
# e file catena-s195p.done, binari s192/s191 in /private/tmp/phpr-s195m-bin, etichette, i quattro passi.
'''
s = head + s[s.index('set -u\n'):]
s = rep_all(s, 'catena-out-q', 'catena-out-p', 6)
s = rep(s, 'catena-s195q.done"', 'catena-s195p.done"', 2)
s = rep(s, 'coda q: attesa fine catena del conto di self', 'coda p: attesa fine notte m')
s = rep(s, 'while [ ! -e "$H/out/catena-self.done" ]; do sleep 60; done', 'while [ ! -e "$H/catena-out-m/catena-s195m.done" ]; do sleep 60; done')
s = rep(s, 'catena finita (rc=$(cat "$H/out/catena-self.rc"))', 'notte m finita ($(cut -c1-12 "$H/catena-out-m/catena-s195m.done"))')
s = rep(s, 'echo "s195 coda q t38+t39+t40+t41 @ s190/s191/s191/s190 $(date', 'echo "s195 coda p t48+t49+t50+t51 @ s192/s191/s191/s192 $(date')
s = rep(s, '== dichiarazione finestra quieta CODA q S-195 (t38, t39, t40, t41)', '== dichiarazione finestra quieta CODA p S-195 (t48, t49, t50, t51)')
s = rep(s, '— ORM t38 @ s190, t39 @ s191, t40 @ s191, t41 @ s190" >> "$LOG"', '— ORM t48 @ s192, t49 @ s191, t50 @ s191, t51 @ s192" >> "$LOG"')
s = rep(s, 'BIN=/private/tmp/phpr-s195n-bin; mkdir -p "$BIN"', 'BIN=/private/tmp/phpr-s195m-bin; mkdir -p "$BIN"')
s = rep(s, 'for pair in s191:cc97fe04cb00cd50 s190:97e000aa00fe802e; do', 'for pair in s192:a560bec78a5d4f5f s191:cc97fe04cb00cd50; do')
s = rep(s, 'for t in t38 t39 t40 t41; do', 'for t in t48 t49 t50 t51; do')
s = rep(s, '"$H/s195q-orm-coppia-verdetto-$t.out"', '"$H/s195p-orm-coppia-verdetto-$t.out"')
s = rep(s, 'for step in t38:s190:a:97e000aa00fe802e t39:s191:a:cc97fe04cb00cd50 t40:s191:b:cc97fe04cb00cd50 t41:s190:b:97e000aa00fe802e; do',
        'for step in t48:s192:a:a560bec78a5d4f5f t49:s191:a:cc97fe04cb00cd50 t50:s191:b:cc97fe04cb00cd50 t51:s192:b:a560bec78a5d4f5f; do')
s = rep(s, 'SPD=/private/tmp/phpr-s195q-orm-$n$k', 'SPD=/private/tmp/phpr-s195p-orm-$n$k')
s = rep(s, '"$H/s195q-orm-coppia-$t.sh"', '"$H/s195p-orm-coppia-$t.sh"')
s = rep(s, '"$H/orm-out-q-$n$k/rimisura.done"', '"$H/orm-out-p-$n$k/rimisura.done"')
s = rep(s, 'python3 "$H/s195q-confronto.py"', 'python3 "$H/s195p-confronto.py"')
s = rep(s, 'fine "coda q fine:$RS; confronto in s195q-confronto.out; lock rimosso"', 'fine "coda p fine:$RS; confronto in s195p-confronto.out; lock rimosso"')
b = body(s)
for bad in ('s195q', 't38', 't41', 'catena-self', 's190', 'phpr-s195n'):
    assert bad not in b, bad
out('s195p-lancio-coda.sh', SRC, s)
print('ok')
