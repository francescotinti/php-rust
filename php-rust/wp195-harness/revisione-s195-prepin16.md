# Revisione pre-pin S-195, sedicesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

28 sonde in `/private/tmp/claude-501/rev195r/` (460 righe sorgente, 1304 di uscita), 4 minimi in `min/`, più 245 file generati (`rev195r-fuzz/`, `rev195r-fuzz2/`). Nessun crash, panico o timeout.
Cancello vs s192: `sonde-gate: 28 probes, 1304 lines · equal to oracle: previous 667, candidate 894 · bites 25` (vs s191: 17). `min/`: 4 sonde, 56 righe, 12 morsi. Fuzz: 112 e 32 morsi, classificati in automatico sulle due radici sotto o su coincidenze di riga (s192 dava un ALTRO errore alla stessa riga).
(y1), (y2), (y3) attaccati (a01–a07, c01–c12, u01–u06): 0 morsi.

## Morsi (2 radici)

1. **Avviso by-ref di troppo in `call_user_func_array` con nomi** — `b01_cufa_byref_warn:2,4,6,10,12,14,16,18,26,28,30`; minimo `min/m1_cufa_byref_warn_overwrite.php` (`m1b`: con gestore che lancia).
   `function f3(&$a){}` + `$v=1; call_user_func_array('f3',[&$v,'a'=>'x'])`: oracle e s192 nessun avviso (oracle: Error «overwrites previous argument»); candidato «Argument #1 ($a) must be passed by reference». Con `[2.5,'a'=>'x']` esce due volte; con gestore che lancia: ErrorException invece dell'Error.
   Radice: `vm/named_call.rs::cufa`, ciclo degli avvisi per nome: gira PRIMA del binder, per ogni nome, senza guardare se la posizione è già occupata da un posizionale.

2. **Valore semplice su parametro by-ref TIPIZZATO: nessun controllo di tipo** — `b02_byref_typed_plain:9,23,25,29`, `b03_strict_byref_typed:1-7,10,13,15`; minimi `min/m2_byref_typed_plain_named.php`, `min/m3_strict_byref_typed_spread.php`.
   `function g(int $a,int &$d=0)` + `call_user_func_array('g',['d'=>[],'a'=>1])`: oracle TypeError su $d, s192 TypeError (su $a, per posizione), candidato `[1,[]]`. Stretto: `new C1(...[7,1])` con `(self|float $a,string &$b)`: oracle TypeError $b, s192 TypeError $a, candidato accetta.
   Radice: `vm/calls.rs::enter_callee`, ciclo dei tipi, ramo `(_, true) => continue`. Buco preesistente (posizionale: uguale su s192), smascherato da nomi e allargamento: morso per regola (c).

## Azioni

1. `cufa`: avvisare per nome solo se la posizione è libera (`i >= argv.len()`, non duplicata) e fermarsi al primo nome che il binder rifiuterà.
2. `enter_callee`: controllare/coercire anche il valore non-riferimento su parametro by-ref tipizzato.
3. Denti dai quattro minimi; b01–b03 in `sonde/`.
4. Matrice con gestore che RACCOGLIE gli avvisi: il formato solito non vede un avviso in più.

## Residui (non passi indietro)

- Distruttore del ricevente dopo il `catch` su errore a metà chiamata (a03 #11, a06 #5, #12).
- Reflection: `isDefaultValueAvailable`/`getDefaultValue`/`__toString` mostrano ancora il default dell'opzionale-prima-di-richiesto.
- Compatibilità di firma in ereditarietà non controllata sull'arità (c01, c04, c05, c08, c10), come s192.
- `$o->m($v, b:…)` con buco e `&$a`: errore alla riga della chiamata (fz0031 #29).
- by-ref tipizzato, valore semplice: persa la Deprecated «Implicit conversion» (fz0021 #6).
