#!/usr/bin/env python3
# gen-notte-s195.py — genera i lanciatori della NOTTE di S-195 (criterio s195-criterio-notte.md: s191 contro s190 nella stessa notte)
# come COPIE DICHIARATE degli script della notte b / coda c del 26/11, ogni sostituzione con assert, manifest = diff vecchio/nuovo:
#   s195n-lancio-notte.sh          <- wp194-harness/s194c-lancio-coda.sh    (gate di finestra INVARIATI; guardia b8 + 4 passi + confronto)
#   s195n-orm-coppia-t34/t35.sh    <- wp194-harness/s194b-orm-coppia-t31.sh (coppia dbal+ORM @ copia dello stash s191 / s190)
#   s195n-pair-s191/s190.sh        <- wp194-harness/s194b-pair.sh           (coppia WP full+media t32 @ s191 / t33 @ s190)
#   s195n-pair109-s191/s190.sh     <- wp109-harness/pair109.sh              (binario = copia dello stash)
# Generato con assistenza AI (Claude Fable 5.2).
import os, subprocess
os.chdir(os.path.dirname(os.path.abspath(__file__)) + '/..')
PINS = [('s191', 'cc97fe04cb00cd50', 't34', 't32'), ('s190', '97e000aa00fe802e', 't35', 't33')]
BIN = '/private/tmp/phpr-s195n-bin'

def rep(s, old, new, n=1):
    assert s.count(old) == n, (old[:80], s.count(old), n)
    return s.replace(old, new)

def rep_all(s, old, new, at_least=1):
    c = s.count(old); assert c >= at_least, (old[:80], c)
    return s.replace(old, new)

def out(name, src, text):
    p = 'wp195-harness/' + name
    open(p, 'w', encoding='utf-8').write(text); os.chmod(p, 0o755)
    d = subprocess.run(['diff', src, p], capture_output=True, text=True).stdout
    open(p[:-3] + '-copia.diff', 'w', encoding='utf-8').write(d)

