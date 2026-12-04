# Revisione pre-pin S-195, decimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

Lente semantica. 20 sonde, 868 casi in `/private/tmp/claude-501/rev195l/` (minimi in `min/`). Nessun crash, timeout o rc diverso nuovo.
Cancello vs s192: `sonde-gate: 20 probes, 891 lines · equal to oracle: previous 456, candidate 689 · bites 58` (vs s191: 58 morsi, uguali).

## Morsi (3 radici)

1. **Parametro per valore legato al riferimento del chiamante** — `l01_cufa_refs:1–10,13–17,19,20,27–34`, `l09_wp_hooks:3,4,6,10,11,13–15,17–21,23,25–28` (43); `min/m1_cufa_ref_byval_alias.php`.
   `function f($a){$a=99;} call_user_func_array('f',['a'=>&$x])`: oracle/s192 `$x=1`, candidato `99`. Basta una chiave stringa: anche `[&$y,'b'=>5]`, il variadico, e un array passato prima da `foreach … as &$v`.
   Radice: `vm/named_call.rs::cufa` conserva gli `Zval::Ref`; `vm/calls.rs::build_named_frame` li mette negli slot senza `decay_arg` (`bind_params` lo fa).
2. **Generatore con buco in coda: errore perso alla chiamata** — `l18_arity_named:1,3,5,9–12,14,15`; `min/m2_generator_trailing_gap.php`.
   `function g($a,$b){yield;} g(a:1)`: oracle e s192 ArgumentCountError alla chiamata; candidato rende il Generator (errore al primo resume, mai se non iterato).
   Radice: `build_named_frame` lascia il buco in coda al `CheckArity` del corpo, che per un generatore non gira alla chiamata.
3. **Builtin del prelude con nomi diversi da PHP** — `l20_internal_named:6,32,41,85,86,88`; `min/m3_prelude_param_names.php`.
   `call_user_func_array([$splFixed,'offsetGet'],['index'=>0])`, `'xml_error_string'` con `error_code`, `ReflectionProperty::setValue` con `objectOrValue`, `SplFixedArray::fromArray` con `preserveKeys`, `hash_file` con `options`: oracle/s192 valore giusto, candidato `Error: Unknown named parameter`.
   Radice: `invoke_fn_named`/`dispatch_instance_call_named` legano per nome anche le funzioni e i metodi scritti in PHP nel prelude (`lower/prelude/*.php`); 23 firme con nomi diversi e 12 più corte (elenco: `scratch/prelude-name-mismatch.txt`).

## Azioni

1. `build_named_frame`: `decay_arg` su ogni slot non by-ref (posizionali, nominati, variadico non `&`).
2. Generatore: verificare l'arità alla chiamata nel legame per nome (o eseguire `CheckArity` prima di creare il Generator).
3. Callee con `file == "prelude"`: nome ignoto ⇒ ripiego in ordine d'array, come per i builtin fuori tabella; poi allineare le firme del prelude alla Reflection dell'oracle.
4. Sonde `l01…l20` in `sonde/`, denti dai tre minimi; undicesimo giro.

## Residui (non passi indietro)

- Metodi/statici/`new` con due spread (`$o->m(...['a'=>1],...[2])`): ancora «overwrites», solo la funzione diretta è curata.
- Variadico: i nominati precedono i posizionali successivi (`{"k":3,"0":2}`).
- `#[\Deprecated]`: `__FUNCTION__`/`__METHOD__` vuoti negli argomenti; argomenti invalidi non rifiutati; `__toString`, `__get`, `__set`, `__isset`, `__unset`, `__clone`, `__destruct` muti; a shutdown l'handler utente è scavalcato; handler che lancia: oggetti-argomento distrutti in ritardo.
- Widening: default `float|string $x=5`, proprietà con default intero, statiche, `float|false`, `ReflectionProperty::setValue` restano int.
- Anche su s192: panico «synchronously driven callee» con `Fiber::suspend` sotto `call_user_func_array`.
