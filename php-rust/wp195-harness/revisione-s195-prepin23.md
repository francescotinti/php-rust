# Revisione pre-pin S-195, ventitreesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

44 sonde in `/private/tmp/claude-501/rev195y/` (1.794 righe sorgente, 1.324 di uscita) più 1 minimo in `min/`. Nessun panico, timeout o uscita con `phpr:` (controllo di fuga su tutte le uscite del candidato: 0).
Cancello vs s192: `sonde-gate: 44 probes, 1324 lines · equal to oracle: previous 465, candidate 804 · bites 16`. `min/`: `1 probes, 12 lines · previous 1, candidate 2 · bites 10`. s191 non eseguito.
0 morsi su: z3 (nomi letterali dopo spread), z1/z4 (chiavi con NUL), `__call`/`__callStatic` per 28 vie, classi interne e builtin, stato dopo l'errore.

## Morsi (1 radice, 16 righe)

1. **`from`/`tryFrom` di un enum: la marca d'ordine cancella l'errore** — `min/m1_enum_from_order.php` (10), `k01_enum_order.php:1-8,13,15`, `j01_prelude_order.php:1,2,4,5`, `n01_ns.php:20,21`.
   - `Z::from(...['k'=>1,5])`: oracle `Error: Unknown named parameter $k`; s192 `ValueError: 5 is not a valid backing value`; candidato `ok 0` (Zero) più Deprecated «Passing null».
   - `Z::tryFrom(...['k'=>1,[]])`: s192 `TypeError`; candidato `ok 0`.
   - `Z::from(...['value'=>1,7])`: oracle «Cannot use positional argument after named argument during unpacking»; s192 `ValueError: 7`; candidato `ok 1`.
   - `Z::from(...['k'=>1],...[5])`, `$z::from`, `Z::$from`, `self::from`: uguale (lost error).
   Radice: `vm/mod.rs::dispatch_static_call`, braccio dei builtin d'enum: prende il primo posizionale o il nome `value` e ignora il resto di `named`. Con z2 (`Op::ArgsSpread` smette di leggere e lascia `POS_ORDER`) e x2 (`split_args_from_array_value` marca `POS_AFTER_NAMED`) il posizionale non arriva più in `args`: il braccio chiama `vm_enum_from(None)` senza passare né da `build_named_frame` né da `magic_named_check`. s192 era «giusto per caso» (errore diverso), il candidato non rifiuta più.

## Azioni

1. Nel braccio enum di `dispatch_static_call`: con `named` non vuoto chiamare `magic_named_check` e rifiutare ogni nome diverso da `value` («Unknown named parameter»), `value` più un posizionale («overwrites»), più di un argomento.
2. Censire gli altri consumatori di `(args, named)` che non entrano nel binder (`cases`, `InvokeCtorArgs` senza costruttore, `unknown_named_param` di Generator/Fiber) con la stessa matrice.
3. Dente dal minimo, poi in `sonde/`; aggiungere al controllo di fuga i builtin statici d'enum.

## Residui (non passi indietro)

- `C::r(...[5], b: $v)` con `&$b`: nessuna riscrittura su `$v`; `b: $undef` dà «Undefined variable» (uguale su s192).
- `$o->m(...[5], b: 6)` e `$o?->m(...)`: «unsupported method call mixing argument unpacking and named arguments» (uguale su s192).
- `C::h(...['c'=>1],...[5])` con `h($a,$b,$c=3)`: l'oracle va in segfault (rc=139), non giudicabile; candidato «Argument #1 ($a) not passed», s192 «#2 ($b)».
