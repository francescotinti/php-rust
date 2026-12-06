# Revisione pre-pin S-195, ventottesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

14 sonde in `/private/tmp/claude-501/rev195ad/` (`r28d_*`, 717 righe sorgente, 978 di uscita) più 5 minimi in `min/`. Nessun panico, timeout, rc anomalo; fuga `phpr:` = 0.
Cancello vs s192: `sonde-gate: 14 probes, 978 lines · equal to oracle: previous 273, candidate 606 · bites 13` (`r28d_holes.php:1` è disallineamento: il candidato lì è uguale all'oracle). `min/`: `sonde-gate: 5 probes, 19 lines · equal to oracle: previous 8, candidate 7 · bites 11`.
Fuori cartella: fuzz `fz/` (100 file, semi 280000–280099: gerarchia a 3 livelli × visibilità × magici × 12 creatori), giudicato per elemento: solo le radici 1 e 4.
0 morsi su ArrayObject, buchi, generatori corti, enum, Deprecated, proprietà strette, spread, prelude, serialize.

## Morsi (4 radici, tutte in e1/e2)

1. **Nome della closure sulla classe chiamata** («was right») — `min/m1`, `min/m4`, `r28d_lsb_bind.php:43`. `is_callable(B::mk(),false,$n)` con `mk(){return static::m(...);}` e `m` ereditato da A: oracle/s192 `"A::m"`, candidato `"B::m"`; trampolino: `"B::pv"` → `"E::pv"`. Radice: `vm/calls.rs` `make_method_closure`, `disp` da `cid` invece che dalla classe che definisce (`defc`).
2. **Marche in banda accettate dall'utente** («lost error») — `min/m2`, `r28d_tramp.php:3,8,13`. `Closure::fromCallable(['N','pub',"\0N"])`, `fromCallable([$g,'j'], true)`, `$c=['G','in',"\0G"]; $c(...)`: oracle e s192 errore, candidato esegue. Radice: braccio `fromCallable` di `vm/calls.rs` + `named_call::fcc_lexical`.
3. **Nome di metodo con due NUL iniziali** («new error») — `min/m3`, `r28d_nul.php:21,23,29,55,57,63`. `$m="\0\0nope"; ($g->$m(...))(...['a'=>1])`: oracle e s192 valore, candidato `Unknown named parameter $a`. Radice: `named_call.rs` `enter_authorized_named` (`starts_with("\0\0")`) e `tramp_name`: non distinguono i NUL dell'utente dal segno.
4. **Privato in ombra, spread con nomi** («new error») — `min/m5`. `A{private function m($pa)…; mk(){return $this->m(...);}}`, `B extends A{public function m($pb)}`, `((new B)->mk())(...['pa'=>1])`: oracle `["A::m",1]`, s192 `["B::m",1]`, candidato `Unknown named parameter $pa`. Radice: `make_method_closure` risolve su `cid` senza la precedenza del privato dello scope; il binder lega i nomi sul metodo sbagliato.

## Azioni

1. `disp` dalla classe che definisce il metodo (o `__call`).
2. Segno fuori banda: op/host dedicato invece del secondo argomento e del terzo elemento; `fromCallable` utente con ≠1 argomenti o array ≠2 rifiutato.
3. Trampolino marcato solo da `fn_idx`, senza NUL nel nome.
4. Privato dello scope creatore prima di `resolve_method_runtime`.
5. Denti dai cinque minimi.

## Residui (non passi indietro)

- `bindTo`/`call` con istanza su trampolino statico nascosto non rifiutati (`r28d_tramp_callers.php:90,206`: il cancello li conta; uguale su s192 per metodo mancante).
- Traccia del trampolino senza il frame `T->h`.
- `static::m(...)` nei trait e `parent::m(...)`: parse error (ogni pin).
- `ArrayObject::getFlags()` mancante.