for (S, HASH, TO, TW) in PINS:
    SRC = 'wp194-harness/s194b-orm-coppia-t31.sh'
    o = open(SRC, encoding='utf-8').read()
    o = rep(o, '#!/bin/bash\n', '#!/bin/bash\n'
            '# s195n-orm-coppia-%s.sh — S-195 notte: coppia dbal+ORM %s @ copia dello STASH %s (s191 contro s190 nella stessa notte).\n'
            '# COPIA DICHIARATA di wp194-harness/s194b-orm-coppia-t31.sh (manifest accanto, generatore gen-notte-s195.py) coi SOLI\n'
            '# adattamenti: harness wp195, binario = copia dello stash in %s (non la canonica), cartella orm-out-n-%s, verdetto\n'
            '# s195n-orm-coppia-verdetto-%s.out, PIN_ATTESO, etichette. Costanti E5 dal lanciatore, INVARIATE. Testo precedente sotto:\n' % (TO, TO, S, BIN, S, TO))
    o = rep(o, 'H="$REPO/wp194-harness"', 'H="$REPO/wp195-harness"')
    o = rep(o, 'PHPR="$HOME/Claude/php-rust-output/release/phpr"', 'PHPR="%s/phpr-%s"' % (BIN, S))
    o = rep(o, 'OUT="$H/orm-out-b"; mkdir -p "$OUT"', 'OUT="$H/orm-out-n-%s"; mkdir -p "$OUT"' % S)
    o = rep_all(o, 'orm-out-b/', 'orm-out-n-%s/' % S)
    o = rep(o, 'VERD="$H/s194b-orm-coppia-verdetto-t31.out"', 'VERD="$H/s195n-orm-coppia-verdetto-%s.out"' % TO)
    o = rep(o, 'PIN_ATTESO="${PIN_ATTESO:-97e000aa00fe802e}"', 'PIN_ATTESO="${PIN_ATTESO:-' + HASH + '}"')
    o = rep(o, 'print("coppia-t31 @ s190 (user CPU;', 'print("coppia-%s @ %s (user CPU;' % (TO, S))
    o = rep(o, '{ echo "== s194 coppia t31 dbal+ORM (pin s190 MISURATO $PINM', '{ echo "== s195 coppia %s dbal+ORM (stash %s MISURATO $PINM' % (TO, S))
    assert 'php-rust-output/release/phpr' not in o
    out('s195n-orm-coppia-%s.sh' % TO, SRC, o)

    SRC = 'wp194-harness/s194b-pair.sh'
    p = open(SRC, encoding='utf-8').read()
    p = rep(p, '#!/bin/bash\n', '#!/bin/bash\n'
            '# s195n-pair-%s.sh <tentativo> — S-195 notte: coppia full/media WP %s @ copia dello STASH %s (s191 contro s190 nella stessa\n'
            '# notte). COPIA DICHIARATA di wp194-harness/s194b-pair.sh (manifest accanto, generatore gen-notte-s195.py) coi SOLI adattamenti:\n'
            '# harness wp195 (verdetto s195-pair-verdetto-<t>.out, pair195-<t>.done), binario = copia dello stash in %s (non la\n'
            '# canonica), pair109 = copia dichiarata con lo stesso binario, etichette %s/%s. Testo precedente sotto:\n' % (S, TW, S, BIN, TW, S))
    p = rep(p, 'H="$REPO/wp194-harness"', 'H="$REPO/wp195-harness"')
    p = rep(p, 'VERD="$H/s194-pair-verdetto-$T.out"', 'VERD="$H/s195-pair-verdetto-$T.out"')
    p = rep(p, 'DONE="$OUT/pair194-$T.done"', 'DONE="$OUT/pair195-$T.done"')
    p = rep(p, 'rc autoritativo = pair-out/pair194-{T}.done', 'rc autoritativo = pair-out/pair195-{T}.done')
    p = rep(p, 'PHPR="$HOME/Claude/php-rust-output/release/phpr"', 'PHPR="%s/phpr-%s"' % (BIN, S))
    p = rep(p, '== s194 coppia t29: WP full+media @ pin s190 MISURATO', '== s195 coppia %s: WP full+media @ stash %s MISURATO' % (TW, S))
    p = rep_all(p, 'med_t29', 'med_' + TW)
    p = rep(p, 'mediana_t29=', 'mediana_%s=' % TW)
    p = rep_all(p, 'pin s190 (leve di S-194 dopo s186: attribuzione per leva)', 'stash %s (notte S-195, s191 contro s190)' % S)
    p = rep_all(p, 'pin NUOVO s190', 'stash ' + S)
    p = rep(p, '"$H109/pair109.sh" "$mode"', '"$H/s195n-pair109-%s.sh" "$mode"' % S)
    assert 'pair194' not in '\n'.join(l for l in p.split('\n') if not l.startswith('#'))
    out('s195n-pair-%s.sh' % S, SRC, p)
    SRC = 'wp109-harness/pair109.sh'
    q = open(SRC, encoding='utf-8').read()
    q = rep(q, 'PHPR="$HOME/Claude/php-rust-output/release/phpr"', 'PHPR="%s/phpr-%s"  # s195n: stash copy (declared copy of pair109.sh, generator gen-notte-s195.py)' % (BIN, S))
    out('s195n-pair109-%s.sh' % S, SRC, q)

