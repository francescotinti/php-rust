# Revisione pre-pin S-195, undicesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

Lente semantica. 21 sonde, 1054 righe in `/private/tmp/claude-501/rev195m/` (minimi in `min/`). Nessun crash, timeout o rc nuovo del candidato.
Cancello vs s192: `sonde-gate: 21 probes, 1054 lines · equal to oracle: previous 556, candidate 846 · bites 15` (vs s191: 15, uguali).

## Morsi (3 radici)

1. **Closure su funzione/metodo del prelude** — `b01_prelude_closures:1–5,7,10`; `min/m1_prelude_closure_names.php`.
   `$f=$splFixed->offsetGet(...); call_user_func_array($f,['index'=>1])` (anche `$f(...[…])`, `Closure::fromCallable`, `xml_error_string(...)`, sottoclasse che eredita): oracle/s192 `8`; candidato `Error: Unknown named parameter $index`.
   Radice: `vm/named_call.rs::prelude_unknown_name` non riconosce `Zval::Closure` (`_ => None`); `invoke_value_named` passa da `invoke_fn_named`/`enter_authorized_named` senza ripiego.
2. **Warning by-ref perso sul variadico `&...$r` raggiunto per nome** — `b03_byref_variadic_warn:1–3`; `min/m2_byref_variadic_named_warning.php`.
   `function frv($a,&...$r)`, `call_user_func_array('frv',['a'=>0,'n'=>$x])`: oracle e s192 un E_WARNING «must be passed by reference», candidato muto. La sonda conta solo il warning (s192 lo scriveva con `($r)` in più).
   Radice: `named_call.rs::cufa`, ciclo sui nominati: nome non trovato fra i parametri ⇒ `continue`, il by-ref del variadico non è guardato.
3. **Generatore con buco in coda: testo cambiato** — `c02_gen_gap_message:1–5`; `min/m3_generator_trailing_gap_message.php`.
   `call_user_func_array('g2',['a'=>1])`, `g2($a,$b){yield}` (metodo, `__invoke`, closure, `$c(...['a'=>2])`): oracle e s192 «Too few arguments to function g2(), 1 passed … exactly 2 expected»; candidato «g2(): Argument #2 ($b) not passed». Morde con la riga di «passed in» tagliata: s192 lanciava al primo resume (riga diversa), il candidato alla chiamata.
   Radice: `vm/calls.rs::build_named_frame`, il ciclo `take(usize::MAX)` per `is_generator` dà «not passed» anche oltre `hw`.

## Azioni

1. `prelude_unknown_name`: risolvere anche `Zval::Closure` (`cl.named` funzione o `Classe::metodo`).
2. `cufa`: nominato senza parametro omonimo e variadico by-ref ⇒ stesso warning.
3. `build_named_frame`: per un generatore, oltre `hw` emettere «Too few arguments» (testo di `CheckArity`, riga del chiamante).
4. Sonde di questo giro in `sonde/`, denti dai tre minimi; dodicesimo giro.

## Residui (non passi indietro)

- Anche su s192: panico `vm/mod.rs:10734` (index out of bounds) con `func_get_args()` in una funzione senza parametri chiamata con spread (`f(...[3])`).
- Prelude con nome PHP su chiamata diretta o spread statico (`xml_error_string(error_code:2)`, `$a->offsetGet(...['index'=>1])`): «Unknown named parameter» su entrambi.
- `$via='call_user_func_array'` dinamico o non qualificato in namespace: PHP è debole, phpr stretto.
- Callback invalide con chiavi stringa: `Error` invece di `TypeError` «must be a valid callback»; `parent::`/`self::`/`static::` nei callable non risolti.
- Spread dinamico con riferimento su parametro by-ref (`$g(...['a'=>&$x])`): non aliasa.
- `#[\Deprecated]`: classe anonima nominata col NUL e il percorso.
- L'oracle va in segfault su `f(...['c'=>1],...[7])` (buco prima del posizionale): non giudicabile.
