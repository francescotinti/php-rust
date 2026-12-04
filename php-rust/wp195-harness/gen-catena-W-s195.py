#!/usr/bin/env python3
# gen-catena-W-s195.py — genera s195-catena-W.sh (criterio s195-criterio-promozione-c.md p.6-7) come COPIA DICHIARATA di
# s195-catena-selfP.sh: cambiano i due commit, i nomi dei file (selfP -> W) e si aggiunge, preso il lock, l'accettazione s195w.
# Manifest: s195-catena-W-copia.diff. Generato con assistenza AI (Claude Fable 5.2).
import os, subprocess
os.chdir(os.path.dirname(os.path.abspath(__file__)))
def rep(s, old, new, n=1):
    assert s.count(old) == n, (old[:70], s.count(old)); return s.replace(old, new)
s = open('s195-catena-selfP.sh', encoding='utf-8').read()
s = rep(s, '#!/bin/bash\n', '#!/bin/bash\n# s195-catena-W.sh — S-195, promotion c (criterion s195-criterio-promozione-c.md p.6-7): acceptance s195w, then the instruction count\n# of the strict-union widening, commit before the cure (B) against the commit of the cure (A). DECLARED COPY of s195-catena-selfP.sh\n# (generator gen-catena-W-s195.py, manifest s195-catena-W-copia.diff). Previous header below.\n')
s = rep(s, 'B=c0c19492908c930767b83d5f5502f17296513200; A=ca277fed0acd60295fcb2d7448717174000c6d08', 'B=f9ccc80233944e644c8121a5120797f723fde34e; A=06687c00872e45a11877f2c48eb2ea616d20f418')
l = 'REPS=2 python3 "$W4/s194-orm-istruzioni.py" B=$B A=$A'
s = rep(s, l, 'bash "$P/wp192-harness/s192-accettazione.sh" s195w > "$O/catena-W-acc.log" 2>&1; r=$?\necho "accettazione s195w: rc=$r" >> "$V"; cat "$P/wp192-harness/out/accettazione-s195w.out" >> "$V"; [ "$r" = 0 ] || { rm -f "$LOCK"; echo 1 > "$O/catena-selfP.rc"; : > "$O/catena-selfP.done"; exit 1; }\n' + l)
n = s.count('selfP'); s = s.replace('catena-selfP', 'catena-W').replace('phpr-s195selfP', 'phpr-s195W')
body = '\n'.join(x for x in s.split('\n') if not x.startswith('#'))
assert 'selfP' not in body and 'ca277fed' not in body, 'residuo'
open('s195-catena-W.sh', 'w', encoding='utf-8').write(s); os.chmod('s195-catena-W.sh', 0o755)
subprocess.run('diff s195-catena-selfP.sh s195-catena-W.sh > s195-catena-W-copia.diff', shell=True)
print('ok', n)
