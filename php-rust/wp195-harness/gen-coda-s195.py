#!/usr/bin/env python3
# gen-coda-s195.py — genera s195-promo-coda.sh: la CODA della catena di promozione s195-promozione.sh, cioe' i soli gate che la
# catena non ha eseguito il 28/11 (fermata da «E2 calma CPU» dopo 30 tentativi, col pin s191 gia' nato e batteria, corpus e gate
# di fixture verdi). COPIA DICHIARATA: testa (variabili e funzioni) + blocco da «# E2» alla fine, tagliati dalla catena stessa;
# manifest s195-promo-coda-copia.diff. Criterio: s195-criterio-promozione.md p.14. Generato con assistenza AI (Claude Fable 5.2).
import os, subprocess
os.chdir(os.path.dirname(os.path.abspath(__file__)))
PIN = 'cc97fe04cb00cd50'

def rep(s, old, new, n=1):
    assert s.count(old) == n, (old[:70], s.count(old))
    return s.replace(old, new)

L = open('s195-promozione.sh', encoding='utf-8').read().split('\n')
a = L.index('set -u'); b = next(i for i, l in enumerate(L) if l.startswith('stop(){ '))
e = next(i for i, l in enumerate(L) if l.startswith('# E2 (emenda S-177'))
head = '\n'.join(L[a:b + 1]); tail = '\n'.join(L[e:])
# the only adaptations of the tail: E2 waits for calm without a cap on the attempts (user, 28/11: «attendi»), threshold unchanged;
# a failed attempt goes to the log, not to the verdict (one line every 2 minutes for hours is not an outcome)
i = tail.index('for t in $(seq 1 30); do'); assert tail.index('E2OK=1') < i < tail.index('QOK=1')
tail = tail[:i] + 'for t in $(seq 1 100000); do' + tail[i + len('for t in $(seq 1 30); do'):]
tail = rep(tail, '  note "promozione E2 calma CPU: tentativo $t FALLITO (campioni:$smp %)"', '  echo "E2 calma CPU: tentativo $t FALLITO (campioni:$smp %) $(date +%T)"')
tail = rep(tail, 'note "PROMOZIONE COMPLETA rc=0 (da promo-out/rcb): pin s191 = $H2"', 'note "PROMOZIONE COMPLETA rc=0 (da promo-out/rcb; catena del 28/11 fino ai gate di fixture + coda s195-promo-coda.sh): pin s191 = $H2"')
pre = '''#!/bin/bash
# s195-promo-coda.sh — CODA della promozione → pin phpr s191: E2 calma CPU, quiescenza, micro R=5, conferme post-pin, gate ORM per
# nome, gate http-kernel, ripristino del server di record nella canonica. COPIA DICHIARATA di s195-promozione.sh (generatore
# gen-coda-s195.py, manifest s195-promo-coda-copia.diff) coi SOLI adattamenti: (1) niente build, batteria, pin, corpus, gate di
# fixture (gia' eseguiti e verdi il 28/11, righe nel verdetto); (2) precondizione: canonica == stash phpr-s191 == ''' + PIN + ''';
# (3) E2 aspetta la calma senza tetto di tentativi (soglia 150 % invariata), i tentativi falliti vanno nel log; (4) riga finale.
'''
mid = '''
H2="''' + PIN + '''"
[ "$(shasum -a 256 "$BIN" | cut -c1-16)" = "$H2" ] || stop "CODA PRE: canonica != pin s191 $H2 — STOP"
[ "$(shasum -a 256 "$STASH/phpr-s191" | cut -c1-16)" = "$H2" ] || stop "CODA PRE: stash phpr-s191 != $H2 — STOP"
[ "$(shasum -a 256 "$REF" | cut -c1-16)" = "$REF_EXP" ] || stop "CODA PRE: stash phpr-s190 != $REF_EXP — STOP"
cd "$SRC" || exit 4
rm -f "$OUT/rcb"
note "CODA (criterio p.14): riprende dopo lo stop «E2 calma CPU» del 28/11 18:07; pin s191 = $H2 nella canonica e nello stash; restano E2, quiescenza, micro, conferme post-pin, ORM, http-kernel, server"

'''
s = pre + head + mid + tail
assert 'cargo build' not in s and 'pin-phpr.sh' not in s and 'corpus-gate.sh' not in s
open('s195-promo-coda.sh', 'w', encoding='utf-8').write(s); os.chmod('s195-promo-coda.sh', 0o755)
subprocess.run('diff s195-promozione.sh s195-promo-coda.sh > s195-promo-coda-copia.diff', shell=True)

t = open('s195-lancio-promo.sh', encoding='utf-8').read()
t = rep(t, 'LOG="$O/lancio-promo.log"; LRC="$O/lancio-promo.rc"; LDONE="$O/lancio-promo.done"', 'LOG="$O/lancio-coda.log"; LRC="$O/lancio-coda.rc"; LDONE="$O/lancio-coda.done"')
t = rep(t, '-lt 7 ]', '-lt 5 ]'); t = rep(t, '< 7G (soglia 10G abbassata per delibera 28/11)', '< 5G (la coda non costruisce nulla; delibera 28/11)', 2)
t = rep(t, 'echo "s195 promozione pin s191 ', 'echo "s195 coda promozione pin s191 ')
t = rep(t, '(TOKEN s195-promo)', '(TOKEN s195-promo-coda)')
t = rep(t, '"$H/s195-promozione.sh" >> "$LOG" 2>&1', '"$H/s195-promo-coda.sh" >> "$LOG" 2>&1')
t = rep(t, '# s195-lancio-promo.sh — lanciatore DETACHED della catena di promozione s195 → pin s191 (s195-promozione.sh).', '# s195-lancio-coda.sh — lanciatore DETACHED della CODA della promozione s195 → pin s191 (s195-promo-coda.sh); copia dichiarata di\n# s195-lancio-promo.sh (manifest s195-lancio-coda-copia.diff, generatore gen-coda-s195.py): nomi dei file, soglia disco 5G.')
open('s195-lancio-coda.sh', 'w', encoding='utf-8').write(t); os.chmod('s195-lancio-coda.sh', 0o755)
subprocess.run('diff s195-lancio-promo.sh s195-lancio-coda.sh > s195-lancio-coda-copia.diff', shell=True)
print('ok', len(s.split('\n')))