SRC = 'wp194-harness/s194c-lancio-coda.sh'
s = open(SRC, encoding='utf-8').read()
head = '''#!/bin/bash
# s195n-lancio-notte.sh — NOTTE di S-195 (criterio wp195-harness/s195-criterio-notte.md): CATENA UNICA, un solo lock TOKEN s195, gate
# di finestra INVARIATI, poi in ORDINE: (1) guardia b8 = s186-guardia.sh INVARIATO (A = stash s183, Z gemello S-186, B = CANONICO
# s191) · (2) ORM t34 @ s191 · (3) ORM t35 @ s190 · (4) WP t33 @ s190 · (5) WP t32 @ s191 · poi s195n-notte-confronto.py.
# COPIA DICHIARATA di wp194-harness/s194c-lancio-coda.sh (manifest s195n-lancio-notte-copia.diff, generatore gen-notte-s195.py) coi
# SOLI adattamenti: harness wp195, nessuna attesa di una catena precedente, cartella catena-out-n e file catena-s195n.done, etichette,
# blocco finale con la guardia e i quattro passi sui binari copiati dallo stash in @BIN@. Si lancia dalla sua cartella come
# "bash ./s195n-lancio-notte.sh". Testo precedente sotto:
'''.replace('@BIN@', BIN)
s = head + s[s.index('set -u\n'):]
s = rep(s, 'H="/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust/wp194-harness"', 'H="/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust/wp195-harness"')
s = rep_all(s, 'catena-out-c', 'catena-out-n', 6)
s = rep(s, 'catena-s194c.done"', 'catena-s195n.done"', 2)
s = rep(s, 'echo "$(date \'+%F %T\') coda c: attesa fine catena b" >> "$LOG"\n'
        'while [ ! -e "$H/catena-out-b/catena-s194b.done" ]; do sleep 60; done\n'
        'echo "$(date \'+%F %T\') catena b finita ($(cat "$H/catena-out-b/catena-s194b.done")) — attesa quiete CI" >> "$LOG"\n',
        'echo "$(date \'+%F %T\') attesa quiete CI" >> "$LOG"\n')
