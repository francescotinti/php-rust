# Revisione pre-pin S-195, quindicesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

34 sonde (776 righe sorgente, 1046 di uscita) in `/private/tmp/claude-501/rev195q/`, 3 minimi in `min/`. Nessun crash, panico o timeout del candidato.
Cancello vs s192: `sonde-gate: 34 probes, 1046 lines · equal to oracle: previous 403, candidate 672 · bites 19` (vs s191: 19). Su `min/`: 3 sonde, 45 righe, 14 morsi.

## Morsi (3 radici)

1. **Gap parcheggiato su chiamata dinamica: salta i controlli di tipo** — `q03_byref_state:7`, `q08_u17:3`, `q13_meth_byref:21,25,28,29,35,36,38,39`; minimo `min/m1_gap_byref_type.php`.
   `function r3(int $a,&$b,$c){}` + `call_user_func_array('r3',['a'=>'z','b'=>1])`: oracle e s192 «TypeError: r3(): Argument #1 ($a) must be of type int, string given»; candidato «Too few arguments… 2 passed and exactly 3 expected». Persi anche `__toString` e il Deprecated «Implicit conversion». Uguale per spread dinamico, metodi, statici, closure, generatori.
   Radice: `vm/calls.rs::unbound` parcheggia il gap con `HOLE_AT_CALL|HOLE_GAP`; `enter_callee` esce PRIMA del ciclo dei tipi; `vm/named_call.rs::named_dyn_fixup` toglie il parcheggio ma i tipi non vengono più controllati.

2. **Gap su un parametro richiesto DOPO uno opzionale: errore perso** — `q12_optreq:8,39,40,53,54,56,59,67`; minimo `min/m2_gap_after_optional.php`.
   `function o1($a=1,$b){return [$a,$b];} o1(a:5);`: oracle «Too few arguments», s192 «Argument #2 ($b) not passed», candidato `[5,null]` senza errore. Anche `new O(a:1)`, metodi, statici, generatori, spread.
   Radice: `build_named_frame` lascia il gap a `Op::CheckArity`, ma `compile/mod.rs::param_prologue` calcola `required` come CONTEGGIO dei parametri senza default, non come posizione dell'ultimo richiesto + 1.

3. **Posizionale dopo nome in uno spread di metodo, modo stretto** — `q14_strict_named:36`; minimo `min/m3_static_spread_pos_after_named.php`.
   `SW::s(...['x'=>1,2])` con `float|string ...$r`: oracle «Cannot use positional argument after named argument during unpacking», s192 TypeError (per caso), candidato accetta. Debito preesistente di `calls.rs::split_args_from_array_value` smascherato dall'allargamento.

## Azioni

1. `named_dyn_fixup`, ramo `HOLE_GAP`: dopo il ripristino di argc eseguire i controlli saltati da `enter_callee` (tipi, pack, `#[\Deprecated]`), oppure non parcheggiare il gap e marcare solo il frame.
2. `unbound`: se `i` supera il conteggio dei richiesti (opzionale prima di richiesto) sollevare subito, o correggere `required` in `param_prologue`.
3. `split_args_from_array_value`: intero dopo stringa nello stesso spread ⇒ Error.
4. Denti dai tre minimi; sonde q03, q08_u17, q12, q13, q14 in `sonde/`.

## Residui (non passi indietro)

- `o1(b:5)` (buco sul parametro opzionale-prima-di-richiesto): nessun errore, come s192.
- `call_user_func_array('\\App\\X\\nr', …)` con barra iniziale: avviso by-ref perso (uguale su s192).
- Pack variadico tipizzato controllato prima di «Too few».
- `settype($o->fs,"integer")` stretto su `float|string`: resta int.
- `$closure->__invoke(b:1)`, `Fiber::start(b:1)`, `Closure::call` con nomi: errore su entrambi.
- Proprietà statica `int` in modo stretto accetta `"5"`.
