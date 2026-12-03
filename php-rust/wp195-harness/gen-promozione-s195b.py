#!/usr/bin/env python3
# gen-promozione-s195b.py — genera s195b-promozione.sh, s195b-lancio-promo.sh e s195b-dryrun.sh come COPIE DICHIARATE di
# s195-promozione.sh, s195-lancio-promo.sh e s195-dryrun.sh (ogni sostituzione con assert sul numero di occorrenze; manifest = diff).
# Criterio: s195-criterio-promozione-b.md. Uso: gen-promozione-s195b.py <commit del candidato> <soglia disco in G> [gate invarianti
# da rendere bilaterali ...]. Generato con assistenza AI (Claude Fable 5.2).
import os, subprocess, sys
os.chdir(os.path.dirname(os.path.abspath(__file__)))
COMMIT = sys.argv[1]; DISK = int(sys.argv[2])

def rep(s, old, new, n=1):
    assert s.count(old) == n, (old[:70], s.count(old))
    return s.replace(old, new)

def line_from(s, start):
    assert s.count(start) == 1, (start[:70], s.count(start))
    t = s[s.index(start):]
    return t[:t.index('\n')]

s = open('s195-promozione.sh', encoding='utf-8').read()
head_old = s[:s.index('# Testo S-193/')]
head_new = '''#!/bin/bash
# s195b-promozione.sh — gate di PROMOZIONE del tree «pin s191 + $closure->__invoke() + self su parametri e proprieta + forma C della
# fetta a registri (spenta)» → pin phpr s192 (criterio wp195-harness/s195-criterio-promozione-b.md; s191 resta nello stash; delibera
# dell'utente 03/12). COPIA DICHIARATA di s195-promozione.sh (manifest s195b-promozione-copia.diff, generatore
# gen-promozione-s195b.py) coi SOLI adattamenti: (1) tag s192, etichette dello stash s190 → s191 (il pin del SERVER php-server-s191
# resta com'era: le sue tre righe sono protette nel generatore), verdetto s195b-promo-verdetto.out, uscite in promo-out-b;
# (2) CANDIDATO = braccio sul commit passato al generatore (out/phpr-cand); precondizione = accettazione s195selfP rc=0; (3) REF =
# stash phpr-s191 (cc97fe04cb00cd50); (4) il dente di self entra come gate BILATERALE; i gate che le cure rendono diversi dallo
# stash passano da invarianti a bilaterali, per nome nel criterio; (5) corpus congelato 1390 per modo; (6) dichiarazioni PRE
# riscritte. La guardia sul disco prima di pin-phpr.sh resta. Testo dell'intestazione precedente in s195-promozione.sh.
'''
body = s[len(head_old):]
body = rep(body, 'server s191 di record', 'server @@SERVER@@ di record')
body = rep(body, 'php-server-s191', 'php-server-@@SERVER@@', 2)
assert body.count('s192') == 0 and body.count('s189') == 0
body = body.replace('s191', 's192').replace('s190', 's191')
body = rep(body, '@@SERVER@@', 's191', 3)
s = head_new + body
s = rep(s, 'OUT="$H15/promo-out"; mkdir -p "$OUT"', 'OUT="$H15/promo-out-b"; mkdir -p "$OUT"')
s = rep(s, 'VERD="$H15/s195-promo-verdetto.out"', 'VERD="$H15/s195b-promo-verdetto.out"')
s = rep(s, 'REF_EXP="97e000aa00fe802e"', 'REF_EXP="cc97fe04cb00cd50"')
s = rep(s, 'CAND_COMMIT="${CAND_COMMIT:-abcbfd90}"', 'CAND_COMMIT="${CAND_COMMIT:-%s}"' % COMMIT)
s = rep(s, 'accettazione-s195J.rc', 'accettazione-s195selfP.rc', 3)
s = rep(s, 'accettazione s195J rc=', 'accettazione s195selfP rc=', 2)
s = rep(s, '"$H15/s195-invio-comportamento.php" \\', '"$H15/s195-invio-comportamento.php" "$H15/s195-self-comportamento.php" \\')
s = rep(s, line_from(s, 'note "PRE: DICHIARAZIONE dei cambiamenti del pin'), 'note "PRE: DICHIARAZIONE dei cambiamenti del pin s192 rispetto a s191 (per nome, wp195-harness/s195-criterio-promozione-b.md p.1-3): closure->__invoke() e le forme [closure, __invoke] (6b74b4cb, catalogo 3.40); self verificato su parametri e proprieta (8790a02a, ca277fed), ritorno self NON verificato per costo; forma C della fetta a registri dietro PHPR_REG_SLICE, spenta (54321342, 7cfbf9aa). Residui dichiarati nel criterio p.3. Corpus: fail-set congelato 1390 per modo (emende dichiarate 29/11 e 03/12)."')
s = rep(s, 'nomi==congelato (1399 per modo, emenda dichiarata 25/11)', 'nomi==congelato (1390 per modo, emende dichiarate 29/11 e 03/12)')
l = line_from(s, 'bilat s195invio "$H15/s195-invio-comportamento.php"')
s = rep(s, l, l + '\nbilat s195self "$H15/s195-self-comportamento.php" "" "dente di self (S-195): self come tipo dichiarato su parametri e proprieta" -d log_errors=0 -d display_errors=1')
for a in sys.argv[3:]:
    l = line_from(s, 'invar %s ' % a)
    s = rep(s, l, 'bilat' + l[len('invar'):] + ' -d log_errors=0 -d display_errors=1')
