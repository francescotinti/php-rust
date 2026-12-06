# Revisione pre-pin S-195, diciassettesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

30 sonde in `/private/tmp/claude-501/rev195s/` (947 righe sorgente, 890 di uscita), 2 minimi in `min/`, più 92 file di matrice in `x/` (18516 casi, giudicati per caso contro oracle e s192: unioni × siti, by-ref tipizzato × vie × referenti, «Too few» × vie, avvisi cufa, nomi doppi, callback dei builtin). Nessun panico o timeout.
Cancello vs s192: `sonde-gate: 30 probes, 890 lines · equal to oracle: previous 324, candidate 590 · bites 20` (vs s191: 20). `min/`: 2 sonde, 7 righe, 5 morsi.
(x1), (x3), (x4), (x5) attaccati: 0 morsi.

## Morsi (2 radici)

1. **Pack per riferimento `int|float &...$a`: stringa float troncata a intero** — `c01_byref_pack_float_string:1,3,7,9,13,15` (new error), `:18` (was right); minimo `min/m1_byref_pack_float_string.php`.
   `function p(int|float &...$a){}` + `$v='4.5'; p($v); $v+1`: oracle 5.5 (`$v` = 1.5 float), s192 5.5 (stringa intatta), candidato 5 più «Deprecated: Implicit conversion from float-string». Anche `'1e2'` → 100 intero.
   Radice: `vm/calls.rs::check_byref_pack` (x2), che chiama `byref_str_reads_int`: la conversione è NUOVA sul pack e sceglie la lettura intera con perdita. Aggravante (non morso): `int|string &...$x` su proprietà `float` tipizzata scrive l'intero 1 nella proprietà (oracle TypeError, s192 la lascia).

2. **`getTrace()` di «Argument #N not passed»: l'argomento mancante è Undef, non NULL** — `c02_trace_args_undef:1-13` (new error); minimo `min/m2_trace_args_undef.php`.
   `try{f(b:1);}catch(Error $e){foreach($e->getTrace()[0]['args'] as $v){$s+=(int)$v;}}`: oracle e s192 nessun avviso; candidato «Warning: Undefined variable $v» (con gestore che lancia: ErrorException). Su ogni via: diretta, metodo, statico, `new`, cufa, spread.
   Radice: `vm/mod.rs::current_frame_args` copia `slots[i].deref_clone()` del buco parcheggiato da `build_named_frame`/`raise_named_hole` (z2) senza normalizzare Undef → Null.

## Azioni

1. `check_byref_pack`: non chiamare `byref_str_reads_int`; per una stringa float tenere la lettura float dell'oracle o lasciare il referente intatto come s192.
2. Traccia: Undef → Null negli argomenti (`current_frame_args` o alla sintesi dell'errore).
3. Denti dai due minimi; c01, c02 in `sonde/`.
4. Fuzz: aggiungere la dimensione «leggere gli argomenti della traccia» e i pack tipizzati con stringhe float.

## Residui (non passi indietro)

- `$f(...[&$v])` su by-ref tipizzato: valore convertito nel chiamato, non riscritto nel referente (`[5,'5']`, oracle `[5,5]`).
- First-class callable di metodo sotto cufa: perso l'avviso «must be passed by reference».
- Pack by-ref: conteggio e testo degli avvisi (`($r)` di troppo).
- Messaggio «true given» reso «bool given».
- Proprietà statiche tipizzate a unione non coercite; `int|float|false` non coercito (uguali su s192).
- La Deprecated del pack riporta una riga estranea al chiamato.