s = rep(s, 'echo "s194 notte-b coda c t32+t33+t30+t31 @ stash s186/s189 $(date', 'echo "s195 notte b8+t34+t35+t33+t32 @ s191/s190 $(date')
s = rep(s, '(TOKEN s194)', '(TOKEN s195)')
s = rep(s, '== dichiarazione finestra quieta CODA c S-194 (t32, t33, t30, t31)', '== dichiarazione finestra quieta NOTTE S-195 (b8, t34, t35, t33, t32)')
s = rep(s, '— (1) ORM t32, (2) ORM t33, (3) WP t30, (4) WP t31" >> "$LOG"', '— (1) guardia b8, (2) ORM t34, (3) ORM t35, (4) WP t33, (5) WP t32" >> "$LOG"')
anchor = 'BIN=/private/tmp/phpr-s194c-bin; mkdir -p "$BIN"'
assert s.count(anchor) == 1
s = s[:s.index(anchor)] + '''BIN=@BIN@; mkdir -p "$BIN"
for pair in s191:cc97fe04cb00cd50 s190:97e000aa00fe802e; do
  n=${pair%%:*}; h=${pair##*:}
  [ "$(shasum -a 256 "$STASH/phpr-$n" | cut -c1-16)" = "$h" ] || fine "stash $n != $h" "rc=9 stash-$n" 9
  cp "$STASH/phpr-$n" "$BIN/phpr-$n" && chmod 755 "$BIN/phpr-$n"
  [ "$(shasum -a 256 "$BIN/phpr-$n" | cut -c1-16)" = "$h" ] || fine "copia $n != $h" "rc=9 copia-$n" 9
done
CANON="$HOME/Claude/php-rust-output/release/phpr"
PC=$(shasum -a 256 "$CANON" | cut -c1-16)
[ "$PC" = "cc97fe04cb00cd50" ] || fine "pin canonico $PC != s191 cc97fe04cb00cd50" "rc=9 pin" 9
PIN183=$(shasum -a 256 "$STASH/phpr-s183" | cut -c1-16)
[ "$PIN183" = "9a6ae11bf7e900ef" ] || fine "stash s183 $PIN183 != 9a6ae11bf7e900ef" "rc=9 stash183" 9
ZB="$REPO/wp186-harness/ab-out/s186-leva/phpr-Z"
[ "$(shasum -a 256 "$ZB" 2>/dev/null | cut -c1-16)" = "23c0a94c26db62eb" ] || fine "gemello Z assente o diverso ($ZB)" "rc=9 Z" 9
[ -e "$REPO/wp186-harness/s186-guardia-verdetto-b8.out" ] && fine "verdetto b8 ESISTE già: spostarlo prima" "rc=7 verdetto-b8" 7
SRVC=$(shasum -a 256 "$HOME/Claude/php-rust-output/release/php-server" | cut -c1-16)
[ "$SRVC" = "c413398a44f9b0a4" ] || fine "server canonico $SRVC != s191 c413398a44f9b0a4" "rc=9 server" 9
for v in s195n-orm-coppia-verdetto-t34.out s195n-orm-coppia-verdetto-t35.out s195-pair-verdetto-t32.out s195-pair-verdetto-t33.out; do
  [ -e "$H/$v" ] && fine "verdetto $v ESISTE già: spostarlo prima" "rc=7 $v" 7
done
echo "$(date '+%F %T') binari copiati e verificati in $BIN · canonico $PC (s191) · stash s183 $PIN183 · server $SRVC · Z ok — (1) GUARDIA b8 (A=stash s183, Z, B=CANONICO s191, R=5)" >> "$LOG"
PIN="$STASH/phpr-s183" Z="$ZB" B="$CANON" R=5 RE3=3 TAG=b8 /bin/bash "$REPO/wp186-harness/s186-guardia.sh"
rc0=$?; GR="$(cat "$REPO/wp186-harness/guardia-out-b8/guardia.done" 2>/dev/null)"
export E5=1 ORA_REF2=4.870 SENT_LO=4.81 SENT_HI=4.93 REF2_MIN=34.23 REF2_MAX=34.31
echo "$(date '+%F %T') guardia b8 fine rc=$rc0 ($GR) — (2) ORM t34 @ s191" >> "$LOG"
SPD=/private/tmp/phpr-s195n-orm-s191; mkdir -p "$SPD"
PIN_ATTESO=cc97fe04cb00cd50 MAPPA_SP="$SPD" /bin/bash "$H/s195n-orm-coppia-t34.sh"
rc1=$?; R1="$(cat "$H/orm-out-n-s191/rimisura.done" 2>/dev/null)"
echo "$(date '+%F %T') t34 fine rc=$rc1 ($R1) — (3) ORM t35 @ s190" >> "$LOG"
SPD=/private/tmp/phpr-s195n-orm-s190; mkdir -p "$SPD"
PIN_ATTESO=97e000aa00fe802e MAPPA_SP="$SPD" /bin/bash "$H/s195n-orm-coppia-t35.sh"
rc2=$?; R2="$(cat "$H/orm-out-n-s190/rimisura.done" 2>/dev/null)"
echo "$(date '+%F %T') t35 fine rc=$rc2 ($R2) — (4) WP t33 @ s190" >> "$LOG"
PIN_ATTESO=97e000aa00fe802e SRV_ATTESO="$SRVC" /bin/bash "$H/s195n-pair-s190.sh" t33
rc3=$?; R3="$(cat "$H/pair-out/pair195-t33.done" 2>/dev/null)"
echo "$(date '+%F %T') t33 fine rc=$rc3 ($R3) — (5) WP t32 @ s191" >> "$LOG"
PIN_ATTESO=cc97fe04cb00cd50 SRV_ATTESO="$SRVC" /bin/bash "$H/s195n-pair-s191.sh" t32
rc4=$?; R4="$(cat "$H/pair-out/pair195-t32.done" 2>/dev/null)"
python3 "$H/s195n-notte-confronto.py" >> "$LOG" 2>&1
RC=0; for r in "$rc1" "$rc2" "$rc3" "$rc4"; do [ "$r" -gt "$RC" ] && RC=$r; done
fine "notte fine: b8 rc=$rc0 · t34 rc=$rc1 · t35 rc=$rc2 · t33 rc=$rc3 · t32 rc=$rc4; confronto in s195n-notte-confronto.out; lock rimosso" "rc=$RC b8=[$GR] t34=[$R1] t35=[$R2] t33=[$R3] t32=[$R4]" "$RC"
'''.replace('@BIN@', BIN)
b = s[s.index('set -u\n'):]
for bad in ('s194', 'wp194', 'catena-out-c', 'catena-out-b', 't30', 't31', 's186:', 's189'):
    assert bad not in b, bad
out('s195n-lancio-notte.sh', SRC, s)
print('ok')
