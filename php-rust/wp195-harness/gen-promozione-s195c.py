#!/usr/bin/env python3
# gen-promozione-s195c.py — genera s195c-promozione.sh, s195c-lancio-promo.sh e s195c-dryrun.sh come COPIE DICHIARATE di
# s195b-promozione.sh, s195b-lancio-promo.sh e s195b-dryrun.sh (ogni sostituzione con assert sul numero di occorrenze; manifest = diff).
# Criterio: s195-criterio-promozione-c.md. Uso: gen-promozione-s195c.py <commit del candidato> [gate invarianti da rendere
# bilaterali ...]. Generato con assistenza AI (Claude Fable 5.2).
import os, subprocess, sys
os.chdir(os.path.dirname(os.path.abspath(__file__)))
COMMIT = sys.argv[1]

def rep(s, old, new, n=1):
    assert s.count(old) == n, (old[:70], s.count(old))
    return s.replace(old, new)

def line_from(s, start):
    assert s.count(start) == 1, (start[:70], s.count(start))
    t = s[s.index(start):]
    return t[:t.index('\n')]

s = open('s195b-promozione.sh', encoding='utf-8').read()
head_old = s[:s.index('# Testo S-193/')]
head_new = '''#!/bin/bash
# s195c-promozione.sh — gate di PROMOZIONE del tree «pin s192 + allargamento int -> float nelle unioni in modo stretto» → pin phpr
# s193 (criterio wp195-harness/s195-criterio-promozione-c.md; s192 resta nello stash; delibera dell'utente 04/12). COPIA DICHIARATA
# di s195b-promozione.sh (manifest s195c-promozione-copia.diff, generatore gen-promozione-s195c.py) coi SOLI adattamenti: (1) tag
# s193, etichette dello stash s191 → s192 (il pin del SERVER resta com'era: le sue tre righe sono protette nel generatore),
# verdetto s195c-promo-verdetto.out, uscite in promo-out-c; (2) CANDIDATO = braccio sul commit passato al generatore; precondizione
# = accettazione s195w4 rc=0; (3) REF = stash phpr-s192 (a560bec78a5d4f5f); (4) un gate BILATERALE in più (sonde/r02); (5) il
# CANCELLO DELLE SONDE di REGOLE §9 (scripts/sonde-gate.py) due volte: in precondizione sul candidato e, nato il pin, sul pin,
# contro s192, s191 e s190; (6) dichiarazioni PRE riscritte. Testo dell'intestazione precedente in s195b-promozione.sh.
'''
body = s[len(head_old):]
body = rep(body, 'server s191 di record', 'server @@SERVER@@ di record')
body = rep(body, 'php-server-s191', 'php-server-@@SERVER@@', 2)
assert body.count('s193') == 0
body = body.replace('s192', 's193').replace('s191', 's192')
body = rep(body, '@@SERVER@@', 's191', 3)
s = head_new + body
s = rep(s, 'OUT="$H15/promo-out-b"; mkdir -p "$OUT"', 'OUT="$H15/promo-out-c"; mkdir -p "$OUT"')
s = rep(s, 'VERD="$H15/s195b-promo-verdetto.out"', 'VERD="$H15/s195c-promo-verdetto.out"')
s = rep(s, 'REF_EXP="cc97fe04cb00cd50"', 'REF_EXP="a560bec78a5d4f5f"')
s = rep(s, 'CAND_COMMIT="${CAND_COMMIT:-ca277fed}"', 'CAND_COMMIT="${CAND_COMMIT:-%s}"' % COMMIT)
s = rep(s, 'accettazione-s195selfP.rc', 'accettazione-s195w4.rc', 2)
s = rep(s, 'accettazione s195selfP rc=', 'accettazione s195w4 rc=', 2)
s = rep(s, '"$H15/s195-self-comportamento.php" \\', '"$H15/s195-self-comportamento.php" "$SRC/sonde/r02_strict_union_widen.php" \\')
SG = '''sonde_gate(){ # $1=etichetta $2=binario: REGOLE §9, nessun passo indietro contro s192, s191, s190
  local n r m
  for n in s192 s191 s190; do
    python3 "$SRC/scripts/sonde-gate.py" "$STASH/phpr-$n" "$2" "$SRC/sonde" > "$OUT/sonde-$1-$n.out" 2>&1; r=$?
    [ "$r" -le 1 ] || stop "cancello delle sonde ($1 contro $n): apparato rc=$r — STOP"
    if [ "$n" = s192 ]; then m=$(grep -c '^BITE' "$OUT/sonde-$1-$n.out"); else m=$(grep -c '^BITE.*(was right)$\|^BITE.*(new error)$' "$OUT/sonde-$1-$n.out"); fi  # criterio c p.15
    [ "$m" = 0 ] || stop "cancello delle sonde ($1 contro $n): MORDE ($m) — $(tail -1 "$OUT/sonde-$1-$n.out") — STOP"
    note "cancello delle sonde ($1 contro $n): $(tail -1 "$OUT/sonde-$1-$n.out") · errori persi registrati: $(grep '^BITE.*(lost error)$' "$OUT/sonde-$1-$n.out" | cut -d' ' -f2 | tr '\n' ' ')"
  done
}
'''
l = line_from(s, 'git merge-base --is-ancestor "$CAND_COMMIT" HEAD')
s = rep(s, l, l + '\n' + SG + 'sonde_gate candidato "$CAND"')
s = rep(s, line_from(s, 'note "PRE: DICHIARAZIONE dei cambiamenti del pin'), 'note "PRE: DICHIARAZIONE dei cambiamenti del pin s193 rispetto a s192 (per nome, wp195-harness/s195-criterio-promozione-c.md p.1-3): in strict_types un int verso una unione con float e senza int si allarga a float (parametri, proprieta, promosse, default); su s192 era un TypeError, falso anche per self|float che s191 lasciava passare. Residui dichiarati al p.3. Nessun altro cambio di codice."')
l = line_from(s, 'bilat s195self "$H15/s195-self-comportamento.php"')
s = rep(s, l, l + '\nbilat s195union "$SRC/sonde/r02_strict_union_widen.php" "" "allargamento int -> float nelle unioni in modo stretto (S-195, promozione c)" -d log_errors=0 -d display_errors=1')
for a in sys.argv[2:]:
    l = line_from(s, 'invar %s ' % a)
    s = rep(s, l, 'bilat' + l[len('invar'):] + ' -d log_errors=0 -d display_errors=1')
