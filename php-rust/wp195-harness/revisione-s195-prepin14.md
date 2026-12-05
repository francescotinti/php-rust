# Revisione pre-pin S-195, quattordicesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

Lente semantica. 24 sonde (2553 righe) in `/private/tmp/claude-501/rev195p/`, 24 mini non catturate in `x/`, 3 minimi in `min/`. Nessun crash, panico o timeout nuovo del candidato.
Cancello vs s192: `sonde-gate: 24 probes, 2553 lines · equal to oracle: previous 1472, candidate 1997 · bites 51` (vs s191: 53). Su `x/`: 24 sonde, 274 righe, 6 morsi. Su `min/`: 3 sonde, 32 righe, 12 morsi.

## Morsi (1 radice)

1. **Buco parcheggiato su un chiamato del prelude: file e riga del prelude** — `a01_prelude_hole:2,3,7,8,…,63` (28), `a03_prelude_fn_hole:2,3,…,53,64` (23), `x/u12`, `x/u13`, `x/u15`; minimi `min/m1_prelude_hole_line.php`, `min/m1_prelude_hole_uncaught.php`, `min/m1b_prelude_fn_hole.php`.
   `$o=new ArrayObject([1]); $o->offsetSet(value: 5);` non catturato: oracle e s192 «…Argument #1 ($key) not passed in FILE:3 … thrown in FILE on line 3»; candidato «…in prelude:1361 … thrown in prelude on line 1361». `getLine()/getFile()`: oracle e s192 `3/FILE`, candidato `1361/prelude`. Uguale per metodi, statici (`DateTime::createFromFormat(datetime:…)`), costruttori (`new ReflectionProperty(property:'x')`) e funzioni (`hash_file(filename:…)`, `hash_init(flags:0)`), anche via `call_user_func_array` e spread dinamico.
   Radice: `vm/calls.rs::build_named_frame`/`park_hole` parcheggia il buco su QUALSIASI chiamato, anche con `func.file == b"prelude"`; `vm/named_call.rs::raise_named_hole` (da `Op::CheckArity`, `vm/run.rs`) lancia col frame del prelude in cima e `exceptions.rs::synthesize_throwable_at` prende `frame_file(top)`/`cur_line(top)`. In s192 l'errore nasceva nel chiamante.

Non mordono: scritture di proprietà tipizzate (6 sonde, debole e stretto), spread dinamici con iteratori, parametri by-ref tipizzati, pack variadico, `#[\Deprecated]`, generatori corti nei callback, frame riusati dopo un buco, serialize.

## Azioni

1. `raise_named_hole`: se `func.file` è il prelude, errore con file e riga del chiamante (`frames[top-1]`), come un `TypeErrorAt`; il frame resta in traccia.
2. In alternativa `park_hole` non parcheggia per un chiamato del prelude e `build_named_frame` lancia subito (forma s192).
3. Denti dai tre minimi; sonde `a01`, `a03`, `x/u12-u15` in `sonde/`.

## Residui (non passi indietro)

- «Too few arguments» su un chiamato del prelude: già `prelude:NNNN` su s192, e testo utente invece di «expects exactly 2 arguments, 1 given».
- `K::s(...['a'=>1],...[5,6,7])` e `$o->m(…)` diretti: «overwrites previous argument» (oracle `[1,5,6,7]`); `...['b'=>1],...[5]` dà `[5,1]` invece del buco. Uguale su s192.
- Eccezione in un `__destruct` allo shutdown: inghiottita, rc 0 (oracle fatale).
- Generatore corto come `register_shutdown_function`: nessun errore.
- Chiamata con nome a una funzione definita in un file incluso: errore di compilazione.
- `#[\NoDiscard]` muto; `#[\Deprecated]` muto su `__get`/`__call`.
