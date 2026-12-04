# Revisione pre-pin S-195, nono giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

Lente semantica. 18 sonde, 709 casi in `/private/tmp/claude-501/rev195k/` (minimi in `min/`). Nessun crash, timeout o rc diverso dall'oracle.
Cancello vs s192: `sonde-gate: 18 probes, 735 lines · equal to oracle: previous 277, candidate 611 · bites 17` (vs s191: 17 morsi, uguali).

## Morsi (4 radici)

1. **Warning by-ref perso con chiave stringa** — `a01_byref:3`, `a09_spread_forms:32,33,34,37`; `min/m1_byref_named_warning.php`.
   `call_user_func_array('r1',['a'=>$x])`, `r1(&$a)`: oracle e s192 `Warning: r1(): Argument #1 ($a) must be passed by reference, value given`; candidato muto.
   Radice: `vm/named_call.rs::cufa` passa a `warn_trampoline_byref` solo i posizionali (`argv.len()`, `arg_is_ref`); i nominati non sono controllati.
2. **Tabella nomi dei builtin sbagliata** — `a05_builtin_names:1,2,3,7,8`; `min/m2_builtin_param_table.php`.
   `call_user_func_array('interface_exists',['interface'=>'II'])`, `trait_exists` con `trait`, anche `$f(...[...])`: oracle/s192 `true`; candidato `Error: Unknown named parameter $interface` (Fatal, rc=255).
   Radice: `compile/mod.rs::builtin_param_names` dà `class` a interface_exists/trait_exists (`enum_exists` con `enum` regge, `a05:4`); `named_call.rs::invoke_fn_named` ora ne fa un errore.
3. **Builtin nascosto visibile** — `b01_depr_basic:32`, `b04_depr_edge:23–26`; `min/m3_hidden_builtin_visible.php`.
   `function_exists('__phpr_deprecated')`/`is_callable`: oracle/s192 `false`, candidato `true`; `__phpr_deprecated([])` dal codice utente: oracle/s192 `Error`, candidato emette «Function f() is deprecated» e rende NULL.
   Radice: braccio `b"__phpr_deprecated"` nella tabella host (`vm/mod.rs` ~14980), raggiungibile per nome.
4. **Posizionale dopo uno spread con nome** — `a09_spread_forms:2`; `min/m4_spread_positional_after_named.php`, `m4b_spread_vars.php`.
   `$g(...['a'=>1],...[2])`: oracle/s192 `f:1:2:3`; candidato `Error: Named parameter $a overwrites previous argument`.
   Radice: `named_call.rs::split_spread` (Op::CallValueArgs, `vm/run.rs` ~2989) separa interi e stringhe perdendo l'ordine.

## Azioni

1. `cufa`: risolvere la posizione di ogni nominato e avvisare se by-ref senza riferimento.
2. Correggere la tabella (`interface`, `trait`, `enum`) e verificarla tutta contro la Reflection dell'oracle; nome ignoto su builtin: ripiego posizionale finché la tabella non è provata.
3. Togliere `__phpr_deprecated` dalla risoluzione per nome (op dedicata o nome non scrivibile in PHP).
4. `split_spread`: conservare l'ordine (posizionale dopo nominato → posizione successiva alla più alta legata).
5. Sonde `a01…f01` in `sonde/`, denti dai minimi; decimo giro.

## Residui (non passi indietro)

- `func_num_args()`/`func_get_args()` con buchi: `n(b:5)` oracle `[2,[1,5]]`, candidato e s192 `[3,[1,5,3]]`; `req2(c:3)` non dà «not passed».
- `#[\Deprecated("")]`: virgola finale («deprecated, »); `__call`/`__callStatic` deprecati nominano il metodo magico; arrow fn e hook non coperti; riga sbagliata su chiamata multi-riga e via Reflection (riga del prelude).
- Costruttore che lancia: `__destruct` eseguito lo stesso (preesistente, `b04:9`).
- Legame fallito: argomenti-oggetto distrutti in ritardo (`c02:14`).
- Closure di metodo statico da `static::s(...)`: LSB perso (`a04:10,11,13`, già su s192).
- Builtin fuori tabella: nomi ignorati (`array_merge`, `strlen` stretto, `number_format` con buco).