bodychk = '\n'.join(x for x in s.split('\n') if not x.startswith('#'))
for bad in ('s195J', '1399', '97e000aa00fe802e', 'abcbfd90'):
    assert bad not in bodychk, bad
open('s195b-promozione.sh', 'w', encoding='utf-8').write(s); os.chmod('s195b-promozione.sh', 0o755)
subprocess.run('diff s195-promozione.sh s195b-promozione.sh > s195b-promozione-copia.diff', shell=True)

t = open('s195-lancio-promo.sh', encoding='utf-8').read()
t = rep(t, '# s195-lancio-promo.sh — lanciatore DETACHED della catena di promozione s195 → pin s191 (s195-promozione.sh).', '# s195b-lancio-promo.sh — lanciatore DETACHED della catena di promozione s195b → pin s192 (s195b-promozione.sh).\n# COPIA DICHIARATA di s195-lancio-promo.sh (manifest s195b-lancio-promo-copia.diff, generatore gen-promozione-s195b.py): path/tag e soglia del disco passata al generatore (criterio p.11).')
t = rep(t, 'H="$SRC/wp195-harness"; O="$H/promo-out"; mkdir -p "$O"', 'H="$SRC/wp195-harness"; O="$H/promo-out-b"; mkdir -p "$O"')
t = rep(t, 'export PROMO_SP="/private/tmp/promo-s195-sp"', 'export PROMO_SP="/private/tmp/promo-s195b-sp"')
t = rep(t, 'echo "s195 promozione pin s191 ', 'echo "s195b promozione pin s192 ')
t = rep(t, '(TOKEN s195-promo)', '(TOKEN s195b-promo)')
t = rep(t, '"$H/s195-promozione.sh" >> "$LOG" 2>&1', '"$H/s195b-promozione.sh" >> "$LOG" 2>&1')
t = rep(t, '-lt 7 ]', '-lt %d ]' % DISK)
t = rep(t, '< 7G (soglia 10G abbassata per delibera 28/11)', '< %dG (soglia del lancio, criterio s195b p.11)' % DISK, 2)
open('s195b-lancio-promo.sh', 'w', encoding='utf-8').write(t); os.chmod('s195b-lancio-promo.sh', 0o755)
subprocess.run('diff s195-lancio-promo.sh s195b-lancio-promo.sh > s195b-lancio-promo-copia.diff', shell=True)

d = open('s195-dryrun.sh', encoding='utf-8').read()
d = rep(d, '# s195-dryrun.sh — S-195 promotion to pin s191, criterion s195-criterio-promozione.md p.7', '# s195b-dryrun.sh — S-195 promotion b to pin s192, criterion s195-criterio-promozione-b.md p.7; declared copy of s195-dryrun.sh (names only).\n# Previous header: S-195 promotion to pin s191, p.7')
d = rep(d, 'release/phpr-s190"', 'release/phpr-s191"')
d = rep(d, '"$W/s195-promozione.sh"', '"$W/s195b-promozione.sh"', 3)
d = rep(d, 'OUT="$W/out/dryrun"; rm -rf "$OUT"; mkdir -p "$OUT"; V="$W/out/dryrun.out"', 'OUT="$W/out/dryrun-b"; rm -rf "$OUT"; mkdir -p "$OUT"; V="$W/out/dryrun-b.out"')
d = rep(d, '"$W/out/dryrun.rc"', '"$W/out/dryrun-b.rc"', 2)
open('s195b-dryrun.sh', 'w', encoding='utf-8').write(d); os.chmod('s195b-dryrun.sh', 0o755)
subprocess.run('diff s195-dryrun.sh s195b-dryrun.sh > s195b-dryrun-copia.diff', shell=True)
print('ok', s.count('s192'), s.count('s191'), s.count('s190'))
