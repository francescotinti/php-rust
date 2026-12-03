#!/usr/bin/env python3
# gen-notte-s195m.py — genera i lanciatori della NOTTE m di S-195 (criterio s195-criterio-notte-m.md: s192 contro s191) come COPIE
# DICHIARATE degli script della notte n e della coda q, ogni sostituzione con assert, manifest = diff vecchio/nuovo:
#   s195m-lancio-notte.sh        <- s195n-lancio-notte.sh       (gate di finestra INVARIATI; guardia b9 + 4 ORM + 2 WP + confronto)
#   s195m-orm-coppia-t42..t45.sh <- s195q-orm-coppia-t39.sh     (coppia dbal+ORM @ copia dello stash s191 / s192)
#   s195m-pair-s191/s192.sh      <- s195n-pair-s191.sh          (coppia WP full+media t46 @ s191 / t47 @ s192)
#   s195m-pair109-s191/s192.sh   <- s195n-pair109-s191.sh       (binario = copia dello stash)
# Generato con assistenza AI (Claude Fable 5.2).
import os, subprocess
os.chdir(os.path.dirname(os.path.abspath(__file__)))
H = {'s191': 'cc97fe04cb00cd50', 's192': 'a560bec78a5d4f5f'}
BIN = '/private/tmp/phpr-s195m-bin'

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

for (S, T, K) in (('s191', 't42', 'a'), ('s192', 't43', 'a'), ('s192', 't44', 'b'), ('s191', 't45', 'b')):
    SRC = 's195q-orm-coppia-t39.sh'
    o = open(SRC, encoding='utf-8').read(); D = 'orm-out-m-%s%s' % (S, K)
    o = rep(o, '#!/bin/bash\n', '#!/bin/bash\n'
            '# s195m-orm-coppia-%s.sh — S-195 notte m: coppia dbal+ORM %s @ copia dello STASH %s, disegno bilanciato (criterio notte-m p.2).\n'
            '# COPIA DICHIARATA di %s (manifest accanto, generatore gen-notte-s195m.py) coi SOLI adattamenti: binario in %s,\n'
            '# cartella %s, verdetto s195m-orm-coppia-verdetto-%s.out, PIN_ATTESO, etichette. Testo precedente sotto:\n' % (T, T, S, SRC, BIN, D, T))
    o = rep(o, 'PHPR="/private/tmp/phpr-s195n-bin/phpr-s191"', 'PHPR="%s/phpr-%s"' % (BIN, S))
    o = rep(o, 'OUT="$H/orm-out-q-s191a"; mkdir -p "$OUT"', 'OUT="$H/%s"; mkdir -p "$OUT"' % D)
    o = rep_all(o, 'orm-out-q-s191a/', D + '/')
    o = rep(o, 'VERD="$H/s195q-orm-coppia-verdetto-t39.out"', 'VERD="$H/s195m-orm-coppia-verdetto-%s.out"' % T)
    o = rep(o, 'PIN_ATTESO="${PIN_ATTESO:-cc97fe04cb00cd50}"', 'PIN_ATTESO="${PIN_ATTESO:-' + H[S] + '}"')
    o = rep(o, 'print("coppia-t39 @ s191 (user CPU;', 'print("coppia-%s @ %s (user CPU;' % (T, S))
    o = rep(o, '{ echo "== s195 coppia t39 dbal+ORM (stash s191 MISURATO $PINM', '{ echo "== s195 coppia %s dbal+ORM (stash %s MISURATO $PINM' % (T, S))
    b = body(o)
    for bad in ('orm-out-q-', 's195q-orm', 't39', 'phpr-s195n-bin'):
        assert bad not in b, bad
    out('s195m-orm-coppia-%s.sh' % T, SRC, o)

