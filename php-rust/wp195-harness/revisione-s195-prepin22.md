# Revisione pre-pin S-195, ventiduesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

51 sonde in `/private/tmp/claude-501/rev195x/` (2.527 righe sorgente, 2.095 di uscita) più 3 minimi in `min/`; fuzz mio (11 firme × 23 vie × 1-3 spread, nome letterale in coda; 242 file, 9.592 casi). Nessun panico o timeout.
Cancello vs s192: `sonde-gate: 51 probes, 2095 lines · equal to oracle: previous 900, candidate 1639 · bites 110` (vs s191: identico). `min/`: `3 probes, 143 lines · previous 50, candidate 16 · bites 76`.
0 morsi su: trampolini, classi interne, costruttori tipizzati, generatori, tracce, proprietà tipizzate.

## Morsi (3 radici)

1. **Chiave utente `"\0"` scambiata per la sentinella `POS_AFTER_NAMED`** — `min/m1_nul_key.php` (35 morsi), `fz90*.php`.
   `f(...["\0"=>5])`, metodo, statico, `new`, `$o->$m`, `__invoke`: oracle/s192 `Error: Unknown named parameter $`; candidato `ok [5,2]` (lost error). Con pack o `__call`: oracle/s192 `[1,{"\u0000":5}]`, candidato `[5,[]]` / `["zz",[5]]` (was right).
   Radice: `vm/calls.rs` `POS_AFTER_NAMED = b"\0"` in banda; `split_args_from_array_value`, `named_call.rs::split_spread_named` e `run.rs` `Op::CallSpread` passano la chiave tal quale; `build_named_frame` e il braccio `__call` di `vm/mod.rs` (x2) la legano come posizionale.

2. **Errore d'ordine di `Op::ArgsSpread` prima dell'errore del binder** — `min/m2_order_error.php` (22 morsi), `fz9001:23`, `fz9006:32`.
   `C::s(...['zz'=>1,5])`: oracle/s192 `Unknown named parameter $zz`; `$o->m(...[3,'a'=>4,5])`: oracle/s192 `Named parameter $a overwrites previous argument`; candidato in entrambi `Cannot use positional argument after named argument during unpacking`. Metodo, statico, `new`, classe dinamica (la funzione diretta non morde).
   Radice: `vm/run.rs` `Op::ArgsSpread` solleva `pos_after_named()` mentre costruisce l'array, prima che il binder veda i nomi precedenti (Zend procede elemento per elemento).

3. **Nome letterale dopo uno spread con lo stesso nome** — `min/m3_literal_dup.php` (18 morsi), `fz8038:16`, `fz8074:35`.
   `C::s(...['b'=>1],...[2,3],b: 4)`: oracle/s192 `Named parameter $b overwrites previous argument`; candidato `ok [1,4]`.
   Radice: `compile/expr.rs::build_args_array_named` inserisce il nome letterale con `ArrayInsert` (sovrascrive la chiave dello spread; la marca `DUP_NAME` copre solo letterale-letterale e spread-spread). s192 era giusto per caso (collisione col posizionale), tolta da x2.

## Azioni

1. Sentinella `POS_AFTER_NAMED` fuori banda (o lunga come `DUP_NAME`).
2. `ArgsSpread`: non sollevare subito; marcare il posizionale fuori ordine e lasciare l'errore al binder, nell'ordine degli argomenti.
3. `build_args_array_named`: inserire il nome letterale come `spread_name` quando la chiamata ha uno spread.
4. Denti dai tre minimi, poi in `sonde/`.

## Residui (non passi indietro)

- `new ArrayObject(...[[1,2]],...['flags'=>1])`, `str_replace(...['a','b'],...['subject'=>'abc'])` e altri builtin: «Unknown named parameter» / «does not accept unknown named parameters» (uguale su s192).
- `$M->zz(...['a'=>1],...[5],c: 9)`: «unsupported method call mixing argument unpacking and named arguments» (uguale su s192).
