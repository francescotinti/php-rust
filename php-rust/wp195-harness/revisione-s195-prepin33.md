# Revisione pre-pin S-195, trentatreesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

14 sonde in `/private/tmp/claude-501/rev195ai/` (`r33i_*`, 427 righe sorgente, 1152 di uscita), 4 minimi in `min/`. Nessun panico, timeout, fuga `phpr:`; rc uguali.
Cancello vs s192: `sonde-gate: 14 probes, 1152 lines · equal to oracle: previous 483, candidate 885 · bites 58` (s191: 58). `min/`: `sonde-gate: 4 probes, 22 lines · equal to oracle: previous 9, candidate 5 · bites 13`.
0 morsi su: (i3), (i1), buchi nominati/generatori, cufa, `#[\Deprecated]`, unioni strette, ArrayObject, 67 rotte di (h2).

## Morsi (3 radici)

1. **`get_class()` senza argomenti in closure con `$this` ma senza scope** («new error», 16) — `min/m1_get_class_dummy_scope.php` #a–#f; `r33i_dummy_scope.php` #1-3,18-20,22,26,29,38,39,44,45; `r33i_gc_frames.php` #44. `Closure::bind(fn()=>get_class(), $k)()`: oracle `[E8192…]"Closure"`, s192 `[E8192…]"K"`, candidato `Error: get_class() without arguments must be called from within a class`. Radice: `vm/host.rs` `ho_get_class` (j1) legge solo `frame.class`; Zend dà a una closure senza scope legata a un oggetto lo scope fittizio `Closure`. Anche `bindTo(null,'stdClass')` (#32, «lost error»): ora risponde `"stdClass"`.
2. **`getClosureCalledClass()` dopo aver tolto l'oggetto** («was right», 40) — `min/m2_called_class_after_unbind.php`; `r33i_called_rebind_min.php` #2-4,8,9,14,15,17,18,20-22; `r33i_refl_rebind.php` #Nc,#Nh. `K::mk()->bindTo(null)` (anche `bindTo(null,'static')`, closure d'istanza slegata): oracle/s192 `"P"`, candidato `"K"`. Radice: `vm/host_reflect.rs` `ho_reflect_closure_bind` (j2) espone `cl.lsb`, che `rebind_closure` (`vm/calls.rs`) non riporta allo scope quando l'oggetto nuovo è null (Zend: called_scope = scope).
3. **Callable-valore su metodo privato dell'antenato con `__call`+`__callStatic`** («lost error», 2) — `min/m3_value_fcc_private_trampoline.php` #a-#c; `r33i_i2_values.php` #18_7,#27_7. In `K extends P`, da istanza: `$v=['P','pv']; $v(...)()`: oracle `Error: Non-static method P::pv() cannot be called statically`, s192 `Error: …is not callable`, candidato `"cs:pv"`. Radice: `vm/named_call.rs` `make_method_closure` (marca `fromCallable\0v`, i2/h2): metodo invisibile → trampolino statico; Zend, con `$this` compatibile e `__call`, sceglie il trampolino d'istanza e lo rifiuta.

## Azioni

1. `ho_get_class`: frame di closure con `this` e senza classe → Deprecated + `"Closure"`.
2. `rebind_closure`: con oggetto null porre `lsb` = scope (nuovo o conservato).
3. `make_method_closure`, ramo valore: se il frame ha `$this instanceof` la classe nominata e la classe ha `__call`, Error «Non-static method».
4. Aggiungere i minimi e `r33i_dummy_scope`, `r33i_refl_rebind` a `sonde/`.

## Residui (non passi indietro per il cancello)

- `ReflectionMethod('P','pv')->getClosure($o)` su privato (`min/m4`): oracle `"pv1"`, s192 Error, candidato `"call:pv"` con `__call` (valore sbagliato in silenzio).
- `self::m(...)` in un trait, `parent::m(...)`: Parse error (ogni pin).
- Corpo dopo `bindTo(null)`: `static::class` resta K (oracle P; come s192); `getClosureScopeClass` null invece di `Closure`.
- `'P::zz'(...)` da istanza con `__call`: gira (come s192).
