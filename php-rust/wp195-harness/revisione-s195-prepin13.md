# Revisione pre-pin S-195, tredicesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

Lente semantica. 32 sonde in `/private/tmp/claude-501/rev195o/` (16 `p*` da 25–45 casi, 16 mini `u*` non catturati), 3 minimi in `min/`. Nessun crash o timeout nuovo.
Cancello vs s192: `sonde-gate: 32 probes, 831 lines · equal to oracle: previous 308, candidate 573 · bites 39` (vs s191: uguale, 39). Su `min/`: 3 sonde, 14 righe, 5 morsi.

## Morsi (2 radici, entrambe dal buco parcheggiato sul frame)

1. **Coercizione dei tipi PRIMA di «Argument #N not passed»** — `p01_hole_types:1-27`, `p02_hole_side:1-5,7,18,19,27,28`; `min/m1_hole_before_types.php`, `min/m2_hole_coercion_side.php`.
   `function f(int $a,int $b,int $c=0)`; `f(c:"x",a:1)`: oracle e s192 «ArgumentCountError: f(): Argument #2 ($b) not passed»; candidato «TypeError: f(): Argument #3 ($c) must be of type int, string given…». Con `g(c:new S,a:"q")` il candidato esegue `__toString` («[ts]»); con `fi(c:1.5,a:1)` emette «Deprecated: Implicit conversion…» prima dell'errore. Vale per funzioni, metodi, costruttori, variadici, diretta e spread.
   Radice: `vm/calls.rs::enter_callee` — il ciclo `has_hints` (e il pack variadico) gira sul frame con `named_hole`; l'errore esce solo dopo, da `Op::CheckArity` (`vm/run.rs`). In s192 `build_named_frame` lanciava subito.
2. **Argomenti del frame col buco rilasciati in anticipo** — `p02_hole_side:15,16`; `min/m3_hole_dtor.php:1,2`.
   `t(fn()=>fd(c:new Dt(1),a:new Dt(2)))`: oracle e s192 «ArgumentCountError: fd(): … not passed\n[d2][d1]»; candidato «ArgumentCountError: [d2][d1]fd(): …» (distruttori dentro il catch).
   Radice: `build_named_frame` (`calls.rs:526`) forza `argc = 0`: la traccia cattura `fd()` senza argomenti (oracle `fd(2, NULL, 1)`), nulla trattiene gli oggetti. Il «Too few» semplice (`fd(new Dt(3))`) resta giusto.

## Azioni

1. `enter_callee`: con `named_hole` presente, lanciare l'errore col frame spinto PRIMA del ciclo dei tipi (niente coercizioni, niente `__toString`, niente Deprecated).
2. Non azzerare `argc`: tenere l'`argc` vero e far decidere `CheckArity` (o `enter_callee`) dal solo `named_hole`; traccia con gli argomenti legati.
3. Denti dai tre minimi; sonde `p01`–`p16`, `u01`–`u16` in `sonde/`.

## Residui (non passi indietro)

- `call_user_func_array` con buco o generatore corto (`cufa`, `call_user_func`, callback di builtin, FCC): riga e traccia del chiamante, manca il frame del chiamato (`p07` #501–#517, `p04` #518–#523).
- Traccia del buco: `f()` invece di `f(1, NULL, 'x')`; classe statica al posto di quella che definisce (`B::st` per `A::st`).
- Funzione con attributo su riga propria: `getLine` dà la riga dell'attributo (anche s192 sul «Too few»).
- `#[\Deprecated]` muto su `__toString`, `__get`, `__destruct` chiamati dal motore (`p08` #11–#18).
- Pack variadico con posizionale dopo spread con nome: ordine `{"x":1,"0":8}` invece di `{"0":8,"x":1}`.
- Oracle stesso: segfault (rc 139) su `$g=[new K,'m']; $g(...['c'=>1],...[9])`.
