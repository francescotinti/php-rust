# Revisione pre-pin S-195, trentaduesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

13 sonde in `/private/tmp/claude-501/rev195ah/` (`r32h_*`, 550 righe sorgente, 2003 di uscita), 2 minimi in `min/`. Nessun panico, timeout, rc anomalo, fuga `phpr:`.
Cancello vs s192: `sonde-gate: 13 probes, 2003 lines · equal to oracle: previous 1012, candidate 1577 · bites 14` (s191: 14). `min/`: `sonde-gate: 2 probes, 33 lines · equal to oracle: previous 28, candidate 13 · bites 15`.
0 morsi su: (i3) 40 forme di chiamata, idiomi WP_Widget/PEAR/singleton, include/eval/magici; (i2) 40 callable-valore; (i1) LSB, bind/bindTo/call, tracce, buchi nominati.

## Morsi (2 radici)

1. **`get_class()` senza argomenti dentro `static fn`** («was right» + «new error») — `min/m1_get_class_static_fn.php` #a,#b,#g; `r32h_static_arrow_scope.php` #P1,#P26. `(static fn()=>get_class())()` in metodo d'istanza: oracle/s192 `[E8192:…deprecated]"P"`, candidato `Error: get_class() without arguments must be called from within a class`; anche nella freccia annidata e in callback. Radice: `vm/host.rs` `ho_get_class` legge `frames[top].this` invece della classe del frame; (i1) toglie `$this` alla `static fn` (`lower/class.rs` `lower_arrow_function`).
2. **`getClosureCalledClass()` di closure senza oggetto** («was right») — `min/m2_called_class_reflection.php`; `r32h_value_fcc_fields.php` #K12f5,#K13f5,#K33f5; `r32h_static_frames.php` #Ks20h9. Da istanza K (metodo dichiarato in P): `static fn()=>1`, `[$this,'sm'](...)`, `$this->sm(...)`, `$this::sm(...)`, `[$k,'sm'](...)`, `Closure::fromCallable([$this,'sm'])`, anche a livello globale `(new K)->sm(...)`: oracle/s192 `"K"`, candidato `"P"`. Il corpo dà `static::class` = K: sbaglia solo la riflessione. Radice: `lower/prelude/reflection.php` `getClosureCalledClass` usa la classe dell'oggetto legato, altrimenti lo SCOPE; non legge la classe chiamata (`lsb`) della closure. s192 era giusto perché teneva (a torto) l'oggetto. `static fn`: da (i1); metodo statico preso da un oggetto: da g1/h2.

## Azioni

1. `ho_get_class` senza argomenti: usare `frame.class` (Deprecated + nome dello scope), errore solo senza classe.
2. `__reflect_closure_bind`: esporre la classe chiamata della closure (`lsb`), usata da `getClosureCalledClass` prima dello scope.
3. Rivedere gli altri lettori di `frame.this` come «sono in una classe?» (`host.rs` `frame_local` per `compact('this')`).
4. Aggiungere i due minimi e `r32h_value_fcc_fields`, `r32h_static_arrow_scope` a `sonde/`.

## Residui (non passi indietro)

- Buco nominato su closure in classe: messaggio senza prefisso `P::`.
- `static fn()=>self::im()` / `P::im()`, `call_user_func('P::m2')` senza oggetto: non rifiutati (come s192).
- `['P','who']()` diretta da istanza: gira (oracle Error); `ReflectionMethod::invoke`: classe chiamata P (come s192).
- `bindTo(null,null)` su `static fn`: manca l'Error; `get_parent_class()` senza Deprecated (come s192).