for (S, T) in (('s191', 't46'), ('s192', 't47')):
    SRC = 's195n-pair-s191.sh'
    p = open(SRC, encoding='utf-8').read()
    p = rep(p, '#!/bin/bash\n', '#!/bin/bash\n'
            '# s195m-pair-%s.sh <tentativo> — S-195 notte m: coppia full/media WP %s @ copia dello STASH %s (s192 contro s191 nella stessa\n'
            '# notte). COPIA DICHIARATA di s195n-pair-s191.sh (manifest accanto, generatore gen-notte-s195m.py) coi SOLI adattamenti: binario in\n'
            '# %s, pair109 = copia dichiarata con lo stesso binario, etichette %s/%s. Testo precedente sotto:\n' % (S, T, S, BIN, T, S))
    p = rep(p, 'PHPR="/private/tmp/phpr-s195n-bin/phpr-s191"', 'PHPR="%s/phpr-%s"' % (BIN, S))
    p = rep(p, '"$H/s195n-pair109-s191.sh" "$mode"', '"$H/s195m-pair109-%s.sh" "$mode"' % S)
    p = rep(p, '== s195 coppia t32: WP full+media @ stash s191 MISURATO', '== s195 coppia %s: WP full+media @ stash %s MISURATO' % (T, S))
    p = rep_all(p, 'med_t32', 'med_' + T)
    p = rep(p, 'mediana_t32=', 'mediana_%s=' % T)
    p = rep_all(p, 'stash s191 (notte S-195, s191 contro s190)', '@@N@@')
    if S != 's191':
        lines = p.split('\n')
        lines = [l if l.startswith('#') else l.replace('stash s191', 'stash ' + S) for l in lines]
        p = '\n'.join(lines)
    p = rep_all(p, '@@N@@', 'stash %s (notte m S-195, s192 contro s191)' % S)
    b = body(p)
    for bad in ('t32', 'phpr-s195n', 's195n-pair109'):
        assert bad not in b, bad
    if S == 's192': assert 'stash s191:' not in b and 'stash s191 MIS' not in b
    out('s195m-pair-%s.sh' % S, SRC, p)
    SRC = 's195n-pair109-s191.sh'
    q = open(SRC, encoding='utf-8').read()
    q = rep(q, 'PHPR="/private/tmp/phpr-s195n-bin/phpr-s191"  # s195n: stash copy (declared copy of pair109.sh, generator gen-notte-s195.py)',
            'PHPR="%s/phpr-%s"  # s195m: stash copy (declared copy of s195n-pair109-s191.sh, generator gen-notte-s195m.py)' % (BIN, S))
    assert 'phpr-s195n' not in q
    out('s195m-pair109-%s.sh' % S, SRC, q)

SRC = 's195n-lancio-notte.sh'
s = open(SRC, encoding='utf-8').read()
head = '''#!/bin/bash
# s195m-lancio-notte.sh — NOTTE m di S-195 (criterio wp195-harness/s195-criterio-notte-m.md): CATENA UNICA, un solo lock TOKEN s195,
# gate di finestra INVARIATI, poi in ORDINE: (1) guardia b9 = s186-guardia.sh INVARIATO (A = stash s183, Z gemello S-186, B =
# CANONICO s192) · (2) ORM t42 @ s191, t43 @ s192, t44 @ s192, t45 @ s191 · (3) WP t46 @ s191 · (4) WP t47 @ s192 · poi
# s195m-notte-confronto.py. COPIA DICHIARATA di s195n-lancio-notte.sh (manifest s195m-lancio-notte-copia.diff, generatore
# gen-notte-s195m.py) coi SOLI adattamenti: cartella catena-out-m e file catena-s195m.done, etichette, blocco finale con la guardia
# b9, le quattro coppie ORM e le due WordPress sui binari copiati dallo stash in @BIN@. Si lancia dalla sua cartella come
# "bash ./s195m-lancio-notte.sh".
'''.replace('@BIN@', BIN)
s = head + s[s.index('set -u\n'):]
s = rep_all(s, 'catena-out-n', 'catena-out-m', 6)
s = rep(s, 'catena-s195n.done"', 'catena-s195m.done"', 2)
s = rep(s, 'echo "s195 notte b8+t34+t35+t33+t32 @ s191/s190 $(date', 'echo "s195 notte m b9+t42..t47 @ s192/s191 $(date')
s = rep(s, '== dichiarazione finestra quieta NOTTE S-195 (b8, t34, t35, t33, t32)', '== dichiarazione finestra quieta NOTTE m S-195 (b9, t42-t45, t46, t47)')
s = rep(s, '— (1) guardia b8, (2) ORM t34, (3) ORM t35, (4) WP t33, (5) WP t32" >> "$LOG"', '— (1) guardia b9, (2) ORM t42-t45, (3) WP t46, (4) WP t47" >> "$LOG"')
anchor = 'BIN=/private/tmp/phpr-s195n-bin; mkdir -p "$BIN"'
assert s.count(anchor) == 1
s = s[:s.index(anchor)] + '''BIN=@BIN@; mkdir -p "$BIN"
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
'''.replace('@BIN@', BIN)
b = body(s)
for bad in ('s195n', 'b8', 't32', 't33', 't34', 't35', 'catena-out-n', '97e000aa00fe802e'):
    assert bad not in b, bad
out('s195m-lancio-notte.sh', SRC, s)
print('ok')