s = rep(s, '\necho 0 > "$OUT/rcb"\n', '\nsonde_gate pin "$HOME/Claude/php-rust-output/release/phpr"\n\necho 0 > "$OUT/rcb"\n')
bodychk = '\n'.join(x for x in s.split('\n') if not x.startswith('#'))
for bad in ('s195selfP', 'cc97fe04cb00cd50', 'ca277fed', 'promo-out-b', 's195b'):
    assert bad not in bodychk, bad
open('s195c-promozione.sh', 'w', encoding='utf-8').write(s); os.chmod('s195c-promozione.sh', 0o755)
subprocess.run('diff s195b-promozione.sh s195c-promozione.sh > s195c-promozione-copia.diff', shell=True)

t = open('s195b-lancio-promo.sh', encoding='utf-8').read()
t = rep(t, '# s195b-lancio-promo.sh — lanciatore DETACHED della catena di promozione s195b → pin s192 (s195b-promozione.sh).', '# s195c-lancio-promo.sh — lanciatore DETACHED della catena di promozione s195c → pin s193 (s195c-promozione.sh).\n# COPIA DICHIARATA di s195b-lancio-promo.sh (manifest s195c-lancio-promo-copia.diff, generatore gen-promozione-s195c.py): path/tag e soglia del disco tornata a 10G (veto S-188).')
t = rep(t, 'H="$SRC/wp195-harness"; O="$H/promo-out-b"; mkdir -p "$O"', 'H="$SRC/wp195-harness"; O="$H/promo-out-c"; mkdir -p "$O"')
t = rep(t, 'export PROMO_SP="/private/tmp/promo-s195b-sp"', 'export PROMO_SP="/private/tmp/promo-s195c-sp"')
t = rep(t, 'echo "s195b promozione pin s192 ', 'echo "s195c promozione pin s193 ')
t = rep(t, '(TOKEN s195b-promo)', '(TOKEN s195c-promo)')
t = rep(t, '"$H/s195b-promozione.sh" >> "$LOG" 2>&1', '"$H/s195c-promozione.sh" >> "$LOG" 2>&1')
t = rep(t, '-lt 7 ]', '-lt 10 ]')
t = rep(t, '< 7G (soglia del lancio, criterio s195b p.11)', '< 10G (soglia del veto S-188)', 2)
tb = '\n'.join(x for x in t.split('\n') if not x.startswith('#'))
assert 's195b' not in tb and 'promo-out-b' not in tb
open('s195c-lancio-promo.sh', 'w', encoding='utf-8').write(t); os.chmod('s195c-lancio-promo.sh', 0o755)
subprocess.run('diff s195b-lancio-promo.sh s195c-lancio-promo.sh > s195c-lancio-promo-copia.diff', shell=True)

d = open('s195b-dryrun.sh', encoding='utf-8').read()
d = rep(d, '# s195b-dryrun.sh — S-195 promotion b to pin s192, criterion s195-criterio-promozione-b.md p.7;', '# s195c-dryrun.sh — S-195 promotion c to pin s193, criterion s195-criterio-promozione-c.md p.8; declared copy of s195b-dryrun.sh (names only).\n# Previous header: S-195 promotion b to pin s192, p.7;')
d = rep(d, 'release/phpr-s191"', 'release/phpr-s192"')
d = rep(d, '"$W/s195b-promozione.sh"', '"$W/s195c-promozione.sh"', 3)
d = rep(d, 'OUT="$W/out/dryrun-b"; rm -rf "$OUT"; mkdir -p "$OUT"; V="$W/out/dryrun-b.out"', 'OUT="$W/out/dryrun-c"; rm -rf "$OUT"; mkdir -p "$OUT"; V="$W/out/dryrun-c.out"')
d = rep(d, '"$W/out/dryrun-b.rc"', '"$W/out/dryrun-c.rc"', 2)
open('s195c-dryrun.sh', 'w', encoding='utf-8').write(d); os.chmod('s195c-dryrun.sh', 0o755)
subprocess.run('diff s195b-dryrun.sh s195c-dryrun.sh > s195c-dryrun-copia.diff', shell=True)
print('ok', s.count('s193'), s.count('s192'), s.count('s191'))
