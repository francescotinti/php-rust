# Revisione pre-pin S-195, dodicesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

Lente semantica. 24 sonde (1042 casi) in `/private/tmp/claude-501/rev195n/`, più 31 mini-sonde a errore non catturato in `u/` e 2 minimi in `min/`. Nessun crash, timeout o rc nuovo del candidato.
Cancello vs s192: `sonde-gate: 24 probes, 2880 lines · equal to oracle: previous 1858, candidate 2277 · bites 3` (vs s191: 3, uguali). Su `u/`: 31 sonde, 354 righe, 6 morsi. Su `min/`: 5 morsi.

## Morsi (2 radici)

1. **Generatore con pochi argomenti: riga dell'eccezione a 0** — `g01_gen_line:25,49,53`, `u27`, `u28`; `min/m1_gen_arity_line0.php`.
   `function g2($a,$b){yield;}` poi `iterator_to_array(g2(1));` non catturato: oracle e s192 «… in FILE:2 … thrown in FILE on line 2»; candidato «FILE:0 … on line 0».
   Radice: `vm/named_call.rs::generator_arity` (da `calls.rs::enter_callee`) rende un `ArgumentCountError` semplice col frame del generatore appena spinto a pc 0: la riga non viene da nessuna op. In s192 lanciava `Op::CheckArity`, la cui riga è quella di dichiarazione (`lines[0] = def_line`).
2. **«Argument #N not passed» da callable dinamico: luogo e traccia del chiamante** — `u16:10,11`; `min/m2_cufa_hole_location.php:5,17,18`.
   `$g='f'; $g(...['b'=>1])`: `getLine()/count(getTrace())` oracle e s192 `2/3`, candidato `9/2`. `call_user_func_array('f',['b'=>1])` non catturato: perse «#1 {main}» e «thrown in … on line 2».
   Radice: `vm/calls.rs::build_named_frame` lancia prima che il frame del chiamato esista; ora ci arrivano `cufa` e `Op::CallValueArgs`. Avvertenza: su quelle righe s192 aveva il luogo giusto sotto un messaggio sbagliato (legava `b` per posizione); la chiamata diretta `f(b:1)` ha lo stesso difetto su entrambi.

## Azioni

1. `generator_arity`: errore con file e riga di dichiarazione (`func.line`), come `TypeErrorAt` in `arg_type_error`.
2. `build_named_frame`: «not passed» con file/riga della definizione e frame del chiamato in traccia (spingere il frame prima di lanciare).
3. Sonde di questo giro in `sonde/`, denti dai due minimi; tredicesimo giro.

## Residui (non passi indietro)

- `call_user_func_array('fr',[1,'a'=>1])`, `fr(&$a)`: warning by-ref emesso due volte prima di «overwrites» (`g02_lines` #29).
- Generatore, «Too few»: «at least» invece di «exactly» col variadico; «passed in … on line» anche da callback di builtin.
- Anche su s192: panico «Yield outside a generator frame» con `__call`/`__callStatic`/`__get` generatori.
- Anche su s192: closure di metodo privato con `$this` di sottoclasse che ridefinisce il metodo chiama quello della sottoclasse.
- Warning del pack `&...$r` per nome perso anche su s192: classe non ancora caricata, closure di metodo (`AL1::s(...)`).
- `#[\Deprecated]`: ripetuto, `static::class`, costante di classe indefinita negli argomenti non danno il fatale dell'oracle.
