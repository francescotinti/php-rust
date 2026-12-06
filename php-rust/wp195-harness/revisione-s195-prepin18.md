# Revisione pre-pin S-195, diciottesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

28 sonde in `/private/tmp/claude-501/rev195t/` (883 righe sorgente, 844 di uscita), 2 minimi in `min/`. Nessun panico o timeout del candidato.
Cancello vs s192: `sonde-gate: 28 probes, 844 lines · equal to oracle: previous 368, candidate 582 · bites 32` (vs s191: 32). `min/`: 2 sonde, 25 righe, 9 morsi.
(w1) pack per riferimento × proprietà tipizzate/statiche/stretto, (w3) nomi doppi nel pack, parametro fisso per riferimento, generatori corti, ordine buco/TypeError, `#[\Deprecated]`, scritture su proprietà tipizzate, sorgenti di spread, stile WordPress, Reflection con nomi: 0 morsi.

## Morsi (1 radice)

1. **Gli argomenti con nome raccolti nel pack variadico spariscono dagli argomenti della traccia** — `a15_trace_named:1,5,7,9,11,12,14,18,20-25,28,30,31,33,34,36,37,39`, `a17_named_only_pack:2,4,9,19,21,23,26,28,32`, `a05_trace_args:28` (tutti «was right»); minimo `min/m1_trace_named_pack.php`.
   `function v(...$r){return count(debug_backtrace()[0]['args']);} v(k:1)`: oracle 1, s192 1, candidato 0. `v2(5,k:1)` con `v2($a,...$r)`: oracle e s192 `5,1`, candidato `5`. Uguale per `getTrace()` di un'eccezione o di un TypeError del pack (`tv(k:'x')`: oracle/s192 `tv@14('x')`, candidato `tv@14()`), su ogni via: diretta, metodo, statico, `new`, `__invoke`, `__call`, generatore, cufa, spread dinamico, first-class callable.
   Radice: `vm/calls.rs::build_named_frame` mette `frame.argc = hw` (posizione più alta legata: i nomi finiti nel pack non contano) e `vm/mod.rs::current_frame_args` aggiunge il pack solo `if a > v`. Senza un posizionale in eccedenza il pack non viene letto (con `v(5,k:1)` sì).

## Azioni

1. `current_frame_args` (ramo variadico): aggiungere sempre gli elementi a chiave stringa del pack (gli `extra_named_params` di Zend), i posizionali solo se `a > v`; così `func_get_args` resta senza nomi.
2. Dente dal minimo; a15, a17, a05 in `sonde/`.
3. Fuzz: la quarta riga (argomenti della traccia) anche sui casi che NON sollevano errore (`debug_backtrace` nel corpo) e con pack di soli nomi.
4. Rimisurare `n_variadic` dopo la cura.

## Residui (non passi indietro)

- Nome doppio nel pack non rilevato su `f(...$a,...$b)` diretto, `$f(...)`, `C::s(...)`, sorgenti ArrayIterator (`a07` #8,#9,#18-20,#30,#31: tiene l'ultimo valore; oracle «overwrites»).
- `h2(a:1,k:'y')` con `h2(int $a,$b,int ...$r)`: TypeError del pack prima di «Too few arguments» (`a09` #7).
- `func_get_args()` in un variadico con posizionale in eccedenza più nome include il nome (`v4(1,k:1)`: 2, oracle 1; s192 uguale).
- Traccia: i nomi del pack senza chiave (`v3(1, 2, 'x')`, oracle `v3(1, k: 2, j: 'x')`); `unset($r)` del pack toglie gli argomenti (`u4(1)`, oracle `u4(1,2,3)`) — uguali su s192.
