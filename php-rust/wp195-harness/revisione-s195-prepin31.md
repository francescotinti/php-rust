# Revisione pre-pin S-195, trentunesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

13 sonde in `/private/tmp/claude-501/rev195ag/` (`r31g_*`, 474 righe sorgente, 1508 di uscita), 3 minimi in `min/`. Nessun panico, timeout, fuga `phpr:`.
Cancello vs s192: `sonde-gate: 13 probes, 1508 lines · equal to oracle: previous 394, candidate 1304 · bites 59` (s191: 59). `min/`: `sonde-gate: 3 probes, 42 lines · equal to oracle: previous 8, candidate 25 · bites 10`.
0 morsi su: constexpr, invocabili, testi con namespace/maiuscole/anonime, trait, enum/interfacce/astratti, include/eval/__get/hook/distruttori, idiomi (usort, array_map, container), closure rilegate a 12 scope × 15 creatori, buchi nominati e generatori corti, ArrayObject.

## Morsi (3 radici)

1. **`static fn` tiene `$this`** («was right» 4 + «lost error») — `min/m2`, `r31g_static_frame.php:231`. `(static fn()=>static::magic(...))()` in metodo d'istanza: oracle/s192 `"cs:magic"`, candidato `"call:magic"`; `self::im(...)` lì: oracle «Non-static method P::im() cannot be called statically», s192 Error (alla chiamata), candidato `"im:P"`. Radice: `lower/class.rs` `lower_arrow_function` abbassa `static fn` come freccia normale (frame con `this`); `named_call.rs` `make_method_closure` (`ctx = frames.last().this`) ora se ne fida.
2. **Callable-valore `$x(...)` prende `$this`** («lost error») — `min/m1` #1,#3,#4, `r31g_dyn_value_fcc.php:1`. `['P','im'](...)`, `$s='P::im'; $s(...)` da metodo d'istanza di P: oracle «Non-static method…» (la chiamata dinamica di Zend non passa mai `$this` a una classe-stringa), s192 Error, candidato `"im:P"`. Radice: `lower/expr.rs` `lower_partial_application`, braccio `Function` dinamico: stessa marca `fromCallable\0` di `C::m(...)`, quindi `make_method_closure` applica la regola «`$this` instanceof classe nominata».
3. **`P::tin()` da istanza di K, dentro `Closure::fromCallable([static::class,'im'])`** («lost error») — `min/m3` pName1/2. Oracle TypeError «…non-static method K::im()…», s192 Error, candidato `"im:K"`. Radice: il frame di `P::m()` chiamato da un'istanza ha `static_class` = P (preesistente: `static::class` dà "P"), e `ctx` lega `$this`.

Nota: negli «lost error» l'Error di s192 nasceva alla CHIAMATA (corpo che usa `$this`), non alla creazione.

## Azioni

1. `ctx` nullo se la closure del frame è `static fn`.
2. Marca distinta per `$x(...)`: classe-stringa (array o `'C::m'`) mai su `$this`.
3. `C::m()` da istanza compatibile: inoltrare la classe chiamata nel frame.
4. Aggiungere `r31g_static_frame`, `r31g_dyn_value_fcc` e i minimi a `sonde/`.

## Residui (non passi indietro)

- `['P','magic'](...)` da istanza: `call:magic` invece dell'Error (s192 `cs:magic`); `'P::magic'(...)` letterale: `cs` invece di `call`.
- `['P','pv'](...)` privato d'istanza: non rifiutato (uguale a s192).
- `(static fn()=>P::magic())()`, `is_callable` lì: `__call` (uguale a s192).
- `(new NoInv)(...)`: «Call to undefined method NoInv::__invoke()» invece di «Object of type NoInv is not callable».
